<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class ColorSensoryChecker extends AbstractChecker
{
    public function getName(): string { return 'Color & Sensory Balance'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        $xpath = $this->createXPath();
        $css   = $this->collectCss($xpath, 2);
        $css   = preg_replace('/\/\*.*?\*\//s', '', $css);
        $css   = preg_replace('/@media\s+print\s*\{[^{}]*(\{[^{}]*\}[^{}]*)*\}/i', '', $css);

        $hasPureWhiteBg = false;
        $hasPureBlackFg = false;
        $hasBlockPair   = false;
        $hasBgPattern   = false;
        $highSatColors  = [];

        if (preg_match_all('/([^{}]+)\{([^{}]+)\}/', $css, $blocks, PREG_SET_ORDER)) {
            foreach ($blocks as $b) {
                $sel    = strtolower(trim($b[1]));
                $rules  = $b[2];
                $bWhite = (bool)preg_match('/(?:^|;)\s*background(?:-color)?\s*:\s*(#fff(?:fff)?|white|rgb\(\s*255\s*,\s*255\s*,\s*255\s*\))\b/i', $rules);
                $bBlack = (bool)preg_match('/(?:^|;)\s*color\s*:\s*(#000(?:000)?|black|rgb\(\s*0\s*,\s*0\s*,\s*0\s*\))\b/i', $rules);

                if ($bWhite && $bBlack) {
                    $hasBlockPair = true;
                }
                if (preg_match('/(^|[\s,])(html|body|main|article)($|[\s,.[:])/', $sel)) {
                    if ($bWhite) $hasPureWhiteBg = true;
                    if ($bBlack) $hasPureBlackFg = true;
                }

                // Pola latar berulang hanya jika url() dan background-repeat: repeat ada dalam blok yang sama pada kontainer teks
                if (preg_match('/(^|[\s,])(html|body|main|article|section|p)($|[\s,.[:])/', $sel)
                    && preg_match('/background(?:-image)?\s*:\s*url\([^)]+\)/i', $rules)
                    && preg_match('/background-repeat\s*:\s*repeat\b/i', $rules)) {
                    $hasBgPattern = true;
                }

                // Cek saturasi tinggi hanya pada kontainer layout/section
                if (preg_match('/(^|[\s,.])(html|body|main|article|section|header|footer|hero|banner|container|wrapper|content|page|surface|bg-)($|[\s,.[:_-])/', $sel)) {
                    if (preg_match_all('/(?:^|;)\s*background(?:-color)?\s*:\s*(#[0-9a-f]{6}|rgb\(\s*[0-9]+\s*,\s*[0-9]+\s*,\s*[0-9]+\s*\))/i', $rules, $matches)) {
                        foreach ($matches[1] as $color) {
                            $norm = strtolower(preg_replace('/\s+/', '', $color));
                            if ($this->isHighSaturation($norm)) {
                                $highSatColors[$norm] = true;
                            }
                        }
                    }
                }
            }
        }

        if ($hasBlockPair || ($hasPureWhiteBg && $hasPureBlackFg)) {
            $this->add('WARN', 'Pure black text on pure white background detected (causes glare/visual stress).', [], 'medium', 'WCAG 1.4.6', 'Use off-white (e.g., #FAF9F6) and dark grey (e.g., #1A1A1A) instead.');
        } else {
            $this->add('PASS', 'No extreme black/white contrast detected.', [], 'low');
        }

        // Legacy HTML background attributes
        $legacyBg = $xpath->query('//body[@background] | //table[@background] | //td[@background] | //body[@bgcolor]');
        if ($legacyBg->length > 0) {
            $hasBgPattern = true;
        }

        $bodyText = $xpath->query('//body[@text]');
        if ($bodyText->length > 0) {
            $textColor = strtolower(trim($bodyText->item(0)->getAttribute('text')));
            if (preg_match('/^#(ff|00ff|ff00|ff0000)/', $textColor) || in_array($textColor, ['red', 'lime', 'magenta', 'cyan'], true)) {
                $this->add('WARN', 'High-saturation text color detected via legacy <body text> attribute.', [], 'medium', 'WCAG 1.4.3', 'Use muted colors for body text.');
            }
        }

        if ($hasBgPattern) {
            $this->add('WARN', 'Background image or pattern detected behind text (may reduce readability).', [], 'medium', 'WCAG 1.4.3', 'Ensure text has a solid background or high contrast overlay.');
        }

        if (count($highSatColors) > 2) {
            $this->add('WARN', 'Multiple high-saturation background colors detected (can cause sensory overload).', [], 'medium', 'WCAG 1.4.3', 'Use muted/pastel colors for large background areas.');
        }

        return $this->results;
    }

    private function isHighSaturation(string $color): bool
    {
        $r = $g = $b = null;
        if (str_starts_with($color, '#') && strlen($color) === 7) {
            $r = hexdec(substr($color, 1, 2));
            $g = hexdec(substr($color, 3, 2));
            $b = hexdec(substr($color, 5, 2));
        } elseif (preg_match('/^rgb\((\d+),(\d+),(\d+)\)$/', $color, $m)) {
            $r = (int)$m[1];
            $g = (int)$m[2];
            $b = (int)$m[3];
        }

        if ($r !== null && $g !== null && $b !== null) {
            $max = max($r, $g, $b);
            $min = min($r, $g, $b);
            $l   = ($max + $min) / 2 / 255;
            if ($l > 0.15 && $l < 0.85) {
                $s = ($max - $min) / (255 - abs($max + $min - 255));
                return $s > 0.85;
            }
        }
        return false;
    }
}
