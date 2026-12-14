<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class MotionChecker extends AbstractChecker
{
    public function getName(): string { return 'Motion Safety (Autism/Sensory)'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;
        $xpath            = $this->createXPath();
        $css              = $this->collectCss($xpath, 2);
        $hasAnimations    = (bool)preg_match('/@keyframes\b|(?<![a-z-])animation(?:-name)?\s*:\s*(?!none\b)[a-z0-9_-]+/i', $css);
        $hasReducedMotion = (bool)preg_match('/@media\s*\([^)]*prefers-reduced-motion\s*:\s*reduce/i', $css);

        $autoplay = $xpath->query('//video[@autoplay]');
        $unmuted = 0; $muted = 0;
        foreach ($autoplay as $v) {
            if ($this->isHidden($v)) continue;
            if ($v->hasAttribute('muted')) $muted++; else $unmuted++;
        }
        if ($unmuted > 0) $this->add('FAIL', "{$unmuted} auto-playing unmuted <video> element(s) detected", [], 'high', 'WCAG 1.4.2', 'Mute auto-playing videos or remove autoplay.');
        elseif ($muted > 0 && !$hasReducedMotion) $this->add('FAIL', "{$muted} auto-playing <video> element(s) without prefers-reduced-motion support", [], 'high', 'WCAG 2.2.2', 'Provide pause controls and respect prefers-reduced-motion.');
        elseif ($muted > 0) $this->add('WARN', "{$muted} muted background <video> element(s) (prefers-reduced-motion supported)", [], 'medium', 'WCAG 2.2.2', 'Ensure visible pause/stop control is available.');

        $audio = $xpath->query('//audio[@autoplay]');
        if ($audio->length > 0) $this->add('FAIL', "{$audio->length} auto-playing <audio> element(s)", [], 'high', 'WCAG 1.4.2', 'Remove autoplay.');

        if ($xpath->query('//marquee')->length > 0 || $xpath->query('//blink')->length > 0) $this->add('FAIL', 'Obsolete <marquee> or <blink> tags detected.', [], 'high', 'WCAG 2.2.2', 'Remove <marquee>.');

        if ($hasAnimations && !$hasReducedMotion) $this->add('WARN', 'Animations detected but no @media (prefers-reduced-motion: reduce) support found.', [], 'medium', 'WCAG 2.3.3', 'Add prefers-reduced-motion query.');
        elseif (!$hasAnimations) $this->add('PASS', 'No motion or animations detected on this page.', [], 'low', 'WCAG 2.3.3');
        else $this->add('PASS', 'prefers-reduced-motion is supported.', [], 'low', 'WCAG 2.3.3');

        return $this->results;
    }
}
