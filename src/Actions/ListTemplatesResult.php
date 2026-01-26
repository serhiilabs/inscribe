<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Actions;

use Illuminate\Support\Collection;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

final readonly class ListTemplatesResult
{
    /**
     * @param  Collection<int, string>  $lines
     */
    public function __construct(
        public DirectoryStatus $status,
        public string $path,
        public Collection $lines,
        public int $totalCount,
        public int $displayedCount,
    ) {}

    public function isLimited(): bool
    {
        return $this->displayedCount < $this->totalCount;
    }
}
