<?php

namespace Test\Unit;

use MVC\Xml;
use PHPUnit\Framework\TestCase;

final class XmlTest extends TestCase
{
    public function testValidXmlIsRecognized(): void
    {
        $previous = libxml_use_internal_errors();
        try
        {
            self::assertTrue(Xml::isValid('<root><item>value</item></root>'));
        }
        finally
        {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    public function testToArrayPreservesAttributesAndCdata(): void
    {
        self::assertSame(
            ['attributes' => ['id' => '42'], 'Name' => 'A & B'],
            Xml::toArray('<root id="42"><Name><![CDATA[A & B]]></Name></root>')
        );
        self::assertSame(['name' => 'value'], Xml::toArray('<root><Name>value</Name></root>', CASE_LOWER));
    }

    public function testBeautifyFormatsXml(): void
    {
        self::assertSame("<?xml version=\"1.0\"?>\n<root>\n  <item>value</item>\n</root>\n", Xml::beautify('<root><item>value</item></root>'));
    }

    public function testReplaceNamespacePrefixes(): void
    {
        $previous = libxml_use_internal_errors();
        try
        {
            $xml = '<ns:root xmlns:ns="urn:test"><ns:item>value</ns:item></ns:root>';
            self::assertSame('<root ns="urn:test"><item>value</item></root>', Xml::replaceDC($xml));
            self::assertSame('<ns_root xmlns_ns="urn:test"><ns_item>value</ns_item></ns_root>', Xml::replaceDC($xml, true, '_'));
        }
        finally
        {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}