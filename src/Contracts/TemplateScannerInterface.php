<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

use Illuminate\Support\Collection;

interface TemplateScannerInterface
{
    /**
     * Scan templates directory and return all template names.
     *
     * @return Collection<int, string>
     */
    public function scan(): Collection;

    /**
     * Check if templates base directory exists.
     */
    public function baseDirectoryExists(): bool;

    /**
     * Get the base path where templates are stored.
     */
    public function getBasePath(): string;
}
