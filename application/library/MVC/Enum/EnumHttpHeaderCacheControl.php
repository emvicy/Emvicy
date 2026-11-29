<?php
/**
 * EnumHttpHeaderCacheControl.php
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Enum;

enum EnumHttpHeaderCacheControl
{
    case NoCache;
    case NoStore;
    case MustRevalidate;

    /**
     * @return string
     */
    public function value(): string
    {
        return match($this)
        {
            self::NoCache => 'no-cache',
            self::NoStore => 'no-store',
            self::MustRevalidate => 'must-revalidate',
        };
    }
}