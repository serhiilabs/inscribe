<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use SerhiiLabs\Inscribe\Contracts\PlaceholderRuleInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateValidatorInterface;
use SerhiiLabs\Inscribe\Validation\Rules\DoubleBracePlaceholderRule;
use SerhiiLabs\Inscribe\Validation\Rules\SingleBracePlaceholderRule;
use SerhiiLabs\Inscribe\Validation\Rules\SpacedBracePlaceholderRule;
use SerhiiLabs\Inscribe\Validation\Rules\TripleBracePlaceholderRule;
use SerhiiLabs\Inscribe\Validation\Rules\UnbalancedPlaceholderRule;
use SerhiiLabs\Inscribe\Validation\Rules\WrongDirectionPlaceholderRule;

final class TemplateValidator implements TemplateValidatorInterface
{
    /** @var list<PlaceholderRuleInterface>|null */
    private ?array $rules;

    /**
     * @param  list<PlaceholderRuleInterface>|null  $rules
     */
    public function __construct(?array $rules = null)
    {
        $this->rules = $rules;
    }

    /**
     * @return array<int, array{line: int, content: string, invalid: string, reason: string}>
     */
    public function validate(string $content): array
    {
        $errors = [];
        $lines = explode("\n", $content);

        foreach ($lines as $lineNumber => $line) {
            $lineErrors = $this->validateLine($line, $lineNumber + 1);
            $errors = array_merge($errors, $lineErrors);
        }

        return $errors;
    }

    /**
     * @return list<PlaceholderRuleInterface>
     */
    private function getRules(): array
    {
        return $this->rules ??= $this->defaultRules();
    }

    /**
     * @return list<PlaceholderRuleInterface>
     */
    private function defaultRules(): array
    {
        return [
            new DoubleBracePlaceholderRule,
            new SingleBracePlaceholderRule,
            new SpacedBracePlaceholderRule,
            new UnbalancedPlaceholderRule,
            new TripleBracePlaceholderRule,
            new WrongDirectionPlaceholderRule,
        ];
    }

    /**
     * @return array<int, array{line: int, content: string, invalid: string, reason: string}>
     */
    private function validateLine(string $line, int $lineNumber): array
    {
        $errors = [];
        $reportedPatterns = [];

        foreach ($this->getRules() as $rule) {
            $suspiciousPatterns = $rule->findSuspiciousPatterns($line);

            foreach ($suspiciousPatterns as $pattern) {
                if (isset($reportedPatterns[$pattern])) {
                    continue;
                }

                $reason = $rule->diagnose($pattern);

                if ($reason !== null) {
                    $errors[] = [
                        'line' => $lineNumber,
                        'content' => trim($line),
                        'invalid' => $pattern,
                        'reason' => $reason,
                    ];
                    $reportedPatterns[$pattern] = true;
                }
            }
        }

        return $errors;
    }
}
