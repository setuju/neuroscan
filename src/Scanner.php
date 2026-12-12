<?php
declare(strict_types=1);

namespace NeuroScan;

use NeuroScan\Core\Config;
use NeuroScan\Core\HttpFetcher;
use NeuroScan\Checkers\WcagChecker;

final class Scanner
{
    public function __construct(private Config $config) {}

    public function scan(string $url): array
    {
        $startTime = microtime(true);

        $fetcher = new HttpFetcher(
            $this->config->get('USER_AGENT', 'NeuroScan/0.1'),
            $this->config->int('SCAN_TIMEOUT', 30)
        );

        $page = $fetcher->fetch($url);

        if (!$page['ok']) {
            return [
                'meta' => [
                    'url'       => $url,
                    'timestamp' => date('c'),
                    'error'     => $page['error'],
                ],
                'summary' => ['fails' => 0, 'warns' => 0, 'passes' => 0, 'skips' => 0, 'status' => 'ERROR'],
                'results' => [],
            ];
        }

        // Run checkers
        $checkers = [
            new WcagChecker($page['body'], $url),
        ];

        $results = [];
        foreach ($checkers as $checker) {
            $results[$checker->getName()] = $checker->run();
        }

        // Count
        $counts = ['FAIL'=>0, 'WARN'=>0, 'PASS'=>0, 'SKIP'=>0];
        foreach ($results as $checks) {
            foreach ($checks as $c) {
                $st = $c['status'] ?? 'INFO';
                if (isset($counts[$st])) $counts[$st]++;
            }
        }

        $duration = round(microtime(true) - $startTime, 2);

        return [
            'meta' => [
                'url'          => $url,
                'status_code'  => $page['status'],
                'timestamp'    => date('c'),
                'duration_sec' => $duration,
                'html_bytes'   => strlen($page['body']),
            ],
            'summary' => [
                'fails'  => $counts['FAIL'],
                'warns'  => $counts['WARN'],
                'passes' => $counts['PASS'],
                'skips'  => $counts['SKIP'],
                'status' => $counts['FAIL'] > 0 ? 'FAIL' : ($counts['WARN'] > 0 ? 'WARN' : 'PASS'),
            ],
            'results' => $results,
        ];
    }
}
