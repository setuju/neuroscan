<?php
declare(strict_types=1);

namespace NeuroScan\Core;

final class SarifExporter
{
    public static function fromScanResult(array $result, string $targetUrl, string $toolVersion = '0.7.0-dev'): array
    {
        $rules = [];
        $ruleIndexMap = [];
        $results = [];

        $artifactUri = self::normalizeArtifactUri($result['meta']['url'] ?? $targetUrl);

        foreach (($result['results'] ?? []) as $checkerName => $checks) {
            if (!is_array($checks)) {
                continue;
            }
            foreach ($checks as $idx => $check) {
                $status = strtoupper((string)($check['status'] ?? ''));
                if ($status !== 'FAIL' && $status !== 'WARN') {
                    continue;
                }

                $wcag = trim((string)($check['wcag'] ?? ''));
                $message = (string)($check['message'] ?? 'Accessibility issue detected');
                $fix = trim((string)($check['fix'] ?? ''));

                $ruleId = self::buildRuleId((string)$checkerName, $wcag, $message, (int)$idx);
                if (!isset($ruleIndexMap[$ruleId])) {
                    $ruleIndexMap[$ruleId] = count($rules);
                    $ruleDef = [
                        'id' => $ruleId,
                        'name' => $message,
                        'shortDescription' => [
                            'text' => $message,
                        ],
                        'defaultConfiguration' => [
                            'level' => $status === 'FAIL' ? 'error' : 'warning',
                        ],
                        'properties' => [
                            'checker' => (string)$checkerName,
                            'wcag' => $wcag,
                        ],
                    ];
                    if ($fix !== '') {
                        $ruleDef['help'] = [
                            'text' => $fix,
                            'markdown' => "**Suggested Fix:** {$fix}",
                        ];
                    }
                    $rules[] = $ruleDef;
                }

                $fullText = $message;
                if ($wcag !== '') {
                    $fullText .= " ({$wcag})";
                }
                if ($fix !== '') {
                    $fullText .= " — Fix: {$fix}";
                }

                $entry = [
                    'ruleId' => $ruleId,
                    'ruleIndex' => $ruleIndexMap[$ruleId],
                    'level' => $status === 'FAIL' ? 'error' : 'warning',
                    'message' => [
                        'text' => $fullText,
                    ],
                    'locations' => [
                        [
                            'physicalLocation' => [
                                'artifactLocation' => [
                                    'uri' => $artifactUri,
                                ],
                            ],
                        ],
                    ],
                ];

                $detailsList = $check['details']['list'] ?? null;
                if (is_array($detailsList) && $detailsList !== []) {
                    $entry['properties'] = [
                        'examples' => array_slice(array_map('strval', $detailsList), 0, 10),
                    ];
                }

                $results[] = $entry;
            }
        }

        return [
            '$schema' => 'https://json.schemastore.org/sarif-2.1.0.json',
            'version' => '2.1.0',
            'runs' => [
                [
                    'tool' => [
                        'driver' => [
                            'name' => 'NeuroScan',
                            'informationUri' => 'https://neuro.saturumah.net/',
                            'version' => $toolVersion,
                            'rules' => $rules,
                        ],
                    ],
                    'results' => $results,
                ],
            ],
        ];
    }

    private static function buildRuleId(string $checker, string $wcag, string $message, int $index): string
    {
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $checker) ?? 'neuroscan');
        $base = trim($base, '-');
        $suffix = $wcag !== ''
            ? strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $wcag) ?? '')
            : substr(md5($message . ':' . $index), 0, 8);
        $suffix = trim($suffix, '-');
        return $suffix !== '' ? "neuroscan/{$base}/{$suffix}" : "neuroscan/{$base}";
    }

    private static function slugToTitle(string $ruleId): string
    {
        return str_replace(['/', '-'], [' : ', ' '], ucwords($ruleId, '/-'));
    }

    private static function normalizeArtifactUri(string $target): string
    {
        if (str_starts_with($target, 'file://')) {
            $path = substr($target, 7);
            $cwd = getcwd();
            if ($cwd && str_starts_with($path, $cwd . '/')) {
                return substr($path, strlen($cwd) + 1);
            }
            return ltrim($path, '/');
        }
        return $target;
    }
}
