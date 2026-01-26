<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;

final class TripleBracePlaceholderRule implements PlaceholderRuleInterface
{
    private const PATTERN = '/\{{3,}[^{}]*\}{3,}/';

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

        if ($openCount > 2) {
            return 'Too many braces - use exactly {{name}}';
        }

        return null;
    }
}
