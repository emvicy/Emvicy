<?php

require __DIR__ . '/bootstrap.php';

$sModuleName = readline('Module name [A-Za-z]: ');
$command = sprintf('@php emvicy module:add %s primary', $sModuleName);
exec($command);
