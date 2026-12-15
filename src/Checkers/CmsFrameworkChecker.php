<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class CmsFrameworkChecker extends AbstractChecker
{
    public function getName(): string { return 'CMS & Framework Heuristics'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath = $this->createXPath();

        // 1. Non-native interactive role="button" or role="link" on div/span without keyboard tabIndex
        $nonNative = [];
        foreach ($xpath->query('//div[@role="button" or @role="link"] | //span[@role="button" or @role="link"]') as $el) {
            if ($this->isHidden($el)) continue;
            $tabIndex = trim($el->getAttribute('tabindex'));
            $ariaLabel = trim($el->getAttribute('aria-label'));
            $ariaLabelledBy = trim($el->getAttribute('aria-labelledby'));
            $text = trim(preg_replace('/\s+/', ' ', $el->textContent));
            if (!preg_match('/^-?[0-9]+$/', $tabIndex) || ($text === '' && $ariaLabel === '' && $ariaLabelledBy === '')) {
                $cls = trim($el->getAttribute('class'));
                $role = trim($el->getAttribute('role'));
                $nonNative[] = "<{$el->tagName} role=\"{$role}\"" . ($cls !== '' ? " class=\"{$cls}\"" : '') . ">";
            }
        }
        if ($nonNative !== []) {
            $this->add(
                'WARN',
                count($nonNative) . ' non-native interactive element(s) lack keyboard tabIndex or accessible name.',
                ['list' => array_slice($nonNative, 0, 10), 'total' => count($nonNative)],
                'medium',
                'WCAG 4.1.2',
                'Use native <button> or <a> elements, or ensure tabindex="0" and a clear accessible label.'
            );
        }

        // 2. Dense WordPress/Gutenberg block link clusters (> 25 links inside a single wp-block)
        $denseWpBlocks = [];
        foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " wp-block-")]') as $block) {
            if ($this->isHidden($block)) continue;
            $links = $xpath->query('.//a[@href]', $block);
            $visibleLinks = 0;
            foreach ($links as $a) {
                if (!$this->isHidden($a)) $visibleLinks++;
            }
            if ($visibleLinks > 25) {
                $cls = trim($block->getAttribute('class'));
                $denseWpBlocks[] = "{$cls} ({$visibleLinks} links)";
            }
        }
        if ($denseWpBlocks !== []) {
            $this->add(
                'WARN',
                count($denseWpBlocks) . ' WordPress/Gutenberg block(s) contain dense link lists (>25 links).',
                ['list' => array_slice($denseWpBlocks, 0, 10), 'total' => count($denseWpBlocks)],
                'low',
                'W3C COGA',
                'Break large link lists or query loops into smaller grouped sections or pagination.'
            );
        }

        // 3. Long unsegmented text wall (> 260 words) inside a single paragraph or page-builder text block
        $longBlocks = [];
        foreach ($xpath->query('//p | //*[contains(@class, "wp-block-group") or contains(@class, "elementor-widget-text-editor")]') as $node) {
            if ($this->isHidden($node)) continue;
            $hasSubstructure = $xpath->query('.//h1 | .//h2 | .//h3 | .//h4 | .//ul | .//ol | .//table', $node)->length > 0;
            if ($hasSubstructure) continue;
            $clean = trim(preg_replace('/\s+/', ' ', $node->textContent));
            $words = $clean === '' ? [] : preg_split('/\s+/u', $clean);
            if (count($words) > 260) {
                $tag = $node->tagName;
                $cls = trim($node->getAttribute('class'));
                $label = $cls !== '' ? "<{$tag} class=\"{$cls}\">" : "<{$tag}>";
                $longBlocks[] = $label . ' (' . count($words) . ' words)';
            }
        }
        if ($longBlocks !== []) {
            $this->add(
                'WARN',
                count($longBlocks) . ' content block(s) exceed 260 words without subheadings or lists.',
                ['list' => array_slice($longBlocks, 0, 10), 'total' => count($longBlocks)],
                'low',
                'W3C COGA',
                'Split long blocks into shorter paragraphs with clear headings or bullet lists.'
            );
        }

        if (empty($this->results)) {
            $this->add('PASS', 'CMS and framework heuristic checks passed.', [], 'low');
        }

        return $this->results;
    }
}
