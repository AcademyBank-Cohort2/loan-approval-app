<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
$app = find_application((int) ($_GET['id'] ?? 0));
if ($app === null) {
    http_response_code(404);
    render_header('Application not found');
    echo '<p>No application with that ID exists in your branch.</p>';
    render_footer();
    exit;
}

$schedule = Pricing::schedule($app['amount_kobo'], $app['tenor_months']);
$actions = Workflow::availableActions($user, $app);
if (!$app['eligible']) {
    $actions = array_values(array_diff($actions, ['approve']));   // ineligible applications can only be declined
}

$audit = db()->prepare(
    'SELECT l.*, u.full_name FROM audit_log l JOIN users u ON u.id = l.user_id
      WHERE l.application_id = ? ORDER BY l.created_at, l.id'
);
$audit->execute([$app['id']]);
$trail = $audit->fetchAll();

$age = Eligibility::ageOn(new DateTimeImmutable($app['date_of_birth']), new DateTimeImmutable($app['created_at']));

render_header('Application ' . $app['reference']);
?>
<div class="card">
  <p><?= status_badge($app['status']) ?>
  <?= $app['eligible'] ? '<strong>Meets eligibility rules</strong>' : '<strong>Fails eligibility rules</strong>' ?></p>
  <?php if (!$app['eligible']): ?>
    <ul class="errors"><?php foreach (explode("\n", $app['eligibility_notes']) as $note): ?><li><?= e($note) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <div class="grid">
    <div>Customer</div><div><?= e($app['customer_name']) ?></div>
    <div>Phone</div><div><?= e($app['phone']) ?></div>
    <div>Date of birth</div><div><?= e($app['date_of_birth']) ?> (age <?= $age ?> on application)</div>
    <div>Monthly net salary</div><div><?= e(Money::format($app['net_salary_kobo'])) ?></div>
    <div>Existing monthly repayments</div><div><?= e(Money::format($app['existing_repayments_kobo'])) ?></div>
    <div>Amount requested</div><div><?= e(Money::format($app['amount_kobo'])) ?></div>
    <div>Tenor</div><div><?= $app['tenor_months'] ?> months</div>
    <div>Monthly instalment</div><div><?= e(Money::format($app['instalment_kobo'])) ?></div>
    <div>Purpose</div><div><?= nl2br($app['purpose']) ?></div>
    <div>Branch</div><div><?= e($app['branch']) ?></div>
    <div>Captured by</div><div><?= e($app['created_by_name']) ?> on <?= e($app['created_at']) ?></div>
    <?php if ($app['decision_reason']): ?><div>Decision reason</div><div><?= e($app['decision_reason']) ?></div><?php endif; ?>
  </div>
</div>

<?php if ($actions): ?>
<div class="card">
  <h2 style="margin-top:0">Actions</h2>
  <?php foreach ($actions as $action): ?>
    <?php if ($action === 'decline'): ?>
      <form method="get" action="action.php" class="inline">
        <input type="hidden" name="id" value="<?= $app['id'] ?>">
        <input type="hidden" name="action" value="decline">
        <input type="text" name="reason" placeholder="Reason for declining">
        <button type="submit" class="danger">Decline</button>
      </form>
    <?php else: ?>
      <a class="button" href="action.php?id=<?= $app['id'] ?>&amp;action=<?= e($action) ?>"><?= e(ucfirst($action)) ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<h2>Repayment schedule</h2>
<table>
  <tr><th class="num">Month</th><th class="num">Instalment</th><th class="num">Interest</th><th class="num">Principal</th><th class="num">Balance</th></tr>
  <?php foreach ($schedule as $row): ?>
  <tr>
    <td class="num"><?= $row['month'] ?></td>
    <td class="num"><?= e(Money::format($row['instalment'])) ?></td>
    <td class="num"><?= e(Money::format($row['interest'])) ?></td>
    <td class="num"><?= e(Money::format($row['principal'])) ?></td>
    <td class="num"><?= e(Money::format($row['balance'])) ?></td>
  </tr>
  <?php endforeach; ?>
  <tr>
    <th class="num">Total</th>
    <th class="num"><?= e(Money::format(array_sum(array_column($schedule, 'instalment')))) ?></th>
    <th class="num"><?= e(Money::format(Pricing::totalInterest($schedule))) ?></th>
    <th class="num"><?= e(Money::format(array_sum(array_column($schedule, 'principal')))) ?></th>
    <th></th>
  </tr>
</table>

<h2>Audit trail</h2>
<table>
  <tr><th>When</th><th>Who</th><th>From</th><th>To</th><th>Note</th></tr>
  <?php foreach ($trail as $entry): ?>
  <tr>
    <td><?= e($entry['created_at']) ?></td>
    <td><?= e($entry['full_name']) ?></td>
    <td><?= e($entry['from_status'] ?? '') ?></td>
    <td><?= e($entry['to_status']) ?></td>
    <td><?= e($entry['note']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php render_footer();
