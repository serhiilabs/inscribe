<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\TripleBracePlaceholderRule;

class TripleBracePlaceholderRuleTest extends TestCase
{
    private TripleBracePlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new TripleBracePlaceholderRule;
    }

    public function test_diagnose_detects_triple_braces(): void
    {
        $result = $this->rule->diagnose('{{{name}}}');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Too many braces', $result);
    }

    public function test_diagnose_detects_quadruple_braces(): void
    {
        $result = $this->rule->diagnose('{{{{name}}}}');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Too many braces', $result);
    }

    public function test_diagnose_returns_null_for_double_braces(): void
    {
        $this->assertNull($this->rule->diagnose('{{name}}'));
    }

    public function test_diagnose_returns_null_for_single_braces(): void
    {
        $this->assertNull($this->rule->diagnose('{name}'));
    }

    public function test_find_suspicious_patterns_detects_triple(): void
    {
        $line = 'Hello {{{name}}}!';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{{{name}}}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_ignores_double(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('Hello {{name}}!'));
    }

    public function test_find_suspicious_patterns_returns_empty_for_no_matches(): void
    {
        $this->assertEmpty($this->rule->findSuspiciousPatterns('No placeholders'));
    }
}
