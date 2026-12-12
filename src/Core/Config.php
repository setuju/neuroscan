<?php
declare(strict_types=1);

namespace NeuroScan\Core;

final class Config
{
    private array $values = [];

    public function __construct(string $envPath = '')
    {
        if ($envPath !== '' && is_file($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $this->values[trim($k)] = trim($v, " \t\"'");
            }
        }
    }

    public function get(string $key, string $default = ''): string
    {
        return $this->values[$key] ?? $default;
    }

    public function int(string $key, int $default = 0): int
    {
        return isset($this->values[$key]) ? (int)$this->values[$key] : $default;
    }
}
