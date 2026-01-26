<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Actions;

use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Formatters\TemplateTreeFormatter;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

final readonly class ListTemplatesAction
{
    private const int DEFAULT_MAX_DISPLAY = 100;

    public function __construct(
        private TemplateDirectoryCheckerInterface $checker,
        private TemplateTreeFormatter $formatter,
        private int $maxDisplay = self::DEFAULT_MAX_DISPLAY,
    ) {}

    public function execute(TemplateScannerInterface $scanner, bool $showAll = false): ListTemplatesResult
    {
        $checkResult = $this->checker->check($scanner);

        if ($checkResult->status !== DirectoryStatus::HasTemplates) {
            return new ListTemplatesResult(
                $checkResult->status,
                $checkResult->path,
                collect(),
                0,
                0,
            );
        }

        $totalCount = $checkResult->templates->count();
        $maxDisplay = $showAll ? $totalCount : $this->getMaxDisplay();
        $displayTemplates = $checkResult->templates->take($maxDisplay);
        $lines = $this->formatter->format($displayTemplates);

        return new ListTemplatesResult(
            $checkResult->status,
            $checkResult->path,
            $lines,
            $totalCount,
            $displayTemplates->count(),
        );
    }

    private function getMaxDisplay(): int
    {
        return $this->maxDisplay;
    }
}
