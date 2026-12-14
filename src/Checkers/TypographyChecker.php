<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class TypographyChecker extends AbstractChecker
{
    public function getName(): string { return 'Typography & Text Layout'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath = $this->createXPath();
        $css   = $this->collectCss($xpath, 3);

        if (trim($css) === '') {
            $this->add('SKIP', 'No CSS found to evaluate typography.', [], 'low');
            return $this->results;
        }

        // Strip comments, @media print, @font-face, @keyframes
        $css = preg_replace('/\/\*.*?\*\//s', '', $css);
        $css = preg_replace('/@media\s+print\s*\{[^{}]*(\{[^{}]*\}[^{}]*)*\}/i', '', $css);
        $css = preg_replace('/@(?:font-face|-webkit-keyframes|keyframes)\b[^{]*\{[^{}]*(\{[^{}]*\}[^{}]*)*\}/i', '', $css);

        preg_match_all('/([^{}]+)\{([^{}]+)\}/', $css, $matches, PREG_SET_ORDER);

        // Extract CSS custom properties
        $cssVars = [];
        foreach ($matches as $match) {
            $sel = strtolower(trim($match[1]));
            if (preg_match('/(^|[\s,])(:root|html|body)($|[\s,.[:])/', $sel)) {
                if (preg_match_all('/(--[a-z0-9_-]+)\s*:\s*([^;!}]+)/i', $match[2], $vm, PREG_SET_ORDER)) {
                    foreach ($vm as $v) $cssVars[strtolower(trim($v[1]))] = trim($v[2]);
                }
            }
        }

        // Used classes on body/main/article/p
        $usedClasses = [];
        foreach ($xpath->query('//body | //main | //article | //p') as $el) {
            $classAttr = strtolower($el->getAttribute('class'));
            if ($classAttr) foreach (preg_split('/\s+/', $classAttr) as $cls) if ($cls !== '') $usedClasses['.' . $cls] = true;
        }

        // Inline styles
        $inlineFont = null;
        $bodyNode   = $xpath->query('//body')->item(0);
        if ($bodyNode && trim($bodyNode->getAttribute('style')) !== '') {
            $style = strtolower($bodyNode->getAttribute('style'));
            if (preg_match('/font-family\s*:\s*([^;]+)/i', $style, $m)) $inlineFont = $this->resolveCssVars(trim($m[1]), $cssVars);
        }

        $selectedFontFamily  = null;
        $highestFontPriority = 0;
        $selectedLineHeight  = null;
        $highestLhPriority   = 0;
        $hasJustify          = false;

        $blacklist = ['h1','h2','h3','h4','h5','h6','heading','title','subtitle','hero','masthead','banner','display','nav','navigation','menu','breadcrumb','tab','tabs','btn','button','badge','tag','label','caption','meta','footer','header','logo','logotype','icon','code','pre','kbd','mono','serif','quote','blockquote','pullquote','lead','lede','intro','callout','testimonial','card','widget'];

        foreach ($matches as $match) {
            $selector = trim($match[1]);
            if (str_starts_with($selector, '@')) continue;
            $rules           = $match[2];
            $subSelectors    = array_map('trim', explode(',', $selector));
            $priority        = 0;
            $isPureHtmlReset = (count($subSelectors) === 1 && strtolower($subSelectors[0]) === 'html');

            foreach ($subSelectors as $subSel) {
                if (preg_match('/[\s>+~]/', $subSel) && !preg_match('/(^|[\s>+~])(p|main|article|body)$/i', $subSel)) continue;
                $tokens     = preg_split('/[^a-z0-9]+/', strtolower($subSel), -1, PREG_SPLIT_NO_EMPTY);
                $isExcluded = false;
                foreach ($tokens as $t) if (in_array($t, $blacklist, true)) { $isExcluded = true; break; }
                if ($isExcluded) continue;

                if (preg_match('/(^|[\s>+~])p($|[:.[])/i', $subSel)) $priority = max($priority, 4);
                elseif (preg_match('/(^|[\s>+~])(body|main|article)($|[:.[])/i', $subSel)) $priority = max($priority, 3);
                elseif (preg_match('/^(html|:root)$/i', $subSel)) $priority = max($priority, 2);
                elseif (str_starts_with($subSel, '.')) {
                    $firstClass = explode(':', $subSel)[0];
                    if (isset($usedClasses[$firstClass])) $priority = max($priority, 1);
                }
            }

            if ($priority === 0) continue;

            // font-family
            if (preg_match('/(?:^|;)\s*font-family\s*:\s*([^;!}]+)/i', $rules, $fm)) {
                $font = $this->resolveCssVars(trim($fm[1]), $cssVars);
                if (!str_contains(strtolower($font), 'var(') && $priority >= $highestFontPriority) {
                    $highestFontPriority = $priority;
                    $selectedFontFamily  = $font;
                }
            }

            // line-height
            if ($priority >= 2 && preg_match('/(?:^|;)\s*line-height\s*:\s*([^;!}]+)/i', $rules, $lm)) {
                $rawVal = strtolower(trim($lm[1]));
                $val    = strtolower($this->resolveCssVars($rawVal, $cssVars));

                // Skip pure-html normalize reset
                if ($isPureHtmlReset && ($val === '1.15' || $val === 'normal')) continue;

                $hasVarOrCalc = str_contains($val, 'var(') || str_contains($val, 'calc');

                // Higher priority always wins cascade (even with var/calc)
                if ($priority > $highestLhPriority) {
                    $highestLhPriority  = $priority;
                    $selectedLineHeight = $hasVarOrCalc ? null : $selectedLineHeight;
                } elseif ($priority === $highestLhPriority && $hasVarOrCalc) {
                    // Same priority with dynamic value → reset (last declaration wins, can't resolve)
                    $selectedLineHeight = null;
                    continue;
                }

                if ($priority >= $highestLhPriority && !$hasVarOrCalc) {
                    $num = null;
                    if ($val === 'normal') $num = 1.2;
                    elseif (preg_match('/^([0-9.]+)(em|rem)?$/', $val, $m)) $num = (float)$m[1];
                    elseif (preg_match('/^([0-9.]+)px$/', $val, $m)) $num = (float)$m[1] / 16;
                    if ($num !== null && $num >= 1.0) $selectedLineHeight = $num;
                }
            }

            if ($priority >= 3 && preg_match('/(?:^|;)\s*text-align\s*:\s*justify\b/i', $rules)) $hasJustify = true;
        }

        // Inline justify
        if (!$hasJustify && $xpath->query('//*[self::p or self::div or self::article][contains(translate(@style, "JUSTIFY", "justify"), "text-align: justify") or contains(translate(@style, "JUSTIFY", "justify"), "text-align:justify")]')->length > 0) {
            $hasJustify = true;
        }

        // Evaluate font (decorative/script => FAIL, standard serif => WARN, sans-serif => PASS)
        $finalFont = $inlineFont ?? $selectedFontFamily;
        if ($finalFont !== null && !str_contains(strtolower($finalFont), 'var(')) {
            $primaryFonts    = array_slice(array_map('trim', explode(',', $finalFont)), 0, 2);
            $normalized      = strtolower(implode(' ', $primaryFonts));
            $normalized      = preg_replace('/\bsans-serif\b/i', '', $normalized);
            $decorativeFonts = ['cursive', 'fantasy', 'comic sans', 'papyrus', 'brush script'];
            $serifFonts      = ['serif', 'times', 'georgia', 'garamond', 'palatino', 'cambria', 'didot', 'bodoni'];

            $isDecorative = false;
            $isSerif      = false;
            foreach ($decorativeFonts as $df) {
                if (preg_match('/\b' . preg_quote($df, '/') . '\b/i', $normalized)) { $isDecorative = true; break; }
            }
            if (!$isDecorative) {
                foreach ($serifFonts as $sf) {
                    if (preg_match('/\b' . preg_quote($sf, '/') . '\b/i', $normalized)) { $isSerif = true; break; }
                }
            }

            if ($isDecorative) {
                $this->add('FAIL', "Decorative or script fonts detected ({$finalFont})", [], 'high', 'WCAG 1.4.8', 'Use clean sans-serif fonts.');
            } elseif ($isSerif) {
                $this->add('WARN', "Serif font detected ({$finalFont}); sans-serif is generally preferred for dyslexia.", [], 'medium', 'WCAG 1.4.8', 'Consider sans-serif fonts for long-form reading.');
            } else {
                $this->add('PASS', 'Font family appears dyslexia-friendly (sans-serif).', [], 'low');
            }
        } else {
            $this->add('SKIP', 'Could not detect static font-family on body/paragraph elements.', [], 'low');
        }

        // Hitung kata di dalam paragraf <p> untuk membedakan halaman artikel vs beranda direktori
        $paragraphWords = 0;
        foreach ($xpath->query('//main//p | //article//p | //body//p') as $pNode) {
            if ($this->isHidden($pNode)) continue;
            $w = str_word_count(trim(preg_replace('/\s+/', ' ', $pNode->textContent)));
            if ($w >= 12) $paragraphWords += $w;
        }
        $hasLongFormText = ($paragraphWords >= 150);

        // Evaluate line-height
        if ($selectedLineHeight !== null) {
            $formattedLh = round($selectedLineHeight, 2);
            if ($selectedLineHeight >= 1.5) {
                $this->add('PASS', "Line height is {$formattedLh} (meets accessibility).", [], 'low');
            } elseif ($selectedLineHeight >= 1.35 || !$hasLongFormText) {
                $this->add('WARN', "Line height is {$formattedLh}; increasing to >= 1.5 improves readability.", [], 'medium', 'WCAG 1.4.12', 'Increase line-height to 1.5 for long articles.');
            } else {
                $this->add('FAIL', "Line height is {$formattedLh} (too tight for long-form text, recommend >= 1.5)", [], 'high', 'WCAG 1.4.12', 'Increase line-height.');
            }
        } else {
            $this->add('SKIP', 'Could not detect static line-height on body/paragraph elements (uses var/calc or normalize reset).', [], 'low');
        }

        if ($hasJustify) $this->add('FAIL', 'Justified text detected (creates "rivers of white")', [], 'high', 'WCAG 1.4.8', 'Use left-aligned text.');
        else $this->add('PASS', 'No justified text detected.', [], 'low');

        return $this->results;
    }

    private function resolveCssVars(string $value, array $vars, int $depth = 0): string
    {
        if ($depth >= 3 || !str_contains(strtolower($value), 'var(')) return $value;
        $resolved = preg_replace_callback('/var\(\s*(--[a-z0-9_-]+)\s*(?:,\s*([^)]+))?\)/i', function ($m) use ($vars) {
            $key = strtolower(trim($m[1]));
            if (isset($vars[$key])) return $vars[$key];
            return isset($m[2]) ? trim($m[2]) : $m[0];
        }, $value);
        return ($resolved !== null && $resolved !== $value) ? $this->resolveCssVars($resolved, $vars, $depth + 1) : ($resolved ?? $value);
    }
}
