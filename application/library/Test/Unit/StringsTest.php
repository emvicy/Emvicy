<?php

namespace Foo\Test\Unit;

use MVC\Strings;
use PHPUnit\Framework\TestCase;

class StringsTest extends TestCase
{
    public function testPathCleanupAndProtocolHandling(): void
    {
        self::assertSame('folder/file', Strings::removeDoubleDotSlashesFromString('  ../folder/../file  '));
        self::assertSame('https:/example.com/a/b', Strings::replaceMultipleForwardSlashesByOneFromString(' https://example.com//a///b '));
        self::assertSame('https://example.com/a/b', Strings::replaceMultipleForwardSlashesByOneFromString(' https://example.com//a///b ', true));
    }

    public function testSeoAndMarkdownConversion(): void
    {
        self::assertSame('aepfel-oel', Strings::seofy(' Äpfel & Öl '));
        self::assertSame('Hello-World', Strings::seofy('Hello World', '-', false));
        self::assertSame('<strong>bold</strong>', Strings::parsedown('**bold**'));
        self::assertSame('<h1>Title</h1>', Strings::parsedown('# Title'));
    }

    public function testNumericExtractionPreservesTypesAndOptionalKeys(): void
    {
        $input = 'word 42 -3 2.5 end';
        self::assertSame([42, -3.0, 2.5], Strings::getNumeric($input));
        self::assertSame([1 => '42', 2 => '-3', 3 => '2.5'], Strings::getNumeric($input, false));
        self::assertSame([42], Strings::getInt($input));
        self::assertSame([-3.0, 2.5], Strings::getFloat($input));
        self::assertSame([], Strings::getNumeric('abc 12x'));
    }

    public function testJsonValidationAndExtraction(): void
    {
        self::assertTrue(Strings::isJson('null'));
        self::assertTrue(Strings::isJson('{"nested":{"a":1}}'));
        self::assertFalse(Strings::isJson('{broken}'));
        self::assertFalse(Strings::isJson(''));
        $input = 'before {bad} middle {"nested":{"a":1}} after';
        self::assertSame([1 => '{"nested":{"a":1}}'], Strings::getJson($input));
        self::assertSame(['{bad}', '{"nested":{"a":1}}'], Strings::getJson($input, false));
        self::assertSame([], Strings::getJson('no objects'));
    }

    public function testUtf8AndWhitespaceHandling(): void
    {
        self::assertTrue(Strings::isUtf8('Grüße 😀'));
        self::assertTrue(Strings::isUtf8(''));
        self::assertFalse(Strings::isUtf8("\xC3"));
        self::assertFalse(Strings::isUtf8("\xFF"));
        self::assertSame('one two three', Strings::tidy("  one\n\ttwo   three  "));
    }

    public function testUuidHasVersionAndVariantAndCanBeRecognized(): void
    {
        $uuid = Strings::uuid4();
        self::assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $uuid);
        self::assertTrue(Strings::isUuid4($uuid));
        self::assertFalse(Strings::isUuid4('not-a-uuid'));
        self::assertFalse(Strings::isUuid4(null));
    }

    public function testMarkupAndCutOff(): void
    {
        self::assertTrue(Strings::isMarkup('<b>hello</b>', false));
        self::assertFalse(Strings::isMarkup('plain text', false));
        self::assertSame('<b>hello</b>', Strings::markupRepair('<b>hello'));
        self::assertSame('<p>Hello</p>', Strings::markupPurify('<html><body><p>Hello</p></body></html>'));
        self::assertSame('äb...', Strings::cutOff('äbc', 2, '...', false));
        self::assertSame('äbc', Strings::cutOff('äbc', 3, '...', false));
        self::assertSame('<b>he</b>...', Strings::cutOff('<b>hello</b>', 5, '...'));
    }

    public function testListEscapesValuesAndRendersNestedArrays(): void
    {
        self::assertSame('plain', Strings::ulli('plain'));
        $html = Strings::ulli(['key' => '<tag>', 'nested' => ['child' => 'value']]);
        self::assertStringContainsString('&lt;tag&gt;', $html);
        self::assertStringContainsString('array(...', $html);
        self::assertStringContainsString('child', $html);
        self::assertSame(2, substr_count($html, '<ul'));
    }

    public function testRandomOutputsMeetTheirConstraints(): void
    {
        $value = Strings::random(4, '!', 1, 1, 1, 1, 'a', 'B', '7');
        self::assertSame(4, strlen($value));
        foreach (['a', 'B', '7', '!'] as $character)
        {
            self::assertStringContainsString($character, $value);
        }
        self::assertSame('AAAA', Strings::randomAscii(4, 65, 65));
        self::assertSame('', Strings::randomAscii(0));
    }

    public function testHtmlHighlightEscapesMarkupAndSanitizesWrapper(): void
    {
        $highlighted = Strings::highlight_html('<b>text</b>', 'code1');
        self::assertStringStartsWith('<code>', $highlighted);
        self::assertStringEndsWith('</code>', $highlighted);
        self::assertStringContainsString('&lt;', $highlighted);
        self::assertStringNotContainsString('<b>', $highlighted);
    }
}