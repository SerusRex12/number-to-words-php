<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

final class NumberToWordsResult
{
    public function __construct(
        /** The full phrase, e.g. "One Hundred Pesos and 50/100 Only". */
        public readonly string $words,
        public readonly bool $negative,
        /** Decimal digit string, e.g. "100" (no size limit, so not a plain int). */
        public readonly string $integer,
        /** Exactly 2 digits, e.g. "50". */
        public readonly string $fraction,
    ) {
    }

    public function __toString(): string
    {
        return $this->words;
    }
}
