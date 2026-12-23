<?php

namespace Foo\Test\Unit;

use MVC\Attr;
use PHPUnit\Framework\TestCase;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::IS_REPEATABLE)]
class ExampleAttribute
{
    public function __construct(public string $value) {}
}

#[\Attribute(\Attribute::TARGET_CLASS)]
class OtherAttribute extends ExampleAttribute
{
}

#[ExampleAttribute('first')]
#[OtherAttribute(value: 'second')]
class AttributedClass
{
}

#[ExampleAttribute('first')]
#[ExampleAttribute('second')]
class RepeatedAttributedClass
{
}

#[MissingAttribute('unknown')]
class UnknownAttributedClass
{
}

class UnattributedClass
{
}

class AttrTest extends TestCase
{
    public function testDefaultScopeReturnsNamesArgumentsAndInstances(): void
    {
        $data = Attr::getData(new \ReflectionClass(AttributedClass::class));
        self::assertSame([ExampleAttribute::class, OtherAttribute::class], array_keys($data));
        self::assertSame(ExampleAttribute::class, $data[ExampleAttribute::class]['name']);
        self::assertSame(['first'], $data[ExampleAttribute::class]['argument']);
        self::assertInstanceOf(ExampleAttribute::class, $data[ExampleAttribute::class]['instance']);
        self::assertSame('first', $data[ExampleAttribute::class]['instance']->value);
        self::assertSame(['value' => 'second'], $data[OtherAttribute::class]['argument']);
        self::assertSame('second', $data[OtherAttribute::class]['instance']->value);
    }

    public function testScopesReturnOrderedListsAndFilteredResultIsFirstMatch(): void
    {
        $reflection = new \ReflectionClass(AttributedClass::class);
        self::assertSame([ExampleAttribute::class, OtherAttribute::class], Attr::getData($reflection, null, 0, 'name'));
        self::assertSame([['first'], ['value' => 'second']], Attr::getData($reflection, null, 0, 'argument'));
        $instances = Attr::getData($reflection, null, 0, 'instance');
        self::assertInstanceOf(OtherAttribute::class, $instances[1]);
        self::assertSame('second', $instances[1]->value);
        self::assertSame(['value' => 'second'], Attr::getData($reflection, OtherAttribute::class, 0, 'argument'));
        self::assertSame('first', Attr::getData($reflection, ExampleAttribute::class, \ReflectionAttribute::IS_INSTANCEOF, 'instance')->value);
        self::assertSame([], Attr::getData($reflection, null, 0, 'unknown')[0]);
    }

    public function testMissingAndRepeatedAttributes(): void
    {
        $reflection = new \ReflectionClass(UnattributedClass::class);
        self::assertSame([], Attr::getData($reflection));
        self::assertFalse(Attr::getData($reflection, ExampleAttribute::class));
        $repeated = new \ReflectionClass(RepeatedAttributedClass::class);
        self::assertSame([['first'], ['second']], Attr::getData($repeated, null, 0, 'argument'));
        self::assertSame(['first'], Attr::getData($repeated, ExampleAttribute::class, 0, 'argument'));
        self::assertSame(['second'], Attr::getData($repeated)[ExampleAttribute::class]['argument']);
    }

    public function testUnknownAttributeDoesNotRequireInstantiation(): void
    {
        $data = Attr::getData(new \ReflectionClass(UnknownAttributedClass::class));
        self::assertSame(['unknown'], $data[MissingAttribute::class]['argument']);
        self::assertNull($data[MissingAttribute::class]['instance']);
    }
}