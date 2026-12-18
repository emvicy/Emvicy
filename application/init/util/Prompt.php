<?php

$sModuleName = readline('Module name [A-Za-z]: ');
$sCmd = sprintf('php emvicy module:add %s primary', $sModuleName);
exec($sCmd);
