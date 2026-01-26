<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;
use SerhiiLabs\Inscribe\Validation\BraceBalanceDiagnoser;

final class UnbalancedPlaceholderRule implements PlaceholderRuleInterface
{
    private const MISSING_CLOSING_BRACE_PATTERN = '/\{\{[a-zA-Z_][a-zA-Z0-9_-]*\}(?!\})/';

    private const MISSING_OPENING_BRACE_PATTERN = '/(?<!\{)\{[a-zA-Z_][a-zA-Z0-9_-]*\}\}/';

    public function findSuspiciousPatterns(string $line): array
    {
        $candidates = [];

        if (preg_match_all(self::MISSING_CLOSING_BRACE_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        if (preg_match_all(self::MISSING_OPENING_BRACE_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        return $candidates;
    }

    public function diagnose(string $candidate): ?string
    {
        return BraceBalanceDiagnoser::diagnose($candidate);
    }
}
