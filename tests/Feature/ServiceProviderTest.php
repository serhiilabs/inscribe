<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Feature;

use Illuminate\Contracts\Support\DeferrableProvider;
use SerhiiLabs\Inscribe\Contracts\TemplateBuilderInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateCompilerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateValidatorInterface;
use SerhiiLabs\Inscribe\Facades\Inscribe;
use SerhiiLabs\Inscribe\InscribeServiceProvider;
use SerhiiLabs\Inscribe\TemplateBuilder;
use SerhiiLabs\Inscribe\TemplateCompiler;
use SerhiiLabs\Inscribe\TemplateRegistry;
use SerhiiLabs\Inscribe\Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_registers_template_registry(): void
    {
        $registry = $this->app->make(TemplateRegistryInterface::class);

        $this->assertInstanceOf(TemplateRegistry::class, $registry);
    }

    public function test_registers_template_compiler(): void
    {
        $compiler = $this->app->make(TemplateCompilerInterface::class);

        $this->assertInstanceOf(TemplateCompiler::class, $compiler);
    }

    public function test_registers_template_builder(): void
    {
        $builder = $this->app->make(TemplateBuilderInterface::class);

        $this->assertInstanceOf(TemplateBuilder::class, $builder);
    }

    public function test_template_builder_works_via_di(): void
    {
        $builder = $this->app->make(TemplateBuilderInterface::class);

        $result = $builder
            ->make()
            ->include('simple')
            ->build();

        $this->assertSame('This is a simple prompt.', $result);
    }

    public function test_template_builder_works_via_facade(): void
    {
        $result = Inscribe::make()
            ->include('simple')
            ->build();

        $this->assertSame('This is a simple prompt.', $result);
    }

    public function test_facade_with_context(): void
    {
        $result = Inscribe::make()
            ->context(['name' => 'Test', 'date' => 'Today'])
            ->include('with-placeholders')
            ->build();

        $this->assertSame('Hello, Test! Today is Today.', $result);
    }

    public function test_config_is_merged(): void
    {
        $this->assertSame(
            realpath(__DIR__.'/../Fixtures/prompts'),
            realpath(config('inscribe.path'))
        );
        $this->assertSame('.md', config('inscribe.extension'));
    }

    public function test_separator_escape_sequences_are_parsed(): void
    {
        $this->app['config']->set('inscribe.separator', '\n\n');

        $builder = $this->app->make(TemplateBuilderInterface::class);

        $result = $builder
            ->make()
            ->include('simple')
            ->include('simple')
            ->build();

        $this->assertSame("This is a simple prompt.\n\nThis is a simple prompt.", $result);
    }

    public function test_registry_is_singleton(): void
    {
        $first = $this->app->make(TemplateRegistryInterface::class);
        $second = $this->app->make(TemplateRegistryInterface::class);

        $this->assertSame($first, $second);
    }

    public function test_compiler_is_singleton(): void
    {
        $first = $this->app->make(TemplateCompilerInterface::class);
        $second = $this->app->make(TemplateCompilerInterface::class);

        $this->assertSame($first, $second);
    }

    public function test_builder_is_not_singleton(): void
    {
        $first = $this->app->make(TemplateBuilderInterface::class);
        $second = $this->app->make(TemplateBuilderInterface::class);

        $this->assertNotSame($first, $second);
    }

    public function test_service_provider_is_deferrable(): void
    {
        $provider = new InscribeServiceProvider($this->app);

        $this->assertInstanceOf(DeferrableProvider::class, $provider);
    }

    public function test_provides_returns_all_service_interfaces(): void
    {
        $provider = new InscribeServiceProvider($this->app);

        $provides = $provider->provides();

        $this->assertContains(TemplateBuilderInterface::class, $provides);
        $this->assertContains(TemplateCompilerInterface::class, $provides);
        $this->assertContains(TemplateDirectoryCheckerInterface::class, $provides);
        $this->assertContains(TemplateRegistryInterface::class, $provides);
        $this->assertContains(TemplateScannerInterface::class, $provides);
        $this->assertContains(TemplateValidatorInterface::class, $provides);
        $this->assertCount(6, $provides);
    }
}
