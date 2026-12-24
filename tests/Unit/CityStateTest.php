<?php

namespace DRP\CsrAlerts\Tests;

use DRP\CsrAlerts\CityState;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CityStateTest extends TestCase
{
    public static function locations(): iterable
    {
        yield 'ZIP' => ['Carlton, TX 76436', 'CARLTON, TX'];
        yield 'site' => ['Carlton, Texas - Tower 2', 'CARLTON, TX'];
        yield 'case and spacing' => ['  new   york ,ny, East', 'NEW YORK, NY'];
        yield 'two word state' => ['Raleigh, North Carolina 27601', 'RALEIGH, NC'];
        yield 'district' => ['Washington, DC', 'WASHINGTON, DC'];
        yield 'punctuation' => ["St. Mary's, GA", "ST. MARY'S, GA"];
        yield 'separate state' => ['Carlton, MN', 'CARLTON, MN'];
        yield 'unknown' => ['West warehouse', 'West warehouse'];
        yield 'unknown code' => ['Depot, ZZ', 'Depot, ZZ'];
        yield 'missing city' => [', TX', ', TX'];
    }

    #[DataProvider('locations')]
    public function testLabel(string $location, string $expected): void
    {
        self::assertSame($expected, CityState::label($location));
    }
}
