<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Actions;

use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateValidatorInterface;
use SerhiiLabs\Inscribe\Formatters\ValidationErrorFormatter;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

final readonly class ValidateTemplatesAction
{
    public function __construct(
        private TemplateDirectoryCheckerInterface $checker,
        private TemplateRegistryInterface $registry,
        private TemplateValidatorInterface $validator,
        private ValidationErrorFormatter $formatter,
    ) {}

    public function execute(TemplateScannerInterface $scanner): ValidateTemplatesResult
    {
        $checkResult = $this->checker->check($scanner);

        if ($checkResult->status !== DirectoryStatus::HasTemplates) {
            return new ValidateTemplatesResult(
                $checkResult->status,
                $checkResult->path,
                collect(),
                0,
                0,
            );
        }

        $errorsByTemplate = $checkResult->templates
            ->mapWithKeys(fn (string $name) => [
                $name => $this->validator->validate($this->registry->get($name)),
            ])
            ->filter(fn (array $errors) => $errors !== []);

        $errorLines = $this->formatter->format($errorsByTemplate);

        return new ValidateTemplatesResult(
            $checkResult->status,
            $checkResult->path,
            $errorLines,
            $checkResult->templates->count(),
            $errorsByTemplate->count(),
        );
    }
}
