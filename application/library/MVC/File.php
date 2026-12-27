<?php
/**
 * File.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

namespace MVC;

use Emvicy\Emvicy;
use MVC\DataType\DTFileinfo;

class File
{
    /**
     * get infos about a file via stat, posix_getpwuid, pathinfo
     * @param string $sFilePathAbs
     * @return \MVC\DataType\DTFileinfo
     * @throws \ReflectionException
     */
    public static function info(string $sFilePathAbs = '') : DTFileinfo
    {
        if (true === empty($sFilePathAbs))
        {
            return DTFileinfo::create();
        }

        $aStat = @stat($sFilePathAbs);
        $aInfo = [];
        if (false !== $aStat)
        {
            $aUser = @posix_getpwuid($aStat['uid']);
            if (false !== $aUser)
            {
                $aInfo = $aUser;
            }
        }
        $aInfo['path'] = $sFilePathAbs;
        $aInfo['is_file'] = @is_file($sFilePathAbs);
        $aInfo['is_dir'] = @is_dir($sFilePathAbs);
        $aInfo['filemtime'] = @filemtime($sFilePathAbs);
        $aInfo['filectime'] = @filemtime($sFilePathAbs);
        $aInfo['filesize'] = @filesize($sFilePathAbs);
        $aInfo['mimetype'] = self::getMimeType($sFilePathAbs);
        $aPathInfo = @pathinfo($sFilePathAbs);
        $aInfo = array_merge($aInfo, $aPathInfo);

        return DTFileinfo::create($aInfo);
    }

    /**
     * removes doubleDot+Slashes (../) from string
     * replaces multiple forwardSlashes (//) from string by a single forwardSlash
     * @param string $sAbsoluteFilePath
     * @param bool   $bIgnoreProtocols default=false; on true leaves :// as it is
     * @return string
     */
    public static function secureFilePath(string $sAbsoluteFilePath = '', bool $bIgnoreProtocols = false) : string
    {
        return Strings::replaceMultipleForwardSlashesByOneFromString(
            Strings::removeDoubleDotSlashesFromString($sAbsoluteFilePath),
            $bIgnoreProtocols
        );
    }

    /**
     * returns mimetype of a given file
     * @param string $sFileAbsolute
     * @return string
     * @throws \ReflectionException
     */
    public static function getMimeType(string $sFileAbsolute = '') : string
    {
        // get mime type of file (e.g.: application/pdf; charset=binary)
        if (false === file_exists($sFileAbsolute))
        {
            return '';
        }

        $sCmd = which('file') . ' -bi -- ' . escapeshellarg($sFileAbsolute);
        $mMimeType = strtok(Emvicy::shellExecute($sCmd),';');

        return (false === $mMimeType) ? '' : $mMimeType;
    }

    /**
     * creates a -temporary- file; returns absolute path to that file
     * @param string $sPrefix optional
     * @param string $sSuffix optional
     * @return string absolute path to file | empty on fail
     */
    public static function temp(string $sPrefix = '', string $sSuffix = '') : string
    {
        $sPrefix = (true === empty($sPrefix))
            ? __FUNCTION__ . '.'
            : $sPrefix
        ;
        $mResult = tempnam(sys_get_temp_dir(), $sPrefix);

        if (false === $mResult)
        {
            return '';
        }

        if (false === empty($sSuffix))
        {
            rename($mResult, $mResult . $sSuffix);

            return $mResult . $sSuffix;
        }

        return $mResult;
    }

    /**
     * writes data into a -temporary- file; returns absolute path to that file
     * @param mixed|null $mData
     * @param string $sPrefix optional
     * @param string $sSuffix optional
     * @return string absolute path to file | empty on fail
     */
    public static function saveIntoTemp(mixed $mData = null, string $sPrefix = '', string $sSuffix = '') : string
    {
        $sTmpFilePdfAbs = self::temp($sPrefix, $sSuffix);
        $mPut = file_put_contents(
            $sTmpFilePdfAbs,
            $mData
        );

        if ($mPut === false)
        {
            return '';
        }

        return $sTmpFilePdfAbs;
    }

    /**
     * Checks whether a URL or file exists and is therefore available.
     * @param string $sLocation URL or File
     * @param bool   $bFollowRedirect
     * @return bool
     */
    public static function isAvailable(string $sLocation = '', bool $bFollowRedirect = true) : bool
    {
        $bAvailable = false;

        // url
        if (filter_var($sLocation, FILTER_VALIDATE_URL))
        {
            $mHeader = @get_headers(url: $sLocation, associative: true);

            if (true === is_array($mHeader))
            {
                $mStatus = $mHeader[0] ?? '';
                $sStatus = is_array($mStatus) ? implode(' ', $mStatus) : $mStatus;
                if (true === $bFollowRedirect)
                {
                    if ((str_contains($sStatus, '301') || str_contains($sStatus, '302')) && isset($mHeader['Location']))
                    {
                        $mLocation = $mHeader['Location'];
                        $sRedirectLocation = is_array($mLocation) ? (current($mLocation) ?: '') : $mLocation;
                        return self::isAvailable(sLocation: $sRedirectLocation, bFollowRedirect: false);
                    }
                }

                $bAvailable = str_contains($sStatus, '200');
            }
        }
        // file
        elseif (true === file_exists($sLocation))
        {
            $bAvailable = true;
        }

        return $bAvailable;
    }

    /**
     * shrinks a (php) file
     * @param string $sSourceFile
     * @param string $sTargetFile default=empty; if empty, the source file will be overwritten
     * @param bool   $bBackup default=true; if true, the source file will be backed up before shrinking
     * @param string $sBackupFile default=empty; if empty, the source file will be backed up with a timestamp and suffix .bak
     * @return bool
     * @throws \ReflectionException
     */
    public static function shrink(string $sSourceFile, string $sTargetFile = '', bool $bBackup = true, string $sBackupFile = '')
    {
        if (false === file_exists($sSourceFile))
        {
            Error::notice('file does not exist: ' . $sSourceFile);

            return false;
        }

        if (true === empty($sTargetFile))
        {
            $sTargetFile = $sSourceFile;
        }

        if (true === $bBackup)
        {
            if (true === empty($sBackupFile))
            {
                $sBackupFile = $sSourceFile . '.' . date('Y-m-d_H-i-s') . '.bak';
            }
            $bCopy = copy($sSourceFile, $sBackupFile);

            if (false === $bCopy)
            {
                Error::error('copy command failed: copy(' . $sSourceFile . ', ' . $sBackupFile . ')');

                return false;
            }
        }

        $sContent = file_get_contents($sSourceFile);
        if (false === $sContent)
        {
            return false;
        }
        $aToken = token_get_all($sContent);
        $sNotice = $aToken[1][1];
        $sMinified = php_strip_whitespace($sSourceFile);

        if (str_starts_with($sContent, '<?php'))
        {
            $sData = "<?php\n" . $sNotice . "\n" . substr($sMinified, 6);
        }
        else
        {
            $sData = $sNotice . "\n" . substr($sMinified, 6);
        }

        $mSuccess = file_put_contents($sTargetFile, $sData);

        if (false === $mSuccess)
        {
            Error::error('cannot put content to file: ' . $sTargetFile);

            return false;
        }

        return true;
    }

}
