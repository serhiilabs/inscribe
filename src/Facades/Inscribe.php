<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Facades;

use Illuminate\Support\Facades\Facade;
use SerhiiLabs\Inscribe\Contracts\TemplateBuilderInterface;
use SerhiiLabs\Inscribe\TemplateBuilder;

/**
 * @method static TemplateBuilderInterface make()
 * @method static TemplateBuilderInterface context(array<string, mixed> $data)
 * @method static TemplateBuilderInterface separator(string $separator)
 * @method static TemplateBuilderInterface include(string $name, array<string, mixed> $context = [])
 * @method static TemplateBuilderInterface raw(string $text, array<string, mixed> $context = [])
 * @method static string build()
 *
 * @see TemplateBuilder
 */
final class Inscribe extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TemplateBuilderInterface::class;
    }
}
