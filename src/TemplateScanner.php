<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use FilesystemIterator;
use Illuminate\Support\Collection;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SplFileInfo;

final class TemplateScanner implements TemplateScannerInterface
{
    public function __construct(
        private readonly string $basePath,
        private readonly string $extension,
    ) {}

    /**
     * @return Collection<int, string>
     */
    public function scan(): Collection
    {
        if (! is_dir($this->basePath)) {
            return collect();
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->basePath, FilesystemIterator::SKIP_DOTS)
        );

        $templates = [];
        $extensionWithoutDot = ltrim($this->extension, '.');

        foreach ($iterator as $file) {
            if ($file instanceof SplFileInfo && $file->getExtension() === $extensionWithoutDot) {
                $templates[] = $this->fileToTemplateName($file);
            }
        }

        sort($templates);

        return collect($templates);
    }

    public function baseDirectoryExists(): bool
    {
        return is_dir($this->basePath);
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }

    private function fileToTemplateName(SplFileInfo $file): string
    {
        $relativePath = substr($file->getPathname(), strlen($this->basePath) + 1);
        $withoutExtension = substr($relativePath, 0, -strlen($this->extension));

        return str_replace(DIRECTORY_SEPARATOR, '.', $withoutExtension);
    }
}
