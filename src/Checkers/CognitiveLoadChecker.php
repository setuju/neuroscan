<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class CognitiveLoadChecker extends AbstractChecker
{
    public function getName(): string { return 'Cognitive Load (ADHD-friendly)'; }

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

        // 1. Link density (too many interactive elements = cognitive overload)
        $links = $xpath->query('//a[@href]');
        $linkCount = $links->length;
        if ($linkCount > 100) {
            $this->add('FAIL', "{$linkCount} links on one page (>100 = severe cognitive overload for ADHD users)", [], 'high', '', 'Reduce visible links per page; move secondary actions to sub-pages or collapsible menus');
        } elseif ($linkCount > 60) {
            $this->add('WARN', "{$linkCount} links on one page (>60 = high cognitive load)", [], 'medium', '', 'Consider progressive disclosure — show primary actions first');
        } else {
            $this->add('PASS', "Link count moderate ({$linkCount})", [], 'low');
        }

        // 2. Form fields count
        $inputs = $xpath->query('//input[not(@type="hidden")] | //select | //textarea');
        $inputCount = $inputs->length;
        if ($inputCount > 30) {
            $this->add('FAIL', "{$inputCount} form fields visible (>30 = decision fatigue)", [], 'high', '', 'Split long forms into multi-step wizards');
        } elseif ($inputCount > 15) {
            $this->add('WARN', "{$inputCount} form fields ({$inputCount} is heavy)", [], 'medium', '', 'Consider breaking into sections');
        }

        // 3. Modals/dialogs (popup fatigue)
        $modals = $xpath->query('//*[@role="dialog"] | //*[contains(@class,"modal")] | //*[contains(@class,"popup")]');
        if ($modals->length > 3) {
            $this->add('WARN', "{$modals->length} potential modals/popups detected (ADHD users may feel interrupted)", [], 'medium', '', 'Limit popups to essential only; allow "don\'t show again"');
        }

        // 4. Navigation depth (nested menus)
        $navs = $xpath->query('//nav | //*[@role="navigation"]');
        if ($navs->length > 5) {
            $this->add('WARN', "{$navs->length} <nav> elements (multiple navigation zones = confusion)", [], 'medium', '', 'Consolidate to 1-2 nav landmarks; use aria-label to distinguish');
        }

        // 5. Heading density (too many headings = no clear focus)
        $headings = $xpath->query('//h1 | //h2 | //h3 | //h4');
        $headingCount = $headings->length;
        if ($headingCount > 40) {
            $this->add('WARN', "{$headingCount} headings (visual noise, hard to find focus)", [], 'medium', '', 'Group content; use fewer, more meaningful headings');
        }

        // 6. Auto-playing carousel
        $carousel = $xpath->query('//*[contains(@class,"carousel") or contains(@class,"slider") or contains(@class,"swiper")]');
        if ($carousel->length > 0) {
            $autoPlay = $xpath->query('//*[contains(@class,"autoplay") or contains(@data-autoplay,"true")]');
            if ($autoPlay->length > 0) {
                $this->add('FAIL', 'Auto-playing carousel detected (motion + unexpected changes overwhelm ADHD users)', [], 'high', '', 'Disable autoplay; let users control navigation');
            } else {
                $this->add('WARN', 'Carousel/slider present (verify it\'s user-controlled, not auto-advancing)', [], 'medium', '', '');
            }
        }

        // 7. Sticky/fixed elements (reduce focus)
        $sticky = $xpath->query('//*[contains(@class,"sticky") or contains(@class,"fixed") or contains(@style,"position:fixed") or contains(@style,"position: fixed")]');
        if ($sticky->length > 3) {
            $this->add('WARN', "{$sticky->length} sticky/fixed elements (may block content, distract)", [], 'medium', '', 'Limit to 1 sticky header; avoid sticky sidebars and popups');
        }

        // 8. Long paragraphs (bad for working memory)
        $paras = $xpath->query('//p');
        $longParas = 0;
        foreach ($paras as $p) {
            $words = str_word_count(trim($p->textContent));
            if ($words > 100) $longParas++;
        }
        if ($longParas > 0) {
            $this->add('WARN', "{$longParas} paragraph(s) over 100 words (exceeds working memory)", [], 'medium', '', 'Break paragraphs into 3-4 sentence chunks; use bullet points');
        }

        return $this->results;
    }
}
