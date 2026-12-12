<?php

declare(strict_types=1);

namespace SerusRex\NumberToWords\Tests;

use PHPUnit\Framework\TestCase;
use SerusRex\NumberToWords\AmountOutOfRangeException;
use SerusRex\NumberToWords\CurrencyPosition;
use SerusRex\NumberToWords\CurrencyWords;
use SerusRex\NumberToWords\DecimalStyle;
use SerusRex\NumberToWords\InvalidAmountException;
use SerusRex\NumberToWords\NumberToWords;
use SerusRex\NumberToWords\NumberToWordsOptions;
use SerusRex\NumberToWords\Words;

final class NumberToWordsTest extends TestCase
{
    public function testSmallNumbers(): void
    {
        $this->assertSame('Zero', NumberToWords::convert(0)->words);
        $this->assertSame('Seven', NumberToWords::convert(7)->words);
        $this->assertSame('Nineteen', NumberToWords::convert(19)->words);
        $this->assertSame('Forty Five', NumberToWords::convert(45)->words);
    }

    public function testHundredsIncludingZeroRemainder(): void
    {
        $this->assertSame('Three Hundred Forty Five', NumberToWords::convert(345)->words);
        $this->assertSame('Three Hundred', NumberToWords::convert(300)->words);
        $this->assertSame('One Hundred', NumberToWords::convert(100)->words);
    }

    public function testScaleWordIsNotDroppedWhenTheGroupBelowItIsZero(): void
    {
        $this->assertSame('One Hundred Thousand', NumberToWords::convert(100000)->words);
        $this->assertSame('One Hundred Thousand Five Hundred', NumberToWords::convert(100500)->words);
        $this->assertSame('One Hundred Twenty Million', NumberToWords::convert(120000000)->words);
        $this->assertSame('One Million One Thousand', NumberToWords::convert(1001000)->words);
    }

    public function testGoesWellPastTheOldCap(): void
    {
        $this->assertSame('One Trillion', NumberToWords::convert('1000000000000')->words);

        $maxDigits = count(Words::SCALES) * 3;
        $max = str_repeat('9', $maxDigits);
        $this->assertGreaterThan(0, strlen(NumberToWords::convert($max)->words));
    }

    public function testThrowsPastTheLargestScaleInsteadOfReturningAFakeAnswer(): void
    {
        $maxDigits = count(Words::SCALES) * 3;
        $tooBig = '1' . str_repeat('0', $maxDigits);
        $this->expectException(AmountOutOfRangeException::class);
        NumberToWords::convert($tooBig);
    }

    public function testNegativeAmountsArePrefixedAndSuppressedOnceRoundingReachesZero(): void
    {
        $this->assertSame('Negative Five Hundred', NumberToWords::convert(-500)->words);
        $this->assertSame('Zero', NumberToWords::convert('-0.001')->words);
    }

    public function testCustomNegativeWord(): void
    {
        $options = new NumberToWordsOptions(negativeWord: 'Minus');
        $this->assertSame('Minus Five', NumberToWords::convert(-5, $options)->words);
    }

    public function testInvalidInputThrowsInsteadOfProducingAWrongAnswer(): void
    {
        foreach (['abc', '', '1.2.3'] as $bad) {
            try {
                NumberToWords::convert($bad);
                $this->fail("Expected InvalidAmountException for \"{$bad}\"");
            } catch (InvalidAmountException) {
                $this->assertTrue(true);
            }
        }

        $this->expectException(InvalidAmountException::class);
        NumberToWords::convert(NAN);
    }

    public function testAcceptsThousandsSeparatedStrings(): void
    {
        $this->assertSame(
            'One Million Two Hundred Thirty Four Thousand Five Hundred Sixty Seven',
            NumberToWords::convert('1,234,567')->words,
        );
    }

    public function testCurrencyAppendsOnlyAndPluralizes(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php());
        $this->assertSame('One Hundred Pesos Only', NumberToWords::convert(100, $options)->words);
        $this->assertSame('One Peso Only', NumberToWords::convert(1, $options)->words);
    }

    public function testFractionAsSlashByDefaultWithCarry(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php());
        $result = NumberToWords::convert('100.5', $options);
        $this->assertSame('One Hundred Pesos and 50/100 Only', $result->words);
        $this->assertSame('50', $result->fraction);
    }

    public function testFractionInWordsPluralizesTheSubunit(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::Words);
        $this->assertSame('One Hundred Pesos and Fifty Centavos Only', NumberToWords::convert('100.50', $options)->words);

        $options2 = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::Words);
        $this->assertSame('One Hundred Pesos and One Centavo Only', NumberToWords::convert('100.01', $options2)->words);
    }

    public function testDecimalStyleNoneDropsTheFraction(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::None);
        $this->assertSame('One Hundred Pesos Only', NumberToWords::convert('100.99', $options)->words);
    }

    public function testAnotherCurrency(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::usd(), decimalStyle: DecimalStyle::Words);
        $this->assertSame('Two Dollars and Fifty Cents Only', NumberToWords::convert('2.50', $options)->words);
    }

    public function testFractionRoundUpCarriesIntoIntegerAndItsPluralization(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php());
        $this->assertSame('One Peso Only', NumberToWords::convert('0.999', $options)->words);
    }

    public function testCustomOrAbsentSuffix(): void
    {
        $noSuffix = new NumberToWordsOptions(currency: CurrencyWords::php(), suffix: '');
        $this->assertSame('Five Pesos', NumberToWords::convert(5, $noSuffix)->words);

        $customSuffix = new NumberToWordsOptions(currency: CurrencyWords::php(), suffix: 'Even');
        $this->assertSame('Five Pesos Even', NumberToWords::convert(5, $customSuffix)->words);
    }

    public function testCurrencyPositionEndPutsTheCurrencyAfterTheFraction(): void
    {
        $options = new NumberToWordsOptions(currency: CurrencyWords::php(), currencyPosition: CurrencyPosition::End);
        $this->assertSame(
            'One Thousand Two Hundred Thirty Four and 50/100 Pesos Only',
            NumberToWords::convert('1234.50', $options)->words,
        );
        $this->assertSame('One Thousand Pesos Only', NumberToWords::convert(1000, $options)->words);
        $this->assertSame('One and 05/100 Peso Only', NumberToWords::convert('1.05', $options)->words);
    }

    public function testCurrencyPositionEndStaysAfterTheNumberWithDecimalStyleWords(): void
    {
        $options = new NumberToWordsOptions(
            currency: CurrencyWords::usd(),
            decimalStyle: DecimalStyle::Words,
            currencyPosition: CurrencyPosition::End,
        );
        $this->assertSame('Two Dollars and Fifty Cents Only', NumberToWords::convert('2.50', $options)->words);
    }

    public function testCurrencyPositionGivesTheSameOutputInBothPositionsWithDecimalStyleNone(): void
    {
        $afterNumber = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::None, currencyPosition: CurrencyPosition::AfterNumber);
        $end = new NumberToWordsOptions(currency: CurrencyWords::php(), decimalStyle: DecimalStyle::None, currencyPosition: CurrencyPosition::End);
        $this->assertSame(NumberToWords::convert('100.99', $afterNumber)->words, NumberToWords::convert('100.99', $end)->words);
        $this->assertSame('One Hundred Pesos Only', NumberToWords::convert('100.99', $afterNumber)->words);
    }
}
