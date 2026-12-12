<?php

declare(strict_types=1);

use SerusRex\NumberToWords\NumberToWords;
use SerusRex\NumberToWords\NumberToWordsOptions;
use SerusRex\NumberToWords\NumberToWordsResult;

if (!function_exists('number_to_words')) {
    /**
     * number_to_words($amount) uses the app's bound NumberToWordsOptions
     * (see config/number-to-words.php) when running inside Laravel;
     * pass $options to override it either way.
     */
    function number_to_words(int|float|string $value, ?NumberToWordsOptions $options = null): NumberToWordsResult
    {
        if ($options === null && function_exists('app') && app()->bound(NumberToWordsOptions::class)) {
            $options = app(NumberToWordsOptions::class);
        }
        return NumberToWords::convert($value, $options);
    }
}
