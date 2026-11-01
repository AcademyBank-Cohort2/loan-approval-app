<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * A first example test. Add your own test classes in this folder; file names must end in Test.php.
 * Run all tests from the project folder with:  php tools/phpunit.phar
 */
final class ExampleTest extends TestCase
{
    public function testFormatsKoboAsNaira(): void
    {
        $this->assertSame('N150,000.50', Money::format(15_000_050));
    }
}
