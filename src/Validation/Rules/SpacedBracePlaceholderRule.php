<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;

final class SpacedBracePlaceholderRule implements PlaceholderRuleInterface
{
    private const SPACED_OPENING_PATTERN = '/\{\s+\{[^{}]*\}\}/';

    private const SPACED_CLOSING_PATTERN = '/\{\{[^{}]*\}\s+\}/';

    private const DIAGNOSE_OPENING_PATTERN = '/\{\s+\{/';

    private const DIAGNOSE_CLOSING_PATTERN = '/\}\s+\}/';

    public function findSuspiciousPatterns(string $line): array
    {
        $candidates = [];

        if (preg_match_all(self::SPACED_OPENING_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        if (preg_match_all(self::SPACED_CLOSING_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        return $candidates;
    }

    public function diagnose(string $candidate): ?string
    {
        if (preg_match(self::DIAGNOSE_OPENING_PATTERN, $candidate)) {
            return 'Space between opening braces';
        }

        if (preg_match(self::DIAGNOSE_CLOSING_PATTERN, $candidate)) {
            return 'Space between closing braces';
        }

        return null;
    }
}
