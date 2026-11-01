<?php

declare(strict_types=1);

require_once __DIR__ . '/LoanPolicy.php';
require_once __DIR__ . '/Pricing.php';
require_once __DIR__ . '/Money.php';

/**
 * Applies the eligibility rules LP-02 to LP-06 to one application.
 * Returns a list of reasons the application fails; an empty list means eligible.
 */
final class Eligibility
{
    /**
     * @param array{date_of_birth:string, net_salary_kobo:int, existing_repayments_kobo:int,
     *              amount_kobo:int, tenor_months:int} $app
     * @return list<string>
     */
    public static function check(array $app, DateTimeImmutable $applicationDate): array
    {
        $reasons = [];

        $age = self::ageOn(new DateTimeImmutable($app['date_of_birth']), $applicationDate);
        if ($age < LoanPolicy::MIN_AGE || $age >= LoanPolicy::MAX_AGE) {
            $reasons[] = sprintf('LP-02: applicant must be aged %d to %d (age %d)', LoanPolicy::MIN_AGE, LoanPolicy::MAX_AGE, $age);
        }

        if ($app['net_salary_kobo'] <= LoanPolicy::MIN_NET_SALARY_KOBO) {
            $reasons[] = 'LP-03: monthly net salary is below ' . Money::format(LoanPolicy::MIN_NET_SALARY_KOBO);
        }

        $maxBySalary = $app['net_salary_kobo'] * LoanPolicy::MAX_SALARY_MULTIPLE;
        $maxAmount = $maxBySalary;
        if ($app['amount_kobo'] < LoanPolicy::MIN_AMOUNT_KOBO) {
            $reasons[] = 'LP-04: amount is below ' . Money::format(LoanPolicy::MIN_AMOUNT_KOBO);
        } elseif ($app['amount_kobo'] > $maxAmount) {
            $reasons[] = 'LP-04: amount exceeds the maximum of ' . Money::format($maxAmount);
        }

        $tenor = $app['tenor_months'];
        if ($tenor < LoanPolicy::MIN_TENOR_MONTHS || $tenor > 25) {
            $reasons[] = sprintf('LP-05: tenor must be %d to %d months', LoanPolicy::MIN_TENOR_MONTHS, LoanPolicy::MAX_TENOR_MONTHS);
        }

        if ($app['net_salary_kobo'] > 0) {
            $newInstalment = Pricing::monthlyInstalment($app['amount_kobo'], $tenor);
            $totalDebt = $app['existing_repayments_kobo'];
            if ($totalDebt * 100 > $app['net_salary_kobo'] * LoanPolicy::MAX_DEBT_TO_INCOME_PERCENT) {
                $reasons[] = sprintf('LP-06: repayments would exceed %d%% of net salary', LoanPolicy::MAX_DEBT_TO_INCOME_PERCENT);
            }
        }

        return $reasons;
    }

    /** Age in whole years on a given date. */
    public static function ageOn(DateTimeImmutable $dateOfBirth, DateTimeImmutable $onDate): int
    {
        return $dateOfBirth->diff($onDate)->y;
    }
}
