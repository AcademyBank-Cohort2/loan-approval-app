<?php

declare(strict_types=1);

/** Money helpers. All amounts are whole kobo held in integers, never floats. */
final class Money
{
    /**
     * Parse a naira amount typed by a user ("150000", "150,000.50") into kobo.
     * Returns null when the text is not a valid non-negative amount with at most 2 decimals.
     */
    public static function parseNaira(string $text): ?int
    {
        $clean = str_replace([',', ' ', 'N', '₦'], '', trim($text));
        if (!preg_match('/^-?\d{1,12}(\.\d{1,2})?$/', $clean)) {
            return null;
        }
        $negative = str_starts_with($clean, '-');
        $parts = explode('.', ltrim($clean, '-'));
        $kobo = (int) $parts[0] * 100;
        if (isset($parts[1])) {
            $kobo += (int) str_pad($parts[1], 2, '0');
        }
        return $negative ? -$kobo : $kobo;
    }

    /** Format kobo as naira for display, e.g. 15000050 -> "N150,000.50". */
    public static function format(int $kobo): string
    {
        $sign = $kobo < 0 ? '-' : '';
        $kobo = abs($kobo);
        return $sign . 'N' . number_format(intdiv($kobo, 100)) . '.' . str_pad((string) ($kobo % 100), 2, '0', STR_PAD_LEFT);
    }

    /** Divide two non-negative integers and round half up. */
    public static function divRoundHalfUp(int $numerator, int $denominator): int
    {
        return intdiv(2 * $numerator + $denominator, 2 * $denominator);
    }
}
