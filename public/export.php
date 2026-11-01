<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/ReportData.php';

$user = require_login();
$date = valid_report_date((string) ($_GET['date'] ?? date('Y-m-d')));
$rows = report_rows($user, $date);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="loan-report-' . $date . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Captured', 'Reference', 'Customer', 'Amount (N)', 'Tenor (months)', 'Status', 'Branch']);
foreach ($rows as $row) {
    // A leading = + - or @ would make a spreadsheet treat the cell as a formula; prefix it with an apostrophe.
    $name = preg_match('/^[=+\-@]/', $row['customer_name']) ? "'" . $row['customer_name'] : $row['customer_name'];
    fputcsv($out, [
        $row['created_at'], $row['reference'], $name,
        number_format((int) $row['amount_kobo'] / 100, 2, '.', ''),
        $row['tenor_months'], $row['status'], $row['branch'],
    ]);
}
fclose($out);
