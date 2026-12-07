<?php

namespace App\Support\Shop;

/** Flat-rate shipping zones, editable in Site settings → Shop. */
class Shipping
{
    public static function zones(): array
    {
        return [
            'jabodetabek' => ['en' => 'Jabodetabek (1–2 days)', 'id' => 'Jabodetabek (1–2 hari)', 'rate' => (int) setting('ship_jabodetabek', 15000)],
            'java' => ['en' => 'Java & Bali (2–4 days)', 'id' => 'Jawa & Bali (2–4 hari)', 'rate' => (int) setting('ship_java', 25000)],
            'indonesia' => ['en' => 'Rest of Indonesia (3–7 days)', 'id' => 'Luar Jawa & Bali (3–7 hari)', 'rate' => (int) setting('ship_indonesia', 45000)],
            'international' => ['en' => 'International (7–14 days)', 'id' => 'Internasional (7–14 hari)', 'rate' => (int) setting('ship_international', 350000)],
        ];
    }

    public static function freeThreshold(): int
    {
        return (int) setting('free_shipping_threshold', 500000);
    }

    public static function cost(string $zone, int $subtotal): int
    {
        $z = static::zones()[$zone] ?? static::zones()['indonesia'];
        if ($zone !== 'international' && $subtotal >= static::freeThreshold()) {
            return 0;
        }
        return $z['rate'];
    }
}
