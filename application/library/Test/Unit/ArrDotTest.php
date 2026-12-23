<?php

namespace Foo\Test\Unit;

use MVC\ArrDot;
use PHPUnit\Framework\TestCase;

class ArrDotTest extends TestCase
{
    public function testFindsFirstDepthFirstMatchInStoredData(): void
    {
        $dot = new ArrDot(['users' => [['email' => 'same'], ['email' => 'same']], 'email' => 'same']);
        self::assertSame('users.0.email', $dot->getIndexOnValue('same'));
        self::assertSame('users.1.email', $dot->getIndexOnValue('other', ['users' => [['email' => 'same'], ['email' => 'other']]]));
    }

    public function testUsesExplicitHaystackAndPrefix(): void
    {
        $dot = new ArrDot(['stored' => 'target']);
        self::assertSame('root.nested.key', $dot->getIndexOnValue('target', ['nested' => ['key' => 'target']], 'root.'));
        self::assertSame('', $dot->getIndexOnValue('target', ['other' => 'value']));
        self::assertSame('stored', $dot->getIndexOnValue('target', []));
    }

    public function testComparesValuesStrictlyAndReturnsEmptyStringWhenMissing(): void
    {
        $dot = new ArrDot(['number' => 1, 'boolean' => true, 'null' => null, 'text' => '1', 'blank' => '']);
        self::assertSame('text', $dot->getIndexOnValue('1'));
        self::assertSame('blank', $dot->getIndexOnValue());
        self::assertSame('', $dot->getIndexOnValue('missing'));
        self::assertSame('', (new ArrDot(['number' => 1]))->getIndexOnValue('1'));
    }

    public function testFindsTopLevelNumericKeyAndReflectsChanges(): void
    {
        $dot = new ArrDot([0 => 'first', 'name' => 'old']);
        self::assertSame('0', $dot->getIndexOnValue('first'));
        $dot->set('name', 'new');
        self::assertSame('name', $dot->getIndexOnValue('new'));
        self::assertSame('', $dot->getIndexOnValue('old'));
    }
}