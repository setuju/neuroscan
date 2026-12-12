<?php
declare(strict_types=1);

namespace NeuroScan\Checkers;

interface CheckerInterface
{
    public function getName(): string;
    public function run(): array;
}
