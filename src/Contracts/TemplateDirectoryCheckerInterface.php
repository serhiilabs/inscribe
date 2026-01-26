<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

use SerhiiLabs\Inscribe\Support\DirectoryCheckResult;

interface TemplateDirectoryCheckerInterface
{
    /**
     * @return DirectoryCheckResult<string>
     */
    public function check(TemplateScannerInterface $scanner): DirectoryCheckResult;
}
