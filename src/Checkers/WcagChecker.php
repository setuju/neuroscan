<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class WcagChecker extends AbstractChecker
{
    public function getName(): string { return 'WCAG 2.1 AA Basics'; }

    public function run(): array
    {
        if (trim($this->html) === '') {
            $this->add('SKIP', 'Empty HTML body', [], 'low');
            return $this->results;
        }

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $loaded = $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        if (!$loaded) {
            $this->add('SKIP', 'HTML could not be parsed', [], 'low');
            return $this->results;
        }

        $xpath = new \DOMXPath($doc);

        // 1. lang attribute on <html>
        $htmlNodes = $xpath->query('//html');
        $hasLang = false;
        if ($htmlNodes->length > 0) {
            $hasLang = trim($htmlNodes->item(0)->getAttribute('lang')) !== '';
        }
        if ($hasLang) {
            $this->add('PASS', '<html> has lang attribute', [], 'low', 'WCAG 3.1.1', '');
        } else {
            $this->add('FAIL', 'Missing lang attribute on <html> (screen readers cannot determine language)', [], 'high', 'WCAG 3.1.1', 'Add lang="en" (or appropriate language) to <html> tag');
        }

        // 2. title
        $titleNodes = $xpath->query('//title');
        $title = $titleNodes->length > 0 ? trim($titleNodes->item(0)->textContent) : '';
        if ($title === '') {
            $this->add('FAIL', 'Missing or empty <title> (screen readers announce title as page identity)', [], 'high', 'WCAG 2.4.2', 'Add a descriptive <title> inside <head>');
        } elseif (strlen($title) < 10) {
            $this->add('WARN', "Title too short: \"{$title}\" (recommend 10+ chars)", [], 'medium', 'WCAG 2.4.2', '');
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
                $this->add('FAIL', 'Viewport disables zoom (user-scalable=no or maximum-scale=1) — WCAG violation', [], 'high', 'WCAG 1.4.4', 'Remove user-scalable=no and maximum-scale=1');
            } else {
                $this->add('PASS', 'Viewport meta allows zoom', [], 'low', 'WCAG 1.4.4', '');
            }
        }

        // 4. images without alt
        $imgs = $xpath->query('//img');
        $missingAlt = [];
        foreach ($imgs as $img) {
            if (!$img->hasAttribute('alt') && !$img->hasAttribute('role') && $img->getAttribute('aria-hidden') !== 'true') {
                $src = $img->getAttribute('src');
                $missingAlt[] = substr($src, 0, 100);
            }
        }
        if (!empty($missingAlt)) {
            $this->addGrouped('FAIL', count($missingAlt) . ' <img> without alt attribute (screen readers cannot describe)', $missingAlt, 'high', 'WCAG 1.1.1', 'Add alt="description" OR alt="" role="presentation" for decorative images');
        } else {
            $this->add('PASS', 'All images have alt or aria-hidden', [], 'low', 'WCAG 1.1.1', '');
        }

        // 5. form inputs without labels
        $inputs = $xpath->query('//input[not(@type="hidden") and not(@type="submit") and not(@type="button") and not(@type="reset")]');
        $unlabeled = [];
        foreach ($inputs as $input) {
            $id = $input->getAttribute('id');
            $hasLabel = $id !== '' && $xpath->query("//label[@for='{$id}']")->length > 0;
            $hasAria = $input->hasAttribute('aria-label') || $input->hasAttribute('aria-labelledby');
            $wrapped = false;
            $parent = $input->parentNode;
            while ($parent && $parent instanceof \DOMElement) {
                if ($parent->tagName === 'label') { $wrapped = true; break; }
                $parent = $parent->parentNode;
            }
            if (!$hasLabel && !$hasAria && !$wrapped) {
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
            $this->add('WARN', 'No <h1> heading found (screen reader users need page structure)', [], 'medium', 'WCAG 1.3.1', 'Add exactly one <h1> describing the page');
        } elseif ($h1s->length > 1) {
            $this->add('WARN', "Multiple <h1> tags ({$h1s->length}) — ambiguous hierarchy", [], 'medium', 'WCAG 1.3.1', 'Use exactly one <h1> per page; use <h2>-<h6> for hierarchy');
        } else {
            $this->add('PASS', 'Exactly one <h1> heading', [], 'low', 'WCAG 1.3.1', '');
        }

        // 7. buttons without accessible name
        $buttons = $xpath->query('//button');
        $unnamedButtons = [];
        foreach ($buttons as $btn) {
            $text = trim($btn->textContent);
            $ariaLabel = trim($btn->getAttribute('aria-label'));
            if ($text === '' && $ariaLabel === '') {
                $unnamedButtons[] = '<button> at line ' . $btn->getLineNo();
            }
        }
        if (!empty($unnamedButtons)) {
            $this->addGrouped('FAIL', count($unnamedButtons) . ' button(s) with no accessible name', $unnamedButtons, 'high', 'WCAG 4.1.2', 'Add visible text or aria-label to button');
        } else {
            $this->add('PASS', 'All buttons have accessible names', [], 'low', 'WCAG 4.1.2', '');
        }

        // 8. Skip link
        $skipLink = $xpath->query('//a[starts-with(@href, "#")][1]');
        if ($skipLink->length > 0) {
            $text = strtolower(trim($skipLink->item(0)->textContent));
            if (str_contains($text, 'skip')) {
                $this->add('PASS', 'Skip-to-content link detected', [], 'low', 'WCAG 2.4.1', '');
            } else {
                $this->add('WARN', 'No obvious skip-to-content link (keyboard users may struggle to bypass navigation)', [], 'medium', 'WCAG 2.4.1', 'Add <a href="#main">Skip to main content</a> as first focusable element');
            }
        } else {
            $this->add('WARN', 'No skip link found', [], 'low', 'WCAG 2.4.1', 'Consider adding skip-to-main-content link');
        }

        return $this->results;
    }
}
