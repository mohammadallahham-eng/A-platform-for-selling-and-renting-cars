<?php
namespace App\Support;

final class Price
{
    // Integer minor units avoid binary-floating-point errors in money calculations.
    public static function toMinorUnits(string $amount):int
    {
        if (!preg_match('/^\d{1,10}(\.\d{1,3})?$/', $amount)) throw new \InvalidArgumentException('Invalid amount');
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        return ((int)$whole * 1000) + (int)str_pad($fraction, 3, '0');
    }
    public static function formatMinorUnits(int $minorUnits):string
    {
        return number_format($minorUnits/1000,0,'.','');
    }
}
