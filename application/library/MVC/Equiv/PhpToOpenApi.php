<?php
/**
 * PhpToOpenApi.php
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Equiv;

class PhpToOpenApi
{
    /**
     * @var string[]
     */
    protected static $aMap = array(
        'string' => 'string',
        'int' => 'integer',
        'integer' => 'integer',
        'float' => 'number',
        'double' => 'number',
        'bool' => 'boolean',
        'boolean' => 'boolean',
        'array' => 'array',
        'object' => 'object',
        'null' => 'string', # since openapi3: add 'nullable: true' to your openapi spec
        'resource' => 'string',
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
