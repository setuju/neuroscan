<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class MotionChecker extends AbstractChecker
{
    public function getName(): string { return 'Motion Safety (Autism/Sensory)'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        
        // Fetch CSS (Inline + External)
        $css = '';
        foreach ($xpath->query('//style') as $style) { $css .= $style->textContent . "\n"; }
        
        $baseUrl = parse_url($this->url);
        $scheme = $baseUrl['scheme'] ?? 'https';
        $host = $baseUrl['host'] ?? '';
        $fetched = 0;
        foreach ($xpath->query('//link[@rel="stylesheet"]') as $link) {
            $href = $link->getAttribute('href');
            if (strpos($href, 'http') !== 0) $href = $scheme . '://' . $host . '/' . ltrim($href, '/');
            if ($fetched >= 2) break;
            $ctx = stream_context_create(['http' => ['timeout' => 3, 'header' => "User-Agent: Mozilla/5.0\r\n"]]);
            $extCss = @file_get_contents($href, false, $ctx);
            if ($extCss !== false) { $css .= "\n" . $extCss; $fetched++; }
        }

        // 1. Auto-play Video
        $autoplayVideos = $xpath->query('//video[@autoplay]');
        if ($autoplayVideos->length > 0) {
            $this->add('FAIL', "{$autoplayVideos->length} auto-playing <video> element(s)", [], 'high', 'WCAG 2.2.2', 'Remove autoplay.');
        }

        // 2. Auto-play Audio
        $autoplayAudio = $xpath->query('//audio[@autoplay]');
        if ($autoplayAudio->length > 0) {
            $this->add('FAIL', "{$autoplayAudio->length} auto-playing <audio> element(s)", [], 'high', 'WCAG 1.4.2', 'Remove autoplay.');
        }

        // 3. Marquee/Blink
        if ($xpath->query('//marquee')->length > 0 || $xpath->query('//blink')->length > 0) {
            $this->add('FAIL', 'Obsolete <marquee> or <blink> tags detected.', [], 'high', 'WCAG 2.2.2', 'Remove <marquee>.');
        }

        // 4. prefers-reduced-motion
        $hasAnimations = preg_match('/@keyframes|animation\s*:|transition\s*:/i', $css);
        $hasReducedMotion = preg_match('/@media\s*\(prefers-reduced-motion:\s*reduce\)/i', $css);
        
        if ($hasAnimations && !$hasReducedMotion) {
            $this->add('WARN', 'Animations detected but no @media (prefers-reduced-motion: reduce) support found.', [], 'medium', 'WCAG 2.3.3', 'Add prefers-reduced-motion query.');
        } elseif (!$hasAnimations) {
            $this->add('PASS', 'No motion or animations detected on this page.', [], 'low', 'WCAG 2.3.3');
        } else {
            $this->add('PASS', 'prefers-reduced-motion is supported.', [], 'low', 'WCAG 2.3.3');
        }

        return $this->results;
    }
}
