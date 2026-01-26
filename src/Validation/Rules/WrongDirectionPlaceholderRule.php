<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;
use SerhiiLabs\Inscribe\Validation\BraceBalanceDiagnoser;

final class WrongDirectionPlaceholderRule implements PlaceholderRuleInterface
{
    private const OPENING_WRONG_DIRECTION_PATTERN = '/\{[a-zA-Z_][a-zA-Z0-9_-]*\{/';

    private const CLOSING_WRONG_DIRECTION_PATTERN = '/\}[a-zA-Z_][a-zA-Z0-9_-]*\}/';

    public function findSuspiciousPatterns(string $line): array
    {
        $candidates = [];

        if (preg_match_all(self::OPENING_WRONG_DIRECTION_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        if (preg_match_all(self::CLOSING_WRONG_DIRECTION_PATTERN, $line, $matches)) {
            $candidates = array_merge($candidates, $matches[0]);
        }

        return $candidates;
    }

    public function diagnose(string $candidate): ?string
    {
        return BraceBalanceDiagnoser::diagnose($candidate);
    }
}
