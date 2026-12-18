<?php
/**
 * Type_Application_dc_sd_jwt.php
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\Media;

use MVC\MVCTrait\TraitMediaType;

class Type_Application_dc_sd_jwt
{
    use TraitMediaType;

    /**
     * @reference [RFC-ietf-oauth-sd-jwt-vc-28]
     */
    const DESCRIPTION = 'application/dc+sd-jwt';
}