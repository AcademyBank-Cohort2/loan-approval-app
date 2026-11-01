<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/ReportData.php';

$user = require_login();
$date = valid_report_date((string) ($_GET['date'] ?? date('Y-m-d')));
$rows = report_rows($user, $date);

$byStatus = [];
$totalAmount = 0;
foreach ($rows as $row) {
    $byStatus[$row['status']] = ($byStatus[$row['status']] ?? 0) + 1;
    $totalAmount += (int) $row['amount_kobo'];
}

render_header('Daily report');
?>
<form method="get" class="card">
  <label for="date">Reporting day (Lagos time, 00:00 to 23:59)</label>
  <input type="date" id="date" name="date" value="<?= e($date) ?>">
  <p><button type="submit">Show report</button> <a class="button" href="export.php?date=<?= e($date) ?>">Download CSV</a></p>
</form>
<p><strong><?= count($rows) ?></strong> application(s) captured on <?= e($date) ?>, total requested <strong><?= e(Money::format($totalAmount)) ?></strong>.</p>
<p class="muted">
<?php foreach ($byStatus as $status => $count): ?><?= e($status) ?>: <?= $count ?> &nbsp; <?php endforeach; ?>
</p>
<table>
  <tr><th>Captured</th><th>Reference</th><th>Customer</th><th class="num">Amount</th><th class="num">Tenor</th><th>Status</th><th>Branch</th></tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?= e($row['created_at']) ?></td>
    <td><?= e($row['reference']) ?></td>
    <td><?= e($row['customer_name']) ?></td>
    <td class="num"><?= e(Money::format((int) $row['amount_kobo'])) ?></td>
    <td class="num"><?= (int) $row['tenor_months'] ?> mo</td>
    <td><?= status_badge($row['status']) ?></td>
    <td><?= e($row['branch']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php render_footer();
