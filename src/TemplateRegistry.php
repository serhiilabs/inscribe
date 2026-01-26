<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;

final class TemplateRegistry implements TemplateRegistryInterface
{
    private const NAME_PATTERN = '/^[a-zA-Z_][a-zA-Z0-9_-]*(\.[a-zA-Z_][a-zA-Z0-9_-]*)*$/';

    public function __construct(
        private readonly string $basePath,
        private readonly string $extension = '.md',
    ) {}

    /**
     * @throws InvalidArgumentException
     * @throws TemplateNotFoundException
     */
    public function get(string $name): string
    {
        $path = $this->resolvePath($name);

        if (! file_exists($path)) {
            throw new TemplateNotFoundException($name, $path);
        }

        $this->assertPathWithinBasePath($path, $name);

        $content = file_get_contents($path);

        if ($content === false) {
            throw new TemplateNotFoundException($name, $path);
        }

        return $content;
    }

    public function hasTemplate(string $templateName): bool
    {
        if (! $this->isValidName($templateName)) {
            return false;
        }

        $path = $this->resolvePath($templateName);

        if (! file_exists($path)) {
            return false;
        }

        return $this->isPathWithinBasePath($path);
    }

    private function resolvePath(string $name): string
    {
        if (! $this->isValidName($name)) {
            throw new InvalidArgumentException(
                "Invalid template name '$name'. Name must contain only alphanumeric characters, "
                .'underscores, hyphens, and dots as separators.'
            );
        }

        $relativePath = str_replace('.', DIRECTORY_SEPARATOR, $name);

        return $this->basePath.DIRECTORY_SEPARATOR.$relativePath.$this->extension;
    }

    private function isValidName(string $name): bool
    {
        if ($name === '') {
            return false;
        }

        return preg_match(self::NAME_PATTERN, $name) === 1;
    }

    private function isPathWithinBasePath(string $path): bool
    {
        $realPath = realpath($path);
        $realBasePath = realpath($this->basePath);

        if ($realPath === false || $realBasePath === false) {
            return false;
        }

        return str_starts_with($realPath, $realBasePath.DIRECTORY_SEPARATOR);
    }

    /**
     * @throws InvalidArgumentException
     */
    private function assertPathWithinBasePath(string $path, string $name): void
    {
        if (! $this->isPathWithinBasePath($path)) {
            throw new InvalidArgumentException(
                "Template '$name' resolves outside templates directory"
            );
        }
    }
}
