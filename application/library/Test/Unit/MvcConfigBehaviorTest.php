<?php

namespace Test\Unit;

use MVC\Config;
use MVC\Registry;
use PHPUnit\Framework\TestCase;

class MvcConfigBehaviorTest extends TestCase
{
    /** @var array<mixed> */
    private array $storage;
    /** @var array<mixed> */
    private array $config;

    protected function setUp(): void
    {
        $this->storage = Registry::getStorageArray();
        $this->config = $GLOBALS['aConfig'];
        Registry::setStorageArray([]);
        $GLOBALS['aConfig'] = [];
    }

    protected function tearDown(): void
    {
        Registry::setStorageArray($this->storage);
        $GLOBALS['aConfig'] = $this->config;
    }

    public function testDefaultsWhenValuesAreAbsent(): void
    {
        self::assertTrue(Config::get_MVC_LOG_AUTOLOADER());
        self::assertFalse(Config::get_MVC_LOG_CACHE());
        self::assertSame('', Config::get_MVC_CACHE_DIR());
        self::assertSame([], Config::get_MVC_CACHE_CONFIG());
        self::assertNull(Config::get_MVC_LOG_CLOSURE());
        self::assertSame('?', Config::get_MVC_VERSION());
    }

    public function testInitPopulatesAndOverwritesRegistryWithoutChangingGlobalConfig(): void
    {
        Registry::set('existing', 'old');
        Config::init(['existing' => 'new', 'MVC_CACHE_CONFIG' => ['bCaching' => true], 'null' => null]);
        self::assertSame('new', Registry::get('existing'));
        self::assertTrue(Registry::isRegistered('null'));
        self::assertSame(['bCaching' => true], Config::get_MVC_CACHE_CONFIG());
        self::assertSame([], $GLOBALS['aConfig']);
    }

    public function testBooleanValuesAreParsedAndSettersUpdateBothStores(): void
    {
        Config::init(['MVC_LOG_AUTOLOADER' => 'off', 'MVC_LOG_CACHE' => 'yes']);
        self::assertFalse(Config::get_MVC_LOG_AUTOLOADER());
        self::assertTrue(Config::get_MVC_LOG_CACHE());
        Config::set_MVC_LOG_AUTOLOADER(true);
        Config::set_MVC_LOG_CACHE(false);
        self::assertTrue(Registry::get('MVC_LOG_AUTOLOADER'));
        self::assertFalse($GLOBALS['aConfig']['MVC_LOG_CACHE']);
        self::assertTrue(Config::get_MVC_LOG_AUTOLOADER());
        self::assertFalse(Config::get_MVC_LOG_CACHE());
    }

    public function testSettersPreserveClosureAndCacheDirectory(): void
    {
        $closure = static fn () => 'logged';
        Config::set_MVC_LOG_CLOSURE($closure);
        Config::set_MVC_CACHE_DIR('/example/cache');
        self::assertSame($closure, Config::get_MVC_LOG_CLOSURE());
        self::assertSame($closure, $GLOBALS['aConfig']['MVC_LOG_CLOSURE']);
        self::assertSame('/example/cache', Registry::get('MVC_CACHE_DIR'));
        self::assertSame('/example/cache', $GLOBALS['aConfig']['MVC_CACHE_DIR']);
        self::assertSame('/example/cache', Config::get_MVC_CACHE_DIR());
    }

    public function testVersionReadsCoreVersionFromRegistry(): void
    {
        Config::init(['MVC_CORE' => ['version' => '3.2']]);
        self::assertSame('3.2', Config::get_MVC_VERSION());
    }
}