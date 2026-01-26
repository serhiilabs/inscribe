<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\TemplateValidator;

class TemplateValidatorTest extends TestCase
{
    private TemplateValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new TemplateValidator;
    }

    public function test_valid_placeholders_pass_validation(): void
    {
        $this->assertEmpty($this->validator->validate('{{name}}'));
        $this->assertEmpty($this->validator->validate('{{user_name}}'));
        $this->assertEmpty($this->validator->validate('{{user-name}}'));
        $this->assertEmpty($this->validator->validate('{{_private}}'));
        $this->assertEmpty($this->validator->validate('Hello {{name}}, welcome!'));
        $this->assertEmpty($this->validator->validate('{{a}} and {{b}}'));
    }

    public function test_text_without_placeholders_passes_validation(): void
    {
        $this->assertEmpty($this->validator->validate('Plain text'));
        $this->assertEmpty($this->validator->validate(''));
        $this->assertEmpty($this->validator->validate('Some { curly } braces'));
    }

    #[DataProvider('invalidPlaceholders')]
    public function test_detects_invalid_placeholders(string $input, string $expectedReason): void
    {
        $errors = $this->validator->validate($input);

        $this->assertNotEmpty($errors, "Expected validation error for: {$input}");
        $this->assertStringContainsString($expectedReason, $errors[0]['reason']);
    }

    public static function invalidPlaceholders(): array
    {
        return [
            'space after opening' => ['{{ name }}', 'Space after opening'],
            'space before closing' => ['{{name }}', 'Space before closing'],
            'space between opening' => ['{ {name}}', 'Space between opening'],
            'space between closing' => ['{{name} }', 'Space between closing'],
            'starts with number' => ['{{123name}}', 'start with a number'],
            'starts with hyphen' => ['{{-name}}', 'start with a hyphen'],
            'contains dot' => ['{{user.name}}', 'Invalid characters'],
            'contains at' => ['{{user@name}}', 'Invalid characters'],
            'contains space inside' => ['{{user name}}', 'Invalid characters'],
            'single braces' => ['{name}', 'Single braces'],
            'unbalanced opening' => ['{{name}', 'Unbalanced'],
            'unbalanced closing' => ['{name}}', 'Unbalanced'],
            'triple braces' => ['{{{name}}}', 'Too many braces'],
            'empty name' => ['{{}}', 'Empty placeholder name'],
            'wrong direction opening' => ['{name{', 'Unbalanced'],
            'wrong direction closing' => ['}name}', 'Unbalanced'],
        ];
    }

    public function test_reports_correct_line_numbers(): void
    {
        $content = "Line one\n{{invalid.placeholder}}\nLine three";
        $errors = $this->validator->validate($content);

        $this->assertCount(1, $errors);
        $this->assertSame(2, $errors[0]['line']);
    }

    public function test_reports_multiple_errors_on_same_line(): void
    {
        $content = '{{bad.one}} and {{bad.two}}';
        $errors = $this->validator->validate($content);

        $this->assertCount(2, $errors);
    }

    public function test_reports_multiple_errors_on_different_lines(): void
    {
        $content = "{{bad.one}}\n{{valid}}\n{{bad.two}}";
        $errors = $this->validator->validate($content);

        $this->assertCount(2, $errors);
        $this->assertSame(1, $errors[0]['line']);
        $this->assertSame(3, $errors[1]['line']);
    }

    public function test_error_contains_invalid_token(): void
    {
        $errors = $this->validator->validate('Value: {{user.name}}');

        $this->assertSame('{{user.name}}', $errors[0]['invalid']);
    }

    public function test_error_contains_line_content(): void
    {
        $errors = $this->validator->validate('  Value: {{user.name}}  ');

        $this->assertSame('Value: {{user.name}}', $errors[0]['content']);
    }

    public function test_does_not_report_same_pattern_twice(): void
    {
        $content = '{{bad.one}}';
        $errors = $this->validator->validate($content);

        $this->assertCount(1, $errors);
        $this->assertSame('{{bad.one}}', $errors[0]['invalid']);
    }
}
