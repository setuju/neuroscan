<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class WcagChecker extends AbstractChecker
{
    public function getName(): string { return 'WCAG 2.2 AA Basics'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);

        // 1. lang attribute
        $htmlNodes = $xpath->query('//html');
        $hasLang = false;
        if ($htmlNodes->length > 0) {
            $hasLang = trim($htmlNodes->item(0)->getAttribute('lang')) !== '';
        }
        if ($hasLang) {
            $this->add('PASS', '<html> has lang attribute', [], 'low', 'WCAG 3.1.1', '');
        } else {
            $this->add('FAIL', 'Missing lang attribute on <html>', [], 'high', 'WCAG 3.1.1', 'Add lang="en" to <html> tag');
        }

        // 2. title
        $titleNodes = $xpath->query('//title');
        $title = $titleNodes->length > 0 ? trim($titleNodes->item(0)->textContent) : '';
        if ($title === '') {
            $this->add('FAIL', 'Missing or empty <title>', [], 'high', 'WCAG 2.4.2', 'Add a descriptive <title>');
        } elseif (strlen($title) < 10) {
            $this->add('WARN', "Title too short: \"{$title}\"", [], 'medium', 'WCAG 2.4.2', '');
        } else {
            $this->add('PASS', "Title present: \"{$title}\"", [], 'low', 'WCAG 2.4.2', '');
        }

        // 3. viewport meta
        $viewport = $xpath->query('//meta[@name="viewport"]');
        if ($viewport->length === 0) {
            $this->add('FAIL', 'Missing viewport meta tag (mobile users cannot zoom)', [], 'high', 'WCAG 1.4.4', 'Add <meta name="viewport" content="width=device-width, initial-scale=1">');
        } else {
            $content = $viewport->item(0)->getAttribute('content');
            if (preg_match('/user-scalable\s*=\s*no/i', $content) || preg_match('/maximum-scale\s*=\s*1/i', $content)) {
                $this->add('FAIL', 'Viewport disables zoom (user-scalable=no or maximum-scale=1)', [], 'high', 'WCAG 1.4.4', 'Remove user-scalable=no');
            } else {
                $this->add('PASS', 'Viewport meta allows zoom', [], 'low', 'WCAG 1.4.4', '');
            }
        }

        // 4. images without alt (termasuk <area>, filter tracking pixels & templates)
        $imgs = $xpath->query('//img | //area');
        $missingAlt = [];
        foreach ($imgs as $img) {
            if ($img->hasAttribute('alt') || $img->hasAttribute('role') || $img->getAttribute('aria-hidden') === 'true') continue;
            
            // Cek parent: abaikan jika di dalam <noscript> atau <template>
            $parent = $img->parentNode;
            $inTemplate = false;
            while ($parent && $parent instanceof \DOMElement) {
                if (in_array(strtolower($parent->tagName), ['noscript', 'template'])) { $inTemplate = true; break; }
                $parent = $parent->parentNode;
            }
            if ($inTemplate) continue;

            $src = $img->getAttribute('src') ?: $img->getAttribute('href');
            if ($src === '') continue;

            // Abaikan JS template strings (${...} atau {{...}})
            if (preg_match('/\$\{.*\}|\{\{.*\}\}/', $src)) continue;

            // Abaikan tracking pixel & hidden images
            if (preg_match('/facebook\.com\/tr|doubleclick\.net|google-analytics\.com|pixel/i', $src)) continue;
            $w = $img->getAttribute('width');
            $h = $img->getAttribute('height');
            if (($w === '1' && $h === '1') || ($w === '0' && $h === '0')) continue;
            
            $style = strtolower($img->getAttribute('style'));
            if (strpos($style, 'display:none') !== false || strpos($style, 'display: none') !== false) continue;

            $missingAlt[] = substr((string)$src, 0, 100);
        }
        if (!empty($missingAlt)) {
            $this->addGrouped('FAIL', count($missingAlt) . ' <img> without alt attribute', $missingAlt, 'high', 'WCAG 1.1.1', 'Add alt="description" OR alt="" role="presentation"');
        } else {
            $this->add('PASS', 'All images have alt or aria-hidden', [], 'low', 'WCAG 1.1.1', '');
        }

        // 5. form inputs without labels (dukung title & placeholder)
        $inputs = $xpath->query('//input[not(@type="hidden") and not(@type="submit") and not(@type="button") and not(@type="reset")]');
        $unlabeled = [];
        foreach ($inputs as $input) {
            $id = $input->getAttribute('id');
            $hasLabel = $id !== '' && $xpath->query("//label[@for='{$id}']")->length > 0;
            $hasAria = $input->hasAttribute('aria-label') || $input->hasAttribute('aria-labelledby');
            $hasTitle = trim($input->getAttribute('title')) !== '';
            $hasPlaceholder = trim($input->getAttribute('placeholder')) !== '';
            $wrapped = false;
            $parent = $input->parentNode;
            while ($parent && $parent instanceof \DOMElement) {
                if ($parent->tagName === 'label') { $wrapped = true; break; }
                $parent = $parent->parentNode;
            }
            if (!$hasLabel && !$hasAria && !$hasTitle && !$hasPlaceholder && !$wrapped) {
                $unlabeled[] = ($id !== '' ? "#{$id}" : '<input>') . ' (type=' . $input->getAttribute('type') . ')';
            }
        }
        if (!empty($unlabeled)) {
            $this->addGrouped('FAIL', count($unlabeled) . ' form input(s) without accessible label', $unlabeled, 'high', 'WCAG 1.3.1', 'Add <label for="id"> or aria-label attribute');
        } else {
            $this->add('PASS', 'All form inputs have labels or aria-label', [], 'low', 'WCAG 1.3.1', '');
        }

        // 6. headings
        $h1s = $xpath->query('//h1');
        if ($h1s->length === 0) {
            $this->add('WARN', 'No <h1> heading found', [], 'medium', 'WCAG 1.3.1', 'Add exactly one <h1>');
        } elseif ($h1s->length > 1) {
            $this->add('WARN', "Multiple <h1> tags ({$h1s->length})", [], 'medium', 'WCAG 1.3.1', 'Use exactly one <h1>');
        } else {
            $this->add('PASS', 'Exactly one <h1> heading', [], 'low', 'WCAG 1.3.1', '');
        }

        // 7. buttons without accessible name
        $buttons = $xpath->query('//button');
        $unnamedButtons = [];
        foreach ($buttons as $btn) {
            if ($this->isHidden($btn)) continue;
            $text = trim(preg_replace('/[\s\xC2\xA0]+/u', ' ', $btn->textContent));
            $ariaLabel = trim($btn->getAttribute('aria-label'));
            $ariaLabelledby = trim($btn->getAttribute('aria-labelledby'));
            $titleAttr = trim($btn->getAttribute('title'));
            
            $hasSvgTitle = $xpath->query('.//*[local-name()="title"][string-length(normalize-space())>0]', $btn)->length > 0;
            $hasImgAlt = $xpath->query('.//img[string-length(normalize-space(@alt))>0]', $btn)->length > 0;
            
            $hasAccessibleName = $text !== '' || $ariaLabel !== '' || $ariaLabelledby !== '' || $titleAttr !== '' || $hasSvgTitle || $hasImgAlt;
            
            if (!$hasAccessibleName) {
                $unnamedButtons[] = '<button> at line ' . $btn->getLineNo();
            }
        }
        if (!empty($unnamedButtons)) {
            $this->addGrouped('FAIL', count($unnamedButtons) . ' button(s) with no accessible name', $unnamedButtons, 'high', 'WCAG 4.1.2', 'Add visible text or aria-label to button');
        } else {
            $this->add('PASS', 'All buttons have accessible names', [], 'low', 'WCAG 4.1.2', '');
        }

        // 8. Error Identification (WCAG 3.3.1)
        $invalidInputs = $xpath->query('//*[@aria-invalid="true"]');
        $missingErrors = 0;
        foreach ($invalidInputs as $input) {
            $hasError = $input->hasAttribute('aria-errormessage') || $input->hasAttribute('aria-describedby');
            $parent = $input->parentNode;
            $hasTextError = false;
            if ($parent) {
                $text = strtolower($parent->textContent);
                if (strpos($text, 'error') !== false || strpos($text, 'invalid') !== false || strpos($text, 'required') !== false) {
                    $hasTextError = true;
                }
            }
            if (!$hasError && !$hasTextError) $missingErrors++;
        }
        if ($missingErrors > 0) {
            $this->add('FAIL', "{$missingErrors} invalid field(s) without text-based error message (WCAG 3.3.1)", [], 'high', 'WCAG 3.3.1', 'Add visible error text and aria-errormessage.');
        }

        // 9. Non-Text Contrast (WCAG 1.4.11)
        $css = $this->fetchExternalCss($xpath);
        $inputsForContrast = $xpath->query('//input[not(@type="hidden")] | //button | //select | //textarea');
        $noBorder = 0;
        foreach ($inputsForContrast as $el) {
            if ($this->isHidden($el)) continue;
            
            // Skip icon-only buttons yang punya aria-label
            $tag = strtolower($el->tagName);
            if ($tag === 'button') {
                $hasIcon = $xpath->query('.//*[local-name()="svg"] | .//img', $el)->length > 0;
                $hasAria = trim($el->getAttribute('aria-label')) !== '' || trim($el->getAttribute('aria-labelledby')) !== '';
                if ($hasIcon && $hasAria) continue;
            }
            
            $style = strtolower((string)$el->getAttribute('style'));
            $class = strtolower((string)$el->getAttribute('class'));
            
            $hasBorderInCss = false;
            if (preg_match('/(?:' . preg_quote($tag, '/') . '|' . preg_quote($class, '/') . ')[^{]*\{[^}]*border/mi', $css)) {
                $hasBorderInCss = true;
            }

            $hasBorder = strpos($style, 'border') !== false || $hasBorderInCss;
            $hasBg = strpos($style, 'background') !== false || strpos($class, 'bg-') !== false;
            $isTransparent = strpos($style, 'transparent') !== false || strpos($style, 'rgba(0, 0, 0, 0)') !== false;
            
            if (!$hasBorder && (!$hasBg || $isTransparent)) {
                $noBorder++;
            }
        }
        if ($noBorder > 0) {
            $this->add('WARN', "{$noBorder} interactive element(s) lack visible border styling (potential contrast issue - WCAG 1.4.11)", [], 'medium', 'WCAG 1.4.11', 'Ensure form fields have a visible border or high-contrast background.');
        }

        // 10. Skip link
        $skipLink = $xpath->query('//a[starts-with(@href, "#")][1]');
        if ($skipLink->length > 0) {
            $text = strtolower(trim($skipLink->item(0)->textContent));
            if (preg_match('/(skip|jump)\s+(to\s+)?(main\s+)?(content|navigation|search)/i', $text)) {
                $this->add('PASS', 'Skip-to-content link detected', [], 'low', 'WCAG 2.4.1', '');
            } else {
                $this->add('WARN', 'No obvious skip-to-content link', [], 'medium', 'WCAG 2.4.1', 'Add <a href="#main">Skip to main content</a>');
            }
        } else {
            $this->add('WARN', 'No skip link found', [], 'low', 'WCAG 2.4.1', 'Consider adding skip-to-main-content link');
        }

        return $this->results;
    }

    private function fetchExternalCss(\DOMXPath $xpath): string
    {
        $css = '';
        foreach ($xpath->query('//style') as $style) { $css .= $style->textContent . "\n"; }
        $baseUrl = parse_url($this->url);
        $scheme = $baseUrl['scheme'] ?? 'https';
        $host = $baseUrl['host'] ?? '';
        $fetched = 0;
        foreach ($xpath->query('//link[@rel="stylesheet"]') as $link) {
            $href = $link->getAttribute('href');
            if (strpos($href, 'http') !== 0) $href = $scheme . '://' . $host . '/' . ltrim($href, '/');
            if ($fetched >= 2) break;
            $ctx = stream_context_create(['http' => ['timeout' => 3, 'header' => "User-Agent: Mozilla/5.0\r\n"]]);
            $extCss = @file_get_contents($href, false, $ctx);
            if ($extCss !== false) { $css .= "\n" . $extCss; $fetched++; }
        }
        return $css;
    }

    private function isHidden(\DOMElement $el): bool
    {
        if ($el->hasAttribute('hidden') || $el->getAttribute('aria-hidden') === 'true' || $el->getAttribute('type') === 'hidden') return true;
        $style = strtolower($el->getAttribute('style'));
        if (strpos($style, 'display:none') !== false || strpos($style, 'display: none') !== false) return true;
        if (strpos($style, 'visibility:hidden') !== false || strpos($style, 'visibility: hidden') !== false) return true;
        $ownClass = strtolower($el->getAttribute('class'));
        if (strpos($ownClass, 'visually-hidden') !== false || strpos($ownClass, 'sr-only') !== false || strpos($ownClass, 'hidden') !== false) return true;
        $parent = $el->parentNode;
        $depth = 0;
        while ($parent && $parent instanceof \DOMElement && $depth < 3) {
            $class = strtolower($parent->getAttribute('class'));
            if (strpos($class, 'visually-hidden') !== false || strpos($class, 'sr-only') !== false || strpos($class, 'hidden') !== false) return true;
            $parent = $parent->parentNode;
            $depth++;
        }
        return false;
    }
}
