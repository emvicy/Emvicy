<?php

namespace Test\Unit;

use MVC\DataType\DTArrayObject;
use MVC\DataType\DTEventContext;
use MVC\Event;
use MVC\Registry;
use PHPUnit\Framework\TestCase;

class EventTest extends TestCase
{
    /** @var array<mixed> */
    private array $storage;
    /** @var array<mixed> */
    private array $events;
    /** @var array<mixed> */
    private array $config;

    protected function setUp(): void
    {
        $this->storage = Registry::getStorageArray();
        $this->events = Event::$aEvent;
        $this->config = $GLOBALS['aConfig'];
        Event::$aEvent = [];
        $GLOBALS['aConfig']['MVC_LOG_FILE_DIR'] = '';
        Registry::set('MVC_LOG_FILE_EVENT', '');
        Registry::set('MVC_LOG_FILE_ERROR', '');
        Registry::set('MVC_EVENT', []);
        Registry::set('MVC_EVENT_ENABLE_WILDCARD', false);
        Registry::set('MVC_LOG_EVENT_RUN', false);
    }

    protected function tearDown(): void
    {
        Registry::setStorageArray($this->storage);
        Event::$aEvent = $this->events;
        $GLOBALS['aConfig'] = $this->config;
    }

    public function testListenersReceivePayloadAndContextInBindingOrder(): void
    {
        $calls = [];
        $payload = new \stdClass();
        Event::bind(' example ', function ($value, DTEventContext $context) use (&$calls) {
            $calls[] = [$value, $context->get_sEvent(), $context->get_sEventOrigin(), $context->get_mRunPackage()];
        });
        Event::listen('example', function ($value) use (&$calls) {
            $calls[] = $value;
        });
        self::assertCount(2, Event::getListeners('example'));
        self::assertTrue(Event::run(' example ', $payload));
        self::assertSame([[$payload, 'example', 'example', $payload], $payload], $calls);
        self::assertFalse(Event::run('unknown', $payload));
    }

    public function testDefaultPayloadAndConfigStack(): void
    {
        $calls = [];
        Event::processBindConfigStack([
            'one' => [function ($value) use (&$calls) { $calls[] = $value; }, function () use (&$calls) { $calls[] = 'second'; }],
            'two' => function () use (&$calls) { $calls[] = 'third'; },
        ]);
        self::assertTrue(Event::run('one'));
        self::assertInstanceOf(DTArrayObject::class, $calls[0]);
        self::assertSame('second', $calls[1]);
        self::assertTrue(Event::run('two'));
        self::assertSame('third', $calls[2]);
    }

    public function testWildcardCanBeEnabledAndRunsBeforeExactListener(): void
    {
        $calls = [];
        Event::bind('order.*', function ($value, DTEventContext $context) use (&$calls) {
            $calls[] = [$context->get_sEvent(), $context->get_sEventOrigin()];
        });
        Event::bind('order.created', function () use (&$calls) { $calls[] = 'exact'; });
        self::assertFalse(Event::run('order.other', 1));
        Registry::set('MVC_EVENT_ENABLE_WILDCARD', true);
        self::assertTrue(Event::run('order.created', 1));
        self::assertSame([['order.*', 'order.created'], 'exact'], $calls);
        self::assertTrue(Event::run('order.other', 1));
        self::assertFalse(Event::run('unrelated', 1));
    }

    public function testDeleteOneAndAllListeners(): void
    {
        Event::bind('one', function () {});
        Event::bind('two', function () {});
        self::assertTrue(Event::delete('one'));
        self::assertSame([], Event::getBonded('one'));
        self::assertFalse(Event::run('one', 1));
        self::assertTrue(Event::run('two', 1));
        self::assertTrue(Event::delete());
        self::assertSame([], Event::getListeners());
        self::assertFalse(Event::run('two', 1));
    }
}