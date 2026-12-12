<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/** Thrown when the amount has more digits than the largest named scale can spell out. */
final class AmountOutOfRangeException extends \RangeException
{
}
