<?php
/**
 * SqlToOpenApi.php
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Equiv;

class SqlToOpenApi
{
    /**
     * @var string[]
     */
    protected static $aMap = array(

        // string
        'tinyblob' => 'string',
        'blob' => 'string',
        'mediumblob' => 'string',
        'longblob' => 'string',

        'binary' => 'string',
        'varbinary' => 'string',
        'varchar' => 'string',
        'char' => 'string',
        'tinytext' => 'string',
        'text' => 'string',
        'mediumtext' => 'string',
        'longtext' => 'string',
        'enum' => 'string',
        'set' => 'string',

        'date' => 'string',
        'time' => 'string',
        'datetime' => 'string',
        'timestamp' => 'string',
        'year' => 'string',

        'geometry' => 'string',
        'point' => 'string',
        'linestring' => 'string',
        'polygon' => 'string',
        'geometrycollection' => 'string',
        'multilinestring' => 'string',
        'multipoint' => 'string',
        'multipolygon' => 'string',

        'json' => 'string',

        // int
        'tinyint' => 'integer',
        'smallint' => 'integer',
        'mediumint' => 'integer',
        'int' => 'integer',
        'integer' => 'integer',
        'bigint' => 'integer',

        // float
        'float' => 'number',
        'double' => 'number',

        // bool
        'bit' => 'boolean',
        'boolean' => 'boolean',
        'bool' => 'boolean',

        // array
        // This type does not exist in MySQL, but it does exist in OpenAPI
        'array' => 'array',
    );

    /**
     * @param string $sType
     * @param string $sFallback
     * @return string
     */
    public static function getEquivalentType(string $sType = '', string $sFallback = 'string') : string
    {
        return (string) (self::$aMap[$sType] ?? $sFallback);
    }

    /**
     * @return string[]
     */
    public static function getMapArray() : array
    {
        return self::$aMap;
    }

    /**
     * @return array<array-key, mixed>
     */
    public static function getMapValuesUnique() : array
    {
        return array_values(
            array_unique(
                self::getMapArray()
            )
        );
    }
}
