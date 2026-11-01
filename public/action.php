<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
$id = (int) ($_REQUEST['id'] ?? 0);
$action = (string) ($_REQUEST['action'] ?? '');
$reason = trim((string) ($_REQUEST['reason'] ?? ''));

$app = find_application($id);
if ($app === null || !can_view_application($user, $app)) {
    http_response_code(404);
    exit('Application not found.');
}
if (!Workflow::canPerform($user, $app, $action)) {
    flash('That action is not allowed for you on this application.');
    redirect('view.php?id=' . $id);
}
if ($action === 'approve' && !$app['eligible']) {
    flash('An application that fails the eligibility rules cannot be approved.');
    redirect('view.php?id=' . $id);
}

$to = Workflow::nextState($app['status'], $action);
$pdo = db();
$pdo->beginTransaction();
$update = $pdo->prepare('UPDATE applications SET status = ?, decision_reason = COALESCE(?, decision_reason), updated_at = ? WHERE id = ? AND status = ?');
$update->execute([$to, $action === 'decline' ? $reason : null, date('Y-m-d H:i:s'), $id, $app['status']]);
if ($update->rowCount() !== 1) {
    $pdo->rollBack();
    flash('Someone else changed this application. Check its status and try again.');
    redirect('view.php?id=' . $id);
}
if ($action === 'approve' || $action === 'submit' || $action === 'disburse') {
    audit_log($id, $user['id'], $app['status'], $to, $reason);
}
$pdo->commit();

flash("Application {$app['reference']} is now $to.");
redirect('view.php?id=' . $id);
