<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

final class NumberToWordsOptions
{
    public function __construct(
        /** Spells out "<currency> Only" when set; omitted for a plain number. */
        public readonly ?CurrencyWords $currency = null,
        public readonly DecimalStyle $decimalStyle = DecimalStyle::Fraction,
        /** Null means "Only" when currency is set, else none. Pass '' explicitly for no suffix. */
        public readonly ?string $suffix = null,
        public readonly string $negativeWord = 'Negative',
        public readonly string $zeroWord = 'Zero',
    ) {
    }
}
