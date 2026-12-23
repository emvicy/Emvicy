<?php

namespace Test\Unit;

use MVC\Convert;
use PHPUnit\Framework\TestCase;

class ConvertTest extends TestCase
{
    public function testObjectToArrayConvertsNestedObjectsAndPreservesValues(): void
    {
        $input = (object) ['name' => 'Änne', 'nested' => [(object) ['active' => true], null, 0, false]];
        self::assertSame(['name' => 'Änne', 'nested' => [['active' => true], null, 0, false]], Convert::objectToArray($input));
        self::assertSame('value', Convert::objectToArray('value'));
        self::assertSame([], Convert::objectToArray([]));
    }

    public function testObjectToArrayNormalizesPropertyNamesAndAppliesCustomPatternRecursively(): void
    {
        $object = new class {
            protected string $hidden = 'protected';
            private string $secret = 'private';

            public function getSecret(): string
            {
                return $this->secret;
            }
        };
        $converted = Convert::objectToArray($object);
        self::assertSame('protected', $converted['hidden']);
        self::assertSame('private', $object->getSecret());
        self::assertContains($object->getSecret(), $converted);
        self::assertSame(['ab' => ['cd' => 1]], Convert::objectToArray(['a-b' => ['c-d' => 1]], '/-/'));
        self::assertSame(['name' => 1, '*' => 2], Convert::objectToArray([' * name ' => 1, '*' => 2]));
    }

    public function testObjectToArrayConvertsClosuresToSource(): void
    {
        $closure = function () {
            return 42;
        };
        self::assertStringContainsString('return 42;', Convert::objectToArray($closure));
    }

    public function testConstantLookupUsesStrictComparisonAndFirstMatch(): void
    {
        $constants = ['STRING' => '1', ' INTEGER ' => 1, 'SECOND' => 1];
        self::assertSame('INTEGER', Convert::constValueToKey(1, $constants));
        self::assertSame('', Convert::constValueToKey(2, $constants));
        self::assertNotSame('', Convert::constValueToKey(E_ERROR));
    }

    public function testBoolToString(): void
    {
        self::assertSame('true', Convert::boolToString(true));
        self::assertSame('false', Convert::boolToString(false));
    }

    public function testSerializationRoundTripsValuesAndClosures(): void
    {
        $value = ['text' => 'ä', 'nested' => [0, false, null]];
        self::assertSame($value, Convert::unserialize(Convert::serialize($value)));
        $offset = 7;
        $closure = function ($value) use ($offset) {
            return $value + $offset;
        };
        $restored = Convert::unserialize(Convert::serialize($closure));
        self::assertInstanceOf(\Closure::class, $restored);
        self::assertSame(10, $restored(3));
    }
}