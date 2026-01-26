<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\SpacedBracePlaceholderRule;

class SpacedBracePlaceholderRuleTest extends TestCase
{
    private SpacedBracePlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new SpacedBracePlaceholderRule;
    }

    #[DataProvider('spacedPatterns')]
    public function test_diagnose_detects_spaced_braces(string $input, string $expectedReason): void
    {
        $result = $this->rule->diagnose($input);

        $this->assertNotNull($result);
        $this->assertStringContainsString($expectedReason, $result);
    }

    public static function spacedPatterns(): array
    {
        return [
            'space between opening' => ['{ {name}}', 'Space between opening'],
            'space between closing' => ['{{name} }', 'Space between closing'],
            'multiple spaces opening' => ['{  {name}}', 'Space between opening'],
            'multiple spaces closing' => ['{{name}  }', 'Space between closing'],
        ];
    }

    public function test_diagnose_returns_null_for_valid_braces(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}}'));
    }

    public function test_diagnose_returns_null_for_unmatched_pattern(): void
    {
        $this->assertNull($this->rule->diagnose('{name}'));
    }

    public function test_find_suspicious_patterns_detects_spaced_opening(): void
    {
        $line = 'Hello { {name}}!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertNotEmpty($suspicious);
        $this->assertStringContainsString('{ {name}}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_detects_spaced_closing(): void
    {
        $line = 'Hello {{name} }!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertNotEmpty($suspicious);
        $this->assertStringContainsString('{{name} }', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_returns_empty_for_valid(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('Hello {{name}}!'));
    }
}
