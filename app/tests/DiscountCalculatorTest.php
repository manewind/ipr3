<?php

declare(strict_types=1);

namespace App\Tests;

use App\DiscountCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DiscountCalculatorTest extends TestCase
{
    private DiscountCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new DiscountCalculator();
    }

    public function testCalculateAppliesPercentageDiscount(): void
    {
        $result = $this->calculator->calculate(200, 15);

        $this->assertSame(170.0, $result);
    }

    public function testCalculateZeroPercentKeepsOriginalPrice(): void
    {
        $result = $this->calculator->calculate(99.99, 0);

        $this->assertSame(99.99, $result);
    }

    public function testCalculateHundredPercentReturnsZero(): void
    {
        $result = $this->calculator->calculate(50, 100);

        $this->assertSame(0.0, $result);
    }

    public function testCalculateRoundsToTwoDecimals(): void
    {
        $result = $this->calculator->calculate(99.99, 5);

        $this->assertSame(94.99, $result);
    }

    public function testCalculateThrowsOnNegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(-10, 10);
    }

    public function testCalculateThrowsOnNegativePercent(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(100, -1);
    }

    public function testCalculateThrowsOnPercentAboveHundred(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(100, 150);
    }

    public function testApplyCouponUsesFixedRules(): void
    {
        $result = $this->calculator->applyCoupon(120, 'SUMMER10');

        $this->assertSame(108.0, $result);
    }

    public function testApplyCouponIsCaseInsensitive(): void
    {
        $result = $this->calculator->applyCoupon(200, 'vip20');

        $this->assertSame(160.0, $result);
    }

    public function testApplyCouponThrowsOnUnknownCode(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyCoupon(50, 'BLACKFRIDAY');
    }

    public function testApplyCouponThrowsOnEmptyCode(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyCoupon(50, '   ');
    }
}
