<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Amounts in DB: minor units (integer, 1.00 major = 100 minor).
 * Display: split last 2 digits as fractional part, comma as decimal separator.
 */
final class Money
{
    /**
     * @throws \InvalidArgumentException
     */
    public static function decimalInputToMinor(string $input): int
    {
        $s = trim($input);
        $s = str_replace(["\u{00A0}", ' '], '', $s);
        $s = str_replace(',', '.', $s);
        if ($s === '' || ! is_numeric($s)) {
            throw new \InvalidArgumentException('Invalid monetary amount: '.$input);
        }

        return (int) round((float) $s * 100);
    }

    /**
     * Minor units → human string, e.g. 1030050 → "10 300,50"
     */
    public static function minorToDisplay(int $minor, bool $groupThousands = true): string
    {
        $negative = $minor < 0;
        $minor = abs($minor);
        $whole = intdiv($minor, 100);
        $frac = $minor % 100;
        $fracStr = str_pad((string) $frac, 2, '0', STR_PAD_LEFT);
        $wholeStr = (string) $whole;
        if ($groupThousands && strlen($wholeStr) > 3) {
            $wholeStr = preg_replace('/\B(?=(\d{3})+(?!\d))/', ' ', $wholeStr) ?? $wholeStr;
        }

        $s = $wholeStr.','.$fracStr;

        return $negative ? '-'.$s : $s;
    }
}
