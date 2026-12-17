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
}