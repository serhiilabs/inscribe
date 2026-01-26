<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\SingleBracePlaceholderRule;

class SingleBracePlaceholderRuleTest extends TestCase
{
    private SingleBracePlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new SingleBracePlaceholderRule;
    }

    public function test_diagnose_returns_message_for_single_braces(): void
    {
        $result = $this->rule->diagnose('{name}');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Single braces', $result);
        $this->assertStringContainsString('{{name}}', $result);
    }

    public function test_diagnose_returns_null_for_double_braces(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}}'));
    }

    public function test_diagnose_returns_null_for_unbalanced_braces(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}'));
        $this->assertNull($this->rule->diagnose('{name}}'));
    }

    public function test_find_suspicious_patterns_detects_single_braces(): void
    {
        $line = 'Hello {name}, welcome!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{name}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_ignores_double_braces(): void
    {
        $line = 'Hello {{name}}, welcome!';

        $this->assertEmpty($this->rule->findSuspiciousPatterns($line));
    }

    public function test_find_suspicious_patterns_returns_empty_for_no_matches(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('No placeholders here'));
    }
}
