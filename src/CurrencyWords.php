<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/** Singular/plural names for a currency and its subunit (e.g. peso/pesos, centavo/centavos). */
final class CurrencyWords
{
    public function __construct(
        public readonly string $singular,
        public readonly string $plural,
        public readonly ?string $subunitSingular = null,
        public readonly ?string $subunitPlural = null,
    ) {
    }

    public static function php(): self
    {
        return new self('Peso', 'Pesos', 'Centavo', 'Centavos');
    }

    public static function usd(): self
    {
        return new self('Dollar', 'Dollars', 'Cent', 'Cents');
    }
}
