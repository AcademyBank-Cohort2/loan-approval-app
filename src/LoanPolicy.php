<?php

declare(strict_types=1);

/**
 * Academy Bank Personal Loan Policy v1.0 (fictional, for training only).
 * Every number here comes from the policy document; the rule IDs (LP-xx) match it.
 * Money is always held in kobo (1 naira = 100 kobo) as integers.
 */
final class LoanPolicy
{
    public const MIN_AGE = 21;                         // LP-02
    public const MAX_AGE = 55;                         // LP-02
    public const MIN_NET_SALARY_KOBO = 5_000_000;      // LP-03: N50,000
    public const MIN_AMOUNT_KOBO = 5_000_000;          // LP-04: N50,000
    public const MAX_SALARY_MULTIPLE = 6;              // LP-04
    public const MAX_AMOUNT_KOBO = 500_000_000;        // LP-04: N5,000,000
    public const MIN_TENOR_MONTHS = 3;                 // LP-05
    public const MAX_TENOR_MONTHS = 24;                // LP-05
    public const MAX_DEBT_TO_INCOME_PERCENT = 40;      // LP-06
    public const MONTHLY_RATE_PER_THOUSAND = 25;       // LP-07: 2.5% per month, reducing balance
    public const TIMEZONE = 'Africa/Lagos';            // LP-12
}
