<?php

namespace Foo\Test\Unit;

use MVC\Http\Status_Created_201;
use MVC\Http\Status_Not_Found_404;
use MVC\Http\Status_Service_Unavailable_503;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

#[RunTestsInSeparateProcesses]
class HttpStatusBehaviorTest extends TestCase
{
    public function testStatusClassesSetTheirExpectedResponseCodes(): void
    {
        $_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
        foreach ([
            [Status_Created_201::class, 201, 'Created'],
            [Status_Not_Found_404::class, 404, 'Not Found'],
            [Status_Service_Unavailable_503::class, 503, 'Service Unavailable'],
        ] as [$class, $code, $description])
        {
            self::assertSame($code, $class::CODE);
            self::assertSame($description, $class::DESCRIPTION);
            $class::header();
            self::assertSame($code, http_response_code());
        }
    }
}