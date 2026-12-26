<?php

namespace App\Table;

use App\DataType\DTAppTableGroup;
use MVC\DataType\DTDBWhere;
use MVC\DB\Model\Db;
use MVC\DB\Trait\TraitDbInit;
use MVC\Event;
use MVC\Strings;

class Group extends Db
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
            'name'          => "varchar(255)    COLLATE utf8_general_ci NOT NULL    UNIQUE  COMMENT 'Group'",
            'gid'           => "int(6)          DEFAULT '1000'          NOT NULL            COMMENT 'GID'",
            'active'        => "int(1)          DEFAULT '0'             NOT NULL            COMMENT 'active'",
            'uuid'          => "varchar(36)     COLLATE utf8_general_ci NOT NULL    UNIQUE  COMMENT 'uuid permanent'",
            "description"   => "text            DEFAULT ''              NOT NULL            COMMENT 'Description'",
        );

        // run seed() after "createTable"
        Event::bind('mvc.db.model.db.createTable.after', function ($oDTValue) {
            if ($this->sTableName === $oDTValue->get_mValue()['sTable']) {
                $this->seed();
            }
        });

        // basic creation of the table
        parent::__construct(
            $this->aField,
            $aDbConfig
        );
    }

    //------------------------------------------------------------------------------------------------------------------

    /**
     * @return void
     * @throws \ReflectionException
     */
    public function seed()
    {
        $aGroup = array(
            0 => 'root',
            100 => 'admin',
            1000 => 'user',
            10000 => 'guest'
        );

        foreach ($aGroup as $iGid => $sName)
        {
            $oDTAppTableGroup = DTAppTableGroup::create()
                ->set_description('')
                ->set_gid($iGid)
                ->set_name($sName)
                ->set_active(1)
                ->set_uuid(Strings::uuid4())
                ->set_stampChange(date('Y-m-d H:i:s'))
                ->set_stampCreate(date('Y-m-d H:i:s'))
            ;
            $bExists = (false === empty($this->fetchRow("SELECT * FROM `" . $this->sTableName . "` WHERE 1 AND `name` = '" . $oDTAppTableGroup->get_name() . "'")));

            if (false === $bExists)
            {
                $this->create($oDTAppTableGroup);
            }
        }
    }
}
