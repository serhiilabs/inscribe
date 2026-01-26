<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Contracts\TemplateBuilderInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateCompilerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;

final class TemplateBuilder implements TemplateBuilderInterface
{
    /** @var array<string, mixed> */
    private array $globalContext = [];

    private string $separator;

    /** @var list<string> */
    private array $compiledSegments = [];

    public function __construct(
        private readonly TemplateRegistryInterface $registry,
        private readonly TemplateCompilerInterface $compiler,
        private readonly string $defaultSeparator,
    ) {
        $this->separator = $defaultSeparator;
    }

    public function make(): self
    {
        return new self($this->registry, $this->compiler, $this->defaultSeparator);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function context(array $data): self
    {
        $this->globalContext = $data;

        return $this;
    }

    public function separator(string $separator): self
    {
        $this->separator = $separator;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $context
     *
     * @throws InvalidArgumentException
     * @throws TemplateNotFoundException
     * @throws UnboundPlaceholderException
     */
    public function include(string $name, array $context = []): self
    {
        $template = $this->registry->get($name);
        $mergedContext = array_merge($this->globalContext, $context);
        $this->compiledSegments[] = $this->compiler->compile($template, $mergedContext);

        return $this;
    }

    /**
     * @param  array<string, mixed>  $context
     *
     * @throws UnboundPlaceholderException
     */
    public function raw(string $text, array $context = []): self
    {
        $mergedContext = array_merge($this->globalContext, $context);
        $this->compiledSegments[] = $this->compiler->compile($text, $mergedContext);

        return $this;
    }

    public function build(): string
    {
        return implode($this->separator, $this->compiledSegments);
    }
}
