<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

final class NumberToWordsOptions
{
    public function __construct(
        /** Spells out "<currency> Only" when set; omitted for a plain number. */
        public readonly ?CurrencyWords $currency = null,
        public readonly DecimalStyle $decimalStyle = DecimalStyle::Fraction,
        /**
         * AfterNumber (default): "Four Pesos and 50/100 Only". End: "Four and
         * 50/100 Pesos Only". Forced to AfterNumber when decimalStyle is
         * Words (the subunit already names the currency); with None both
         * positions give the same output.
         */
        public readonly CurrencyPosition $currencyPosition = CurrencyPosition::AfterNumber,
        /** Null means "Only" when currency is set, else none. Pass '' explicitly for no suffix. */
        public readonly ?string $suffix = null,
        public readonly string $negativeWord = 'Negative',
        public readonly string $zeroWord = 'Zero',
    ) {
    }
}
