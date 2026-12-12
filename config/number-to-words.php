<?php

declare(strict_types=1);

use SerusRex\NumberToWords\CurrencyPosition;
use SerusRex\NumberToWords\CurrencyWords;
use SerusRex\NumberToWords\DecimalStyle;

return [
    /** Default currency for the number_to_words() helper and NumberToWordsOptions binding. Null for a plain number. */
    'currency' => CurrencyWords::php(),

    /** DecimalStyle::Fraction, Words, or None. */
    'decimal_style' => DecimalStyle::Fraction,

    /** CurrencyPosition::AfterNumber or End. */
    'currency_position' => CurrencyPosition::AfterNumber,
];
