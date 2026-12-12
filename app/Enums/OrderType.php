<?php

namespace App\Enums;

enum OrderType: string
{
    case Delivery = 'delivery';
    case Pickup = 'pickup';

    public function label(): string
    {
        return match ($this) {
            self::Delivery => 'Antar',
            self::Pickup => 'Ambil di kedai',
        };
    }

    public function paymentLabel(): string
    {
        return match ($this) {
            self::Delivery => 'COD (bayar saat pesanan diantar)',
            self::Pickup => 'COD (bayar di kedai)',
        };
    }

    public function requiresAddress(): bool
    {
        return $this === self::Delivery;
    }
}
