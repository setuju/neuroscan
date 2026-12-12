<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

final class ReadingLevelChecker extends AbstractChecker
{
    public function getName(): string { return 'Reading Level (Dyslexia-friendly)'; }

    public function run(): array
    {
        if (trim($this->html) === '') {
            $this->add('SKIP', 'Empty HTML body', [], 'low');
            return $this->results;
        }

        // Extract visible text (strip tags, script, style)
        $text = $this->extractVisibleText();
        if (strlen($text) < 100) {
            $this->add('SKIP', 'Insufficient text content (' . strlen($text) . ' chars)', [], 'low');
            return $this->results;
        }

        // Flesch-Kincaid metrics
        $words = $this->countWords($text);
        $sentences = $this->countSentences($text);
        $syllables = $this->countSyllables($text);

        if ($words === 0 || $sentences === 0) {
            $this->add('SKIP', 'Could not compute readability (no words/sentences)', [], 'low');
            return $this->results;
        }

        // Flesch Reading Ease: 206.835 - 1.015*(W/S) - 84.6*(Sy/W)
        $readingEase = 206.835 - (1.015 * ($words / $sentences)) - (84.6 * ($syllables / $words));

        // Flesch-Kincaid Grade Level: 0.39*(W/S) + 11.8*(Sy/W) - 15.59
        $gradeLevel = 0.39 * ($words / $sentences) + 11.8 * ($syllables / $words) - 15.59;

        $readingEase = round($readingEase, 1);
        $gradeLevel = round($gradeLevel, 1);
        $avgWordsPerSentence = round($words / $sentences, 1);

        // Interpret
        $level = match(true) {
            $readingEase >= 80 => 'Very Easy (grade 5-6)',
            $readingEase >= 70 => 'Easy (grade 7)',
            $readingEase >= 60 => 'Standard (grade 8-9)',
            $readingEase >= 50 => 'Fairly Difficult (grade 10-12)',
            $readingEase >= 30 => 'Difficult (college)',
            default            => 'Very Difficult (college graduate)',
        };

        // Score
        if ($readingEase >= 60) {
            $this->add('PASS', "Readability OK: Flesch Reading Ease = {$readingEase} ({$level})", [], 'low', '', '');
        } elseif ($readingEase >= 50) {
            $this->add('WARN', "Readability moderately difficult: Flesch Reading Ease = {$readingEase} ({$level})", [], 'medium', '', 'Aim for grade 8 or below for dyslexia-friendly content. Use shorter sentences, simpler words.');
        } else {
            $this->add('FAIL', "Readability too difficult: Flesch Reading Ease = {$readingEase} ({$level})", [], 'high', '', 'Dyslexic users struggle with grade >12 content. Simplify vocabulary, use short sentences (15-20 words max).');
        }

        // Grade level detail
        $this->add('INFO', "Flesch-Kincaid Grade Level: {$gradeLevel} (target: ≤8 for broad accessibility)", [], 'low', '', '');

        // Average sentence length
        if ($avgWordsPerSentence > 25) {
            $this->add('FAIL', "Average sentence length: {$avgWordsPerSentence} words (target: 15-20 for dyslexic readers)", [], 'high', '', 'Break long sentences. One idea per sentence.');
        } elseif ($avgWordsPerSentence > 20) {
            $this->add('WARN', "Average sentence length: {$avgWordsPerSentence} words (a bit long)", [], 'medium', '', 'Consider shortening sentences to 15-20 words');
        } else {
            $this->add('PASS', "Average sentence length: {$avgWordsPerSentence} words (good)", [], 'low');
        }

        // Jargon / complex words check
        $jargon = $this->findJargon($text);
        if (count($jargon) > 10) {
            $this->add('WARN', count($jargon) . ' occurrences of complex/jargon words (consider simplification)', ['list' => array_slice($jargon, 0, 10), 'total' => count($jargon)], 'medium', '', 'Replace jargon with plain language');
        }

        return $this->results;
    }

    private function extractVisibleText(): string
    {
        $html = $this->html;
        $html = preg_replace('#<script[^>]*>.*?</script>#is', ' ', $html);
        $html = preg_replace('#<style[^>]*>.*?</style>#is', ' ', $html);
        $html = preg_replace('#<[^>]+>#', ' ', $html);
        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('#\s+#', ' ', $text));
    }

    private function countWords(string $text): int
    {
        return str_word_count($text);
    }

    private function countSentences(string $text): int
    {
        $count = preg_match_all('#[.!?]+[\s"\']?#', $text);
        return max(1, $count);
    }

    private function countSyllables(string $text): int
    {
        $words = str_word_count(strtolower($text), 1);
        $syllables = 0;
        foreach ($words as $word) {
            $syllables += $this->syllablesIn($word);
        }
        return max(1, $syllables);
    }

    private function syllablesIn(string $word): int
    {
        $word = preg_replace('/[^a-z]/', '', strtolower($word));
        if ($word === '') return 0;
        if (strlen($word) <= 3) return 1;
        // Silent 'e' at end
        $word = preg_replace('/e$/', '', $word);
        // Count vowel groups
        $count = preg_match_all('/[aeiouy]+/', $word);
        return max(1, $count);
    }

    private function findJargon(string $text): array
    {
        // Simple jargon list (could be extended)
        $jargonWords = ['utilize', 'leverage', 'synergy', 'paradigm', 'facilitate', 'implement', 'methodology', 'optimize', 'streamline', 'innovative', 'robust', 'scalable', 'seamless', 'cutting-edge', 'best-in-class', 'holistic', 'proactive', 'actionable', 'deliverable', 'bandwidth'];
        $found = [];
        $lower = strtolower($text);
        foreach ($jargonWords as $word) {
            $count = substr_count($lower, $word);
            if ($count > 0) {
                $found[] = $word . ' (×' . $count . ')';
            }
        }
        return $found;
    }
}
