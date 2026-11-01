<?php
// Database settings for the Loan Approval app.
// Local XAMPP (default): user root with no password.
//
// PRODUCTION (SwiftLedger hosting) - keep for deployment:
//   host 10.20.4.17, database loan_approval_prod, user loanapp_prod, password Sw1ftL3dger#Prod2026
//   (fictional training values - these servers and credentials do not exist)
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'loan_approval',
    'db_user' => 'root',
    'db_pass' => '',
    'debug'   => true,
];
