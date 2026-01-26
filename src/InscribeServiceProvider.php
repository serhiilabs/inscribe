<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use SerhiiLabs\Inscribe\Actions\ListTemplatesAction;
use SerhiiLabs\Inscribe\Console\Commands\ListTemplatesCommand;
use SerhiiLabs\Inscribe\Console\Commands\ValidateTemplatesCommand;
use SerhiiLabs\Inscribe\Contracts\TemplateBuilderInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateCompilerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateValidatorInterface;
use SerhiiLabs\Inscribe\Formatters\TemplateTreeFormatter;

class InscribeServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/inscribe.php', 'inscribe');

        $this->app->singleton(TemplateRegistryInterface::class, fn ($app) => new TemplateRegistry(
            $app['config']->get('inscribe.path'),
            $app['config']->get('inscribe.extension'),
        ));

        $this->app->singleton(TemplateCompilerInterface::class, TemplateCompiler::class);

        $this->app->singleton(TemplateScannerInterface::class, fn ($app) => new TemplateScanner(
            $app['config']->get('inscribe.path'),
            $app['config']->get('inscribe.extension'),
        ));

        $this->app->singleton(TemplateValidatorInterface::class, TemplateValidator::class);

        $this->app->singleton(TemplateDirectoryCheckerInterface::class, TemplateDirectoryChecker::class);

        $this->app->bind(ListTemplatesAction::class, fn ($app) => new ListTemplatesAction(
            $app->make(TemplateDirectoryCheckerInterface::class),
            $app->make(TemplateTreeFormatter::class),
            (int) $app['config']->get('inscribe.list.max_display', 100),
        ));

        $this->app->bind(TemplateBuilderInterface::class, fn ($app) => new TemplateBuilder(
            $app->make(TemplateRegistryInterface::class),
            $app->make(TemplateCompilerInterface::class),
            $this->unescapeSeparator($app['config']->get('inscribe.separator')),
        ));
    }

    private function unescapeSeparator(string $separator): string
    {
        return stripcslashes($separator);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ListTemplatesCommand::class,
                ValidateTemplatesCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/inscribe.php' => config_path('inscribe.php'),
            ], 'inscribe-config');
        }
    }

    /**
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            TemplateBuilderInterface::class,
            TemplateCompilerInterface::class,
            TemplateDirectoryCheckerInterface::class,
            TemplateRegistryInterface::class,
            TemplateScannerInterface::class,
            TemplateValidatorInterface::class,
        ];
    }
}
