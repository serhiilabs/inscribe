<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

interface TemplateValidatorInterface
{
    /**
     * Validate placeholder syntax in template content.
     *
     * @return array<int, array{line: int, content: string, invalid: string, reason: string}>
     */
    public function validate(string $content): array;
}
