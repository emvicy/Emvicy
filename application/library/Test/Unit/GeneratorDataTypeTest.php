<?php

namespace Test\Unit;

use MVC\DataType\DTClass;
use MVC\DataType\DTProperty;
use MVC\DataType\DTValue;
use MVC\Event;
use MVC\Generator\DataType;
use PHPUnit\Framework\TestCase;

class GeneratorDataTypeTest extends TestCase
{
    public function testNullableArrayPhpDocContainsNullOnlyOnce(): void
    {
        $property = DTProperty::create([
            'key' => 'items',
            'var' => 'array',
            'nullable' => true,
            'forceCasting' => false,
        ]);
        $method = new \ReflectionMethod(DataType::class, 'createProperty');
        $output = $method->invoke(DataType::create(), $property);

        self::assertStringContainsString('@var array<array-key, mixed>|null', $output);
        self::assertStringNotContainsString('|null|null', $output);
    }

    public function testArraySetterUsesValueChangedByBeforeEvent(): void
    {
        $property = DTProperty::create([
            'key' => 'items',
            'var' => 'array',
            'nullable' => true,
            'forceCasting' => false,
        ]);
        $generator = DataType::create();
        (new \ReflectionProperty(DataType::class, 'bCreateEvents'))->setValue($generator, true);
        $method = new \ReflectionMethod(DataType::class, 'createSetter');
        $output = $method->invoke($generator, $property, 'Example');

        self::assertStringContainsString('@param array<array-key, mixed>|null $mValue', $output);
        self::assertStringContainsString('$mValue = $oDTValue->get_mValue();', $output);
        self::assertStringContainsString('$this->items = $mValue;', $output);
    }

    public function testArrayAdderInitializesItsCollectionBeforeAppending(): void
    {
        $property = DTProperty::create([
            'key' => 'items',
            'var' => 'array',
            'nullable' => true,
            'forceCasting' => false,
        ]);
        $method = new \ReflectionMethod(DataType::class, 'createAddFunctionForArray');
        $output = $method->invoke(DataType::create(), $property, 'Example');

        self::assertStringContainsString('$this->items = (array) $oDTValue->get_mValue();', $output);
        self::assertStringContainsString('$this->items[] = $mValue;', $output);
    }

    public function testConstructorDefaultsAndRepeatedValueReads(): void
    {
        $class = DTClass::create()->set_name('Example');
        $class->add_DTProperty(DTProperty::create(['key' => 'number', 'var' => 'int', 'value' => 42]));
        $class->add_DTProperty(DTProperty::create(['key' => 'emptyFloat', 'var' => 'float', 'value' => null]));
        $class->add_DTProperty(DTProperty::create(['key' => 'decimal', 'var' => 'double', 'value' => 1.5]));
        $method = new \ReflectionMethod(DataType::class, 'createConstructor');
        $output = $method->invoke(DataType::create(), $class);

        self::assertStringContainsString('$this->number = 42;', $output);
        self::assertStringContainsString('$this->emptyFloat = null;', $output);
        self::assertStringContainsString('$this->decimal = 1.5;', $output);

        $class = DTClass::create()->set_name('Example');
        $class->add_DTProperty(DTProperty::create(['key' => 'number', 'var' => 'int', 'value' => 42]));
        $previous = Event::$aEvent['DTProperty.get_value.before'] ?? null;
        $reads = 0;
        try
        {
            Event::$aEvent['DTProperty.get_value.before'] = [];
            Event::bind('DTProperty.get_value.before', static function (DTValue $value) use (&$reads): void {
                ++$reads;
                if (3 === $reads)
                {
                    $value->set_mValue(null);
                }
            });
            $output = $method->invoke(DataType::create(), $class);
            self::assertStringContainsString('$this->number = null;', $output);
            self::assertSame(3, $reads);
        }
        finally
        {
            if (null === $previous)
            {
                unset(Event::$aEvent['DTProperty.get_value.before']);
            }
            else
            {
                Event::$aEvent['DTProperty.get_value.before'] = $previous;
            }
        }
    }
}
