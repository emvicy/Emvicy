<?php

namespace Foo\Test\Unit;

use MVC\Closure as ClosureHelper;
use PHPUnit\Framework\TestCase;

class ClosureTest extends TestCase
{
    public function testRecognizesOnlyClosures(): void
    {
        self::assertTrue(ClosureHelper::is(static fn() => 1));
        self::assertFalse(ClosureHelper::is('strlen'));
        self::assertFalse(ClosureHelper::is(new \stdClass()));
        self::assertFalse(ClosureHelper::is(null));
    }

    public function testConvertsClosureToSourceWithOptionalWhitespaceRemoval(): void
    {
        $closure = function ($value) {
            /* comment */
            return $value + 1;
        };

        $source = ClosureHelper::toString($closure, false);
        self::assertStringStartsWith('function', $source);
        self::assertStringContainsString('/* comment */', $source);
        self::assertStringContainsString('return $value + 1;', $source);
        self::assertSame('function ($value) { return $value + 1; }', ClosureHelper::toString($closure));
        self::assertSame(ClosureHelper::toString($closure), ClosureHelper::dump($closure));
    }
}