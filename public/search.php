<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
$term = trim((string) ($_GET['q'] ?? ''));
$rows = [];

if ($term !== '') {
    $sql = "SELECT id, reference, customer_name, phone, amount_kobo, status, branch
              FROM applications
             WHERE (customer_name LIKE '%$term%' OR reference LIKE '%$term%' OR phone LIKE '%$term%')";
    $params = [];
    if ($user['role'] !== 'admin') {
        $sql .= ' AND branch = ?';
        $params[] = $user['branch'];
    }
    $sql .= ' ORDER BY customer_name LIMIT 50';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
}

render_header('Search applications');
?>
<form method="get" class="card">
  <label for="q">Customer name, reference or phone number</label>
  <input type="text" id="q" name="q" value="<?= e($term) ?>" autofocus>
  <p><button type="submit">Search</button></p>
</form>
<?php if ($term !== ''): ?>
  <p class="muted"><?= count($rows) ?> result(s) for “<?= e($term) ?>”.</p>
  <table>
    <tr><th>Reference</th><th>Customer</th><th>Phone</th><th class="num">Amount</th><th>Status</th><th>Branch</th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
      <td><a href="view.php?id=<?= (int) $row['id'] ?>"><?= e($row['reference']) ?></a></td>
      <td><?= e($row['customer_name']) ?></td>
      <td><?= e($row['phone']) ?></td>
      <td class="num"><?= e(Money::format((int) $row['amount_kobo'])) ?></td>
      <td><?= status_badge($row['status']) ?></td>
      <td><?= e($row['branch']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
<?php render_footer();
