<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;

final class SingleBracePlaceholderRule implements PlaceholderRuleInterface
{
    private const PATTERN = '/(?<!\{)\{[a-zA-Z_][a-zA-Z0-9_-]*\}(?!\})/';

    public function findSuspiciousPatterns(string $line): array
    {
        if (preg_match_all(self::PATTERN, $line, $matches)) {
            return $matches[0];
        }

        return [];
    }

    public function diagnose(string $candidate): ?string
    {
        $openCount = substr_count($candidate, '{');
        $closeCount = substr_count($candidate, '}');

        if ($openCount === 1 && $closeCount === 1) {
            return 'Single braces - use {{name}} not {name}';
        }

        return null;
    }
}
