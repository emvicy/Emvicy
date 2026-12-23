<?php

namespace Test\Unit {
    use MVC\Enum\EnumHttpHeaderCacheControl;
    use MVC\Enum\EnumHttpHeaderRetryAfter;
    use MVC\Http\Header;
    use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
    use PHPUnit\Framework\TestCase;

    /**
     *
     */
    #[RunTestsInSeparateProcesses]
    class HttpHeaderBehaviorTest extends TestCase
    {
        /**
         * @return void
         */
        protected function setUp(): void
        {
            require_once __DIR__ . '/fixtures/HttpHeaderBehaviorRecorder.php';
            $GLOBALS['httpHeaderBehaviorRecorded'] = [];
        }

        /**
         * @return void
         */
        public function testContentAndDownloadHeadersAreFluentAndEncoded(): void
        {
            $header = Header::init();
            self::assertSame($header, Header::init());
            self::assertSame($header, $header->Content_Type('text/plain')->Content_Length(42)->Content_Disposition_Attachment('a b.txt'));
            self::assertSame([
                ['Content-Type: text/plain', true, 0],
                ['Content-Length: 42', true, 0],
                ['Content-Disposition: attachment; filename=a+b.txt', true, 0],
            ], $GLOBALS['httpHeaderBehaviorRecorded']);
        }

        /**
         * @return void
         */
        public function testCacheControlAcceptsSingleAndMultipleDirectives(): void
        {
            $header = Header::init();
            $header->Cache_Control(EnumHttpHeaderCacheControl::NoCache);
            $header->Cache_Control([EnumHttpHeaderCacheControl::NoStore, EnumHttpHeaderCacheControl::MustRevalidate]);
            $header->Cache_Control([]);
            self::assertSame([
                ['Cache-Control: no-cache', true, 0],
                ['Cache-Control: no-store,must-revalidate', true, 0],
                ['Cache-Control: ', true, 0],
            ], $GLOBALS['httpHeaderBehaviorRecorded']);
        }

        /**
         * @return void
         * @throws \ReflectionException
         */
        public function testRedirectRefreshAndCookieOptions(): void
        {
            $header = Header::init();
            $header->Location('');
            self::assertSame([], $GLOBALS['httpHeaderBehaviorRecorded']);
            $header->Location('/next', false, 307, false);
            $header->Refresh(5, ' /next ');
            $header->Set_Cookie('session', 'a b;=', 0, '/', 'example.test', 'Strict', true, true);
            self::assertSame([
                ['Location: /next', false, 307],
                ['Refresh: 5;url=/next', false, 0],
                ['Set-Cookie: session=a%20b%3B%3D;path=/;domain=example.test;SameSite=Strict;secure;HttpOnly;', false, 0],
            ], $GLOBALS['httpHeaderBehaviorRecorded']);
        }

        /**
         * @return void
         * @throws \ReflectionException
         */
        public function testDatesAndSecurityPolicyAreFormatted(): void
        {
            $header = Header::init();
            $header->Last_Modified(0)->Retry_After(0, EnumHttpHeaderRetryAfter::UnixTimestamp);
            $header->ContentSecurityPolicy(['Content-Security-Policy' => " default-src   'self'\n img-src https: ", 'unknown' => 'ignored']);
            self::assertSame([
                ['Last-Modified: Thu, 01 Jan 1970 00:00:00 GMT', true, 0],
                ['Retry-After: Thu, 01 Jan 1970 00:00:00 GMT', true, 0],
                ["Content-Security-Policy: default-src 'self' img-src https:", true, 0],
            ], $GLOBALS['httpHeaderBehaviorRecorded']);
        }
    }
}