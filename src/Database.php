<?php

declare(strict_types=1);

/** One shared PDO connection. Every query uses prepared statements. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = $GLOBALS['config'];
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['db_host'], $c['db_port'], $c['db_name']);
        $pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

/** Load one application with its creator's name, or null. */
function find_application(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT a.*, u.full_name AS created_by_name
           FROM applications a JOIN users u ON u.id = a.created_by
          WHERE a.id = ?'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row === false ? null : cast_application($row);
}

/** PDO returns strings for some numeric columns; make them integers. */
function cast_application(array $row): array
{
    foreach (['id', 'created_by', 'net_salary_kobo', 'existing_repayments_kobo', 'amount_kobo', 'tenor_months', 'instalment_kobo'] as $key) {
        if (isset($row[$key])) {
            $row[$key] = (int) $row[$key];
        }
    }
    return $row;
}
