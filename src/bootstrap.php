<?php

declare(strict_types=1);

require_once __DIR__ . '/LoanPolicy.php';
require_once __DIR__ . '/Money.php';
require_once __DIR__ . '/Pricing.php';
require_once __DIR__ . '/Eligibility.php';
require_once __DIR__ . '/Workflow.php';
require_once __DIR__ . '/Report.php';
require_once __DIR__ . '/Validation.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Audit.php';

const APP_VERSION = '1.0.0';

date_default_timezone_set(LoanPolicy::TIMEZONE);

$configFile = __DIR__ . '/../config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Setup needed: config.php is missing (see README.md).');
}
$GLOBALS['config'] = require $configFile;

set_exception_handler(function (Throwable $e): void {
    http_response_code(500);
    echo '<h1>Error</h1><pre>' . $e->getMessage() . "\n\n" . $e->getTraceAsString() . '</pre>';
});

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
