<?php

/**
 * converts eurocent into euro (1000 => 10,00 €)
 * @param int  $iValue
 * @param bool $bShowEuroSymbol
 * @return string
 * @license   GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 * @package   Emvicy
 * @copyright ueffing.net
 * @author    Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @example {1000|centToEuro}
 *          {1000|centToEuro:false} # Do not display the euro symbol
 */
function smarty_modifier_centToEuro(mixed $iValue = 0, bool $bShowEuroSymbol = true) : string
{
    if (true === empty($iValue))
    {
        $sValue = '0.0';
    }
    else
    {
        $iValue = (int) $iValue;

        // Calc
        $sValue = ($iValue / 100);
    }

    $aValue = explode('.', (string) $sValue);

    // Euro value
    $iEuro = $aValue[0];
    // Cent value; Ensure that there are 2 decimal places.
    $iCent = str_pad((count($aValue) >= 2 ? $aValue[1] : '00'), 2, '0');

    // recreate
    $sValue = $iEuro . ',' . $iCent;

    // adding a Euro symbol
    (true === $bShowEuroSymbol) ? $sValue.= ' €' : false;

    // return, so that further modifiers could handle it
    return $sValue;
}
