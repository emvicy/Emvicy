<?php
/**
 * Controller.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC;

use MVC\DataType\DTArrayObject;
use MVC\DataType\DTKeyValue;

/**
 * Controller
 */
class Controller
{
    /**
     * calls the "__preconstruct()" method
     * at the requested Controller
     * @return void
     * @throws \ReflectionException
     */
    public static function runTargetClassPreconstruct() : void
    {
        $oDTRoute = Route::getCurrent();

        Event::run('mvc.controller.runTargetClassPreconstruct.before', $oDTRoute);

        // run Class::PRECONSTRUCT
        if (true === method_exists($oDTRoute->get_class(), Config::get_MVC_METHODNAME_PRECONSTRUCT()))
        {
            $sTargetClass = $oDTRoute->get_class();
            $sMethodNamePreconstruct = Config::get_MVC_METHODNAME_PRECONSTRUCT();
            $sTargetClass::$sMethodNamePreconstruct();
        }
        else
        {
            Error::notice(__FILE__ . ', ' . __LINE__ . "\t" . 'Class::Method does not exist: `' . $oDTRoute->get_class() . '::' . Config::get_MVC_METHODNAME_PRECONSTRUCT() . '`', E_NOTICE);
        }

        Event::run('mvc.controller.runTargetClassPreconstruct.after',
            DTArrayObject::create()
                ->add_aKeyValue(
                    DTKeyValue::create()->set_sKey('sClass')->set_sValue($oDTRoute->get_class())
                )
                ->add_aKeyValue(
                    DTKeyValue::create()->set_sKey('sMethod')->set_sValue(Config::get_MVC_METHODNAME_PRECONSTRUCT())
                )
        );
    }

    /**
     * Controller constructor.
     * @return bool
     * @throws \ReflectionException
     */
    public static function init() : bool
    {
        Event::run('mvc.controller.init.before');

        // start requested Module/Class/Method
        $oReflex = new Reflex();
        $bSuccess = $oReflex->reflect ();

        Event::run('mvc.controller.init.after', $bSuccess);

        return $bSuccess;
    }

    /**
     * @throws \ReflectionException
     */
	public function __destruct ()
	{
        Event::run('mvc.controller.destruct.before',
            DTArrayObject::create()
                ->add_aKeyValue(
                    DTKeyValue::create()->set_sKey('oController')->set_sValue($this)
                )
        );
	}
}