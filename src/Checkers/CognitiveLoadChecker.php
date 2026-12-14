<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class CognitiveLoadChecker extends AbstractChecker
{
    public function getName(): string { return 'Cognitive Load (ADHD-friendly)'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath = $this->createXPath();

        // Detect wiki environment (link-heavy by design)
        $isWiki = (bool)preg_match('#wikipedia\.org|wikimedia\.org#i', $this->url);
        $hasWikiParser = $xpath->query('//*[contains(@class, "mw-parser-output") or contains(@class, "mw-content")]')->length > 0;
        $isWiki = $isWiki || $hasWikiParser;

        // 1. Link density
        $main = $xpath->query('//main | //article | //*[@role="main"]');
        $mainRoot = ($main->length > 0) ? $main->item(0) : $xpath->document->documentElement;

        $contentLinks = 0;
        foreach ($xpath->query('.//a[@href]', $mainRoot) as $link) {
            if ($this->isHidden($link)) continue;
            $href = trim($link->getAttribute('href'));
            if ($href === '' || str_starts_with($href, '#cite_note') || str_starts_with($href, '#cite_ref')) continue;
            $parent = $link->parentNode; $skip = false;
            while ($parent && $parent instanceof \DOMElement) {
                $tag = strtolower($parent->tagName);
                if (in_array($tag, ['nav','header','footer','aside','sup'], true)) { $skip = true; break; }
                if (strtolower($parent->getAttribute('role')) === 'navigation') { $skip = true; break; }
                $cls = strtolower($parent->getAttribute('class'));
                if (preg_match('/\b(reflist|references|navbox|vertical-navbox|infobox|toc|mw-editsection|catlinks|sistersitebox|metadata)\b/', $cls)) { $skip = true; break; }
                $parent = $parent->parentNode;
            }
            if (!$skip) $contentLinks++;
        }

        $mainWords = max(1, str_word_count(preg_replace('/\s+/', ' ', $mainRoot->textContent)));
        $linkRatio = $contentLinks / $mainWords;

        // Wiki articles are link-heavy by design → higher thresholds + always WARN not FAIL
        if ($isWiki) {
            if ($contentLinks > 400) {
                $this->add('WARN', "{$contentLinks} content links (wiki article — link-heavy by design)", [], 'medium', '', 'Wikipedia articles are inherently link-dense; this is informational only.');
            } elseif ($contentLinks > 150) {
                $this->add('PASS', "Content link density acceptable for wiki article ({$contentLinks} links)", [], 'low');
            } else {
                $this->add('PASS', "Content link density balanced ({$contentLinks} links)", [], 'low');
            }
        } else {
            if ($contentLinks > 120 && $linkRatio > 0.12) $this->add('FAIL', "{$contentLinks} content links in main area (>120 with high density — cognitive overload)", [], 'high', '', 'Reduce visible links; use pagination or progressive disclosure.');
            elseif ($contentLinks > 50 && $linkRatio > 0.08) $this->add('WARN', "{$contentLinks} content links in main area (>50 — moderate cognitive load)", [], 'medium', '', 'Consider progressive disclosure or grouping links.');
            else $this->add('PASS', "Content link density balanced ({$contentLinks} links across {$mainWords} words)", [], 'low');
        }

        // 2. Cookie banner
        $banners = $xpath->query('//*[contains(translate(@class, "COOKIE", "cookie"), "cookie") or contains(translate(@id, "COOKIE", "cookie"), "cookie") or contains(translate(@class, "MODAL", "modal"), "modal")]');
        $large = 0;
        foreach ($banners as $b) {
            $s = strtolower($b->getAttribute('style'));
            if (strpos($s, 'fixed') !== false || strpos($s, 'sticky') !== false) $large++;
        }
        if ($large > 0) $this->add('WARN', "{$large} cookie banner or modal overlay detected on load", [], 'medium', '', 'Banners can distract ADHD users. Allow easy dismissal.');

        // 3. Dense text blocks (leaf <p>/<div> only, exclude tables/infobox)
        $blocks = $xpath->query('//p | //div[not(.//p) and not(.//div) and not(.//section) and not(.//article) and not(.//li)]');
        $dense = 0;
        foreach ($blocks as $block) {
            if ($this->isHidden($block)) continue;
            $parent = $block->parentNode; $skip = false;
            while ($parent && $parent instanceof \DOMElement) {
                $tag = strtolower($parent->tagName);
                if (in_array($tag, ['nav','header','footer','script','style','noscript','table','td','th','tr'], true)) { $skip = true; break; }
                $cls = strtolower($parent->getAttribute('class'));
                if (preg_match('/\b(reflist|references|navbox|infobox|metadata)\b/', $cls)) { $skip = true; break; }
                $parent = $parent->parentNode;
            }
            if ($skip) continue;
            $clean = preg_replace('/\[\d+\]/', '', $block->textContent);
            $clean = trim(preg_replace('/\s+/', ' ', (string)$clean));
            if (str_word_count($clean) >= 320) $dense++;
        }
        if ($dense > 0) $this->add('FAIL', "{$dense} dense text block(s) detected (>320 words without visual breaks)", [], 'high', '', 'Break long paragraphs into shorter sections with subheadings.');
        else $this->add('PASS', 'No overly dense text blocks detected.', [], 'low');

        return $this->results;
    }
}
