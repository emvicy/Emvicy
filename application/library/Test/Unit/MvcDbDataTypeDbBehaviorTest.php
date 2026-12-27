<?php

namespace Test\Unit;

use MVC\DB\DataType\DB\Constraint;
use MVC\DB\DataType\DB\Field;
use MVC\DB\DataType\DB\Foreign;
use MVC\DB\DataType\DB\Table;
use MVC\DB\DataType\DB\TableDataType;
use PHPUnit\Framework\TestCase;

class MvcDbDataTypeDbBehaviorTest extends TestCase
{
    public function testConstraintInitializesSerializesAndClearsProperties(): void
    {
        $data = ['COLUMN_NAME' => 'user_id', 'CONSTRAINT_NAME' => 'fk_user',
            'REFERENCED_COLUMN_NAME' => 'id', 'REFERENCED_TABLE_NAME' => 'users'];
        $constraint = Constraint::create($data + ['unknown' => 'ignored']);
        self::assertSame($data, $constraint->getPropertyArray());
        self::assertSame('user_id', $constraint->get_COLUMN_NAME());
        self::assertSame('fk_user', $constraint->get_CONSTRAINT_NAME());
        self::assertSame('id', $constraint->get_REFERENCED_COLUMN_NAME());
        self::assertSame('users', $constraint->get_REFERENCED_TABLE_NAME());
        self::assertSame($data, json_decode((string) $constraint, true));
        self::assertSame($constraint, $constraint->flushProperties());
        self::assertSame(array_fill_keys(array_keys($data), ''), $constraint->getPropertyArray());
    }

    public function testForeignDefaultsAndCustomReferentialActions(): void
    {
        $foreign = Foreign::create();
        self::assertSame('INT(11) NULL AFTER `id`', $foreign->get_sForeignKeySQL());
        self::assertSame('id', $foreign->get_sReferenceKey());
        self::assertSame(Foreign::DELETE_NO_ACTION, $foreign->get_sOnDelete());
        self::assertSame(Foreign::UPDATE_NO_ACTION, $foreign->get_sOnUpdate());
        $data = ['sForeignKey' => 'account_id', 'sForeignKeySQL' => 'BIGINT NOT NULL',
            'sReferenceTable' => 'accounts', 'sReferenceKey' => 'account_id',
            'sOnDelete' => Foreign::DELETE_CASCADE, 'sOnUpdate' => Foreign::UPDATE_RESTRICT,
            'sComment' => 'owner'];
        $foreign = Foreign::create($data + ['unknown' => 'ignored']);
        self::assertSame($data, $foreign->getPropertyArray());
        self::assertSame('account_id', $foreign->get_sForeignKey());
        self::assertSame('accounts', $foreign->get_sReferenceTable());
        self::assertSame(Foreign::DELETE_CASCADE, $foreign->get_sOnDelete());
        self::assertSame(Foreign::UPDATE_RESTRICT, $foreign->get_sOnUpdate());
        self::assertSame($data, json_decode($foreign->getPropertyJson() ?: '', true));
        self::assertSame($foreign, $foreign->flushProperties());
        self::assertSame(array_fill_keys(array_keys($data), ''), $foreign->getPropertyArray());
    }

    public function testFieldDefaultsAndConfiguredValues(): void
    {
        $field = Field::create();
        self::assertSame(['sName' => '', 'iLength' => 0, 'bIsChangeable' => true, 'oType' => null,
            'sCharacter' => '', 'sCollate' => '', 'bNull' => true, 'sComment' => ''], $field->getPropertyArray());
        $field = Field::create(['sName' => 'title', 'iLength' => 255, 'bIsChangeable' => false,
            'sCharacter' => Field::CHARACTER_UTF8, 'sCollate' => Field::COLLATE_UTF8_BIN,
            'bNull' => false, 'sComment' => 'display name', 'unknown' => 'ignored']);
        self::assertSame('title', $field->get_sName());
        self::assertSame(255, $field->get_iLength());
        self::assertFalse($field->get_bIsChangeable());
        self::assertSame('utf8', $field->get_sCharacter());
        self::assertSame('utf8_bin', $field->get_sCollate());
        self::assertFalse($field->get_bNull());
        self::assertSame('display name', $field->get_sComment());
        self::assertSame($field, $field->set_iLength(42));
        self::assertSame(42, $field->get_iLength());
        self::assertSame($field->getPropertyArray(), json_decode($field->getPropertyJson() ?: '', true));
    }

    public function testTableConvertsArrayFieldsPreservesObjectsAndAppends(): void
    {
        $existing = Field::create(['sName' => 'id']);
        $table = Table::create(['sName' => 'users', 'aField' => [
            'existing' => $existing, 'new' => ['sName' => 'email', 'iLength' => 128],
        ], 'unknown' => 'ignored']);
        self::assertSame('users', $table->get_sName());
        $fields = $table->get_aField();
        self::assertSame($existing, $fields['existing']);
        self::assertInstanceOf(Field::class, $fields['new']);
        self::assertSame('email', $fields['new']->get_sName());
        self::assertSame(128, $fields['new']->get_iLength());
        $last = Field::create(['sName' => 'active']);
        self::assertSame($table, $table->add_aField($last));
        self::assertSame($last, $table->get_aField()[0]);
        self::assertSame($table, $table->set_aField([]));
        self::assertSame([], $table->get_aField());
    }

    public function testTableDataTypeDefaultsAndFluentSetters(): void
    {
        $record = TableDataType::create();
        self::assertSame(['id' => 0, 'stampChange' => '', 'stampCreate' => ''], $record->getPropertyArray());
        self::assertSame($record, $record->set_id(7));
        self::assertSame($record, $record->set_stampChange('2025-01-02'));
        self::assertSame($record, $record->set_stampCreate('2025-01-01'));
        self::assertSame(7, $record->get_id());
        self::assertSame('2025-01-02', $record->get_stampChange());
        self::assertSame('2025-01-01', $record->get_stampCreate());
        self::assertSame($record->getPropertyArray(), json_decode((string) $record, true));
    }
}
