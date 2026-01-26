<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Validation\Rules;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;

final class DoubleBracePlaceholderRule implements PlaceholderRuleInterface
{
    private const VALID_PATTERN = '/^\{\{[a-zA-Z_][a-zA-Z0-9_-]*\}\}$/';

    private const CANDIDATE_PATTERN = '/\{\{[^{}]*\}\}/';

    private const SPACE_AFTER_OPENING_PATTERN = '/\{\{\s/';

    private const SPACE_BEFORE_CLOSING_PATTERN = '/\s\}\}/';

    private const NAME_EXTRACT_PATTERN = '/\{\{(.*)\}\}/';

    private const STARTS_WITH_DIGIT_PATTERN = '/^\d/';

    private const STARTS_WITH_HYPHEN_PATTERN = '/^-/';

    private const INVALID_CHARS_PATTERN = '/[^a-zA-Z0-9_-]/';

    public function findSuspiciousPatterns(string $line): array
    {
        if (preg_match_all(self::CANDIDATE_PATTERN, $line, $matches)) {
            return array_values(array_filter($matches[0], fn (string $match) => ! $this->isValid($match)));
        }

        return [];
    }

    public function diagnose(string $candidate): ?string
    {
        if ($this->isValid($candidate)) {
            return null;
        }

        return $this->diagnoseWhitespaceIssues($candidate)
            ?? $this->diagnosePlaceholderName($candidate)
            ?? 'Invalid placeholder syntax';
    }

    private function isValid(string $candidate): bool
    {
        return preg_match(self::VALID_PATTERN, $candidate) === 1;
    }

    private function diagnoseWhitespaceIssues(string $candidate): ?string
    {
        if (preg_match(self::SPACE_AFTER_OPENING_PATTERN, $candidate)) {
            return 'Space after opening braces';
        }

        if (preg_match(self::SPACE_BEFORE_CLOSING_PATTERN, $candidate)) {
            return 'Space before closing braces';
        }

        return null;
    }

    private function diagnosePlaceholderName(string $candidate): ?string
    {
        if (! preg_match(self::NAME_EXTRACT_PATTERN, $candidate, $matches)) {
            return null;
        }

        $placeholderName = $matches[1];

        if (trim($placeholderName) === '') {
            return 'Empty placeholder name';
        }

        if (preg_match(self::STARTS_WITH_DIGIT_PATTERN, $placeholderName)) {
            return 'Name cannot start with a number';
        }

        if (preg_match(self::STARTS_WITH_HYPHEN_PATTERN, $placeholderName)) {
            return 'Name cannot start with a hyphen';
        }

        if (preg_match(self::INVALID_CHARS_PATTERN, $placeholderName)) {
            return 'Invalid characters in name';
        }

        return null;
    }
}
