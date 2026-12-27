<?php

/**
 * Closure.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC;

use ReflectionFunction;
use ReflectionNamedType;
use ReflectionUnionType;

class Closure
{
    /**
     * checks whether the unknown parameter is a closure object
     * @param mixed $mUnknown
     * @return bool
     */
    public static function is(mixed $mUnknown) : bool
    {
        return is_object($mUnknown) && ($mUnknown instanceof \Closure);
    }

    /**
     * @deprecated use istead: \MVC\Closure::toString
     * converts a closure into a string
     * @param \Closure $oClosure
     * @param bool $bShrink remove comments, empty lines, multiple whitespac
     * @return string
     * @throws \ReflectionException
     */
    public static function dump(\Closure $oClosure, bool $bShrink = true) : string
    {
        return self::toString($oClosure, $bShrink);
    }

    /**
     * converts a closure into a string
     * @see https://stackoverflow.com/a/69934185
     * @param \Closure $oClosure
     * @param bool $bShrink remove comments, empty lines, multiple whitespace
     * @return string
     * @throws \ReflectionException
     */
    public static function toString(\Closure $oClosure, bool $bShrink = true) : string
    {
        $oReflectionFunction = new ReflectionFunction($oClosure);
        $sFileName = $oReflectionFunction->getFileName();
        $iStartLine = $oReflectionFunction->getStartLine();
        $iEndLine = $oReflectionFunction->getEndLine();
        if (false === $sFileName || false === $iStartLine || false === $iEndLine)
        {
                throw new \RuntimeException('Cannot read source for closure');
        }
        $sFileContent = file_get_contents($sFileName);
        if (false === $sFileContent)
        {
            throw new \RuntimeException('Cannot read closure source file');
        }
        $aExplode = explode(PHP_EOL, $sFileContent);
        $aExplode = array_slice($aExplode, ($iStartLine - 1), ($iEndLine - ($iStartLine - 1)));
        $sFirstLine = $aExplode[0] ?? '';
        $iLastLineNumber = (count($aExplode) - 1);
        $sLastLine = $aExplode[$iLastLineNumber] ?? '';

        if (
            (substr_count($sFirstLine, 'function') > 1) ||
            (substr_count($sFirstLine, '{') > 1) ||
            (substr_count($sLastLine, '}') > 1)
        )
        {
            Error::error(
                "Too complex context definition in: `$sFileName`. Check lines: $iStartLine & $iEndLine.",
                1,
                0,
                $sFileName,
                $iStartLine
            );
        }

        $aExplode[0] = ('function' . (explode('function', $sFirstLine)[1] ?? ''));
        $aExplode[$iLastLineNumber] = (explode('}', $aExplode[$iLastLineNumber])[0] . '}');
        $sClosure = implode(PHP_EOL, $aExplode);

        // remove comments, empty lines, multiple whitespace
        if (true === $bShrink)
        {
            $sClosure = preg_replace('!/\*.*?\*/!s', '', $sClosure) ?? $sClosure;
            $sClosure = preg_replace('/\n\s*\n/', "\n", $sClosure) ?? $sClosure;
            $sClosure = preg_replace('/(?:(?:\/\*(?:[^*]|(?:\*+[^*\/]))*\*+\/)|(?:(?<!\:|\\\|\'|\")\/\/.*))/', '', $sClosure) ?? $sClosure;
            $sClosure = str_replace("\n", ' ', $sClosure);
            $sClosure = preg_replace('!\s+!', ' ', $sClosure) ?? $sClosure;
        }

        return (string) $sClosure;
    }
}
