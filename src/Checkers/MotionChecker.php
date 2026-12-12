<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class MotionChecker extends AbstractChecker
{
    public function getName(): string { return 'Motion Safety (Autism/Sensory)'; }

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

        // 1. Auto-play video
        $autoVideo = $xpath->query('//video[@autoplay]');
        if ($autoVideo->length > 0) {
            $this->add('FAIL', "{$autoVideo->length} auto-playing <video> element(s) — sensory overload risk", [], 'high', 'WCAG 2.2.2', 'Remove autoplay; let user click play. If autoplay required, add muted + user controls + respect prefers-reduced-motion');
        }

        // 2. Auto-play audio (WORSE — audio sensory)
        $autoAudio = $xpath->query('//audio[@autoplay]');
        if ($autoAudio->length > 0) {
            $this->add('FAIL', "{$autoAudio->length} auto-playing <audio> element(s) — highly disruptive for autistic users", [], 'high', 'WCAG 1.4.2', 'Remove autoplay. Audio must be user-initiated.');
        }

        // 3. <marquee> (deprecated + disturbing)
        $marquees = $xpath->query('//marquee');
        if ($marquees->length > 0) {
            $this->add('FAIL', "{$marquees->length} <marquee> element(s) — obsolete + motion disturbing", [], 'high', 'WCAG 2.2.2', 'Remove <marquee>. Replace with static content or user-controlled carousel.');
        }

        // 4. <blink> tag
        $blinks = $xpath->query('//blink');
        if ($blinks->length > 0) {
            $this->add('FAIL', "{$blinks->length} <blink> element(s) — flashing can trigger seizures", [], 'critical', 'WCAG 2.3.1', 'Remove <blink> immediately. (WCAG: max 3 flashes per second)');
        }

        // 5. Meta refresh (auto-reload)
        $metaRefresh = $xpath->query('//meta[@http-equiv="refresh"]');
        if ($metaRefresh->length > 0) {
            $content = $metaRefresh->item(0)->getAttribute('content');
            if (preg_match('/^\d+/', $content, $m) && (int)$m[0] < 10) {
                $this->add('FAIL', "Meta refresh every {$m[0]}s (page auto-reloads — disorienting)", [], 'high', 'WCAG 2.2.1', 'Remove meta refresh. Use AJAX polling if data needs updates.');
            } else {
                $this->add('WARN', 'Meta refresh detected (verify user can control timing)', [], 'medium', 'WCAG 2.2.1');
            }
        }

        // 6. CSS animations (scan <style> and inline)
        $styles = $xpath->query('//style');
        $cssText = '';
        foreach ($styles as $style) {
            $cssText .= $style->textContent . "\n";
        }

        // Infinite animations
        $infiniteAnim = preg_match_all('/animation[^;]*infinite/i', $cssText);
        if ($infiniteAnim > 0) {
            $hasReducedMotion = stripos($cssText, 'prefers-reduced-motion') !== false;
            if ($hasReducedMotion) {
                $this->add('PASS', "Infinite animations detected ({$infiniteAnim}) — prefers-reduced-motion supported ✓", [], 'low', 'WCAG 2.3.3');
            } else {
                $this->add('FAIL', "{$infiniteAnim} infinite animation(s) WITHOUT prefers-reduced-motion fallback", [], 'high', 'WCAG 2.3.3', 'Wrap animations in @media (prefers-reduced-motion: no-preference) { ... }');
            }
        } else {
            $this->add('PASS', 'No infinite CSS animations detected', [], 'low');
        }

        // Short animation durations (potential flashing)
        $shortAnim = preg_match_all('/animation[^;]*([0-9.]+)ms/is', $cssText, $matches);
        $fastAnim = 0;
        if ($shortAnim > 0 && isset($matches[1])) {
            foreach ($matches[1] as $duration) {
                if ((float)$duration < 100) $fastAnim++;
            }
        }
        if ($fastAnim > 0) {
            $this->add('WARN', "{$fastAnim} animation(s) with duration <100ms (potential flash risk)", [], 'high', 'WCAG 2.3.1', 'Ensure animation <100ms doesn\'t repeat >3 times/sec');
        }

        // 7. Parallax scroll
        $parallax = $xpath->query('//*[contains(@class,"parallax")]');
        if ($parallax->length > 0) {
            $this->add('WARN', "{$parallax->length} parallax element(s) — can cause motion sickness", [], 'medium', 'WCAG 2.3.3', 'Disable parallax when prefers-reduced-motion: reduce is set');
        }

        // 8. Check for prefers-reduced-motion media query
        $hasReducedMotion = stripos($cssText, 'prefers-reduced-motion') !== false;
        $hasAnimations = preg_match('/@keyframes|animation:/i', $cssText) > 0;

        if ($hasAnimations && !$hasReducedMotion) {
            $this->add('WARN', 'Animations present but no @media (prefers-reduced-motion) support', [], 'medium', 'WCAG 2.3.3', 'Add: @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }');
        }

        // 9. Smooth scroll
        if (preg_match('/scroll-behavior\s*:\s*smooth/i', $cssText)) {
            $this->add('WARN', 'Smooth scroll enabled (can cause motion discomfort)', [], 'low', 'WCAG 2.3.3', 'Wrap in @media (prefers-reduced-motion: no-preference)');
        }

        // 10. Background video
        $bgVideo = preg_match('/background.*\.(mp4|webm|mov)/i', $cssText);
        if ($bgVideo) {
            $this->add('WARN', 'Background video detected (continuous motion)', [], 'high', 'WCAG 2.2.2', 'Provide pause control; respect prefers-reduced-motion');
        }

        // If no findings yet, positive note
        if (count($this->results) === 0) {
            $this->add('PASS', 'No motion-related issues detected', [], 'low', 'WCAG 2.3');
        }

        return $this->results;
    }
}
