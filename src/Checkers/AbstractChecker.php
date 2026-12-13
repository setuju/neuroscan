<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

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

    protected function add(
        string $status,
        string $message,
        array $details = [],
        string $severity = 'medium',
        string $wcag = '',
        string $fix = ''
    ): void {
        $this->results[] = [
            'status'   => $status,
            'message'  => $message,
            'details'  => $details,
            'severity' => $severity,
            'wcag'     => $wcag,
            'fix'      => $fix,
        ];
    }

    protected function addGrouped(string $status, string $message, array $list, string $severity = 'medium', string $wcag = '', string $fix = ''): void
    {
        $count = count($list);
        $this->add($status, $message, ['list' => array_slice($list, 0, 20), 'total' => $count], $severity, $wcag, $fix);
    }
}
