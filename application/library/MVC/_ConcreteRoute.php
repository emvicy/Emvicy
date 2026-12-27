<?php
/**
 * RouteConcrete.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC;

use MVC\DataType\DTArrayObject;
use MVC\DataType\DTKeyValue;
use MVC\DataType\DTRoute;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;

class _ConcreteRoute extends MVCAbstract\AbstractRouteConcrete
{
    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function init() : void
    {
        foreach (Config::get_MVC_ROUTING_DIR() as $sRoutingDir)
        {
            if (true === file_exists($sRoutingDir))
            {
                //  require recursively all php files in module's routing dir
                /** @var \SplFileInfo $oSplFileInfo */
                foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sRoutingDir)) as $oSplFileInfo)
                {
                    if ('php' === strtolower($oSplFileInfo->getExtension()))
                    {
                        require_once $oSplFileInfo->getPathname();
                    }
                }
            }
        }
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function any(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('*', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param array<string> $aMethod
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function mix(array $aMethod = array(), string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        foreach ($aMethod as $sMethod)
        {
            self::add(strtoupper($sMethod), $sPath, $sClassMethod, $mOptional, $sTag);
        }
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function get(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('GET', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function post(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('POST', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function put(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('PUT', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function patch(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('PATCH', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function options(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = '') : void
    {
        self::add('OPTIONS', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function delete(string $sPath = '', string $sClassMethod = '', mixed $mOptional = '', string $sTag = ''): void
    {
        self::add('DELETE', $sPath, $sClassMethod, $mOptional, $sTag);
    }

    /**
     * @param string $sRequestMethod
     * @param string $sPath
     * @param string $sClassMethod
     * @param mixed  $mOptional
     * @param string $sTag
     * @return void
     * @throws \ReflectionException
     */
    public static function add(string $sRequestMethod = '*', string $sPath = '', string $sClassMethod = '', mixed $mOptional = null, string $sTag = '') : void
    {
        list($sClass, $sMethod) = explode('::', $sClassMethod);
        (true === empty($mOptional)) ? $mOptional = null : false;
        $aRequestMethodAssigned = array(strtoupper($sRequestMethod));
        if (false === class_exists($sClass))
        {
            throw new \InvalidArgumentException('Route controller class does not exist: ' . $sClass);
        }
        $oReflectionClass = new ReflectionClass($sClass);

        // save all assigned Request Methods
        if (isset(self::$aRoute[$sPath]))
        {
            $aRequestMethodAssigned = self::$aRoute[$sPath]->get_methodsAssigned();

            if (false === in_array($sRequestMethod, $aRequestMethodAssigned, true))
            {
                $aRequestMethodAssigned[] = $sRequestMethod;
            }
        }

        // save tag
        ((true === empty($sTag)) ? $sTag = Strings::seofy((('*' === $sRequestMethod) ? 'any' : $sRequestMethod) . '.' . $sPath) : false);
        ((true === empty($sTag)) ? $sTag = Strings::seofy((('*' === $sRequestMethod) ? 'any' : $sRequestMethod) . '.' . $sClass . '-' . $sMethod . '-' . implode('-', $aRequestMethodAssigned)) : false);

        // create DTRoute object
        $sModuleName = explode(chr(92), $sClass)[0];
        $oDTRoute = DTRoute::create()
            ->set_path($sPath)
            ->set_requestMethod(strtoupper($sRequestMethod))
            ->set_methodsAssigned($aRequestMethodAssigned)
            ->set_query($sClassMethod)
            ->set_module($sModuleName)
            ->set_class($sClass)
            ->set_classFile($oReflectionClass->getFileName() ?: '')
            ->set_method($sMethod)
            ->set_additional($mOptional)
            ->set_tag($sTag)
        ;

        self::add_Route($oDTRoute);

        #--------------------------

        // add Route to classVar infos
        foreach ($aRequestMethodAssigned as $sMethodAssigned)
        {
            if (false === isset(self::$aMethod[strtolower($sMethodAssigned)]))
            {
                self::$aMethod[strtolower($sMethodAssigned)] = array();
            }

            if (false === in_array($sPath, self::$aMethod[strtolower($sMethodAssigned)], true))
            {
                self::$aMethod[strtolower($sMethodAssigned)][] = $sPath;
                self::$aMethodRoute[$sMethodAssigned][$sPath] = $oDTRoute; // initial
            }

            // update
            self::$aMethodRoute[$sMethodAssigned][$sPath]->set_methodsAssigned($oDTRoute->get_methodsAssigned());
        }
    }

    /**
     * @param bool $bWildcardsOnly
     * @return array<int|string>
     */
    public static function getIndices(bool $bWildcardsOnly = false) : array
    {
        $aIndex = array_keys(self::$aRoute);

        if (false === $bWildcardsOnly)
        {
            return $aIndex;
        }

        // wildcards only
        $aIndex = preg_grep("/\/\*/i", $aIndex);
        (false === $aIndex) ? $aIndex = array() : false;

        /** @var array<int|string> $aIndex */
        return $aIndex;
    }

    /**
     * @example Route::getRouteIndexArrayOnKey('query', Config::get_MVC_ROUTING_FALLBACK())
     *          returns [0 => '/403/', 1 => '/404/']
     * @param string $sKey
     * @param string $sValue
     * @return array<int|string>
     */
    public static function getRouteIndexArrayOnKey(string $sKey = 'query', string $sValue = '') : array
    {
        $aRoute = Convert::objectToArray(self::$aRoute);
        $aIndex = array();

        foreach ($aRoute as $iIndex => $aValue)
        {
            (strtolower(($aValue[$sKey] ?? '')) === strtolower($sValue)) ? $aIndex[] = $iIndex : false;
        }

        return $aIndex;
    }

    /**
     * @param bool $bCacheAtRuntime
     * @return \MVC\DataType\DTRoute
     * @throws \ReflectionException
     */
    public static function getCurrent(bool $bCacheAtRuntime = true) : DTRoute
    {
        // Request
        $sPath = Request::in()->get_path();
        $sRequestMethod = Request::in()->get_requestMethod();

        // only once at runtime
        if (true === $bCacheAtRuntime && true === Registry::isRegistered(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath))
        {
            return Registry::get(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath);
        }

        // Path 1:1 Match; e.g: /foo/bar/
        if (!is_null((self::$aMethodRoute[$sRequestMethod][$sPath] ?? null))) # concrete
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute[$sRequestMethod][$sPath]);
            return self::$aMethodRoute[$sRequestMethod][$sPath];
        }
        elseif (!is_null((self::$aMethodRoute['*'][$sPath] ?? null))) # any
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute['*'][$sPath]);
            return self::$aMethodRoute['*'][$sPath];
        }

        // Path 1:1 + Wildcard (/*) Match; e.g: /foo/bar/*
        $sIndex = self::getIndexOnWildcard($sPath);

        if (!empty(self::$aMethodRoute[$sRequestMethod][$sIndex])) # concrete
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute[$sRequestMethod][$sIndex]);
            return self::$aMethodRoute[$sRequestMethod][$sIndex];
        }
        elseif (!empty(self::$aMethodRoute['*'][$sIndex])) # any
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute['*'][$sIndex]);
            return self::$aMethodRoute['*'][$sIndex];
        }

        // Path Placeholder Match; e.g: /foo/bar/:id/:name/*
        $sIndex = self::getPathOnPlaceholderIndex($sPath);

        if (!empty((self::$aMethodRoute[$sRequestMethod][$sIndex] ?? null))) # concrete
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute[$sRequestMethod][$sIndex]);
            return self::$aMethodRoute[$sRequestMethod][$sIndex];
        }
        elseif (!empty((self::$aMethodRoute['*'][$sIndex] ?? null))) # any
        {
            Registry::set(__METHOD__ . '.' . $sRequestMethod . '.' . $sPath, self::$aMethodRoute['*'][$sIndex]);
            return self::$aMethodRoute['*'][$sIndex];
        }

        return self::handleFallback();
    }

    /**
     * @param string $sPath
     * @return string
     * @throws \ReflectionException
     */
    public static function getIndexOnWildcard(string $sPath = '') : string
    {
        $aIndex = self::getIndices(true);

        foreach ($aIndex as $sIndex)
        {
            if (false === is_string($sIndex))
            {
                continue;
            }
            // cut off "*"
            $sIndexCutOff = substr($sIndex, 0, -1);

            if (true === str_starts_with($sPath, $sIndexCutOff))
            {
                $aPathParam['_tail'] = substr($sPath, strlen($sIndexCutOff));
                self::setPathParam($aPathParam);

                return (string) $sIndex;
            }
        }

        return '';
    }

    /**
     * @param string $sPath
     * @param array<string> $aIndex
     * @return string
     * @throws \ReflectionException
     */
    public static function getPathOnPlaceholderIndex(string $sPath = '', array $aIndex = array()) : string
    {
        // Request
        $aPartPath = preg_split('@/@', $sPath, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $iLengthPath = count($aPartPath);
        (true === empty($aIndex)) ? $aIndex = self::getIndices() : false;

        // iterate routes
        foreach ($aIndex as $sValue)
        {
            if (false === is_string($sValue))
            {
                continue;
            }
            $aRoute = preg_split('@/@', $sValue, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $iLengthRoute = count($aRoute);

            // skip routes without * at the end if they are shorter than the requested path
            if (($iLengthRoute < $iLengthPath) && ('*' !== current(array_reverse($aRoute))))
            {
                continue;
            }

            $aPathParam = array();

            // compare each part of the route
            foreach ($aRoute as $iKey => $sPart)
            {
                // part is wildcard; save tail, remove wildcard from array
                if ('*' === $sPart)
                {
                    $aTail = array_slice($aPartPath, $iKey);
                    $aPathParam['_tail'] = (true === empty($aTail)) ? '' : implode('/', $aTail) . (('/' === (substr($sPath, -1))) ? '/' : '');
                    unset($aRoute[$iKey]);
                }

                // part is a variable; save key value
                $sKey = '';
                (':' === (substr($sPart, 0, 1))) ? $sKey = str_replace(':', '', $sPart) : false;
                ('{}' === (substr($sPart, 0, 1) . substr($sPart, -1))) ? $sKey = str_replace('}', '', str_replace('{', '', $sPart)) : false;

                if (false === empty($sKey))
                {
                    $aRoute[$iKey] = ($aPartPath[$iKey] ?? null);     # replace variable by concrete value from path
                    $aPathParam[$sKey] = ($aPartPath[$iKey] ?? null); # save PathParam
                }

                // add leading and/or trailing slashes if route was defined so
                $sRoute = ('/' === (substr($sValue, 0, 1))) ? '/' : '';
                $sRoute.= implode('/', $aRoute) . (('*' === $sPart) ? '/' . $aPathParam['_tail'] : ''); # add tail if part is a wildcard
                $sRoute.= ('/' === (substr($sValue, -1))) ? '/' : '';
                $sRoute = str_replace('//', '/', $sRoute);

                // now check if path and route do match
                if ($sPath === $sRoute && $iLengthPath >= $iLengthRoute)
                {
                    (false === empty($aPathParam)) ? self::setPathParam($aPathParam) : false;

                    return $sValue;
                }
            }
        }

        return '';
    }

    /**
     * @param bool $bCacheAtRuntime
     * @return \MVC\DataType\DTRoute
     * @throws \ReflectionException
     */
    public static function handleFallback(bool $bCacheAtRuntime = true) : DTRoute
    {
        // only once at runtime
        if (true === $bCacheAtRuntime && true === Registry::isRegistered(__METHOD__))
        {
            return Registry::get(__METHOD__);
        }

        $sIndex = current(self::getRouteIndexArrayOnKey('query', Config::get_MVC_ROUTING_FALLBACK()));
        /** @var DTRoute $oDTRoute */
        $oDTRoute = (self::$aRoute[$sIndex] ?? DTRoute::create());

        // no route found
        if (false === file_exists($oDTRoute->get_classFile()) || false === class_exists($oDTRoute->get_class()))
        {
            Event::run('mvc.route.handleFallback.fail', [$oDTRoute, Request::in()]);
        }

        Event::run (
            'mvc.route.handleFallback.after',
            DTArrayObject::create()
                ->add_aKeyValue(DTKeyValue::create()->set_sKey('sRequest')->set_sValue(Request::in()->get_requestUri()))
                ->add_aKeyValue(DTKeyValue::create()->set_sKey('sForward')->set_sValue($sIndex))
        );

        Registry::set(__METHOD__, $oDTRoute);

        return $oDTRoute;
    }

    /**
     * @param string $sTag
     * @param bool   $bCacheAtRuntime
     * @return \MVC\DataType\DTRoute
     * @throws \ReflectionException
     */
    public static function getOnTag(string $sTag = '', bool $bCacheAtRuntime = true) : DTRoute
    {
        if (true === empty($sTag))
        {
            return DTRoute::create();
        }

        $sRegistryKey = __FUNCTION__ . '.' . $sTag;

        // only once at runtime
        if (true === $bCacheAtRuntime && true === Registry::isRegistered($sRegistryKey))
        {
            return Registry::get($sRegistryKey);
        }

        // only once at runtime
        if (false === Registry::isRegistered('mvc_route_getOnTag_aRoute'))
        {
            $aRoute = Convert::objectToArray(self::$aRoute);
            Registry::set('mvc_route_getOnTag_aRoute', $aRoute);
        }

        $aRoute = Registry::get('mvc_route_getOnTag_aRoute');
        $iKey = array_search(
            // what to search for
            $sTag,
            // Array to search in & Key to look after
            array_column($aRoute, 'tag')
        );

        if (false === $iKey)
        {
            if (true === $bCacheAtRuntime)
            {
                Registry::set($sRegistryKey, DTRoute::create());
            }

            return DTRoute::create();
        }

        if (true === $bCacheAtRuntime)
        {
            Registry::set($sRegistryKey, self::$aRoute[array_keys($aRoute)[$iKey]]);
        }

        return self::$aRoute[array_keys($aRoute)[$iKey]];
    }

    /**
     * returns assoc array DTRoute where keys are the tags of its DTRoute
     * @example Route::getTagList()
     *          Route::getTagList()['home']
     *          Route::getTagList()['home']->get_additional()
     * @return array|\MVC\DataType\DTRoute[]
     */
    public static function getTagList() : array
    {
        $aTag = array();

        foreach (self::$aMethodRoute as $aRoute)
        {
            foreach ($aRoute as $oDTRoute)
            {
                // skip
                if (true === empty($oDTRoute))
                {
                    continue;
                }

                /** @var DTRoute[] $aTag */
                $aTag[$oDTRoute->get_tag()] = $oDTRoute;
            }
        }

        return $aTag;
    }

    /**
     * @param array<mixed> $aPathParam
     * @return void
     * @throws \ReflectionException
     */
    public static function setPathParam(array $aPathParam = array()) : void
    {
        Registry::set('aPathParam', $aPathParam);

        (true === Registry::isRegistered('oDTRequestIn'))
            ? $oDTRequestIn = Registry::get('oDTRequestIn')
            : $oDTRequestIn = Request::in()
        ;

        $oDTRequestIn->set_pathParamArray($aPathParam);
        Registry::set('oDTRequestIn', $oDTRequestIn);
    }

    #-----

    /**
     * @return \MVC\DataType\DTRoute[]
     */
    public static function get_aRoute()
    {
        return self::$aRoute;
    }

    /**
     * @return array<mixed>
     */
    public static function get_aMethod()
    {
        return self::$aMethod;
    }

    /**
     * @return array<mixed>
     */
    public static function get_aMethodRoute()
    {
        return self::$aMethodRoute;
    }

    /**
     * @param array<DTRoute> $aRoute
     * @return void
     */
    public static function set_aRoute(array $aRoute = array())
    {
        self::$aRoute = $aRoute;
    }

    /**
     * @param array<mixed> $aMethod
     * @return void
     */
    public static function set_aMethod(array $aMethod = array())
    {
        self::$aMethod = $aMethod;
    }

    /**
     * @param array<mixed> $aMethodRoute
     * @return void
     */
    public static function set_aMethodRoute(array $aMethodRoute = array())
    {
        self::$aMethodRoute = $aMethodRoute;
    }

    /**
     * @param \MVC\DataType\DTRoute $oDTRoute
     * @return void
     * @throws \ReflectionException
     */
    public static function add_Route(DTRoute $oDTRoute)
    {
        self::$aRoute[$oDTRoute->get_path()] = $oDTRoute;
    }
}
