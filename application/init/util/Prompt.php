<?php

namespace Util;

require __DIR__ . '/bootstrap.php';

use Composer\Script\Event;
use Composer\IO\IOInterface;

class Prompt
{
    public static function postCreateProject(Event $event): void
    {
        $oIO = $event->getIO();

        $sModuleName = $oIO->ask('Module name [A-Za-z]:', 'Foo');
        $command = sprintf('@php emvicy module:add %s primary', $sModuleName);
        exec($command);
    }
}