<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation;

final class BraceBalanceDiagnoser
{
    public static function diagnose(string $candidate): ?string
    {
        $openCount = substr_count($candidate, '{');
        $closeCount = substr_count($candidate, '}');

        if ($openCount !== $closeCount) {
            return "Unbalanced braces: $openCount opening, $closeCount closing";
        }

        return null;
    }
}
