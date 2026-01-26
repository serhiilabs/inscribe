<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;

interface TemplateRegistryInterface
{
    /**
     * Get template content by name.
     *
     * @throws InvalidArgumentException when template name has invalid format
     * @throws TemplateNotFoundException when template file does not exist or is unreadable
     */
    public function get(string $name): string;

    /**
     * Check if template exists and has valid name format.
     */
    public function hasTemplate(string $templateName): bool;
}
