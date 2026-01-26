<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe;

use InvalidArgumentException;
use SerhiiLabs\Inscribe\Contracts\TemplateCompilerInterface;
use SerhiiLabs\Inscribe\Exceptions\UnboundPlaceholderException;
use Stringable;

final class TemplateCompiler implements TemplateCompilerInterface
{
    private const PLACEHOLDER_PATTERN = '/\{\{([a-zA-Z_][a-zA-Z0-9_-]*)\}\}/';

    /**
     * @param  array<string, mixed>  $variables
     *
     * @throws UnboundPlaceholderException
     * @throws InvalidArgumentException
     */
    public function compile(string $template, array $variables): string
    {
        $missing = $this->findMissingPlaceholders($template, $variables);

        if ($missing !== []) {
            throw new UnboundPlaceholderException($missing);
        }

        $result = preg_replace_callback(
            self::PLACEHOLDER_PATTERN,
            fn (array $matches): string => $this->valueToString($matches[1], $variables[$matches[1]]),
            $template
        );

        return $result ?? $template;
    }

    /**
     * @param  array<string, mixed>  $variables
     * @return list<string>
     */
    private function findMissingPlaceholders(string $template, array $variables): array
    {
        preg_match_all(self::PLACEHOLDER_PATTERN, $template, $matches);

        $placeholders = array_unique($matches[1]);

        return array_values(array_filter(
            $placeholders,
            fn (string $name): bool => ! array_key_exists($name, $variables)
        ));
    }

    /**
     * @throws InvalidArgumentException
     */
    private function valueToString(string $placeholder, mixed $value): string
    {
        if (is_array($value)) {
            throw new InvalidArgumentException(
                "Placeholder '$placeholder' value cannot be an array"
            );
        }

        if (is_object($value) && ! $value instanceof Stringable) {
            throw new InvalidArgumentException(
                "Placeholder '$placeholder' value must be stringable"
            );
        }

        return (string) $value;
    }
}
