<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

use NeuroScan\Core\HttpFetcher;

abstract class AbstractChecker implements CheckerInterface
{
    protected array $results = [];
    protected string $html = '';
    protected string $url = '';

    public function __construct(string $html, string $url)
    {
        $this->html = (string)$html;
        $this->url  = $url;
    }

    protected function add(string $status, string $message, array $details = [], string $severity = 'medium', string $wcag = '', string $fix = ''): void
    {
        $this->results[] = ['status'=>$status, 'message'=>$message, 'details'=>$details, 'severity'=>$severity, 'wcag'=>$wcag, 'fix'=>$fix];
    }

    protected function addGrouped(string $status, string $message, array $list, string $severity = 'medium', string $wcag = '', string $fix = ''): void
    {
        $this->add($status, $message, ['list'=>array_slice($list,0,20), 'total'=>count($list)], $severity, $wcag, $fix);
    }

    protected function createXPath(): \DOMXPath
    {
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $this->html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        return new \DOMXPath($doc);
    }

    protected function isHidden(\DOMElement $el): bool
    {
        $curr = $el;
        while ($curr && $curr instanceof \DOMElement) {
            $tag = strtolower($curr->tagName);
            if ($curr->hasAttribute('hidden') || $curr->hasAttribute('inert') || $curr->getAttribute('aria-hidden') === 'true') return true;
            if ($curr === $el && strtolower($curr->getAttribute('type')) === 'hidden') return true;
            if ($tag === 'dialog' && !$curr->hasAttribute('open')) return true;
            $style = strtolower($curr->getAttribute('style'));
            if (preg_match('/display\s*:\s*none|visibility\s*:\s*hidden/', $style)) return true;
            $class = strtolower($curr->getAttribute('class'));
            if (preg_match('/(^|\s)(visually-hidden|sr-only|hidden|d-none|is-hidden)(\s|$)/', $class)) return true;
            $curr = $curr->parentNode;
        }
        return false;
    }

    protected function collectCss(\DOMXPath $xpath, int $maxExternal = 3): string
    {
        $css = '';
        foreach ($xpath->query('//style') as $style) $css .= $style->textContent . "\n";
        if ($maxExternal <= 0 || !preg_match('#^https?://#i', $this->url)) return $css;
        $baseUrl = parse_url($this->url);
        $scheme = $baseUrl['scheme'] ?? 'https';
        $host   = $baseUrl['host'] ?? '';
        if ($host === '') return $css;
        $fetcher = new HttpFetcher(null, 4);
        $fetched = 0;
        foreach ($xpath->query('//link[@rel="stylesheet"]') as $link) {
            if ($fetched >= $maxExternal) break;
            $href = trim($link->getAttribute('href'));
            if ($href === '' || str_starts_with($href, 'data:')) continue;
            if (str_starts_with($href, '//')) $href = $scheme . ':' . $href;
            elseif (!preg_match('#^https?://#i', $href)) $href = $scheme . '://' . $host . '/' . ltrim($href, '/');
            $resp = $fetcher->fetch($href);
            if ($resp['ok'] && $resp['status'] >= 200 && $resp['status'] < 300 && trim($resp['body']) !== '') {
                $css .= "\n" . $resp['body'];
                $fetched++;
            }
        }
        return $css;
    }
}
