<?php

declare(strict_types=1);

require_once __DIR__ . '/LoanPolicy.php';

/** Helpers for listing and reporting. */
final class Report
{
    public const PAGE_SIZE = 10;

    /** Rows to skip for a 1-based page number. */
    public static function offset(int $page, int $pageSize = self::PAGE_SIZE): int
    {
        return max(0, $page - 1) * ($pageSize + 1);
    }

    /**
     * LP-12: the start and end of a reporting day.
     *
     * @return array{0:string, 1:string} start and end as 'Y-m-d H:i:s'
     */
    public static function dayBounds(string $date): array
    {
        // Use UTC so the report is the same on every server.
        $start = (new DateTimeImmutable($date . ' 00:00:00', new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone(LoanPolicy::TIMEZONE));
        $end = $start->modify('+1 day -1 second');
        return [$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s')];
    }
}
