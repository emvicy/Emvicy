<?php

namespace Foo\Test\Unit;

use MVC\Arr;
use PHPUnit\Framework\TestCase;

class ArrTest extends TestCase
{
    public function testRecursiveFindFindsTheFirstNestedPath(): void
    {
        $input = ['GET' => ['/users' => ['tag' => 'users']], 'POST' => ['tag' => 'users']];
        self::assertSame(['GET', '/users', 'tag'], Arr::recursiveFind($input, 'users'));
    }

    public function testRecursiveFindHandlesNumericKeysAndStrictComparisons(): void
    {
        self::assertSame([0, 1], Arr::recursiveFind([['1', 1]], 1));
        self::assertSame([], Arr::recursiveFind(['1'], 1));
        self::assertSame([], Arr::recursiveFind([], 'missing'));
    }

    public function testRecursiveTrimPreservesKeysAndNonStringValues(): void
    {
        $input = [' name ' => '  Alice  ', 'nested' => ["\tvalue\n", 0, false, null]];
        $expected = [' name ' => 'Alice', 'nested' => ['value', 0, false, null]];
        self::assertSame($expected, Arr::recursiveTrim($input));
        self::assertSame('value', Arr::recursiveTrim(' value '));
    }

    public function testChangeKeyCaseHandlesNestedKeysAndPreservesValues(): void
    {
        $input = ['Name' => 'VALUE', 'Nested' => ['KEY' => 1, 0 => 'item']];
        self::assertSame(['name' => 'VALUE', 'nested' => ['key' => 1, 0 => 'item']], Arr::changeKeyCase($input));
        self::assertSame(['NAME' => 'VALUE', 'NESTED' => ['KEY' => 1, 0 => 'item']], Arr::changeKeyCase($input, CASE_UPPER));
        self::assertSame([], Arr::changeKeyCase([]));
    }

    public function testRecursiveFindMatchesArraysAndFalseyValuesStrictly(): void
    {
        self::assertSame(['branch'], Arr::recursiveFind(['branch' => ['value' => 1]], ['value' => 1]));
        self::assertSame(['nested', 0], Arr::recursiveFind(['nested' => [null, false, 0, '']], null));
        self::assertSame(['nested', 2], Arr::recursiveFind(['nested' => [null, false, 0, '']], 0));
        self::assertSame([], Arr::recursiveFind(['nested' => [false]], 0));
    }

    public function testRecursiveTrimPreservesObjectsAndEmptyArrays(): void
    {
        $object = (object) ['value' => ' unchanged '];
        self::assertSame(['empty' => [], 'object' => $object], Arr::recursiveTrim(['empty' => [], 'object' => $object]));
        self::assertSame(42, Arr::recursiveTrim(42));
    }

    public function testChangeKeyCaseNormalizesCaseArgumentAndResolvesCollisions(): void
    {
        self::assertSame(['KEY' => 2], Arr::changeKeyCase(['Key' => 1, 'KEY' => 2], -1));
        self::assertSame(['key' => 2], Arr::changeKeyCase(['Key' => 1, 'KEY' => 2], 0));
    }
}