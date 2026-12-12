<?php
declare(strict_types=1);

namespace NeuroScan\Core;

final class HttpFetcher
{
    public function __construct(
        private string $userAgent = 'NeuroScan/0.1',
        private int $timeout = 30,
    ) {}

    /** @return array{ok:bool, status:int, body:string, headers:array<string,string>, url:string, error:string} */
    public function fetch(string $url): array
    {
        if (!preg_match('#^https?://#i', $url)) {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Invalid URL scheme (http/https only)'];
        }

        $ctx = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'header'        => "User-Agent: {$this->userAgent}\r\nAccept: text/html,application/xhtml+xml\r\n",
                'timeout'       => $this->timeout,
                'follow_location' => 1,
                'max_redirects' => 5,
                'ignore_errors' => true,
            ],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);

        $body = @file_get_contents($url, false, $ctx);
        $headers = $http_response_header ?? [];

        if ($body === false) {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Fetch failed (network, DNS, or timeout)'];
        }

        $status = 0;
        $parsed = [];
        foreach ($headers as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m)) { $status = (int)$m[1]; $parsed = []; continue; }
            if (preg_match('#^([^:]+):\s*(.+)$#', $h, $m)) { $parsed[strtolower(trim($m[1]))] = trim($m[2]); }
        }

        return ['ok'=>true, 'status'=>$status, 'body'=>$body, 'headers'=>$parsed, 'url'=>$url, 'error'=>''];
    }
}
