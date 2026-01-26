<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Formatters;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Formatters\ValidationErrorFormatter;

class ValidationErrorFormatterTest extends TestCase
{
    private ValidationErrorFormatter $formatter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->formatter = new ValidationErrorFormatter;
    }

    #[Test]
    public function it_formats_empty_errors(): void
    {
        $errors = collect([]);

        $result = $this->formatter->format($errors);

        $this->assertTrue($result->isEmpty());
    }

    #[Test]
    public function it_formats_single_template_errors(): void
    {
        $errors = collect([
            'my-template' => [
                [
                    'line' => 5,
                    'content' => 'Hello {{name}',
                    'invalid' => '{{name}',
                    'reason' => 'Unbalanced braces',
                ],
            ],
        ]);

        $result = $this->formatter->format($errors);

        $this->assertCount(5, $result);
        $this->assertStringContainsString('my-template', $result->get(1));
        $this->assertStringContainsString('Line 5', $result->get(2));
        $this->assertStringContainsString('{{name}', $result->get(3));
    }

    #[Test]
    public function it_formats_multiple_template_errors(): void
    {
        $errors = collect([
            'first' => [
                [
                    'line' => 1,
                    'content' => 'Error 1',
                    'invalid' => '{bad}',
                    'reason' => 'Reason 1',
                ],
            ],
            'second' => [
                [
                    'line' => 2,
                    'content' => 'Error 2',
                    'invalid' => '{{bad',
                    'reason' => 'Reason 2',
                ],
            ],
        ]);

        $result = $this->formatter->format($errors);

        $lines = $result->all();
        $combined = implode("\n", $lines);

        $this->assertStringContainsString('first', $combined);
        $this->assertStringContainsString('second', $combined);
        $this->assertStringContainsString('Line 1', $combined);
        $this->assertStringContainsString('Line 2', $combined);
    }

    #[Test]
    public function it_formats_multiple_errors_per_template(): void
    {
        $errors = collect([
            'my-template' => [
                [
                    'line' => 1,
                    'content' => 'First error',
                    'invalid' => '{first}',
                    'reason' => 'First reason',
                ],
                [
                    'line' => 5,
                    'content' => 'Second error',
                    'invalid' => '{second}',
                    'reason' => 'Second reason',
                ],
            ],
        ]);

        $result = $this->formatter->format($errors);

        $lines = $result->all();
        $combined = implode("\n", $lines);

        $this->assertStringContainsString('Line 1', $combined);
        $this->assertStringContainsString('Line 5', $combined);
        $this->assertStringContainsString('First reason', $combined);
        $this->assertStringContainsString('Second reason', $combined);
    }
}
