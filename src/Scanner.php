<?php
declare(strict_types=1);

namespace NeuroScan;

use NeuroScan\Core\Config;
use NeuroScan\Core\HttpFetcher;
use NeuroScan\Checkers\WcagChecker;
use NeuroScan\Checkers\CognitiveLoadChecker;
use NeuroScan\Checkers\ReadingLevelChecker;
use NeuroScan\Checkers\MotionChecker;

final class Scanner
{
    public function __construct(private Config $config) {}

    public function scan(string $url): array
    {
        $startTime = microtime(true);

        // Support local HTML test files (file:// or path)
        if (str_starts_with($url, 'file://') || (is_file($url) && !preg_match('#^https?://#i', $url))) {
            $localPath = str_starts_with($url, 'file://') ? substr($url, 7) : $url;
            $body = @file_get_contents($localPath);
            $page = $body === false
                ? ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Cannot read local file']
                : ['ok'=>true, 'status'=>200, 'body'=>$body, 'headers'=>[], 'url'=>$url, 'error'=>''];
        } else {
            $fetcher = new HttpFetcher(
                $this->config->get('USER_AGENT', 'NeuroScan/0.1'),
                $this->config->int('SCAN_TIMEOUT', 30)
            );
            $page = $fetcher->fetch($url);
        }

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
            new CognitiveLoadChecker($page['body'], $url),
            new ReadingLevelChecker($page['body'], $url),
            new MotionChecker($page['body'], $url),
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
