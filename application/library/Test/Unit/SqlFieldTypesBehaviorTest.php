<?php

namespace Foo\Test\Unit;

use MVC\DB\DataType\SQL\FieldType;
use MVC\DB\DataType\SQL\FieldTypeConcrete;
use PHPUnit\Framework\TestCase;

class SqlFieldTypesBehaviorTest extends TestCase
{
    public function testBaseTypesIgnoreUnknownInputAndSerializeEmptyProperties(): void
    {
        foreach ([FieldType::class, FieldTypeConcrete::class] as $class) {
            $type = $class::create(['unknown' => 'value']);

            self::assertInstanceOf($class, $type);
            self::assertSame([], $type->getPropertyArray());
            self::assertSame('[]', $type->getPropertyJson());
            self::assertSame('[]', (string) $type);
            self::assertSame($class::DTHASH, $type->getConstantArray()['DTHASH']);
            self::assertSame($type, $type->flushProperties());
            self::assertSame([], $type->getPropertyArray());
        }
    }

    public function testConcreteFactoriesCurrentlyRejectTheParentConstructorArgument(): void
    {
        $names = [
            'Char', 'Varchar', 'Binary', 'Varbinary', 'Tinyblob', 'Blob',
            'Mediumblob', 'Longblob', 'Tinytext', 'Text', 'Mediumtext', 'Longtext',
            'Enum', 'Set', 'Bit', 'Tinyint', 'Bool', 'Boolean', 'Smallint',
            'Mediumint', 'Int', 'Bigint', 'Float', 'Double', 'Date', 'Datetime',
            'Timestamp', 'Time', 'Year', 'Geometry', 'Point', 'Linestring',
            'Polygon', 'Geometrycollection', 'Multilinestring', 'Multipoint',
            'Multipolygon', 'Json',
        ];

        foreach ($names as $name) {
            $class = 'MVC\\DB\\DataType\\SQL\\Type' . $name;
            $factory = 'type' . $name;
            foreach ([static fn() => $class::create(), static fn() => FieldType::$factory()] as $create) {
                try {
                    $create();
                    self::fail($class . ' unexpectedly constructed successfully');
                } catch (\TypeError $error) {
                    self::assertStringContainsString('FieldTypeConcrete::__construct()', $error->getMessage(), $class);
                    self::assertStringContainsString('DTValue', $error->getMessage(), $class);
                }
            }
        }
    }
}