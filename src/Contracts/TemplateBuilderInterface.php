<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;

interface TemplateBuilderInterface
{
    /**
     * Create a new builder instance with fresh state.
     */
    public function make(): self;

    /**
     * Set global context for all subsequent template compilations.
     *
     * @param  array<string, mixed>  $data
     */
    public function context(array $data): self;

    /**
     * Set separator used between template parts in final output.
     */
    public function separator(string $separator): self;

    /**
     * Include named template from registry.
     *
     * @param  array<string, mixed>  $context
     *
     * @throws InvalidArgumentException when template name has invalid format
     * @throws TemplateNotFoundException when template file does not exist
     * @throws UnboundPlaceholderException when template contains undefined placeholders
     */
    public function include(string $name, array $context = []): self;

    /**
     * Add raw text with optional placeholder compilation.
     *
     * @param  array<string, mixed>  $context
     *
     * @throws UnboundPlaceholderException when text contains undefined placeholders
     */
    public function raw(string $text, array $context = []): self;

    /**
     * Build final output by joining all parts with separator.
     */
    public function build(): string;
}
