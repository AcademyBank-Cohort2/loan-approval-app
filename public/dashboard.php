<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
$page = max(1, (int) ($_GET['page'] ?? 1));
$status = (string) ($_GET['status'] ?? '');
$statuses = [Workflow::DRAFT, Workflow::SUBMITTED, Workflow::APPROVED, Workflow::DECLINED, Workflow::DISBURSED];
if (!in_array($status, $statuses, true)) {
    $status = '';
}

$where = [];
$params = [];
if ($user['role'] !== 'admin') {
    $where[] = 'branch = ?';
    $params[] = $user['branch'];
}
if ($status !== '') {
    $where[] = 'status = ?';
    $params[] = $status;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$count = db()->prepare("SELECT COUNT(*) FROM applications $whereSql");
$count->execute($params);
$total = (int) $count->fetchColumn();
$pages = max(1, (int) ceil($total / Report::PAGE_SIZE));

$sql = sprintf(
    'SELECT id, reference, customer_name, amount_kobo, tenor_months, status, branch, created_at
       FROM applications %s ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d',
    $whereSql, Report::PAGE_SIZE, Report::offset($page)
);
$list = db()->prepare($sql);
$list->execute($params);
$rows = $list->fetchAll();

render_header('Applications');
?>
<form method="get" class="inline">
  <label for="status" class="inline">Status</label>
  <select name="status" id="status" onchange="this.form.submit()">
    <option value="">All</option>
    <?php foreach ($statuses as $s): ?>
      <option value="<?= e($s) ?>" <?= $s === $status ? 'selected' : '' ?>><?= e($s) ?></option>
    <?php endforeach; ?>
  </select>
</form>
<p class="muted"><?= $total ?> application(s)<?= $user['role'] === 'admin' ? ' in all branches' : ' in ' . e($user['branch']) ?>. Page <?= $page ?> of <?= $pages ?>.</p>
<table>
  <tr><th>Reference</th><th>Customer</th><th class="num">Amount</th><th class="num">Tenor</th><th>Status</th><th>Branch</th><th>Captured</th></tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><a href="view.php?id=<?= (int) $row['id'] ?>"><?= e($row['reference']) ?></a></td>
    <td><?= e($row['customer_name']) ?></td>
    <td class="num"><?= e(Money::format((int) $row['amount_kobo'])) ?></td>
    <td class="num"><?= (int) $row['tenor_months'] ?> mo</td>
    <td><?= status_badge($row['status']) ?></td>
    <td><?= e($row['branch']) ?></td>
    <td><?= e($row['created_at']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<div class="pager">
  <?php for ($p = 1; $p <= $pages; $p++): ?>
    <?php if ($p === $page): ?><strong><?= $p ?></strong><?php else: ?><a href="?page=<?= $p ?>&amp;status=<?= urlencode($status) ?>"><?= $p ?></a><?php endif; ?>
  <?php endfor; ?>
</div>
<?php render_footer();
