<?php

// check install status.
if (true === file_exists(realpath(__DIR__) . '/.checkInstall'))
{
    return;
}

$sFallback = 'Default';
$iMin = 3;
$iMax = 20;

echo str_repeat('=', 80) . "\n";
echo "# Enter Module name\n";
echo "# - at least " . $iMin . " letters\n";
echo "# - up to " . $iMax . " letters\n";
echo "# - a-zA-Z only\n\n";

while (true)
{
    $sModuleName = readline('[' . $sFallback . ']: ') ?: '';
    $sModuleName = trim($sModuleName);

    if (true === empty($sModuleName))
    {
        $sModuleName = $sFallback;
    }

    $sModuleName = substr($sModuleName, 0, $iMax);
    $sModuleName = ucfirst($sModuleName);
    $sModuleName = substr($sModuleName, 0, $iMax);

    if (ctype_alpha($sModuleName) && strlen($sModuleName) >= 3 && strlen($sModuleName) <= 20)
    {
        break;
    }
}

echo "\n";
echo '✅ Module name is: ' . $sModuleName . "\n\n";

$sCmd = sprintf('php emvicy create:module %s primary', $sModuleName);
exec($sCmd);
