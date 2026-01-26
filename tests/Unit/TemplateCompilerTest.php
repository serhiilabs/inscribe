<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;
use SerhiiLabs\Inscribe\TemplateCompiler;
use Stringable;

class TemplateCompilerTest extends TestCase
{
    private TemplateCompiler $compiler;

    protected function setUp(): void
    {
        $this->compiler = new TemplateCompiler;
    }

    public function test_compiles_single_placeholder(): void
    {
        $result = $this->compiler->compile('Hello, {{name}}!', ['name' => 'World']);

        $this->assertSame('Hello, World!', $result);
    }

    public function test_compiles_multiple_placeholders(): void
    {
        $result = $this->compiler->compile(
            '{{greeting}}, {{name}}!',
            ['greeting' => 'Hello', 'name' => 'World']
        );

        $this->assertSame('Hello, World!', $result);
    }

    public function test_compiles_same_placeholder_multiple_times(): void
    {
        $result = $this->compiler->compile(
            '{{name}} loves {{name}}',
            ['name' => 'Claude']
        );

        $this->assertSame('Claude loves Claude', $result);
    }

    public function test_throws_on_missing_placeholder(): void
    {
        $this->expectException(UnboundPlaceholderException::class);
        $this->expectExceptionMessage("Unbound placeholder 'name' - no value provided in context");

        $this->compiler->compile('Hello, {{name}}!', []);
    }

    public function test_handles_empty_template(): void
    {
        $result = $this->compiler->compile('', []);

        $this->assertSame('', $result);
    }

    public function test_handles_template_without_placeholders(): void
    {
        $result = $this->compiler->compile('Just plain text', []);

        $this->assertSame('Just plain text', $result);
    }

    public function test_handles_empty_variables_when_no_placeholders(): void
    {
        $result = $this->compiler->compile('No placeholders here', []);

        $this->assertSame('No placeholders here', $result);
    }

    public function test_ignores_extra_variables(): void
    {
        $result = $this->compiler->compile(
            'Hello, {{name}}!',
            ['name' => 'World', 'unused' => 'value']
        );

        $this->assertSame('Hello, World!', $result);
    }

    public function test_handles_multiline_template(): void
    {
        $template = <<<'TEMPLATE'
# Role
You are {{role}}.

# Task
{{task}}
TEMPLATE;

        $result = $this->compiler->compile($template, [
            'role' => 'an assistant',
            'task' => 'Help the user',
        ]);

        $expected = <<<'EXPECTED'
# Role
You are an assistant.

# Task
Help the user
EXPECTED;

        $this->assertSame($expected, $result);
    }

    public function test_supports_hyphens_in_placeholder_names(): void
    {
        $result = $this->compiler->compile(
            'Hello, {{user-name}}!',
            ['user-name' => 'John']
        );

        $this->assertSame('Hello, John!', $result);
    }

    public function test_supports_underscores_in_placeholder_names(): void
    {
        $result = $this->compiler->compile(
            'Hello, {{user_name}}!',
            ['user_name' => 'John']
        );

        $this->assertSame('Hello, John!', $result);
    }

    public function test_ignores_placeholders_with_spaces(): void
    {
        $result = $this->compiler->compile(
            'Hello, {{ name }}!',
            ['name' => 'World']
        );

        $this->assertSame('Hello, {{ name }}!', $result);
    }

    public function test_ignores_placeholders_starting_with_number(): void
    {
        $result = $this->compiler->compile(
            'Value: {{123name}}',
            []
        );

        $this->assertSame('Value: {{123name}}', $result);
    }

    public function test_value_with_placeholder_syntax_is_not_processed(): void
    {
        $result = $this->compiler->compile(
            'Template: {{content}}',
            ['content' => '{{other}}']
        );

        $this->assertSame('Template: {{other}}', $result);
    }

    public function test_throws_exception_listing_all_missing_placeholders(): void
    {
        try {
            $this->compiler->compile('{{first}} and {{second}} and {{third}}', []);
            $this->fail('Expected UnboundPlaceholderException was not thrown');
        } catch (UnboundPlaceholderException $e) {
            $this->assertCount(3, $e->getPlaceholders());
            $this->assertContains('first', $e->getPlaceholders());
            $this->assertContains('second', $e->getPlaceholders());
            $this->assertContains('third', $e->getPlaceholders());
            $this->assertStringContainsString('first', $e->getMessage());
            $this->assertStringContainsString('second', $e->getMessage());
            $this->assertStringContainsString('third', $e->getMessage());
            $this->assertStringContainsString('placeholders', $e->getMessage());
        }
    }

    public function test_exception_uses_singular_for_one_placeholder(): void
    {
        try {
            $this->compiler->compile('{{name}}', []);
            $this->fail('Expected UnboundPlaceholderException was not thrown');
        } catch (UnboundPlaceholderException $e) {
            $this->assertStringContainsString('placeholder', $e->getMessage());
            $this->assertStringNotContainsString('placeholders', $e->getMessage());
        }
    }

    public function test_handles_null_values_in_context(): void
    {
        $result = $this->compiler->compile(
            'Value: {{nullable}}',
            ['nullable' => null]
        );

        $this->assertSame('Value: ', $result);
    }

    public function test_handles_numeric_values_in_context(): void
    {
        $result = $this->compiler->compile(
            'Count: {{count}}, Price: {{price}}',
            ['count' => 42, 'price' => 19.99]
        );

        $this->assertSame('Count: 42, Price: 19.99', $result);
    }

    public function test_handles_boolean_values_in_context(): void
    {
        $result = $this->compiler->compile(
            'Enabled: {{enabled}}, Disabled: {{disabled}}',
            ['enabled' => true, 'disabled' => false]
        );

        $this->assertSame('Enabled: 1, Disabled: ', $result);
    }

    public function test_throws_on_array_value(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Placeholder 'items' value cannot be an array");

        $this->compiler->compile('Items: {{items}}', ['items' => ['a', 'b']]);
    }

    public function test_throws_on_non_stringable_object(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Placeholder 'obj' value must be stringable");

        $this->compiler->compile('Object: {{obj}}', ['obj' => new \stdClass]);
    }

    public function test_accepts_stringable_object(): void
    {
        $stringable = new class implements Stringable
        {
            public function __toString(): string
            {
                return 'stringable value';
            }
        };

        $result = $this->compiler->compile('Value: {{obj}}', ['obj' => $stringable]);

        $this->assertSame('Value: stringable value', $result);
    }
}
