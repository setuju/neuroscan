<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class TypographyChecker extends AbstractChecker
{
    public function getName(): string { return 'Typography & Text Layout'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        
        // Fetch CSS
        $css = '';
        foreach ($xpath->query('//style') as $style) { $css .= $style->textContent . "\n"; }
        
        $baseUrl = parse_url($this->url);
        $scheme = $baseUrl['scheme'] ?? 'https';
        $host = $baseUrl['host'] ?? '';
        $fetched = 0;
        foreach ($xpath->query('//link[@rel="stylesheet"]') as $link) {
            $href = $link->getAttribute('href');
            if (strpos($href, 'http') !== 0) $href = $scheme . '://' . $host . '/' . ltrim($href, '/');
            if ($fetched >= 3) break;
            $ctx = stream_context_create(['http' => ['timeout' => 3, 'header' => "User-Agent: Mozilla/5.0\r\n"]]);
            $extCss = @file_get_contents($href, false, $ctx);
            if ($extCss !== false) { $css .= "\n" . $extCss; $fetched++; }
        }

        if (trim($css) === '') {
            $this->add('SKIP', 'No CSS found to evaluate typography.', [], 'low');
            return $this->results;
        }

        $css = preg_replace('/@media\s+print\s*\{[^{}]*(\{[^{}]*\}[^{}]*)*\}/i', '', $css);

        // 1. Kumpulkan class yang BENAR-BENAR terpasang di body, main, article, p
        $usedClasses = [];
        foreach ($xpath->query('//body | //main | //article | //p') as $el) {
            $classAttr = strtolower($el->getAttribute('class'));
            if ($classAttr) {
                foreach (preg_split('/\s+/', $classAttr) as $cls) {
                    if ($cls !== '') $usedClasses['.' . $cls] = true;
                }
            }
        }

        // 2. Cek Inline Style
        $inlineFont = null;
        $bodyNode = $xpath->query('//body')->item(0);
        if ($bodyNode && trim($bodyNode->getAttribute('style')) !== '') {
            $style = strtolower($bodyNode->getAttribute('style'));
            if (preg_match('/font-family\s*:\s*([^;]+)/i', $style, $m)) $inlineFont = trim($m[1]);
        }
        $firstP = $xpath->query('//main//p | //article//p | //p')->item(0);
        if ($firstP && trim($firstP->getAttribute('style')) !== '') {
            $style = strtolower($firstP->getAttribute('style'));
            if (preg_match('/font-family\s*:\s*([^;]+)/i', $style, $m)) $inlineFont = trim($m[1]);
        }

        // 3. Parse CSS Rules
        $selectedFontFamily = null;
        $highestPriority = 0;
        $selectedLineHeight = null;
        $hasJustify = false;

        preg_match_all('/([^{]+)\{([^}]+)\}/', $css, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $selector = trim($match[1]);
            $rules = $match[2];
            
            // Pecah selektor berdasarkan koma
            $subSelectors = array_map('trim', explode(',', $selector));
            $priority = 0;

            foreach ($subSelectors as $subSel) {
                // BEM Tokenizer: Pecah selektor berdasarkan non-alfanumerik (_, -, ., #)
                $tokens = preg_split('/[^a-z0-9]+/', strtolower($subSel), -1, PREG_SPLIT_NO_EMPTY);
                
                // Blacklist token untuk heading, hero, nav, button, dll.
                $blacklist = ['h1','h2','h3','h4','h5','h6','heading','title','subtitle','hero','masthead','banner','display','nav','navigation','menu','breadcrumb','tab','tabs','btn','button','badge','tag','label','caption','meta','footer','header','logo','logotype','icon','code','pre','kbd','mono','serif'];
                
                $isExcluded = false;
                foreach ($tokens as $t) {
                    if (in_array($t, $blacklist)) { $isExcluded = true; break; }
                }
                if ($isExcluded) continue;

                if (preg_match('/(^|[\s>+~])(p|main|article)($|[\s.:[>+~])/i', $subSel)) {
                    $priority = max($priority, 3);
                } elseif (preg_match('/^(html|body|:root|\*)$/i', $subSel)) {
                    $priority = max($priority, 2);
                } elseif (preg_match('/\.(body|text|paragraph|prose|copy|content|gel-body)/i', $subSel)) {
                    $priority = max($priority, 2);
                } elseif (str_starts_with($subSel, '.')) {
                    $firstClass = explode(' ', $subSel)[0];
                    $firstClass = explode(':', $firstClass)[0];
                    if (isset($usedClasses[$firstClass])) {
                        $priority = max($priority, 4);
                    }
                } elseif ($subSel === '*') {
                    $priority = max($priority, 1);
                }
            }

            if ($priority === 0) continue;

            // Ekstrak font-family
            if (preg_match('/(?:font-family|font)\s*:\s*([^;!}]+)/i', $rules, $fm)) {
                $font = trim($fm[1]);
                if ($priority >= $highestPriority) {
                    $highestPriority = $priority;
                    $selectedFontFamily = $font;
                }
            }

            // Ekstrak line-height
            if (preg_match('/line-height\s*:\s*([^;!}]+)/i', $rules, $lm)) {
                $val = strtolower(trim($lm[1]));
                if (!str_contains($val, 'calc') && !str_contains($val, 'var')) {
                    $num = null;
                    if ($val === 'normal') $num = 1.2;
                    elseif (preg_match('/^([0-9.]+)(em|rem)?$/', $val, $m)) $num = (float)$m[1];
                    elseif (preg_match('/^([0-9.]+)px$/', $val, $m)) $num = (float)$m[1] / 16;
                    
                    if ($num !== null && $priority >= $highestPriority) {
                        $selectedLineHeight = $num;
                    } elseif ($num !== null && $selectedLineHeight === null) {
                        $selectedLineHeight = $num;
                    }
                }
            }

            if (preg_match('/text-align\s*:\s*justify/i', $rules)) {
                $hasJustify = true;
            }
        }

        // Evaluasi Font
        $finalFont = $inlineFont ?? $selectedFontFamily;
        if ($finalFont !== null) {
            $normalized = strtolower($finalFont);
            $normalized = preg_replace('/\bsans-serif\b/i', '', $normalized);
            
            $serifFonts = ['serif', 'times', 'georgia', 'garamond', 'palatino', 'cambria', 'didot', 'bodoni', 'cursive', 'fantasy', 'comic sans'];
            $isSerif = false;
            foreach ($serifFonts as $sf) {
                if (str_contains($normalized, $sf)) { $isSerif = true; break; }
            }

            if ($isSerif) {
                $this->add('FAIL', "Serif or decorative fonts detected ({$finalFont})", [], 'high', 'WCAG 1.4.8', 'Use sans-serif fonts.');
            } else {
                $this->add('PASS', 'Font family appears dyslexia-friendly (sans-serif).', [], 'low');
            }
        } else {
            $this->add('SKIP', 'Could not detect font-family on body or paragraph elements in CSS.', [], 'low');
        }

        // Evaluasi Line Height
        if ($selectedLineHeight !== null) {
            $formattedLh = round($selectedLineHeight, 2);
            if ($selectedLineHeight >= 1.5) {
                $this->add('PASS', "Line height is {$formattedLh} (meets accessibility).", [], 'low');
            } elseif ($selectedLineHeight >= 1.35) {
                $this->add('WARN', "Line height is {$formattedLh}; increasing to >= 1.5 improves readability.", [], 'medium', 'WCAG 1.4.12', 'Increase line-height to 1.5 for long articles.');
            } else {
                $this->add('FAIL', "Line height is {$formattedLh} (too tight, recommend >= 1.5)", [], 'high', 'WCAG 1.4.12', 'Increase line-height.');
            }
        } else {
            $this->add('SKIP', 'Could not detect line-height on body or paragraph elements in CSS.', [], 'low');
        }

        if ($hasJustify) {
            $this->add('FAIL', 'Justified text detected (creates "rivers of white")', [], 'high', 'WCAG 1.4.8', 'Use left-aligned text.');
        } else {
            $this->add('PASS', 'No justified text detected.', [], 'low');
        }

        return $this->results;
    }
}
