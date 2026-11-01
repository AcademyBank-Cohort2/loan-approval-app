<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

require_login(['admin']);
$rows = db()->query(
    'SELECT l.created_at, a.reference, a.id AS application_id, u.full_name, l.from_status, l.to_status, l.note
       FROM audit_log l
       JOIN applications a ON a.id = l.application_id
       JOIN users u ON u.id = l.user_id
      ORDER BY l.created_at DESC, l.id DESC
      LIMIT 200'
)->fetchAll();

render_header('Audit log');
?>
<p class="muted">The 200 most recent state changes, newest first.</p>
<table>
  <tr><th>When</th><th>Application</th><th>Who</th><th>From</th><th>To</th><th>Note</th></tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?= e($row['created_at']) ?></td>
    <td><a href="view.php?id=<?= (int) $row['application_id'] ?>"><?= e($row['reference']) ?></a></td>
    <td><?= e($row['full_name']) ?></td>
    <td><?= e($row['from_status'] ?? '') ?></td>
    <td><?= e($row['to_status']) ?></td>
    <td><?= e($row['note']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php render_footer();
