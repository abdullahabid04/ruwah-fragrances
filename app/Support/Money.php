<?php

namespace App\Support;

class Money
{
    public static function format(int $amount, string $currency = 'PKR'): string
    {
        return $currency.' '.number_format($amount);
    }
}
