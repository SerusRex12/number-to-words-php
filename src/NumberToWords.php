<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

/**
 * Spells out a number or currency amount in English words.
 *
 * Accepts int, float, or string (so large/precise amounts aren't limited by
 * float precision); thousands commas in a string are ignored. Throws
 * InvalidAmountException on anything that is not a valid amount, and
 * AmountOutOfRangeException past the largest named scale (see Words::SCALES)
 * — never a silent wrong answer.
 */
final class NumberToWords
{
    public static function convert(int|float|string $value, ?NumberToWordsOptions $options = null): NumberToWordsResult
    {
        $options ??= new NumberToWordsOptions();
        ['negative' => $negative, 'integer' => $integer, 'fraction' => $fraction] = Parser::parseAmount($value);

        $integerWords = $integer === '0' ? $options->zeroWord : Words::toTitleCase(Words::integerToWords($integer));
        $suffix = $options->suffix ?? ($options->currency !== null ? 'Only' : '');

        // Words already names the subunit, so the currency can only go after the integer.
        $currencyAfterNumber = $options->currency !== null
            && ($options->currencyPosition === CurrencyPosition::AfterNumber || $options->decimalStyle === DecimalStyle::Words);

        $parts = [];
        if ($negative) {
            $parts[] = $options->negativeWord;
        }
        $parts[] = $integerWords;
        if ($currencyAfterNumber) {
            $parts[] = self::pluralize($integer, $options->currency, false);
        }

        $fractionNum = (int) $fraction;
        if ($fractionNum > 0 && $options->decimalStyle !== DecimalStyle::None) {
            $parts[] = 'and';
            if ($options->decimalStyle === DecimalStyle::Fraction) {
                $parts[] = "{$fraction}/100";
            } else {
                $parts[] = Words::toTitleCase(Words::integerToWords((string) $fractionNum));
                if ($options->currency !== null) {
                    $parts[] = self::pluralize((string) $fractionNum, $options->currency, true);
                }
            }
        }
        if ($options->currency !== null && !$currencyAfterNumber) {
            $parts[] = self::pluralize($integer, $options->currency, false);
        }
        if ($suffix !== '') {
            $parts[] = $suffix;
        }

        return new NumberToWordsResult(implode(' ', $parts), $negative, $integer, $fraction);
    }

    private static function pluralize(string $digits, CurrencyWords $currency, bool $subunit): string
    {
        $isOne = $digits === '1';
        if (!$subunit) {
            return $isOne ? $currency->singular : $currency->plural;
        }
        return $isOne
            ? ($currency->subunitSingular ?? $currency->subunitPlural ?? '')
            : ($currency->subunitPlural ?? $currency->subunitSingular ?? '');
    }
}
