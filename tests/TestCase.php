<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use SerhiiLabs\Inscribe\Facades\Inscribe;
use SerhiiLabs\Inscribe\InscribeServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            InscribeServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Inscribe' => Inscribe::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('inscribe.path', __DIR__.'/Fixtures/prompts');
        $app['config']->set('inscribe.extension', '.md');
    }
}
