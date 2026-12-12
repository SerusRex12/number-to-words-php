<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/** Thrown when the input is not a valid amount at all (not a silent wrong answer). */
final class InvalidAmountException extends \InvalidArgumentException
{
}
