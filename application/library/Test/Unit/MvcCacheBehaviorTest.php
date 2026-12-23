<?php

namespace Test\Unit;

use MVC\Cache;
use MVC\Event;
use MVC\Registry;
use PHPUnit\Framework\TestCase;

class MvcCacheBehaviorTest extends TestCase
{
    /** @var array<mixed> */
    private array $storage;
    /** @var array<mixed> */
    private array $events;
    private mixed $cacheConfig;
    private string $directory;

    protected function setUp(): void
    {
        $this->storage = Registry::getStorageArray();
        $this->events = Event::$aEvent;
        $this->cacheConfig = Cache::$oDTCacheConfig;
        $this->directory = sys_get_temp_dir() . '/mvc-cache-test-' . bin2hex(random_bytes(12));
        mkdir($this->directory);
        Event::$aEvent = [];
        Registry::set('MVC_CACHE_DIR', $this->directory);
        $this->configure(true);
    }

    protected function tearDown(): void
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($iterator as $entry)
        {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }
        rmdir($this->directory);
        Registry::setStorageArray($this->storage);
        Event::$aEvent = $this->events;
        Cache::$oDTCacheConfig = $this->cacheConfig;
    }

    private function configure(bool $enabled): void
    {
        Registry::set('MVC_CACHE_CONFIG', [
            'bCaching' => $enabled,
            'sCacheDir' => $this->directory,
            'iDeleteAfterMinutes' => 60,
        ]);
    }

    public function testInitUsesExplicitConfigurationAndFallsBackToRegistry(): void
    {
        Cache::init(['bCaching' => false, 'sCacheDir' => '/explicit']);
        self::assertFalse(Cache::$oDTCacheConfig->get_bCaching());
        self::assertSame('/explicit', Cache::$oDTCacheConfig->get_sCacheDir());
        Cache::init();
        self::assertTrue(Cache::$oDTCacheConfig->get_bCaching());
        self::assertSame($this->directory, Cache::$oDTCacheConfig->get_sCacheDir());
        self::assertSame(60, Cache::$oDTCacheConfig->get_iDeleteAfterMinutes());
    }

    public function testSaveReadOverwriteAndMissingKeys(): void
    {
        self::assertFalse(Cache::exists('missing'));
        self::assertSame('', Cache::getCache('missing'));
        self::assertFalse(Cache::exists(''));
        self::assertSame('', Cache::getCache(''));
        $data = ['nested' => [1, false, null], 'text' => 'value'];
        self::assertTrue(Cache::saveCache('entry', $data));
        self::assertTrue(Cache::exists('entry'));
        self::assertSame($data, Cache::getCache('entry'));
        self::assertTrue(Cache::saveCache('entry', false));
        self::assertSame(false, Cache::getCache('entry'));
    }

    public function testDisabledCachingDoesNotReadOrWriteExistingFiles(): void
    {
        self::assertTrue(Cache::saveCache('entry', 'original'));
        $this->configure(false);
        self::assertFalse(Cache::saveCache('entry', 'replacement'));
        self::assertFalse(Cache::exists('entry'));
        self::assertSame('', Cache::getCache('entry'));
        self::assertFalse(Cache::autoDeleteCache());
        $this->configure(true);
        self::assertSame('original', Cache::getCache('entry'));
    }

    public function testFlushRemovesFilesAndNestedDirectories(): void
    {
        self::assertTrue(Cache::saveCache('entry', 42));
        mkdir($this->directory . '/nested');
        file_put_contents($this->directory . '/nested/file', 'content');
        self::assertTrue(Cache::flushCache());
        self::assertFalse(file_exists($this->directory . '/entry'));
        self::assertFalse(file_exists($this->directory . '/nested'));
        self::assertTrue(is_dir($this->directory));
    }
}