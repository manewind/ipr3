<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class DiscountCalculator
{
    private const COUPONS = [
        'SUMMER10' => 10.0,
        'VIP20' => 20.0,
        'WELCOME5' => 5.0,
    ];

    public function calculate(float $price, float $discountPercent): float
    {
        $this->assertValidPrice($price);
        $this->assertValidPercent($discountPercent);

        $discounted = $price - ($price * ($discountPercent / 100));

        return round($discounted, 2);
    }

    public function applyCoupon(float $price, string $couponCode): float
    {
        $this->assertValidPrice($price);

        $normalizedCode = strtoupper(trim($couponCode));
        if ($normalizedCode === '') {
            throw new InvalidArgumentException('Coupon code must not be empty.');
        }

        if (!array_key_exists($normalizedCode, self::COUPONS)) {
            throw new InvalidArgumentException("Unknown coupon code: {$normalizedCode}");
        }

        return $this->calculate($price, self::COUPONS[$normalizedCode]);
    }

    private function assertValidPrice(float $price): void
    {
        if ($price < 0) {
            throw new InvalidArgumentException('Price must be non-negative.');
        }
    }

    private function assertValidPercent(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }
    }
}
