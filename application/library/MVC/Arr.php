<?php
/**
 * Arr.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */


namespace MVC;

class Arr
{
    /**
     * @example Arr::recursiveFind(Convert::objectToArray(Route::$aMethodRoute), 'get-404');
     *          returns [0 => 'GET', 1 => '/404/', 2 => 'tag']
     * @param array<array-key, mixed> $aHaystack
     * @param mixed $sNeedle
     * @return array<array-key, mixed>|int|string
     */
    public static function recursiveFind(array $aHaystack, mixed $sNeedle): int|array|string
    {
        foreach ($aHaystack as $sFirstLevelKey => $mValue)
        {
            if ($sNeedle === $mValue)
            {
                return array($sFirstLevelKey);
            }
            elseif (is_array($mValue))
            {
                $oCallback = self::recursiveFind($mValue, $sNeedle);

                if ($oCallback)
                {
                    return array_merge(array($sFirstLevelKey), $oCallback);
                }
            }
        }

        return array();
    }

    /**
     * trims string values of an array recursively
     * @param mixed $mData
     * @return array|mixed|string
     */
    public static function recursiveTrim(mixed $mData)
    {
        return is_array($mData)
            ? array_map('\MVC\Arr::recursiveTrim', $mData)
            : (
            is_string($mData)
                ? trim($mData)
                : $mData
            );
    }

    /**
     * changes case of keys in an array; multidimensional ones as well
     * @param array<array-key, mixed> $aData
     * @param int   $iKeyCase default=CASE_LOWER; use CASE_LOWER|CASE_UPPER;
     * @return array<array-key, mixed>
     */
    public static function changeKeyCase(array $aData = array(), int $iKeyCase = CASE_LOWER)
    {
        $iKeyCase = (abs($iKeyCase) >= CASE_UPPER) ? CASE_UPPER : CASE_LOWER;

        return array_map(
            function($mItem) use ($iKeyCase) {

                if (true === is_array($mItem))
                {
                    $mItem = self::changeKeyCase($mItem, $iKeyCase);
                }

                return $mItem;
            },
            array_change_key_case($aData, $iKeyCase)
        );
    }
}
