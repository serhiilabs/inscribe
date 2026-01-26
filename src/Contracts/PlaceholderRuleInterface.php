<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Contracts;

interface PlaceholderRuleInterface
{
    /**
     * Find suspicious patterns that might be invalid placeholders.
     *
     * @return list<string>
     */
    public function findSuspiciousPatterns(string $line): array;

    /**
     * Diagnose the issue with a candidate placeholder.
     * Returns null if the candidate is valid according to this rule.
     */
    public function diagnose(string $candidate): ?string;
}
