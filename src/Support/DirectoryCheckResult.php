<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Support;

use Illuminate\Support\Collection;

/**
 * @template-covariant T of string
 */
final readonly class DirectoryCheckResult
{
    /**
     * @param  Collection<int, T>  $templates
     */
    public function __construct(
        public DirectoryStatus $status,
        public Collection $templates,
        public string $path,
    ) {}
}
