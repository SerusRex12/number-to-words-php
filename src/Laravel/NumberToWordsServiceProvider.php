<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords\Laravel;

use Illuminate\Support\ServiceProvider;
use SerusRex\NumberToWords\NumberToWordsOptions;

/**
 * Optional: only loaded by Laravel's package auto-discovery, so plain PHP
 * use of this library never needs illuminate/support installed.
 */
final class NumberToWordsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/number-to-words.php', 'number-to-words');

        $this->app->bind(NumberToWordsOptions::class, function ($app) {
            $config = $app['config']->get('number-to-words', []);
            return new NumberToWordsOptions(
                currency: $config['currency'] ?? null,
                decimalStyle: $config['decimal_style'] ?? \SerusRex\NumberToWords\DecimalStyle::Fraction,
                currencyPosition: $config['currency_position'] ?? \SerusRex\NumberToWords\CurrencyPosition::AfterNumber,
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/number-to-words.php' => config_path('number-to-words.php'),
        ], 'number-to-words-config');
    }
}
