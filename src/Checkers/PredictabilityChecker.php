<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class PredictabilityChecker extends AbstractChecker
{

    private function isHidden(\DOMElement $el): bool {
        if ($el->hasAttribute('hidden') || $el->getAttribute('aria-hidden') === 'true') return true;
        $style = strtolower($el->getAttribute('style'));
        if (strpos($style, 'display:none') !== false || strpos($style, 'display: none') !== false) return true;
        if (strpos($style, 'visibility:hidden') !== false) return true;
        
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
    public function getName(): string { return 'Predictability & Navigation'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);

        // 1. target="_blank" without warning
        $links = $xpath->query('//a[@target="_blank"]');
        $missingWarning = 0;
        foreach ($links as $link) {
            $text = strtolower($link->textContent);
            $aria = strtolower($link->getAttribute('aria-label'));
            if (strpos($text, 'new tab') === false && strpos($text, 'new window') === false &&
                strpos($aria, 'new tab') === false && strpos($aria, 'new window') === false &&
                strpos($text, 'opens in') === false && strpos($aria, 'opens in') === false) {
                $missingWarning++;
            }
        }
        if ($missingWarning > 0) {
            $this->add('WARN', "{$missingWarning} link(s) open in new tab without warning.", [], 'medium', 'WCAG 3.2.5', 'Add visible text or aria-label like "(opens in new tab)".');
        }

        // 2. onchange on select/input (unexpected context change)
        $elements = $xpath->query('//select[@onchange] | //input[@onchange]');
        if ($elements->length > 0) {
            $this->add('FAIL', "{$elements->length} form element(s) trigger onchange actions (unexpected context change).", [], 'high', 'WCAG 3.2.2', 'Remove onchange; use a submit button instead.');
        }

        // 3. Icon-only buttons (WARN jika hanya ikon, meskipun punya aria-label)
        // Pengguna autis butuh label teks yang TERLIHAT, bukan hanya untuk screen reader.
        $buttons = $xpath->query('//button');
        $iconOnly = 0;
        foreach ($buttons as $btn) {
            if ($this->isHidden($btn)) continue;
            $text = trim(preg_replace('/\s+/', ' ', $btn->textContent)); 
            $hasIcon = $xpath->query('.//*[local-name()="svg"] | .//img', $btn)->length > 0;
            
            // Jika tombol punya ikon, TAPI tidak ada teks visual (textContent kosong)
            if ($hasIcon && $text === '') {
                $iconOnly++;
            }
        }
        if ($iconOnly > 0) {
            $this->add('WARN', "{$iconOnly} icon-only button(s) lack visible text label (adding text improves clarity for autistic users).", [], 'medium', 'WCAG 4.1.2', 'Add visible text alongside icons.');
        }

        // 4. Icon-only links (image-only <a>, including legacy image maps)
        $allLinks = $xpath->query('//a[@href]');
        $iconOnlyLinks = 0;
        foreach ($allLinks as $link) {
            if ($this->isHidden($link)) continue;
            $text = trim(preg_replace('/[\s\xC2\xA0]+/u', ' ', $link->textContent));
            $hasIcon = $xpath->query('.//img | .//*[local-name()="svg"]', $link)->length > 0;
            if ($hasIcon && $text === '') {
                $iconOnlyLinks++;
            }
        }
        if ($iconOnlyLinks > 0) {
            $this->add('WARN', "{$iconOnlyLinks} icon-only link(s) lack visible text (abstract icons confuse autistic users).", [], 'medium', 'WCAG 2.4.4', 'Add visible text labels alongside icons.');
        }

        if (empty($this->results)) {
            $this->add('PASS', 'Navigation and predictability checks passed.', [], 'low');
        }

        return $this->results;
    }
}
