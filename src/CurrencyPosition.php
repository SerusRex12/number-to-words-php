<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/** Where the currency name goes: right after the integer, or after the fraction. */
enum CurrencyPosition
{
    case AfterNumber;
    case End;
}
