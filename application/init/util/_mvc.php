<?php

/** @var array<string, mixed> $aConfig Configuration supplied by the including scope. */
$sVersionFile = $aConfig['MVC_BASE_PATH'] . '/.version';
$sVersion = (true === file_exists($sVersionFile)) ?
current(
    array_values(
        array_filter(
            array_map(
                'trim',
                array_filter(
                    file($sVersionFile) ?: [],
                    function ($mVar){return $mVar[0] != '#';})),
            function (string $sValue): bool { return strlen($sValue) > 0; })
    )
) : '?';

$aConfig['MVC_VERSION'] = $sVersion;

$aConfig['MVC_CORE'] = array(

    // Emvicy
    // @see /.version
    'version' => $sVersion,

    // These PHP extensions are required
    'phpExtensionsRequired' => array(
        'Core',
        'ctype',
        'curl',
        'date',
        'dom',
        'fileinfo',
        'filter',
        'iconv',
        'intl',
        'json',
        'mbstring',
        'PDO',
        'Phar',
        'posix',
        'Reflection',
        'session',
        'SimpleXML',
        'standard',
        'SPL',
        'zip'
    ),

    'phpFunctionsRequired' => array(
        'mb_strlen',
        'iconv',
    ),
);
