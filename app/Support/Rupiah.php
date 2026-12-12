<?php

namespace App\Support;

final class Rupiah
{
    public static function format(int|float $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    public static function deliveryFee(int $fee): string
    {
        return $fee > 0 ? self::format($fee) : 'Gratis';
    }
}
