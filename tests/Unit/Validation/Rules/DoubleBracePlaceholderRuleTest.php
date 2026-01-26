<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation\Rules;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\Rules\DoubleBracePlaceholderRule;

class DoubleBracePlaceholderRuleTest extends TestCase
{
    private DoubleBracePlaceholderRule $rule;

    protected function setUp(): void
    {
        $this->rule = new DoubleBracePlaceholderRule;
    }

    #[DataProvider('validPlaceholders')]
    public function test_returns_null_for_valid_placeholders(string $input): void
    {
        $this->assertNull($this->rule->diagnose($input));
    }

    public static function validPlaceholders(): array
    {
        return [
            'simple' => ['{{name}}'],
            'with underscore' => ['{{user_name}}'],
            'with hyphen' => ['{{user-name}}'],
            'starting with underscore' => ['{{_private}}'],
            'mixed' => ['{{user_name-test}}'],
        ];
    }

    #[DataProvider('invalidPlaceholders')]
    public function test_diagnoses_invalid_placeholders(string $input, string $expectedReason): void
    {
        $result = $this->rule->diagnose($input);

        $this->assertNotNull($result);
        $this->assertStringContainsString($expectedReason, $result);
    }

    public static function invalidPlaceholders(): array
    {
        return [
            'space after opening' => ['{{ name}}', 'Space after opening'],
            'space before closing' => ['{{name }}', 'Space before closing'],
            'starts with number' => ['{{123name}}', 'start with a number'],
            'starts with hyphen' => ['{{-name}}', 'start with a hyphen'],
            'contains dot' => ['{{user.name}}', 'Invalid characters'],
            'contains at' => ['{{user@name}}', 'Invalid characters'],
            'contains space' => ['{{user name}}', 'Invalid characters'],
            'empty name' => ['{{}}', 'Empty placeholder name'],
            'only spaces' => ['{{   }}', 'Space after opening'],
        ];
    }

    public function test_find_suspicious_patterns_returns_invalid_only(): void
    {
        $line = '{{valid}} and {{in.valid}} and {{also_valid}}';

        $suspicious = $this->rule->findSuspiciousPatterns($line);

        $this->assertCount(1, $suspicious);
        $this->assertSame('{{in.valid}}', $suspicious[0]);
    }

    public function test_find_suspicious_patterns_returns_empty_for_valid_line(): void
    {
        $line = '{{valid}} and {{also_valid}}';

        $this->assertEmpty($this->rule->findSuspiciousPatterns($line));
    }

    public function test_diagnose_returns_empty_name_for_spaces_only(): void
    {
        $result = $this->rule->diagnose('{{   }}');

        $this->assertNotNull($result);
        $this->assertStringContainsString('Space after opening', $result);
    }

    public function test_diagnose_returns_null_for_valid_placeholder_in_private_method(): void
    {
        $this->assertNull($this->rule->diagnose('{{valid_name}}'));
        $this->assertNull($this->rule->diagnose('{{valid-name}}'));
        $this->assertNull($this->rule->diagnose('{{_underscore}}'));
    }
}
