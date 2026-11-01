# Academy Bank Loan Approval app

A staff web app for capturing and deciding personal loan applications at Academy Bank, a fictional bank. It is used for the testing labs of the Software Engineering Foundations course.

> **Training system.** All data is fictional. Never enter real customer information, real names or real phone numbers.

The rules the app must follow are in [docs/loan-policy.md](docs/loan-policy.md). Read the policy before you test: it is the specification.

## What you need

- XAMPP with PHP 8.2 or later: Apache, MariaDB (MySQL), PHP and phpMyAdmin
- Git
- VS Code (recommended)
- Your GitHub account, signed in

## Install on Windows

1. **Start XAMPP.** Open the XAMPP Control Panel and click **Start** next to **Apache** and **MySQL**. Both should turn green.

2. **Get the code into XAMPP's web folder.** Open Git Bash (or Command Prompt) and run, replacing `<your-account>` with the GitHub account or organisation that holds your fork:

   ```
   cd C:/xampp/htdocs
   git clone https://github.com/<your-account>/loan-approval-app.git
   ```

3. **Create the database.** Go to http://localhost/phpmyadmin, open the **Import** tab, and import these two files in order:

   1. `database/schema.sql`
   2. `database/seed.sql`

   You can do the same from the command line instead:

   ```
   cd C:/xampp/htdocs/loan-approval-app
   C:/xampp/mysql/bin/mysql -u root < database/schema.sql
   C:/xampp/mysql/bin/mysql -u root < database/seed.sql
   ```

4. **Open the app** at http://localhost/loan-approval-app/public/

5. **Log in** with one of the training accounts below.

## Install on a Mac

Follow the Windows steps with these differences:

| Item | On a Mac |
| --- | --- |
| XAMPP | Use XAMPP for macOS (the installer version). Start Apache and MySQL in the **manager-osx** app, under **Manage Servers** |
| Web folder | Clone into `/Applications/XAMPP/xamppfiles/htdocs` |
| MySQL command | `/Applications/XAMPP/xamppfiles/bin/mysql -u root < database/schema.sql` |
| PHP command | `/Applications/XAMPP/xamppfiles/bin/php` |

## Training accounts

All accounts use the password `Training#2026`.

| Username | Name | Role | Branch |
| --- | --- | --- | --- |
| officer.ikeja | Chidinma Eze | Loan Officer | Ikeja |
| approver.ikeja | Babatunde Adewale | Credit Approver | Ikeja |
| officer.abuja | Aisha Bello | Loan Officer | Abuja |
| approver.abuja | Emmanuel Okon | Credit Approver | Abuja |
| admin | System Administrator | Administrator | Head Office |

The seed data holds 45 applications captured between 2 and 6 November 2026.

## Run the tests

From the project folder:

```
C:/xampp/php/php.exe tools/phpunit.phar
```

On a Mac, use `/Applications/XAMPP/xamppfiles/bin/php tools/phpunit.phar`. If PHP is on your PATH, `php tools/phpunit.phar` is enough.

Test files go in `tests/`, and their names end in `Test.php`. The tests load the business-rule classes in `src/` directly, so they need no database or web server.

## Reset the data

Import `database/schema.sql` and then `database/seed.sql` again. This deletes everything in the `loan_approval` database and reloads the original data.

## How the code is organised

| Folder | What is in it |
| --- | --- |
| `public/` | The web pages: login, applications list, new application, application detail, actions, search, daily report, CSV export, audit log |
| `src/` | Business rules and shared code: `Eligibility.php`, `Pricing.php`, `Workflow.php`, `LoanPolicy.php`, `Money.php`, `Validation.php`, `Report.php`, plus database, login and helper code |
| `src/views/` | The page header and footer |
| `database/` | `schema.sql` (tables) and `seed.sql` (fictional data) |
| `docs/` | The loan policy |
| `tests/` | PHPUnit tests |
| `tools/` | `phpunit.phar`, the testing tool |
| `.github/` | Templates for bug reports and pull requests |

## Troubleshooting

| Problem | What to do |
| --- | --- |
| Apache will not start | Another program is using port 80. In XAMPP, open Apache **Config** > `httpd.conf`, change `Listen 80` to `Listen 8080`, restart Apache, then use http://localhost:8080/loan-approval-app/public/ |
| MySQL will not start | Another MySQL is using port 3306. Stop the other service, or change the port in XAMPP's `my.ini` and in `config.php` |
| "Unknown database 'loan_approval'" | Import `database/schema.sql` and then `database/seed.sql` |
| `git clone` fails | Check you are signed in to GitHub and the network allows github.com |
| `php` is not recognised | Use the full path `C:/xampp/php/php.exe`, or add `C:\xampp\php` to your PATH |
