<?php

namespace MVC;

/**
 * @experimental
 */
class Attr
{
    /**
     * @see https://www.php.net/manual/de/language.attributes.reflection.php
     * @param \Reflector  $oReflectionObject
     * @param string|null $sClassName
     * @param int         $iFlag
     * @param string|null $sScope
     * @return array|false|mixed
     */
    public static function getData(\Reflector $oReflectionObject, ?string $sClassName = null, int $iFlag = 0, ?string $sScope = '')
    {
        if (!method_exists($oReflectionObject, 'getAttributes'))
        {
            throw new \Error('Reflection object does not support attributes');
        }

        $aReflectionAttribute = $oReflectionObject->getAttributes($sClassName, $iFlag);
        $aResult = array();

        /** @var \ReflectionAttribute<object> $oReflectionAttribute */
        foreach ($aReflectionAttribute as $oReflectionAttribute)
        {
            $aTmp = array();
            (true === empty($sScope)) ? $aTmp['name'] = $oReflectionAttribute->getName() : false;
            ('name' === $sScope) ? $aTmp = $oReflectionAttribute->getName() : false;

            (true === empty($sScope)) ? $aTmp['argument'] = $oReflectionAttribute->getArguments() : false;
            ('argument' === $sScope) ? $aTmp = $oReflectionAttribute->getArguments() : false;

            (true === empty($sScope)) ? $aTmp['instance'] = ((true === class_exists($oReflectionAttribute->getName(), false)) ? $oReflectionAttribute->newInstance() : null) : false;
            ('instance' === $sScope) ? $aTmp = ((true === class_exists($oReflectionAttribute->getName(), false)) ? $oReflectionAttribute->newInstance() : null) : false;

            (true === empty($sScope)) ? $aResult[$oReflectionAttribute->getName()] = $aTmp : $aResult[] = $aTmp;
        }

        if (false === empty($sClassName))
        {
            $oInstance = current($aResult);

            return $oInstance;
        }

        /** @var array<array-key, mixed> $aResult */
        return $aResult;
    }
}
