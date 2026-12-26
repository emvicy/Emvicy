<?php
/**
 * RouteConcrete.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC\MVCAbstract;

use MVC\DataType\DTRoute;
use MVC\MVCInterface\InterfaceRoute;

abstract class AbstractRouteConcrete implements InterfaceRoute
{
    /**
     * @var string
     */
    protected static $sRouteClassConcrete = '\MVC\_ConcreteRoute';

    /**
     * @var DTRoute[]
     */
    protected static array $aRoute = array();

    /**
     * @var array<array-key, mixed>
     */
    protected static array $aMethod = array();

    /**
     * @var array<array-key, mixed>
     */
    protected static array $aMethodRoute = array();
}