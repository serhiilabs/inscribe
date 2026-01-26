<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\WrongDirectionPlaceholderRule;

class WrongDirectionPlaceholderRuleTest extends TestCase
{
    private WrongDirectionPlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new WrongDirectionPlaceholderRule;
    }

    public function test_find_suspicious_patterns_detects_wrong_opening_direction(): void
    {
        $line = 'Hello {name{!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{name{', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_detects_wrong_closing_direction(): void
    {
        $line = 'Hello }name}!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('}name}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_ignores_correct_direction(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('Hello {{name}}!'));
    }

    public function test_diagnose_returns_unbalanced_message(): void
    {
        $result = $this->rule->diagnose('{name{');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Unbalanced', $result);
    }

    public function test_diagnose_returns_null_for_balanced(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}}'));
    }
}
