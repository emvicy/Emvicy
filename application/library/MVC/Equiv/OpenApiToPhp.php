<?php
/**
 * OpenApiToPhp.php
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Equiv;

class OpenApiToPhp
{
    /**
     * @var string[]
     */
    protected static $aMap = array(
        'string' => 'string',
        'number' => 'float',
        'integer' => 'integer',
        'boolean' => 'bool',
        'array' => 'array',
        'object' => 'object',
    );

    /**
     * @param string $sType
     * @return string
     */
    public static function getEquivalentType(string $sType = '') : string
    {
        return (string) (self::$aMap[$sType] ?? 'string');
    }

    /**
     * @return string[]
     */
    public static function getMapArray() : array
    {
        return self::$aMap;
    }
}
