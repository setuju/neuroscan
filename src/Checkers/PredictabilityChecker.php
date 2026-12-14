<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class PredictabilityChecker extends AbstractChecker
{
    public function getName(): string { return 'Predictability & Navigation'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath = $this->createXPath();

        // 1. target=_blank without warning
        $missing = 0;
        foreach ($xpath->query('//a[@target="_blank"]') as $link) {
            if ($this->isHidden($link)) continue;
            $text = strtolower($link->textContent);
            $aria = strtolower($link->getAttribute('aria-label'));
            if (strpos($text, 'new tab') === false && strpos($text, 'new window') === false &&
                strpos($aria, 'new tab') === false && strpos($aria, 'new window') === false &&
                strpos($text, 'opens in') === false && strpos($aria, 'opens in') === false) {
                $missing++;
            }
        }
        if ($missing > 0) $this->add('WARN', "{$missing} link(s) open in new tab without warning.", [], 'medium', 'WCAG 3.2.5', 'Add visible text or aria-label like "(opens in new tab)".');

        // 2. onchange on select/input
        $onchange = $xpath->query('//select[@onchange] | //input[@onchange]');
        if ($onchange->length > 0) $this->add('FAIL', "{$onchange->length} form element(s) trigger onchange actions (unexpected context change).", [], 'high', 'WCAG 3.2.2', 'Remove onchange; use a submit button instead.');

        // 3. Icon-only buttons
        $iconOnly = 0;
        foreach ($xpath->query('//button') as $btn) {
            if ($this->isHidden($btn)) continue;
            $text = trim(preg_replace('/\s+/', ' ', $btn->textContent));
            $hasIcon = $xpath->query('.//*[local-name()="svg"] | .//img', $btn)->length > 0;
            if ($hasIcon && $text === '') $iconOnly++;
        }
        if ($iconOnly > 0) $this->add('WARN', "{$iconOnly} icon-only button(s) lack visible text label.", [], 'medium', 'WCAG 4.1.2', 'Add visible text alongside icons.');

        // 4. Icon-only links (tanpa teks terlihat maupun aria-label/title)
        $iconLinks = 0;
        foreach ($xpath->query('//a[@href]') as $link) {
            if ($this->isHidden($link)) continue;
            $text = trim(preg_replace('/[\s\xC2\xA0]+/u', ' ', $link->textContent));
            $aria = trim($link->getAttribute('aria-label'));
            $title = trim($link->getAttribute('title'));
            $hasIcon = $xpath->query('.//img | .//*[local-name()="svg"]', $link)->length > 0;
            if ($hasIcon && $text === '' && strlen($aria) < 3 && strlen($title) < 3) {
                $href = trim($link->getAttribute('href'));
                $inHeaderOrNav = $xpath->query('ancestor::header | ancestor::nav', $link)->length > 0;
                if ($inHeaderOrNav && ($href === '/' || str_starts_with($href, '#'))) continue;
                $iconLinks++;
            }
        }
        if ($iconLinks > 0) $this->add('WARN', "{$iconLinks} icon-only link(s) lack visible text or accessible label.", [], 'medium', 'WCAG 2.4.4', 'Add visible text labels or descriptive aria-label alongside icons.');

        if (empty($this->results)) $this->add('PASS', 'Navigation and predictability checks passed.', [], 'low');

        return $this->results;
    }
}
