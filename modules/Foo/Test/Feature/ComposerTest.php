<?php

use Emvicy\Emvicy;
use MVC\Config;
use PHPUnit\Framework\TestCase;

class ComposerTest extends TestCase
{
    /**
     * performs an update dry-run on all `composer.json` files
     * A basic test example.
     */
    public function testComposerJsonAudit(): void
    {
        $aModule = preg_grep('/^([^.])/', scandir($GLOBALS['aConfig']['MVC_MODULES_DIR']));
        $aAudit = array();
        $bSuccess = false;

        // application
        $aAudit['application']['sComposerJson'] = Config::get_MVC_APPLICATION_PATH() . '/composer.json';

        foreach ($aModule as $sModule)
        {
            $aAudit[$sModule]['sComposerJson'] = $GLOBALS['aConfig']['MVC_MODULES_DIR'] . '/' . $sModule . '/etc/config/' . $sModule . '/composer.json';
        }

        foreach ($aAudit as $sModule => $aValue)
        {
            if (true === file_exists($aValue['sComposerJson']))
            {
                echo str_pad(substr($aValue['sComposerJson'], 0, 70), 80, '.', STR_PAD_RIGHT);

                // update dry-run
                $sCmd = 'cd ' . pathinfo($aValue['sComposerJson'])['dirname'] . '; ' . PHP_BINARY . ' ' . Config::get_MVC_APPLICATION_PATH() . '/composer.phar --quiet update --dry-run; /usr/bin/echo $?';
                $iCode = (int) Emvicy::shellExecute($sCmd, false);

                if (0 === $iCode)
                {
                    echo "\033[0;36m" . '✅' . "\033[0m" . "\n";
                    $bSuccess = true;
                }
                else
                {
                    echo "\033[0;36m" . '❌' . "\033[0m" . "\n";
                    $bSuccess = false;
                    break;
                }
            }
        }

        $this->assertTrue($bSuccess);
    }
}
