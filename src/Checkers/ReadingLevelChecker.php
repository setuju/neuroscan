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
        $charLen = mb_strlen(trim($text), 'UTF-8');
        if ($charLen < 80) {
            $this->add('SKIP', "Insufficient text content ({$charLen} chars)", [], 'low');
            return $this->results;
        }

        $lang = $this->detectLanguage($text);

        if (in_array($lang, ['ja', 'zh', 'ko'], true)) {
            $this->evaluateCjk($text, $lang);
            return $this->results;
        }

        $words = max(1, str_word_count($text));
        $sentences = max(1, preg_match_all('#[.!?。！？؟]+[\s"\'»”\)\]]?#u', $text));
        $syllables = max(1, $this->countSyllables($text));

        $readingEase = 206.835 - (1.015 * ($words / $sentences)) - (84.6 * ($syllables / $words));
        $gradeLevel = 0.39 * ($words / $sentences) + 11.8 * ($syllables / $words) - 15.59;

        $isIndoMalay = in_array($lang, ['id', 'ms'], true);
        $isGerman = ($lang === 'de');
        $isSpanish = ($lang === 'es');
        $isRomanceOrAr = in_array($lang, ['fr', 'pt', 'ar'], true);

        $polysyllables = 0;
        $wordList = preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($text, 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);
        $minSyllables = ($isIndoMalay || $isGerman) ? 4 : 3;
        foreach ($wordList as $w) {
            if ($this->syllablesIn($w) >= $minSyllables) {
                $polysyllables++;
            }
        }
        $smogIndex = $polysyllables > 0
            ? (1.0430 * sqrt($polysyllables * (30 / $sentences)) + 3.1291)
            : 0.0;

        $readingEase = round($readingEase, 1);
        $gradeLevel = round($gradeLevel, 1);
        $smogIndex = round($smogIndex, 1);
        $avgWordsPerSentence = round($words / $sentences, 1);

        $passThreshold = match ($lang) {
            'id', 'ms' => 15.0,
            'de' => 25.0,
            'fr', 'pt', 'ar' => 35.0,
            'es' => 45.0,
            default => 50.0,
        };
        $warnThreshold = match ($lang) {
            'id', 'ms' => -25.0,
            'de' => -10.0,
            'fr', 'pt', 'ar' => 5.0,
            'es' => 20.0,
            default => 45.0,
        };
        $isShortSentences = ($avgWordsPerSentence <= 15.0);

        $langTag = strtoupper($lang);
        if ($readingEase >= $passThreshold) {
            $this->add('PASS', "Readability OK [{$langTag}]: Flesch = {$readingEase}", [], 'low', '', '');
        } elseif ($readingEase >= $warnThreshold || $isShortSentences || $isIndoMalay || $isGerman || $isSpanish || $isRomanceOrAr) {
            $this->add(
                'WARN',
                "Readability moderately difficult [{$langTag}]: Flesch = {$readingEase} (Contains technical/complex terms)",
                [],
                'medium',
                '',
                'Consider simplifying technical terms and long sentences where possible.'
            );
        } else {
            $this->add(
                'FAIL',
                "Readability too difficult [{$langTag}]: Flesch = {$readingEase}",
                [],
                'high',
                '',
                'Use simpler words and shorter sentences.'
            );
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

        $sentenceList = preg_split('/[.!?。！？؟]+/u', $text);
        $maxWords = 0;
        foreach ($sentenceList as $s) {
            $trimmedS = trim($s);
            if ($trimmedS === '') continue;
            $wCount = count(preg_split('/\s+/u', $trimmedS));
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

    private function detectLanguage(string $text): string
    {
        $htmlLang = '';
        if (preg_match('/<html\b[^>]*\blang\s*=\s*["\']?([a-zA-Z-]+)/i', $this->html, $m)) {
            $htmlLang = strtolower(substr($m[1], 0, 2));
        }

        if (in_array($htmlLang, ['en', 'id', 'ms', 'es', 'ja', 'de', 'zh', 'ko', 'fr', 'pt', 'ar'], true)) {
            return $htmlLang;
        }

        if (preg_match('/[\x{AC00}-\x{D7AF}]/u', $text)) {
            return 'ko';
        }
        if (preg_match('/[\x{3040}-\x{309F}\x{30A0}-\x{30FF}]/u', $text)) {
            return 'ja';
        }
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return 'ar';
        }
        if (preg_match('/[\x{4E00}-\x{9FFF}]/u', $text)) {
            return 'zh';
        }
        if (preg_match_all('/\b(yang|dan|dengan|untuk|dalam|dari|ini|itu|pada|tidak)\b/iu', $text) >= 5) {
            return 'id';
        }
        if (preg_match_all('/\b(el|la|los|las|que|por|para|con|una|del)\b/iu', $text) >= 6) {
            return 'es';
        }
        if (preg_match_all('/\b(der|die|das|und|mit|für|ist|ein|eine|nicht)\b/iu', $text) >= 6) {
            return 'de';
        }
        if (preg_match_all('/\b(le|la|les|des|pour|avec|dans|une|est|pas)\b/iu', $text) >= 6) {
            return 'fr';
        }
        if (preg_match_all('/\b(o|a|os|as|para|com|por|uma|não|em)\b/iu', $text) >= 6) {
            return 'pt';
        }

        return 'en';
    }

    private function evaluateCjk(string $text, string $lang): void
    {
        $sentences = max(1, preg_match_all('/[。！？.!?]+/u', $text));
        $compact = preg_replace('/[\s。、！？.,!?:;「」『』（）\(\)\[\]]+/u', '', $text) ?? '';
        $charUnits = max(1, mb_strlen($compact, 'UTF-8'));
        $avgCharsPerSentence = round($charUnits / $sentences, 1);

        preg_match_all('/[\x{4E00}-\x{9FFF}]/u', $compact, $kanjiMatches);
        $kanjiCount = count($kanjiMatches[0]);
        $kanjiRatio = round(($kanjiCount / $charUnits) * 100, 1);

        $langTag = strtoupper($lang);
        $maxPassChars = ($lang === 'zh') ? 45.0 : 55.0;
        $maxWarnChars = ($lang === 'zh') ? 75.0 : 85.0;
        $maxPassRatio = ($lang === 'ko') ? 25.0 : 45.0;
        $maxWarnRatio = ($lang === 'ko') ? 40.0 : 60.0;

        if ($avgCharsPerSentence <= $maxPassChars && $kanjiRatio <= $maxPassRatio) {
            $this->add(
                'PASS',
                "Readability OK [{$langTag}]: {$avgCharsPerSentence} chars/sentence, {$kanjiRatio}% han/kanji density",
                [],
                'low',
                '',
                ''
            );
        } elseif ($avgCharsPerSentence <= $maxWarnChars && $kanjiRatio <= $maxWarnRatio) {
            $this->add(
                'WARN',
                "Readability moderately dense [{$langTag}]: {$avgCharsPerSentence} chars/sentence ({$kanjiRatio}% han/kanji)",
                [],
                'medium',
                '',
                'Break long sentences into shorter clauses and keep text structured with clear headings.'
            );
        } else {
            $this->add(
                'FAIL',
                "Readability too dense [{$langTag}]: {$avgCharsPerSentence} chars/sentence ({$kanjiRatio}% han/kanji)",
                [],
                'high',
                '',
                'Split into shorter sentences and reduce dense character blocks where possible.'
            );
        }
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
            $blockText = trim(preg_replace('/\s+/u', ' ', $block->textContent));
            if (mb_strlen($blockText, 'UTF-8') < 12) continue;
            if (!preg_match('/[.!?。！？؟]$/u', $blockText)) $blockText .= '.';
            $text .= $blockText . ' ';
        }

        if (mb_strlen(trim($text), 'UTF-8') < 50) {
            $body = $xpath->query('//body')->item(0);
            if ($body) {
                foreach ($xpath->query('.//script | .//style', $body) as $n) {
                    if ($n->parentNode) $n->parentNode->removeChild($n);
                }
                $raw = trim(preg_replace('/\s+/u', ' ', $body->textContent));
                if (mb_strlen($raw, 'UTF-8') > 20) {
                    $raw = preg_replace('/\s{2,}/u', '. ', $raw);
                    if (!preg_match('/[.!?。！？؟]$/u', $raw)) $raw .= '.';
                    $text = $raw;
                }
            }
        }

        return trim($text);
    }

    private function countSyllables(string $text): int
    {
        $words = preg_split('/[^\p{L}]+/u', mb_strtolower($text, 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);
        if (!$words) {
            return 1;
        }
        $total = 0;
        foreach ($words as $w) {
            $total += $this->syllablesIn($w);
        }
        return max(1, $total);
    }

    private function syllablesIn(string $word): int
    {
        $clean = preg_replace('/[^a-zA-Zàáâãäåçèéêëìíîïñòóôõöùúûüýÿ]/u', '', mb_strtolower($word, 'UTF-8')) ?? '';
        if ($clean === '') {
            return 1;
        }
        if (mb_strlen($clean, 'UTF-8') <= 3) {
            return 1;
        }
        $clean = preg_replace('/(?:[^laeiouy]es|ed|[^laeiouy]e)$/u', '', $clean) ?? $clean;
        $clean = preg_replace('/^y/u', '', $clean) ?? $clean;
        preg_match_all('/[aeiouyàáâãäåèéêëìíîïòóôõöùúûü]+/iu', $clean, $matches);
        $count = count($matches[0]);
        return max(1, $count);
    }

    private function findJargon(string $text): array
    {
        $jargonTerms = [
            'paradigm', 'synergy', 'leverage', 'disruptive', 'bandwidth',
            'holistic', 'scalable', 'idempotent', 'telemetry', 'heuristic',
            'polymorphism', 'asynchronous', 'serialization', 'orchestration',
        ];
        $found = [];
        foreach ($jargonTerms as $term) {
            if (preg_match('/\b' . preg_quote($term, '/') . '\b/iu', $text)) {
                $found[] = $term;
            }
        }
        return $found;
    }
}
