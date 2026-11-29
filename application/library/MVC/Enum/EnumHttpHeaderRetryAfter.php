<?php
/**
 * EnumHttpHeaderRetryAfter.php
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Enum;

enum EnumHttpHeaderRetryAfter
{
    case UnixTimestamp;
    case RetryAfterSeconds;

    /**
     * @return string
     */
    public function value(): string
    {
        return match($this)
        {
            self::UnixTimestamp => 'UnixTimestamp',
            self::RetryAfterSeconds => 'RetryAfterSeconds',
        };
    }
}