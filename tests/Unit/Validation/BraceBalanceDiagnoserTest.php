<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Validation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Validation\BraceBalanceDiagnoser;

class BraceBalanceDiagnoserTest extends TestCase
{
    #[DataProvider('unbalancedBraces')]
    public function test_diagnoses_unbalanced_braces(string $input, string $expectedMessage): void
    {
        $result = BraceBalanceDiagnoser::diagnose($input);

        $this->assertNotNull($result);
        $this->assertStringContainsString($expectedMessage, $result);
    }

    public static function unbalancedBraces(): array
    {
        return [
            'more opening' => ['{{name}', '2 opening, 1 closing'],
            'more closing' => ['{name}}', '1 opening, 2 closing'],
            'triple opening' => ['{{{name}}', '3 opening, 2 closing'],
            'triple closing' => ['{{name}}}', '2 opening, 3 closing'],
        ];
    }

    #[DataProvider('balancedBraces')]
    public function test_returns_null_for_balanced_braces(string $input): void
    {
        $this->assertNull(BraceBalanceDiagnoser::diagnose($input));
    }

    public static function balancedBraces(): array
    {
        return [
            'double braces' => ['{{name}}'],
            'single braces' => ['{name}'],
            'triple braces' => ['{{{name}}}'],
            'no braces' => ['name'],
        ];
    }
}
