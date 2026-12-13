<?php
declare(strict_types=1);

namespace NeuroScan\Core;

final class HttpFetcher
{
    private string $userAgent;
    private int $timeout;

    public function __construct(?string $userAgent = null, int $timeout = 30)
    {
        // Selalu gunakan browser UA modern. Abaikan $userAgent dari .env jika berisi nama bot.
        if ($userAgent === null || stripos($userAgent, 'NeuroScan') !== false || stripos($userAgent, 'BonaAudit') !== false) {
            $this->userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
        } else {
            $this->userAgent = $userAgent;
        }
        $this->timeout = $timeout;
    }


    private function isPrivateOrReservedIp(string $ip): bool
    {
        // FILTER_FLAG_NO_PRIV_RANGE: rejects 10/8, 172.16/12, 192.168/16, fc00::/7
        // FILTER_FLAG_NO_RES_RANGE:  rejects 0/8, 127/8, 169.254/16, ::1, fe80::/10
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return true;
        }
        // Additional: block IPv4-mapped IPv6 (::ffff:127.0.0.1)
        if (preg_match('/^::ffff:(\d+\.\d+\.\d+\.\d+)$/i', $ip, $m)) {
            return $this->isPrivateOrReservedIp($m[1]);
        }
        return false;
    }

    private function resolveHostToIps(string $host): array
    {
        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return [$host];
        }
        $ipv4 = @gethostbynamel($host);
        if (is_array($ipv4)) $ips = array_merge($ips, $ipv4);
        $records = @dns_get_record($host, DNS_AAAA);
        if (is_array($records)) {
            foreach ($records as $r) {
                if (isset($r['ipv6'])) $ips[] = $r['ipv6'];
            }
        }
        return $ips;
    }

    /** @return array{ok:bool, status:int, body:string, headers:array<string,string>, url:string, error:string} */
    public function fetch(string $url): array
    {
        if (!preg_match('#^https?://#i', $url)) {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Invalid URL scheme (only http/https allowed)'];
        }

        // ─── SSRF GUARD ───────────────────────────────────
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        if ($host === '') {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Invalid URL (no host)'];
        }
        // Block obvious internal names
        $blockedNames = ['localhost', 'localhost.localdomain', 'metadata.google.internal', 'metadata'];
        if (in_array($host, $blockedNames, true)) {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'Blocked: internal hostname (SSRF protection)'];
        }
        // Resolve and block private/reserved IPs
        $resolvedIps = $this->resolveHostToIps($host);
        if (empty($resolvedIps)) {
            return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>'DNS resolution failed'];
        }
        foreach ($resolvedIps as $ip) {
            if ($this->isPrivateOrReservedIp($ip)) {
                return ['ok'=>false, 'status'=>0, 'body'=>'', 'headers'=>[], 'url'=>$url, 'error'=>"Blocked: {$host} resolves to private/reserved IP ({$ip}) - SSRF protection"];
            }
        }
        // If IPv4-mapped, ensure we use the safe IP
        error_log("bona-web: SSRF check passed for {$host} -> " . implode(',', $resolvedIps));

        $ctx = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'header'        => "User-Agent: {$this->userAgent}\r\nAccept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8\r\nAccept-Language: en-US,en;q=0.5\r\n",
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

        $body = (string) @mb_convert_encoding((string)$body, 'UTF-8', 'UTF-8');

        $status = 0;
        $parsed = [];
        foreach ($headers as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m)) { $status = (int)$m[1]; $parsed = []; continue; }
            if (preg_match('#^([^:]+):\s*(.+)$#', $h, $m)) { $parsed[strtolower(trim($m[1]))] = trim($m[2]); }
        }

        return ['ok'=>true, 'status'=>$status, 'body'=>$body, 'headers'=>$parsed, 'url'=>$url, 'error'=>''];
    }
}
