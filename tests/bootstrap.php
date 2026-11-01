<?php

declare(strict_types=1);

// Unit tests load only the business-rule classes: no database or web server is needed.
require_once __DIR__ . '/../src/LoanPolicy.php';
require_once __DIR__ . '/../src/Money.php';
require_once __DIR__ . '/../src/Pricing.php';
require_once __DIR__ . '/../src/Eligibility.php';
require_once __DIR__ . '/../src/Workflow.php';
require_once __DIR__ . '/../src/Report.php';
require_once __DIR__ . '/../src/Validation.php';

date_default_timezone_set('Africa/Lagos');
