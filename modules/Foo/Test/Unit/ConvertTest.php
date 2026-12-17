<?php

namespace Foo\Test\Unit;

use MVC\Convert;
use PHPUnit\Framework\TestCase;

class ConvertTest extends TestCase
{
    public function testObjectToArrayConvertsNestedObjectsAndPreservesScalarValues(): void
    {
        $input = (object) ['name' => 'Alice', 'nested' => [(object) ['active' => true], null, 0]];
        self::assertSame(['name' => 'Alice', 'nested' => [['active' => true], null, 0]], Convert::objectToArray($input));
        self::assertSame(false, Convert::objectToArray(false));
    }

    public function testConstValueToKeyMatchesValuesStrictlyAndHandlesMissingValues(): void
    {
        $constants = ['STRING' => '1', 'INTEGER' => 1, 'OTHER' => 2];
        self::assertSame('INTEGER', Convert::constValueToKey(1, $constants));
        self::assertSame('', Convert::constValueToKey(3, $constants));
    }

    public function testBoolToStringConvertsBothBooleanValues(): void
    {
        self::assertSame('true', Convert::boolToString(true));
        self::assertSame('false', Convert::boolToString(false));
    }
}