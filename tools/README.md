# tools

This folder holds `phpunit.phar`, the PHPUnit testing tool in a single file, so nobody needs to download anything during the course.

**Facilitator, before the course:** download PHPUnit 11 from https://phar.phpunit.de/phpunit-11.phar, save it here as `phpunit.phar`, then commit and push it:

    git add tools/phpunit.phar
    git commit -m "chore: add PHPUnit 11"
    git push

**Participants:** run the tests from the project folder with

    php tools/phpunit.phar
