<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords;

final class Words
{
    private const ONES_AND_TEENS = [
        '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
        'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen',
        'seventeen', 'eighteen', 'nineteen',
    ];
    private const TENS = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

    /** Scale names, index = group position counted in groups of 3 digits from the ones group. */
    public const SCALES = [
        '', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion',
        'sextillion', 'septillion', 'octillion', 'nonillion', 'decillion',
    ];

    private static function twoDigitWords(int $n): string
    {
        if ($n < 20) {
            return self::ONES_AND_TEENS[$n];
        }
        $tens = intdiv($n, 10);
        $ones = $n % 10;
        return $ones ? self::TENS[$tens] . ' ' . self::ONES_AND_TEENS[$ones] : self::TENS[$tens];
    }

    private static function threeDigitWords(int $n): string
    {
        $hundreds = intdiv($n, 100);
        $rest = $n % 100;
        $parts = [];
        if ($hundreds) {
            $parts[] = self::ONES_AND_TEENS[$hundreds];
            $parts[] = 'hundred';
        }
        if ($rest) {
            $parts[] = self::twoDigitWords($rest);
        }
        return implode(' ', $parts);
    }

    /**
     * Spells out a non-negative integer given as a plain digit string,
     * grouped in thousands using SCALES. Throws AmountOutOfRangeException
     * past the largest named scale.
     */
    public static function integerToWords(string $digits): string
    {
        if ($digits === '0') {
            return 'zero';
        }

        $maxDigits = count(self::SCALES) * 3;
        if (strlen($digits) > $maxDigits) {
            $largest = self::SCALES[count(self::SCALES) - 1];
            throw new AmountOutOfRangeException("{$digits} has no name past \"{$largest}\".");
        }

        $groups = [];
        for ($end = strlen($digits); $end > 0; $end -= 3) {
            $start = max(0, $end - 3);
            $groups[] = (int) substr($digits, $start, $end - $start);
        }

        $parts = [];
        for ($i = count($groups) - 1; $i >= 0; $i--) {
            $g = $groups[$i];
            if ($g === 0) {
                continue;
            }
            $scale = self::SCALES[$i];
            $parts[] = $scale !== '' ? self::threeDigitWords($g) . ' ' . $scale : self::threeDigitWords($g);
        }
        return implode(' ', $parts);
    }

    /** Title-cases a words phrase ("one hundred" -> "One Hundred"). */
    public static function toTitleCase(string $input): string
    {
        return implode(' ', array_map(
            static fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)) . mb_strtolower(mb_substr($word, 1)),
            explode(' ', $input),
        ));
    }
}
