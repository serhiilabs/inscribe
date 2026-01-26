<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Exceptions;

final class TemplateNotFoundException extends InscribeException
{
    public function __construct(
        public readonly string $templateName,
        public readonly string $templatePath,
    ) {
        parent::__construct("Template '$templateName' not found at path: $templatePath");
    }
}
