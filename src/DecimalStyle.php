<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/** How the fraction (centavos/cents) is rendered. */
enum DecimalStyle
{
    /** "and 50/100" (default). */
    case Fraction;
    /** "and Fifty Centavos". */
    case Words;
    /** Drop the fraction entirely. */
    case None;
}
