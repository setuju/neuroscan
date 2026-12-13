<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class CognitiveLoadChecker extends AbstractChecker
{
    public function getName(): string { return 'Cognitive Load (ADHD-friendly)'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);

        // 1. Link Density (Hanya link di <main> atau <article>, abaikan hidden)
        $main = $xpath->query('//main | //article | //*[@role="main"]');
        $mainRoot = ($main->length > 0) ? $main->item(0) : $doc->documentElement;
        
        // Hitung link di dalam main, tapi abaikan yang ada di dalam nav/header/footer/details tertutup
        $contentLinks = 0;
        foreach ($xpath->query('.//a[@href]', $mainRoot) as $link) {
            $parent = $link->parentNode;
            $isHidden = false;
            while ($parent && $parent instanceof \DOMElement) {
                $tag = strtolower($parent->tagName);
                if (in_array($tag, ['nav', 'header', 'footer', 'aside'])) { $isHidden = true; break; }
                if ($parent->getAttribute('hidden') !== '' || $parent->getAttribute('aria-hidden') === 'true') { $isHidden = true; break; }
                $parent = $parent->parentNode;
            }
            if (!$isHidden) $contentLinks++;
        }
        
        if ($contentLinks > 100) {
            $this->add('FAIL', "{$contentLinks} content links in main area (>100 = severe cognitive overload)", [], 'high', '', 'Reduce visible links; use pagination or sub-pages.');
        } elseif ($contentLinks > 40) {
            $this->add('WARN', "{$contentLinks} content links in main area (>40 = cognitive load)", [], 'medium', '', 'Consider progressive disclosure.');
        } else {
            $this->add('PASS', "Content link count moderate ({$contentLinks})", [], 'low');
        }

        // 2. Cookie Banner / Modal Overlay
        $banners = $xpath->query('//*[contains(translate(@class, "COOKIE", "cookie"), "cookie") or contains(translate(@id, "COOKIE", "cookie"), "cookie") or contains(translate(@class, "MODAL", "modal"), "modal")]');
        $largeBanners = 0;
        foreach ($banners as $banner) {
            $style = strtolower($banner->getAttribute('style'));
            if (strpos($style, 'fixed') !== false || strpos($style, 'sticky') !== false) {
                $largeBanners++;
            }
        }
        if ($largeBanners > 0) {
            $this->add('WARN', "{$largeBanners} cookie banner or modal overlay detected on load", [], 'medium', '', 'Banners can distract ADHD users. Allow easy dismissal.');
        }

        // 3. Dense Text Blocks
        $blocks = $xpath->query('//div | //section | //article');
        $denseBlocks = 0;
        foreach ($blocks as $block) {
            $text = trim($block->textContent);
            if (str_word_count($text) < 300) continue;
            $hasBreak = $xpath->query('.//h2 | .//h3 | .//img | .//ul | .//ol', $block)->length > 0;
            if (!$hasBreak) { $denseBlocks++; }
        }
        if ($denseBlocks > 0) {
            $this->add('FAIL', "{$denseBlocks} dense text block(s) detected (>300 words without visual breaks)", [], 'high', '', 'Add subheadings or images.');
        }

        return $this->results;
    }
}
