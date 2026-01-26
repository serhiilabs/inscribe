<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Formatters;

use Illuminate\Support\Collection;

final class ValidationErrorFormatter
{
    /**
     * @param  Collection<string, array<int, array{line: int, content: string, invalid: string, reason: string}>>  $errorsByTemplate
     * @return Collection<int, string>
     */
    public function format(Collection $errorsByTemplate): Collection
    {
        $lines = collect();

        foreach ($errorsByTemplate as $templateName => $errors) {
            $lines = $lines->merge($this->formatTemplateErrors($templateName, $errors));
        }

        return $lines;
    }

    /**
     * @param  array<int, array{line: int, content: string, invalid: string, reason: string}>  $errors
     * @return array<int, string>
     */
    private function formatTemplateErrors(string $templateName, array $errors): array
    {
        $lines = [];
        $lines[] = '';
        $lines[] = "<error> $templateName </error>";

        foreach ($errors as $error) {
            $lines[] = "  <fg=yellow>Line {$error['line']}:</> {$error['reason']}";
            $lines[] = "    <fg=gray>Found:</> <fg=red>{$error['invalid']}</>";
            $lines[] = "    <fg=gray>In:</> {$error['content']}";
        }

        return $lines;
    }
}
