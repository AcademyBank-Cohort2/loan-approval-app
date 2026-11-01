<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$user = require_login(['officer', 'approver']);
$errors = [];
$values = $_POST;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$clean, $errors] = Validation::applicationForm($_POST);

    if ($errors === []) {
        $now = new DateTimeImmutable('now');
        $reasons = Eligibility::check($clean, $now);
        $instalment = Pricing::monthlyInstalment($clean['amount_kobo'], $clean['tenor_months']);
        $status = isset($_POST['submit_now']) ? Workflow::SUBMITTED : Workflow::DRAFT;
        $stamp = $now->format('Y-m-d H:i:s');

        $pdo = db();
        $pdo->beginTransaction();
        $insert = $pdo->prepare(
            'INSERT INTO applications (reference, customer_name, phone, date_of_birth, net_salary_kobo,
                existing_repayments_kobo, amount_kobo, tenor_months, instalment_kobo, purpose, eligible,
                eligibility_notes, status, branch, created_by, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([
            'PENDING-' . bin2hex(random_bytes(4)), $clean['customer_name'], $clean['phone'], $clean['date_of_birth'],
            $clean['net_salary_kobo'], $clean['existing_repayments_kobo'], $clean['amount_kobo'], $clean['tenor_months'],
            $instalment, $clean['purpose'], $reasons === [] ? 1 : 0, implode("\n", $reasons), $status,
            $user['branch'], $user['id'], $stamp, $stamp,
        ]);
        $id = (int) $pdo->lastInsertId();
        $pdo->prepare('UPDATE applications SET reference = ? WHERE id = ?')
            ->execute([sprintf('AB-LN-%06d', 1000 + $id), $id]);
        audit_log($id, $user['id'], null, Workflow::DRAFT, 'Application captured');
        if ($status === Workflow::SUBMITTED) {
            audit_log($id, $user['id'], Workflow::DRAFT, Workflow::SUBMITTED, '');
        }
        $pdo->commit();

        flash($reasons === [] ? 'Application saved. It meets the eligibility rules.' : 'Application saved. It does not meet one or more eligibility rules.');
        redirect('view.php?id=' . $id);
    }
}

render_header('New loan application');
$v = fn (string $key) => e((string) ($values[$key] ?? ''));
?>
<?php if ($errors): ?>
<ul class="errors"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" class="card">
  <?= csrf_field() ?>
  <h2 style="margin-top:0">Customer</h2>
  <label for="customer_name">Full name</label>
  <input type="text" id="customer_name" name="customer_name" value="<?= $v('customer_name') ?>" maxlength="100" required>
  <label for="phone">Phone number</label>
  <input type="text" id="phone" name="phone" value="<?= $v('phone') ?>" placeholder="08012345678" required>
  <label for="date_of_birth">Date of birth</label>
  <input type="date" id="date_of_birth" name="date_of_birth" value="<?= $v('date_of_birth') ?>" required>
  <label for="net_salary">Monthly net salary (N)</label>
  <input type="text" id="net_salary" name="net_salary" value="<?= $v('net_salary') ?>" placeholder="150000" required>
  <label for="existing_repayments">Existing monthly loan repayments (N)</label>
  <input type="text" id="existing_repayments" name="existing_repayments" value="<?= $v('existing_repayments') !== '' ? $v('existing_repayments') : '0' ?>" required>
  <h2>Loan</h2>
  <label for="amount">Amount requested (N)</label>
  <input type="text" id="amount" name="amount" value="<?= $v('amount') ?>" placeholder="500000" required>
  <label for="tenor_months">Tenor (months)</label>
  <input type="number" id="tenor_months" name="tenor_months" value="<?= $v('tenor_months') ?>" required>
  <label for="purpose">Purpose of the loan</label>
  <textarea id="purpose" name="purpose" maxlength="500" required><?= $v('purpose') ?></textarea>
  <p>
    <button type="submit" name="save_draft" class="secondary">Save as draft</button>
    <button type="submit" name="submit_now">Save and submit for approval</button>
  </p>
</form>
<?php render_footer();
