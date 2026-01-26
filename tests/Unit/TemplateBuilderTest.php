<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;
use SerhiiLabs\Inscribe\TemplateBuilder;
use SerhiiLabs\Inscribe\TemplateCompiler;
use SerhiiLabs\Inscribe\TemplateRegistry;

class TemplateBuilderTest extends TestCase
{
    private TemplateBuilder $builder;

    private string $fixturesPath;

    protected function setUp(): void
    {
        $this->fixturesPath = __DIR__.'/../Fixtures/prompts';
        $registry = new TemplateRegistry($this->fixturesPath);
        $compiler = new TemplateCompiler;
        $this->builder = new TemplateBuilder($registry, $compiler, "\n");
    }

    public function test_builds_single_include(): void
    {
        $result = $this->builder
            ->make()
            ->include('simple')
            ->build();

        $this->assertSame('This is a simple prompt.', $result);
    }

    public function test_builds_multiple_includes(): void
    {
        $result = $this->builder
            ->make()
            ->include('simple')
            ->include('nested.deep.template')
            ->build();

        $expected = "This is a simple prompt.\nThis is a deeply nested template.";
        $this->assertSame($expected, $result);
    }

    public function test_applies_global_context(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'World', 'date' => 'Monday'])
            ->include('with-placeholders')
            ->build();

        $this->assertSame('Hello, World! Today is Monday.', $result);
    }

    public function test_local_context_overrides_global(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'Global', 'date' => 'Monday'])
            ->include('with-placeholders', ['name' => 'Local'])
            ->build();

        $this->assertSame('Hello, Local! Today is Monday.', $result);
    }

    public function test_local_context_does_not_propagate(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'Global', 'date' => 'Monday'])
            ->include('with-placeholders', ['name' => 'First'])
            ->include('with-placeholders', ['name' => 'Second'])
            ->build();

        $expected = "Hello, First! Today is Monday.\nHello, Second! Today is Monday.";
        $this->assertSame($expected, $result);
    }

    public function test_uses_default_separator(): void
    {
        $result = $this->builder
            ->make()
            ->include('simple')
            ->include('simple')
            ->build();

        $this->assertStringContainsString("\n", $result);
        $this->assertSame("This is a simple prompt.\nThis is a simple prompt.", $result);
    }

    public function test_uses_custom_separator(): void
    {
        $result = $this->builder
            ->make()
            ->separator("\n\n")
            ->include('simple')
            ->include('simple')
            ->build();

        $this->assertSame("This is a simple prompt.\n\nThis is a simple prompt.", $result);
    }

    public function test_uses_empty_separator(): void
    {
        $result = $this->builder
            ->make()
            ->separator('')
            ->include('simple')
            ->include('simple')
            ->build();

        $this->assertSame('This is a simple prompt.This is a simple prompt.', $result);
    }

    public function test_adds_raw_text(): void
    {
        $result = $this->builder
            ->make()
            ->include('simple')
            ->raw('Additional text')
            ->build();

        $this->assertSame("This is a simple prompt.\nAdditional text", $result);
    }

    public function test_raw_with_placeholders(): void
    {
        $result = $this->builder
            ->make()
            ->raw('Hello, {{name}}!', ['name' => 'World'])
            ->build();

        $this->assertSame('Hello, World!', $result);
    }

    public function test_raw_uses_global_context(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'Global'])
            ->raw('Hello, {{name}}!')
            ->build();

        $this->assertSame('Hello, Global!', $result);
    }

    public function test_make_returns_fresh_instance(): void
    {
        $first = $this->builder
            ->make()
            ->context(['name' => 'First'])
            ->include('simple');

        $second = $this->builder
            ->make()
            ->include('simple');

        $this->assertNotSame($first, $second);
        $this->assertSame('This is a simple prompt.', $first->build());
        $this->assertSame('This is a simple prompt.', $second->build());
    }

    public function test_throws_on_missing_template(): void
    {
        $this->expectException(TemplateNotFoundException::class);

        $this->builder
            ->make()
            ->include('nonexistent')
            ->build();
    }

    public function test_throws_on_missing_placeholder(): void
    {
        $this->expectException(UnboundPlaceholderException::class);

        $this->builder
            ->make()
            ->include('with-placeholders')
            ->build();
    }

    public function test_builds_empty_result_when_no_parts(): void
    {
        $result = $this->builder
            ->make()
            ->build();

        $this->assertSame('', $result);
    }

    public function test_context_can_be_called_multiple_times(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'First'])
            ->context(['name' => 'Second', 'date' => 'Monday'])
            ->include('with-placeholders')
            ->build();

        $this->assertSame('Hello, Second! Today is Monday.', $result);
    }

    public function test_separator_can_be_changed_between_builds(): void
    {
        $instance = $this->builder->make();

        $result1 = $instance
            ->separator("\n")
            ->include('simple')
            ->include('simple')
            ->build();

        $instance2 = $this->builder->make();
        $result2 = $instance2
            ->separator(' | ')
            ->include('simple')
            ->include('simple')
            ->build();

        $this->assertSame("This is a simple prompt.\nThis is a simple prompt.", $result1);
        $this->assertSame('This is a simple prompt. | This is a simple prompt.', $result2);
    }

    public function test_raw_local_context_overrides_global(): void
    {
        $result = $this->builder
            ->make()
            ->context(['name' => 'Global'])
            ->raw('Hello, {{name}}!', ['name' => 'Local'])
            ->build();

        $this->assertSame('Hello, Local!', $result);
    }

    public function test_builds_with_only_raw_parts(): void
    {
        $result = $this->builder
            ->make()
            ->raw('First line')
            ->raw('Second line')
            ->build();

        $this->assertSame("First line\nSecond line", $result);
    }

    public function test_mixed_include_and_raw(): void
    {
        $result = $this->builder
            ->make()
            ->include('simple')
            ->raw('Raw text')
            ->include('simple')
            ->build();

        $expected = "This is a simple prompt.\nRaw text\nThis is a simple prompt.";
        $this->assertSame($expected, $result);
    }

    public function test_context_replaces_all_previous_data(): void
    {
        $this->expectException(\SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException::class);

        $this->builder
            ->make()
            ->context(['name' => 'World', 'date' => 'Monday'])
            ->context(['name' => 'New'])
            ->include('with-placeholders')
            ->build();
    }
}
