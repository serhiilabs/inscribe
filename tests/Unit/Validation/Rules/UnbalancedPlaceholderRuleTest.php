<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\UnbalancedPlaceholderRule;

class UnbalancedPlaceholderRuleTest extends TestCase
{
    private UnbalancedPlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new UnbalancedPlaceholderRule;
    }

    public function test_find_suspicious_patterns_detects_missing_closing_brace(): void
    {
        $line = 'Hello {{name}!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{{name}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_detects_missing_opening_brace(): void
    {
        $line = 'Hello {name}}!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{name}}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_ignores_balanced(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('Hello {{name}}!'));
    }

    public function test_diagnose_returns_unbalanced_message(): void
    {
        $result = $this->rule->diagnose('{{name}');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Unbalanced', $result);
    }

    public function test_diagnose_returns_null_for_balanced(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}}'));
    }
}
