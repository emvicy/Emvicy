<?php

namespace Test\Unit;

use MVC\Registry;
use PHPUnit\Framework\TestCase;

class RegistryTest extends TestCase
{
    /** @var array<mixed> */
    private array $storage;

    protected function setUp(): void
    {
        $this->storage = Registry::getStorageArray();
        Registry::setStorageArray([]);
    }

    protected function tearDown(): void
    {
        Registry::setStorageArray($this->storage);
    }

    public function testSingletonResetDoesNotEraseStorage(): void
    {
        $instance = Registry::getInstance();
        self::assertSame($instance, Registry::getInstance());
        Registry::set('key', 'value');
        Registry::_unsetInstance();
        self::assertNotSame($instance, Registry::getInstance());
        self::assertSame('value', Registry::get('key'));
    }

    public function testValuesIncludingNullCanBeOverwrittenAndDeleted(): void
    {
        Registry::set('key', null);
        self::assertTrue(Registry::isRegistered('key'));
        self::assertNull(Registry::get('key'));
        Registry::set('key', false);
        self::assertFalse(Registry::get('key'));
        self::assertTrue(Registry::delete('key'));
        self::assertFalse(Registry::isRegistered('key'));
        self::assertFalse(Registry::delete('key'));
    }

    public function testTakeReturnsValueAndRemovesOnlyThatEntry(): void
    {
        $value = new \stdClass();
        Registry::setStorageArray(['first' => $value, 'other' => null]);
        self::assertSame($value, Registry::take('first'));
        self::assertFalse(Registry::isRegistered('first'));
        self::assertSame(['other' => null], Registry::getStorageArray());
        self::assertNull(Registry::take('other'));
        self::assertSame([], Registry::getStorageArray());
    }

    public function testReplacingStorageAndDefaultKey(): void
    {
        Registry::set('old', 1);
        Registry::setStorageArray(['new' => 2]);
        Registry::set();
        self::assertFalse(Registry::isRegistered('old'));
        self::assertTrue(Registry::isRegistered());
        self::assertSame(['new' => 2, '' => null], Registry::getStorageArray());
    }
}