<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class ColorSensoryChecker extends AbstractChecker
{
    public function getName(): string { return 'Color & Sensory Balance'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        $css = '';
        $styles = $xpath->query('//style');
        foreach ($styles as $style) { $css .= $style->textContent . "\n"; }

        // Extreme Contrast Check (Black on White)
        if (preg_match('/background(-color)?\s*:\s*(#fff(?:fff)?|white|rgb\(255,\s*255,\s*255\))/i', $css) &&
            preg_match('/(?<!background-)(?<!background-)color\s*:\s*(#000(?:000)?|black|rgb\(0,\s*0,\s*0\))/i', $css)) {
            $this->add('WARN', 'Pure black text on pure white background detected (causes glare/visual stress).', [], 'medium', 'WCAG 1.4.6', 'Use off-white (e.g., #FAF9F6) and dark grey (e.g., #1A1A1A) instead.');
        } else {
            $this->add('PASS', 'No extreme black/white contrast detected.', [], 'low');
        }

        // Background Pattern Check (Modern CSS + Legacy HTML)
        $hasBgPattern = false;

        // Modern CSS: hanya flag jika background-repeat: repeat (pola berulang)
        if (preg_match('/background(-image)?\s*:\s*url\([^)]+\)/i', $css) 
            && preg_match('/background-repeat\s*:\s*repeat/i', $css)) {
            $hasBgPattern = true;
        }

        // Legacy HTML: <body background="...">, <table background="...">, <td background="...">
        $legacyBg = $xpath->query('//body[@background] | //table[@background] | //td[@background] | //body[@bgcolor]');
        if ($legacyBg->length > 0) {
            $hasBgPattern = true;
        }

        // Legacy HTML: <body text="#ff0000"> (high-saturation text on legacy pages)
        $bodyText = $xpath->query('//body[@text]');
        if ($bodyText->length > 0) {
            $textColor = strtolower(trim($bodyText->item(0)->getAttribute('text')));
            if (preg_match('/^#(ff|00ff|ff00|ff0000)/', $textColor) || in_array($textColor, ['red', 'lime', 'magenta', 'cyan'])) {
                $this->add('WARN', 'High-saturation text color detected via legacy <body text> attribute.', [], 'medium', 'WCAG 1.4.3', 'Use muted colors for body text.');
            }
        }

        if ($hasBgPattern) {
            $this->add('WARN', 'Background image or pattern detected behind text (may reduce readability).', [], 'medium', 'WCAG 1.4.3', 'Ensure text has a solid background or high contrast overlay.');
        }

        // Saturation Check
        if (preg_match_all('/background(-color)?\s*:\s*(#[0-9a-f]{6}|rgb\([0-9]+,\s*[0-9]+,\s*[0-9]+\))/i', $css, $matches)) {
            $highSat = 0;
            foreach ($matches[2] as $color) {
                if ($this->isHighSaturation($color)) $highSat++;
            }
            if ($highSat > 2) {
                $this->add('WARN', 'Multiple high-saturation background colors detected (can cause sensory overload).', [], 'medium', 'WCAG 1.4.3', 'Use muted/pastel colors for large background areas.');
            }
        }

        return $this->results;
    }

    private function isHighSaturation(string $hex): bool
    {
        if (str_starts_with($hex, '#')) {
            $r = hexdec(substr($hex, 1, 2));
            $g = hexdec(substr($hex, 3, 2));
            $b = hexdec(substr($hex, 5, 2));
            $max = max($r, $g, $b);
            $min = min($r, $g, $b);
            $l = ($max + $min) / 2 / 255;
            if ($l > 0 && $l < 1) {
                $s = ($max - $min) / (255 - abs($max + $min - 255));
                return $s > 0.85;
            }
        }
        return false;
    }
}
