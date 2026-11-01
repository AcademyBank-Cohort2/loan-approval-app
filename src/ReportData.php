<?php

declare(strict_types=1);

/** Applications captured on one reporting day (LP-12), limited to the user's branch unless admin. */
function report_rows(array $user, string $date): array
{
    [$start, $end] = Report::dayBounds($date);
    $sql = 'SELECT reference, customer_name, amount_kobo, tenor_months, status, branch, created_at
              FROM applications WHERE created_at BETWEEN ? AND ?';
    $params = [$start, $end];
    if ($user['role'] !== 'admin') {
        $sql .= ' AND branch = ?';
        $params[] = $user['branch'];
    }
    $sql .= ' ORDER BY created_at';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function valid_report_date(string $date): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return ($parsed !== false && $parsed->format('Y-m-d') === $date) ? $date : date('Y-m-d');
}
