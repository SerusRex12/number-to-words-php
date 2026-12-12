<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/**
 * Parses a currency-shaped amount into its sign, integer digits (a plain
 * digit string, so there's no size limit), and a 2-digit fraction. Works
 * entirely on strings: no int/float arithmetic on the integer part, so a
 * 50-digit payroll amount is exactly as safe as a 2-digit one.
 */
final class Parser
{
    private const PATTERN = '/^-?\d[\d,]*(\.\d+)?$/';

    /** @return array{negative: bool, integer: string, fraction: string} */
    public static function parseAmount(int|float|string $value): array
    {
        if (is_int($value)) {
            return self::parseAmount((string) $value);
        }
        if (is_float($value)) {
            if (!is_finite($value)) {
                $label = is_nan($value) ? 'NAN' : ($value > 0 ? 'INF' : '-INF');
                throw new InvalidAmountException("numberToWords: not a finite number ({$label}).");
            }
            return self::parseAmount(sprintf('%.10f', $value));
        }

        $trimmed = trim($value);
        if (!preg_match(self::PATTERN, $trimmed)) {
            throw new InvalidAmountException("numberToWords: \"{$value}\" is not a valid amount.");
        }

        $negative = str_starts_with($trimmed, '-');
        $unsigned = str_replace(',', '', $negative ? substr($trimmed, 1) : $trimmed);
        $parts = explode('.', $unsigned, 2);
        $integer = self::stripLeadingZeros($parts[0] === '' ? '0' : $parts[0]);
        $fracPart = $parts[1] ?? '';

        // Round the fraction to exactly 2 digits, carrying a round-up to 100 into the integer.
        $fracDigits = substr($fracPart . '00', 0, 3);
        $fraction = (int) round(((int) $fracDigits) / 10);
        if ($fraction >= 100) {
            $fraction -= 100;
            $integer = self::incrementDigits($integer);
        }

        return [
            'negative' => $negative && ($integer !== '0' || $fraction !== 0),
            'integer' => $integer,
            'fraction' => str_pad((string) $fraction, 2, '0', STR_PAD_LEFT),
        ];
    }

    private static function stripLeadingZeros(string $digits): string
    {
        $stripped = ltrim($digits, '0');
        return $stripped === '' ? '0' : $stripped;
    }

    /** Adds 1 to a non-negative decimal digit string, e.g. "999" -> "1000". */
    private static function incrementDigits(string $digits): string
    {
        $chars = str_split($digits);
        for ($i = count($chars) - 1; $i >= 0; $i--) {
            if ($chars[$i] !== '9') {
                $chars[$i] = (string) ((int) $chars[$i] + 1);
                return implode('', $chars);
            }
            $chars[$i] = '0';
        }
        return '1' . implode('', $chars);
    }
}
