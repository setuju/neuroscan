<?php
declare(strict_types=1);

namespace NeuroScan\Core;

final class HttpFetcher
{
    private string $userAgent;
    private int $timeout;

    public function __construct(?string $userAgent = null, int $timeout = 30)
    {
        if ($userAgent === null || trim($userAgent) === '' || stripos($userAgent, 'NeuroScan/0.1') !== false) {
            $this->userAgent = 'NeuroScan/1.0 (+https://neuro.saturumah.net; accessibility-scanner)';
        } else {
            $this->userAgent = $userAgent;
        }
        $this->timeout = $timeout;
    }

    private function isPrivateOrReservedIp(string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) return true;
        if (preg_match('/^::ffff:(\d+\.\d+\.\d+\.\d+)$/i', $ip, $m)) return $this->isPrivateOrReservedIp($m[1]);
        return false;
    }

    private function resolveHostToIps(string $host): array
    {
        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) return [$host];
        $v4 = @gethostbynamel($host);
        if (is_array($v4)) $ips = array_merge($ips, $v4);
        $r6 = @dns_get_record($host, DNS_AAAA);
        if (is_array($r6)) foreach ($r6 as $r) if (isset($r['ipv6'])) $ips[] = $r['ipv6'];
        return $ips;
    }

    public function fetch(string $url): array
    {
        if (!preg_match('#^https?://#i', $url)) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'Invalid URL scheme'];

        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        if ($host === '') return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'Invalid URL (no host)'];
        if (in_array($host, ['localhost','localhost.localdomain','metadata.google.internal','metadata'], true)) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'Blocked: internal hostname'];
        $ips = $this->resolveHostToIps($host);
        if (empty($ips)) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'DNS resolution failed'];
        foreach ($ips as $ip) if ($this->isPrivateOrReservedIp($ip)) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>"Blocked: {$host} resolves to private IP ({$ip})"];

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $respHeaders = [];
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_TIMEOUT        => $this->timeout,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_ENCODING       => '',
                CURLOPT_USERAGENT      => $this->userAgent,
                CURLOPT_HTTPHEADER     => [
                    'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language: en-US,en;q=0.9,id;q=0.8',
                ],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$respHeaders) {
                    $len = strlen($line);
                    if (preg_match('#^HTTP/\S+\s+\d+#', $line)) $respHeaders = [];
                    elseif (preg_match('#^([^:]+):\s*(.+)$#', $line, $m)) $respHeaders[strtolower(trim($m[1]))] = trim($m[2]);
                    return $len;
                },
            ]);
            $body = curl_exec($ch);
            $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);
            if ($body === false) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'Fetch failed: ' . $err];
            $body = (string)@mb_convert_encoding((string)$body, 'UTF-8', 'UTF-8');
            return ['ok'=>true,'status'=>$status,'body'=>$body,'headers'=>$respHeaders,'url'=>$url,'error'=>''];
        }

        $ctx = stream_context_create([
            'http' => ['method'=>'GET','header'=>"User-Agent: {$this->userAgent}\r\nAccept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\nAccept-Language: en-US,en;q=0.9,id;q=0.8\r\n",'timeout'=>$this->timeout,'follow_location'=>1,'max_redirects'=>5,'ignore_errors'=>true],
            'ssl' => ['verify_peer'=>true,'verify_peer_name'=>true],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        $hdrs = $http_response_header ?? [];
        if ($body === false) return ['ok'=>false,'status'=>0,'body'=>'','headers'=>[],'url'=>$url,'error'=>'Fetch failed'];
        $body = (string)@mb_convert_encoding((string)$body, 'UTF-8', 'UTF-8');
        $status = 0; $parsed = [];
        foreach ($hdrs as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m)) { $status = (int)$m[1]; $parsed = []; continue; }
            if (preg_match('#^([^:]+):\s*(.+)$#', $h, $m)) $parsed[strtolower(trim($m[1]))] = trim($m[2]);
        }
        return ['ok'=>true,'status'=>$status,'body'=>$body,'headers'=>$parsed,'url'=>$url,'error'=>''];
    }
}
