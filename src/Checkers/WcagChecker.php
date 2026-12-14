<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class WcagChecker extends AbstractChecker
{
    public function getName(): string { return 'WCAG 2.2 AA Basics'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath = $this->createXPath();

        // 1. lang
        $htmlNodes = $xpath->query('//html');
        $hasLang   = $htmlNodes->length > 0 && trim($htmlNodes->item(0)->getAttribute('lang')) !== '';
        if ($hasLang) $this->add('PASS', '<html> has lang attribute', [], 'low', 'WCAG 3.1.1', '');
        else $this->add('FAIL', 'Missing lang attribute on <html>', [], 'high', 'WCAG 3.1.1', 'Add lang="en" to <html> tag');

        // 2. title
        $titleNodes = $xpath->query('//title');
        $title = $titleNodes->length > 0 ? trim($titleNodes->item(0)->textContent) : '';
        if ($title === '') $this->add('FAIL', 'Missing or empty <title>', [], 'high', 'WCAG 2.4.2', 'Add a descriptive <title>');
        elseif (strlen($title) < 10) $this->add('WARN', "Title too short: \"{$title}\"", [], 'medium', 'WCAG 2.4.2', '');
        else $this->add('PASS', "Title present: \"{$title}\"", [], 'low', 'WCAG 2.4.2', '');

        // 3. viewport
        $vp = $xpath->query('//meta[@name="viewport"]');
        if ($vp->length === 0) $this->add('FAIL', 'Missing viewport meta tag', [], 'high', 'WCAG 1.4.4', 'Add <meta name="viewport" content="width=device-width, initial-scale=1">');
        else {
            $content = $vp->item(0)->getAttribute('content');
            if (preg_match('/user-scalable\s*=\s*no/i', $content) || preg_match('/maximum-scale\s*=\s*1(\.0)?\b/i', $content))
                $this->add('FAIL', 'Viewport disables zoom (user-scalable=no or maximum-scale=1)', [], 'high', 'WCAG 1.4.4', 'Remove user-scalable=no');
            else $this->add('PASS', 'Viewport meta allows zoom', [], 'low', 'WCAG 1.4.4', '');
        }

        // 4. images
        $imgs = $xpath->query('//img | //area');
        $missingAlt = [];
        foreach ($imgs as $img) {
            if ($img->hasAttribute('alt') || $img->hasAttribute('role') || $this->isHidden($img)) continue;
            $parent = $img->parentNode; $inTpl = false;
            while ($parent && $parent instanceof \DOMElement) {
                if (in_array(strtolower($parent->tagName), ['noscript','template'], true)) { $inTpl = true; break; }
                $parent = $parent->parentNode;
            }
            if ($inTpl) continue;
            $src = $img->getAttribute('src') ?: $img->getAttribute('href');
            if ($src === '' || preg_match('/\$\{.*\}|\{\{.*\}\}/', $src)) continue;
            if (preg_match('/facebook\.com\/tr|doubleclick\.net|google-analytics\.com|pixel/i', $src)) continue;
            $w = $img->getAttribute('width'); $h = $img->getAttribute('height');
            if (($w === '1' && $h === '1') || ($w === '0' && $h === '0')) continue;
            $missingAlt[] = substr((string)$src, 0, 100);
        }
        if (!empty($missingAlt)) $this->addGrouped('FAIL', count($missingAlt) . ' <img> without alt attribute', $missingAlt, 'high', 'WCAG 1.1.1', 'Add alt="description" OR alt="" role="presentation"');
        else $this->add('PASS', 'All images have alt or aria-hidden', [], 'low', 'WCAG 1.1.1', '');

        // 5. inputs
        $inputs = $xpath->query('//input[not(@type="hidden") and not(@type="submit") and not(@type="button") and not(@type="reset")]');
        $unlabeled = [];
        foreach ($inputs as $input) {
            if ($this->isHidden($input)) continue;
            $id = $input->getAttribute('id');
            $hasLabel = $id !== '' && $xpath->query("//label[@for='{$id}']")->length > 0;
            $hasAria = trim($input->getAttribute('aria-label')) !== '' || trim($input->getAttribute('aria-labelledby')) !== '';
            $hasTitle = trim($input->getAttribute('title')) !== '';
            $hasPlaceholder = trim($input->getAttribute('placeholder')) !== '';
            $wrapped = false; $parent = $input->parentNode;
            while ($parent && $parent instanceof \DOMElement) {
                if (strtolower($parent->tagName) === 'label') { $wrapped = true; break; }
                $parent = $parent->parentNode;
            }
            if (!$hasLabel && !$hasAria && !$hasTitle && !$hasPlaceholder && !$wrapped)
                $unlabeled[] = ($id !== '' ? "#{$id}" : '<input>') . ' (type=' . $input->getAttribute('type') . ')';
        }
        if (!empty($unlabeled)) $this->addGrouped('FAIL', count($unlabeled) . ' form input(s) without accessible label', $unlabeled, 'high', 'WCAG 1.3.1', 'Add <label for="id"> or aria-label attribute');
        else $this->add('PASS', 'All form inputs have labels or aria-label', [], 'low', 'WCAG 1.3.1', '');

        // 6. headings
        $h1s = $xpath->query('//h1');
        if ($h1s->length === 0) $this->add('WARN', 'No <h1> heading found', [], 'medium', 'WCAG 1.3.1', 'Add exactly one <h1>');
        elseif ($h1s->length > 1) $this->add('WARN', "Multiple <h1> tags ({$h1s->length})", [], 'medium', 'WCAG 1.3.1', 'Use exactly one <h1>');
        else $this->add('PASS', 'Exactly one <h1> heading', [], 'low', 'WCAG 1.3.1', '');

        // 7. buttons — W3C AccName
        $buttons = $xpath->query('//button');
        $unnamed = [];
        foreach ($buttons as $btn) {
            if ($this->isHidden($btn)) continue;
            if (in_array(strtolower($btn->getAttribute('role')), ['presentation','none'], true)) continue;

            $text = trim(preg_replace('/[\s\xC2\xA0]+/u', ' ', $btn->textContent));
            $ariaLabel = trim($btn->getAttribute('aria-label'));
            $ariaLabelledby = trim($btn->getAttribute('aria-labelledby'));
            $titleAttr = trim($btn->getAttribute('title'));

            $hasValidLabelledBy = false;
            if ($ariaLabelledby !== '') {
                foreach (preg_split('/\s+/', $ariaLabelledby) as $refId) {
                    $refs = $xpath->query("//*[@id='" . str_replace("'", '', $refId) . "']");
                    if ($refs->length > 0 && trim($refs->item(0)->textContent) !== '') { $hasValidLabelledBy = true; break; }
                }
            }
            $hasSvgTitle  = $xpath->query('.//*[local-name()="title"][string-length(normalize-space())>0]', $btn)->length > 0;
            $hasImgAlt    = $xpath->query('.//img[string-length(normalize-space(@alt))>0]', $btn)->length > 0;
            $hasChildAria = $xpath->query('.//*[@aria-label and string-length(normalize-space(@aria-label))>0]', $btn)->length > 0;

            if ($text === '' && $ariaLabel === '' && !$hasValidLabelledBy && $titleAttr === '' && !$hasSvgTitle && !$hasImgAlt && !$hasChildAria) {
                $unnamed[] = '<button> at line ' . $btn->getLineNo();
            }
        }
        if (!empty($unnamed)) $this->addGrouped('FAIL', count($unnamed) . ' button(s) with no accessible name', $unnamed, 'high', 'WCAG 4.1.2', 'Add visible text or aria-label to button');
        else $this->add('PASS', 'All buttons have accessible names', [], 'low', 'WCAG 4.1.2', '');

        // 8. error identification
        $invalids = $xpath->query('//*[@aria-invalid="true"]');
        $missingErrors = 0;
        foreach ($invalids as $inp) {
            $hasErr = $inp->hasAttribute('aria-errormessage') || $inp->hasAttribute('aria-describedby');
            $parent = $inp->parentNode; $hasText = false;
            if ($parent) {
                $txt = strtolower($parent->textContent);
                if (strpos($txt, 'error') !== false || strpos($txt, 'invalid') !== false || strpos($txt, 'required') !== false) $hasText = true;
            }
            if (!$hasErr && !$hasText) $missingErrors++;
        }
        if ($missingErrors > 0) $this->add('FAIL', "{$missingErrors} invalid field(s) without text-based error message (WCAG 3.3.1)", [], 'high', 'WCAG 3.3.1', 'Add visible error text and aria-errormessage.');

        // 9. non-text contrast
        $css = $this->collectCss($xpath, 2);
        $inter = $xpath->query('//input[not(@type="hidden")] | //button | //select | //textarea');
        $noBorder = 0;
        foreach ($inter as $el) {
            if ($this->isHidden($el)) continue;
            $tag = strtolower($el->tagName);
            if ($tag === 'button') {
                $hasIcon = $xpath->query('.//*[local-name()="svg"] | .//img', $el)->length > 0;
                $hasAria = trim($el->getAttribute('aria-label')) !== '' || trim($el->getAttribute('aria-labelledby')) !== '';
                if ($hasIcon && $hasAria) continue;
            }
            $style = strtolower((string)$el->getAttribute('style'));
            $class = strtolower((string)$el->getAttribute('class'));
            $hasBorderInCss = (bool)preg_match('/(?:' . preg_quote($tag, '/') . '|' . preg_quote($class, '/') . ')[^{]*\{[^}]*border/mi', $css);
            $hasBorder = strpos($style, 'border') !== false || $hasBorderInCss;
            $hasBg = strpos($style, 'background') !== false || strpos($class, 'bg-') !== false;
            $isTrans = strpos($style, 'transparent') !== false || strpos($style, 'rgba(0, 0, 0, 0)') !== false;
            if (!$hasBorder && (!$hasBg || $isTrans)) $noBorder++;
        }
        if ($noBorder > 0) $this->add('WARN', "{$noBorder} interactive element(s) lack visible border styling (WCAG 1.4.11)", [], 'medium', 'WCAG 1.4.11', 'Ensure form fields have a visible border or high-contrast background.');

        // 10. skip link
        $skip = $xpath->query('//a[starts-with(@href, "#")][1]');
        if ($skip->length > 0) {
            $text = strtolower(trim($skip->item(0)->textContent));
            if (preg_match('/(skip|jump)\s+(to\s+)?(main\s+)?(content|navigation|search)/i', $text)) $this->add('PASS', 'Skip-to-content link detected', [], 'low', 'WCAG 2.4.1', '');
            else $this->add('WARN', 'No obvious skip-to-content link', [], 'medium', 'WCAG 2.4.1', 'Add <a href="#main">Skip to main content</a>');
        } else {
            $this->add('WARN', 'No skip link found', [], 'low', 'WCAG 2.4.1', 'Consider adding skip-to-main-content link');
        }

        return $this->results;
    }
}
