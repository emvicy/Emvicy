<?php

namespace Test\Unit;

use MVC\WorkerTrait;
use PHPUnit\Framework\TestCase;

class WorkerTraitTest extends TestCase
{
    public function testEmptyJobIdentifiersAreRejected(): void
    {
        self::assertFalse(WorkerTraitTestWorker::concreteJob());
        self::assertFalse(WorkerTraitTestWorker::concreteJob(0));
        self::assertFalse(WorkerTraitTestWorker::nextJob());
        self::assertFalse(WorkerTraitTestWorker::nextJob('0'));
    }
}

class WorkerTraitTestWorker
{
    use WorkerTrait;

    public static function work(mixed $job): void
    {
    }
}