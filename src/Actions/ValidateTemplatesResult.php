<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Actions;

use Illuminate\Support\Collection;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

final readonly class ValidateTemplatesResult
{
    /**
     * @param  Collection<int, string>  $errorLines
     */
    public function __construct(
        public DirectoryStatus $status,
        public string $path,
        public Collection $errorLines,
        public int $totalCount,
        public int $failedCount,
    ) {}

    public function hasErrors(): bool
    {
        return $this->failedCount > 0;
    }
}
