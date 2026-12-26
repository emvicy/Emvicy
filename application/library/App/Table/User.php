<?php

namespace App\Table;

use App\DataType\DTAppTableUser;
use MVC\DataType\DTDBWhere;
use MVC\DB\DataType\DB\Foreign;
use MVC\DB\Model\Db;
use MVC\DB\Trait\TraitDbInit;
use MVC\Event;
use MVC\Strings;

class User extends Db
{
    use TraitDbInit;

    /**
     * @var array<array-key, mixed>
     */
    protected array $aField = array();

    /**
     * @param array<array-key, mixed> $aDbConfig
     * @throws \ReflectionException
     */
    public function __construct(array $aDbConfig = array())
    {
        $this->aField = array(
            'email'     => "varchar(255)    NOT NULL UNIQUE         COMMENT 'e-mail'",
            'active'    => "int(1)          NOT NULL DEFAULT '0'    COMMENT 'active'",
            'uuid'      => "varchar(36)     NOT NULL DEFAULT UUID() UNIQUE COMMENT 'uuid permanent'",
            'uuidtmp'   => "varchar(36)         NULL UNIQUE         COMMENT 'uuid temporary'",
            'password'  => "varchar(60)     NOT NULL                COMMENT 'Password'",
            'nickname'  => "varchar(10)         NULL                COMMENT 'Abbreviation'",
            'forename'  => "varchar(25)         NULL                COMMENT 'First name'",
            'lastname'  => "varchar(25)         NULL                COMMENT 'Last name'",
            "description"   => "text            NULL                COMMENT 'Description'",
        );

        // run setup after "foreign tables"
        Event::bind('mvc.db.model.db.setForeignKey.after', function ($oDTValue) {
            // after `id_FooModelTableGroup` was added to this table
            if ($this->sTableName === $oDTValue->get_mValue()['sTable'] && 'id_AppTableGroup' === $oDTValue->get_mValue()['oDtDbForeign']->get_sForeignKey()) {
                $this->seed();
            }
        });

        // this table requires table Group
        Group::init($aDbConfig);

        // basic creation of the table
        parent::__construct($this->aField, $aDbConfig);

        $this->setForeignKey(
            Foreign::create()
                ->set_sForeignKey('id_AppTableGroup')
                ->set_sReferenceTable('AppTableGroup')
                ->set_sOnDelete(Foreign::DELETE_CASCADE)
                ->set_sComment('Group')
        );
    }

    //------------------------------------------------------------------------------------------------------------------

    /**
     * @return void
     * @throws \ReflectionException
     */
    public function seed()
    {
        $oDTAppTableUser = DTAppTableUser::create()
            ->set_id_AppTableGroup(1)
            ->set_email('emvicy@example.com')
            ->set_active(1)
            ->set_uuid(Strings::uuid4())
            ->set_uuidtmp(Strings::uuid4())
            ->set_password(password_hash('emvicy@example.com', PASSWORD_DEFAULT))
            ->set_nickname('emvicy')
            ->set_forename('emvicy')
            ->set_lastname('emvicy')
            ->set_description('emvicy@example.com')
            ->set_stampChange(date('Y-m-d H:i:s'))
            ->set_stampCreate(date('Y-m-d H:i:s'))
        ;
        $bExists = (false === empty($this->fetchRow("SELECT * FROM `" . $this->sTableName . "` WHERE 1 AND `email` = '" . $oDTAppTableUser->get_email() . "'")));

        if (false === $bExists)
        {
            $this->create($oDTAppTableUser);
        }
    }
}
