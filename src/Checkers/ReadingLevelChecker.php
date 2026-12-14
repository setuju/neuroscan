<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class ReadingLevelChecker extends AbstractChecker
{
    public function getName(): string { return 'Reading Level (Dyslexia-friendly)'; }

    public function run(): array
    {
        if (trim($this->html) === '') return $this->results;

        $text = $this->extractMainContent();
        if (strlen($text) < 100) {
            $this->add('SKIP', 'Insufficient text content (' . strlen($text) . ' chars)', [], 'low');
            return $this->results;
        }

        $words = str_word_count($text);
        $sentences = max(1, preg_match_all('#[.!?]+[\s"\']?#', $text));
        $syllables = $this->countSyllables($text);

        $readingEase = 206.835 - (1.015 * ($words / $sentences)) - (84.6 * ($syllables / $words));
        $gradeLevel = 0.39 * ($words / $sentences) + 11.8 * ($syllables / $words) - 15.59;

        // Deteksi bahasa (atribut lang pada <html> atau heuristik kosakata Indonesia)
        $htmlLang = 'en';
        if (preg_match('/<html\b[^>]*\blang\s*=\s*["\']?([a-zA-Z-]+)/i', $this->html, $m)) {
            $htmlLang = strtolower($m[1]);
        }
        $isIndo = str_starts_with($htmlLang, 'id')
            || str_starts_with($htmlLang, 'ms')
            || preg_match_all('/\b(yang|dan|dengan|untuk|dalam|dari|ini|itu|pada|tidak)\b/i', $text) >= 5;

        $polysyllables = 0;
        $wordList = str_word_count(strtolower($text), 1);
        $minSyllables = $isIndo ? 4 : 3;
        foreach ($wordList as $w) {
            if ($this->syllablesIn($w) >= $minSyllables) $polysyllables++;
        }
        $smogIndex = $polysyllables > 0 ? (1.0430 * sqrt($polysyllables * (30 / $sentences)) + 3.1291) : 0;

        $readingEase = round($readingEase, 1);
        $gradeLevel = round($gradeLevel, 1);
        $smogIndex = round($smogIndex, 1);
        $avgWordsPerSentence = round($words / $sentences, 1);

        $passThreshold = $isIndo ? 15 : 50;
        $warnThreshold = $isIndo ? -25 : 45;
        $isShortSentences = ($avgWordsPerSentence <= 15);

        if ($readingEase >= $passThreshold) {
            $this->add('PASS', "Readability OK: Flesch = {$readingEase}", [], 'low', '', '');
        } elseif ($readingEase >= $warnThreshold || $isShortSentences || $isIndo) {
            $this->add('WARN', "Readability moderately difficult: Flesch = {$readingEase} (Contains technical/complex terms)", [], 'medium', '', 'Consider simplifying technical terms if possible.');
        } else {
            $this->add('FAIL', "Readability too difficult: Flesch = {$readingEase}", [], 'high', '', 'Use simpler words and shorter sentences.');
        }

        $this->add('INFO', "Flesch-Kincaid Grade Level: {$gradeLevel} (target: ≤8)", [], 'low', '', '');
        $this->add('INFO', "SMOG Index: {$smogIndex} (target: ≤12)", [], 'low', '', '');

        if ($avgWordsPerSentence > 25) {
            $this->add('FAIL', "Average sentence length: {$avgWordsPerSentence} words (target: 15-20)", [], 'high', '', 'Break long sentences.');
        } elseif ($avgWordsPerSentence > 20) {
            $this->add('WARN', "Average sentence length: {$avgWordsPerSentence} words", [], 'medium', '', 'Consider shortening sentences.');
        } else {
            $this->add('PASS', "Average sentence length: {$avgWordsPerSentence} words (good)", [], 'low');
        }

        $sentenceList = preg_split('/[.!?]+/', $text);
        $maxWords = 0;
        foreach ($sentenceList as $s) {
            $wCount = str_word_count(trim($s));
            if ($wCount > $maxWords) $maxWords = $wCount;
        }
        if ($maxWords > 45) {
            $this->add('WARN', "Longest sentence has {$maxWords} words", [], 'medium', '', 'Break the longest sentence.');
        }

        $jargon = $this->findJargon($text);
        if (count($jargon) > 10) {
            $this->add('WARN', count($jargon) . ' occurrences of jargon words', ['list' => array_slice($jargon, 0, 10), 'total' => count($jargon)], 'medium', '', 'Replace jargon with plain language');
        }

        return $this->results;
    }

    private function extractMainContent(): string
    {
        $xpath = $this->createXPath();
        $main = $xpath->query('//main | //article | //*[@role="main"]');
        $root = ($main->length > 0) ? $main->item(0) : $xpath->document->documentElement;

        $noise = './/nav | .//header | .//footer | .//aside | .//script | .//style | .//noscript | .//sup | .//*[@role="navigation"] | .//*[contains(@class, "cookie")] | .//*[contains(@id, "cookie")] | .//*[contains(@class, "reflist")] | .//*[contains(@class, "references")] | .//*[contains(@class, "mw-references-wrap")] | .//*[contains(@class, "navbox")] | .//*[contains(@class, "infobox")] | .//*[contains(@class, "toc")] | .//ol[contains(@class, "references")]';
        foreach ($xpath->query($noise, $root) as $node) {
            if ($node->parentNode) $node->parentNode->removeChild($node);
        }

        $text = '';
        foreach ($xpath->query('.//p | .//blockquote | .//li[not(.//ul) and not(.//ol)]', $root) as $block) {
            $blockText = trim(preg_replace('/\s+/', ' ', $block->textContent));
            if (str_word_count($blockText) < 4) continue;
            if (!preg_match('/[.!?]$/', $blockText)) $blockText .= '.';
            $text .= $blockText . ' ';
        }

        if (strlen(trim($text)) < 50) {
            $body = $xpath->query('//body')->item(0);
            if ($body) {
                foreach ($xpath->query('.//script | .//style', $body) as $n) {
                    if ($n->parentNode) $n->parentNode->removeChild($n);
                }
                $raw = trim(preg_replace('/\s+/', ' ', $body->textContent));
                if (strlen($raw) > 20) {
                    $raw = preg_replace('/\s{2,}/', '. ', $raw);
                    if (!preg_match('/[.!?]$/', $raw)) $raw .= '.';
                    $text = $raw;
                }
            }
        }

        return trim($text);
    }

    private function countSyllables(string $text): int {
        $words = str_word_count(strtolower($text), 1);
        $syllables = 0;
        foreach ($words as $word) { $syllables += $this->syllablesIn($word); }
        return max(1, $syllables);
    }

    private function syllablesIn(string $word): int {
        $word = preg_replace('/[^a-z]/', '', strtolower($word));
        if ($word === '') return 0;
        if (strlen($word) <= 3) return 1;
        $word = preg_replace('/e$/', '', $word);
        return max(1, preg_match_all('/[aeiouy]+/', $word));
    }

    private function findJargon(string $text): array {
        $jargon = ['utilize', 'leverage', 'synergy', 'paradigm', 'facilitate', 'implement', 'methodology', 'optimize', 'streamline', 'innovative', 'robust', 'scalable', 'seamless', 'holistic', 'proactive', 'actionable', 'bandwidth'];
        $found = [];
        $lower = strtolower($text);
        foreach ($jargon as $word) {
            $count = substr_count($lower, $word);
            if ($count > 0) { $found[] = $word . ' (×' . $count . ')'; }
        }
        return $found;
    }
}
