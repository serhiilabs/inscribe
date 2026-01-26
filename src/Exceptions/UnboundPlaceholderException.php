<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Exceptions;

final class UnboundPlaceholderException extends InscribeException
{
    /**
     * @param  non-empty-array<int, string>  $placeholders
     */
    public function __construct(
        private readonly array $placeholders,
    ) {
        parent::__construct($this->formatMessage());
    }

    /**
     * @return non-empty-array<int, string>
     */
    public function getPlaceholders(): array
    {
        return $this->placeholders;
    }

    private function formatMessage(): string
    {
        $formatted = implode("', '", $this->placeholders);
        $word = count($this->placeholders) === 1 ? 'placeholder' : 'placeholders';

        return "Unbound $word '$formatted' - no value provided in context";
    }
}
