<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Support;

enum DirectoryStatus
{
    case NotFound;
    case Empty;
    case HasTemplates;
}
