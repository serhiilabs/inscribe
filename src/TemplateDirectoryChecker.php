<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Support\DirectoryCheckResult;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

final class TemplateDirectoryChecker implements TemplateDirectoryCheckerInterface
{
    /**
     * @return DirectoryCheckResult<string>
     */
    public function check(TemplateScannerInterface $scanner): DirectoryCheckResult
    {
        $path = $scanner->getBasePath();

        if (! $scanner->baseDirectoryExists()) {
            return new DirectoryCheckResult(
                DirectoryStatus::NotFound,
                collect(),
                $path,
            );
        }

        $templates = $scanner->scan();

        if ($templates->isEmpty()) {
            return new DirectoryCheckResult(
                DirectoryStatus::Empty,
                $templates,
                $path,
            );
        }

        return new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            $templates,
            $path,
        );
    }
}
