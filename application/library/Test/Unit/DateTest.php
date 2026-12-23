<?php

namespace Foo\Test\Unit;

use MVC\Date;
use PHPUnit\Framework\TestCase;

class DateTest extends TestCase
{
    public function testValidateDateRejectsInvalidAndIncorrectlyFormattedValues(): void
    {
        self::assertTrue(Date::validateDate('2024-02-29', 'Y-m-d'));
        self::assertFalse(Date::validateDate('2023-02-29', 'Y-m-d'));
        self::assertFalse(Date::validateDate('2024-2-9', 'Y-m-d'));
        self::assertFalse(Date::validateDate('not a date', 'Y-m-d'));
        self::assertTrue(Date::validateDate('2024-02-29 12:30:45'));
    }

    public function testIsoWeekNumbersAcrossYearBoundaries(): void
    {
        self::assertSame(53, Date::getWeekNumberOnIsoDate('2021-01-01'));
        self::assertSame(1, Date::getWeekNumberOnIsoDate('2021-01-04'));
        self::assertSame(53, Date::getAmountOfWeekNumbersOfYear(2020));
        self::assertSame(52, Date::getAmountOfWeekNumbersOfYear(2021));
    }

    public function testDateRangeIsInclusiveAndDoesNotReorderBounds(): void
    {
        self::assertTrue(Date::dateIsBetween2Dates('2024-01-01', '2024-01-31', '2024-01-01'));
        self::assertTrue(Date::dateIsBetween2Dates('2024-01-01', '2024-01-31', '2024-01-31'));
        self::assertTrue(Date::dateIsBetween2Dates('2024-01-01', '2024-01-31', '2024-01-15'));
        self::assertFalse(Date::dateIsBetween2Dates('2024-01-01', '2024-01-31', '2024-02-01'));
        self::assertFalse(Date::dateIsBetween2Dates('2024-01-31', '2024-01-01', '2024-01-15'));
    }

    public function testWeekInfoIncludesDatesAndWeekdaysAcrossYears(): void
    {
        $week = Date::getWeekInfo(2020, 53);
        self::assertSame(2020, $week->get_year());
        self::assertSame(53, $week->get_week());
        self::assertSame('2020-12-28', $week->get_dateStart());
        self::assertSame('2021-01-03', $week->get_dateEnd());
        self::assertSame('Monday', $week->get_dayStart());
        self::assertSame('Sunday', $week->get_dayEnd());
    }
}