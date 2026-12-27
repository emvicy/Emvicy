<?php
/**
 * Cache.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC;

use MVC\DataType\DTCacheConfig;
use MVC\DataType\DTContainer;

class Cache
{
    /**
     * @var \MVC\DataType\DTCacheConfig DTCacheConfig
     */
    public static $oDTCacheConfig;

    /**
     * sets configuration; if none is given by param, defaults are set
     * @access public
     * @static
     * @param array<array-key, mixed> $aCacheConfig array(
     *		'bCaching' => true,
     *		'sCacheDir' => '/tmp/',
     *		'iDeleteAfterMinutes' => 1440
     * )
     * @throws \ReflectionException
     */
    public static function init(array $aCacheConfig = array()): void
    {
        if (true === empty($aCacheConfig))
        {
            $aCacheConfig = Config::get_MVC_CACHE_CONFIG();
        }

        self::$oDTCacheConfig = DTCacheConfig::create($aCacheConfig);
    }

    /**
     * gets data from cache by key
     * @param string $sKey
     * @return mixed|string
     * @throws \ReflectionException
     */
    public static function getCache(string $sKey = ''): mixed
    {
        self::init();

        if (false === self::$oDTCacheConfig->get_bCaching() || '' === $sKey)
        {
            return '';
        }

        $sFilename = self::$oDTCacheConfig->get_sCacheDir() . '/' . $sKey;
        $sContent = '';

        if (file_exists($sFilename))
        {
            $sEncodedContent = file_get_contents($sFilename);
            if (false !== $sEncodedContent)
            {
                $sContent = Convert::unserialize(base64_decode($sEncodedContent));
            }
        }

        return $sContent;
    }

    /**
     * checks whether a cache related to a given token/key exists
     * @param string $sKey
     * @return bool
     * @throws \ReflectionException
     */
    public static function exists(string $sKey = ''): bool
    {
        self::init();

        if (false === self::$oDTCacheConfig->get_bCaching() || '' === $sKey)
        {
            return false;
        }

        $sFilename = self::$oDTCacheConfig->get_sCacheDir() . '/' . $sKey;

        return file_exists($sFilename);
    }

    /**
     * saves data into cache on key
     * @param string $sKey
     * @param mixed $mData
     * @return bool
     * @throws \ReflectionException
     */
    public static function saveCache(string $sKey, mixed $mData) : bool
    {
        self::init();

        if (false === self::$oDTCacheConfig->get_bCaching())
        {
            return false;
        }

        $sFilename = self::$oDTCacheConfig->get_sCacheDir() . '/' . $sKey;
        $mData = base64_encode(
            Convert::serialize($mData)
        );

        if (!is_dir ($sFilename))
        {
            (is_file($sFilename) && file_exists($sFilename)) ? unlink($sFilename) : false;

            if (false === file_put_contents($sFilename, $mData, LOCK_EX))
            {
                return false;
            }
        }

        return true;
    }

    /**
     * deletes cachefiles after certain time
     * @require Linux commands `find`, `grep` and `rm` executable via shell_exec
     * @param string|null $sToken
     * @param int|null    $iMinutes
     * @return bool
     * @throws \ReflectionException
     */
    public static function autoDeleteCache(?string $sToken = null, ?int $iMinutes = null) : bool
    {
        self::init();

        if (true === self::$oDTCacheConfig->get_bCaching())
        {
            (true === empty($sToken)) ? $sToken = (string) $sToken : false;
            (null === $iMinutes) ? $iMinutes = self::$oDTCacheConfig->get_iDeleteAfterMinutes() : false;

            $sToken = Strings::removeDoubleDotSlashesFromString($sToken);
            $sToken = Strings::replaceMultipleForwardSlashesByOneFromString($sToken);
            $sCmd = self::$oDTCacheConfig->get_sBinFind() . ' ' . self::$oDTCacheConfig->get_sCacheDir() . '/* -mmin +' . (int) abs($iMinutes);
            ('' !== $sToken) ? $sCmd.= ' | ' . self::$oDTCacheConfig->get_sBinGrep() . ' ' . escapeshellarg(addslashes($sToken)) : false;
            $mFind = trim((string) shell_exec($sCmd));

            if (false === empty($mFind))
            {
                $aFile = explode("\n", $mFind);
                $mRemove = false;

                foreach ($aFile as $sFile)
                {
                    $sCmd = self::$oDTCacheConfig->get_sBinRemove() . ' -rf "' . $sFile . '"';
                    shell_exec($sCmd);

                    // add event listener if not present (e.g. emvicy cli call)
                    if (true === empty(Event::getListeners('mvc.cache.autoDeleteCache')))
                    {
                        \MVC\Event::processBindConfigStack([
                            'mvc.cache.autoDeleteCache' => [
                                function(array $aData) {
                                    list($sToken, $iMinutes, $bSuccess, $sFile) = $aData;
                                    \MVC\Log::write(
                                        ((true === $bSuccess) ? '✔' : '❌') . ' DEL ' . $sFile . ', sToken: ' . $sToken . ', iMinutes: ' . $iMinutes,
                                        'cache.log'
                                    );
                                }
                            ],
                        ]);
                    }
                    Event::run('mvc.cache.autoDeleteCache', [
                        $sToken,
                        $iMinutes,
                        (false === file_exists($sFile)),
                        $sFile
                    ]);
                }

                return (bool) $mRemove;
            }
        }

        return false;
    }

    /**
     * flushes cache (deletes all cachefiles immediatly)
     * @param bool $bForce default=true
     * @return bool
     * @throws \ReflectionException
     */
    public static function flushCache(bool $bForce = true) : bool
    {
        $sDir = Config::get_MVC_CACHE_DIR() . '/*';
        $aPath = array_filter((array) glob($sDir));

        foreach ($aPath as $sPath)
        {
            if (true === is_file($sPath))
            {
                unlink($sPath);
            }
            elseif (true === is_dir($sPath))
            {
                Dir::remove(sDirectory: $sPath, bForce: $bForce);
            }
        }

        return (Dir::exists(Config::get_MVC_CACHE_DIR()) && Dir::isEmpty(Config::get_MVC_CACHE_DIR()));
    }
}
