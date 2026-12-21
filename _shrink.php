<?php

$aShrink = [
    'application/library/MVC/_Config.php' => 'application/library/MVC/Config.php',
    'application/library/MVC/_Strings.php' => 'application/library/MVC/Strings.php',
    'application/library/MVC/DB/Model/_Db.php' => 'application/library/MVC/DB/Model/Db.php',
    'application/library/MVC/Generator/_DataType.php' => 'application/library/MVC/Generator/DataType.php'
];

foreach ($aShrink as $sSource => $sTarget)
{
    $aToken = token_get_all(file_get_contents($sSource));
    $sNotice = $aToken[1][1];
    $sMinified = php_strip_whitespace($sSource);
    file_put_contents($sTarget, "<?php\n" . $sNotice . "\n" . substr($sMinified, 6));
}
