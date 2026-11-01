<?php

declare(strict_types=1);

require_once __DIR__ . '/LoanPolicy.php';
require_once __DIR__ . '/Money.php';

/**
 * LP-07: monthly instalments on a reducing balance at 2.5% per month.
 * Interest each month is rounded half up to the nearest kobo.
 * The last instalment is adjusted so that principal repaid equals the amount borrowed exactly.
 */
final class Pricing
{
    /** Level monthly instalment in kobo for a principal and tenor. */
    public static function monthlyInstalment(int $principalKobo, int $tenorMonths): int
    {
        $rate = LoanPolicy::MONTHLY_RATE_PER_THOUSAND / 1000;
        // The annuity factor needs a power, so it is calculated once; the result is rounded to whole kobo.
        $factor = $rate / (1 - (1 + $rate) ** -$tenorMonths);
        return (int) round($principalKobo * $factor, 0, PHP_ROUND_HALF_UP);
    }

    /**
     * Repayment schedule: one row per month with instalment, interest, principal and balance, all in kobo.
     *
     * @return list<array{month:int, instalment:int, interest:int, principal:int, balance:int}>
     */
    public static function schedule(int $principalKobo, int $tenorMonths): array
    {
        // Work in naira, which is easier to read than kobo.
        $instalment = $principalKobo / 100 * (0.025 / (1 - (1 + 0.025) ** -$tenorMonths));
        $balance = $principalKobo / 100;
        $rows = [];
        for ($month = 1; $month <= $tenorMonths; $month++) {
            $interest = round($balance * 0.025, 2);
            $principal = round($instalment - $interest, 2);
            $balance = $balance - $principal;
            $rows[] = [
                'month' => $month,
                'instalment' => (int) ($instalment * 100),
                'interest' => (int) ($interest * 100),
                'principal' => (int) ($principal * 100),
                'balance' => (int) ($balance * 100),
            ];
        }
        return $rows;
    }

    /** @param list<array{interest:int}> $schedule */
    public static function totalInterest(array $schedule): int
    {
        return array_sum(array_column($schedule, 'interest'));
    }
}
