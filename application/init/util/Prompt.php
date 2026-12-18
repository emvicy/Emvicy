<?php

require __DIR__ . '/loader.php';

$sFallback = 'Default';
$iMin = 3;
$iMax = 20;

hr('=');
echo "# Enter Module name"; nl();
echo "# - at least " . $iMin . " letters"; nl();
echo "# - up to " . $iMax . " letters"; nl();
echo "# - a-zA-Z only";
nl(2);

while (true)
{
    $sModuleName = readline('[' . $sFallback . ']: ');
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

nl();
echo '✅ Module name is: ' . $sModuleName; nl(2);

$sCmd = sprintf('php emvicy module:add %s primary', $sModuleName);
exec($sCmd);
