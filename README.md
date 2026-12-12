# number-to-words

[![Buy Me A Coffee](https://img.shields.io/badge/Buy%20Me%20A%20Coffee-ffdd00?style=flat&logo=buy-me-a-coffee&logoColor=black)](https://buymeacoffee.com/serusrex12)

Spells out numbers and currency amounts in English words — for payroll, invoices, and checks.

- No practical size limit: grouped by thousands (thousand, million, billion, ... up to decillion), not a hardcoded case per digit count.
- Negative numbers, and zero, spelled out correctly.
- Configurable currency (name, singular/plural) — ships with Peso and Dollar presets.
- Configurable decimal: words ("and Fifty Centavos"), a fraction ("and 50/100"), or none.
- Throws on invalid input or a number past the largest named scale — never a silently wrong sentence.
- Accepts a string for the amount, so precision isn't limited by `int`/`float` size.
- Optional Laravel service provider and `number_to_words()` helper; the core class has no framework dependency.

## Install

```bash
composer require serusrex/number-to-words
```

## Plain PHP

```php
use SerusRex\NumberToWords\NumberToWords;
use SerusRex\NumberToWords\NumberToWordsOptions;
use SerusRex\NumberToWords\CurrencyWords;
use SerusRex\NumberToWords\DecimalStyle;

NumberToWords::convert(100)->words;
// "One Hundred"

$options = new NumberToWordsOptions(currency: CurrencyWords::php());
NumberToWords::convert('1,234.50', $options)->words;
// "One Thousand Two Hundred Thirty Four Pesos and 50/100 Only"

$options = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::Words);
NumberToWords::convert('1234.50', $options)->words;
// "One Thousand Two Hundred Thirty Four Pesos and Fifty Centavos Only"

$options = new NumberToWordsOptions(currency: CurrencyWords::usd(), decimalStyle: DecimalStyle::None);
NumberToWords::convert(-5, $options)->words;
// "Negative Five Dollars Only"
```

### Options (`NumberToWordsOptions`)

| Option | Default | |
|---|---|---|
| `currency` | `null` | `CurrencyWords`: singular/plural + an optional subunit. Omit for a plain number, no "Only". |
| `decimalStyle` | `DecimalStyle::Fraction` | `Fraction` \| `Words` \| `None` |
| `currencyPosition` | `CurrencyPosition::AfterNumber` | `AfterNumber`: "Four Pesos and 50/100 Only". `End`: "Four and 50/100 Pesos Only". Forced to `AfterNumber` when `decimalStyle` is `Words` (the subunit already names the currency); with `None` both give the same output. |
| `suffix` | `null` (= `'Only'` when `currency` is set, else none) | Pass `''` to drop it even with a currency. |
| `negativeWord` | `'Negative'` | |
| `zeroWord` | `'Zero'` | |

The amount can be an `int`, `float`, or `string` (commas allowed); the fraction is always rounded to 2 digits, carrying into the integer part (`"0.999"` → `"One"`, not `"Zero and 100/100"`).

Numbers with more digits than the largest named scale (`decillion`, 36 digits) throw `AmountOutOfRangeException`; anything that isn't a valid amount (`"abc"`, `NAN`, `INF`) throws `InvalidAmountException`.

## Laravel

The service provider and `config/number-to-words.php` are auto-discovered — nothing to register by hand. Publish the config to change the app-wide default currency/decimal style:

```bash
php artisan vendor:publish --tag=number-to-words-config
```

```php
number_to_words($netPay);
// uses config/number-to-words.php's defaults

number_to_words($netPay, new \SerusRex\NumberToWords\NumberToWordsOptions(
    currency: \SerusRex\NumberToWords\CurrencyWords::php(),
    decimalStyle: \SerusRex\NumberToWords\DecimalStyle::Words,
));
```

`illuminate/support` is not required to use the plain `NumberToWords` class — only for the service provider and the `number_to_words()` helper's config lookup (the helper itself works standalone too, it just skips the config default outside Laravel).
