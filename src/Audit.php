<?php

declare(strict_types=1);

/** LP-10: record every state change with who, when, from, to and a note. */
function audit_log(int $applicationId, int $userId, ?string $fromStatus, string $toStatus, string $note = ''): void
{
    $stmt = db()->prepare(
        'INSERT INTO audit_log (application_id, user_id, from_status, to_status, note, created_at)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$applicationId, $userId, $fromStatus, $toStatus, $note, date('Y-m-d H:i:s')]);
}
