<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;

interface TemplateCompilerInterface
{
    /**
     * Compile template by replacing placeholders with variable values.
     *
     * @param  array<string, mixed>  $variables
     *
     * @throws UnboundPlaceholderException when template contains placeholders not present in variables
     * @throws InvalidArgumentException when variable value cannot be converted to string
     */
    public function compile(string $template, array $variables): string;
}
