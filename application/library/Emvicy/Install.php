<?php

namespace Emvicy;

use MVC\Config;
use MVC\Dir;
use MVC\Env;

class Install
{
    /**
     * @param string $sModuleName
     * @param array<array-key, mixed>  $aConfig
     * @param bool   $bPrimary
     * @return false|void
     * @throws \ReflectionException
     */
    public static function run(string $sModuleName = '', array $aConfig = array(), bool $bPrimary = true)
    {
        $sModuleName = ucfirst(trim($sModuleName));

        // check if not exist yet
        if (is_dir($aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName ))
        {
            echo "\nERROR\tmodule '" . $sModuleName . "' already exists. Exit.\n\n";

            return false;
        }

        $aModule = Emvicy::modules(true);

        if (true === $bPrimary && false === empty($aModule['PRIMARY']))
        {
            echo "\nERROR\ta primary module already exists: '" . current($aModule['PRIMARY']) . "'\nAbort.\n\n";

            return false;
        }

        echo "\n...creating module/" . $sModuleName . "/* with subdirectories and -files\n";

        // copy new module skeleton
        Dir::recursiveCopy($aConfig['MVC_APPLICATION_INIT_DIR'] . '/skeleton/Module', $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName);

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . ' | '
                   . which('xargs') . ' '
                   . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );

        // rename folder
        Emvicy::shellExecute(which('mv') . ' "' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/etc/config/{module}" "' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/etc/config/' . $sModuleName . '"')  ;

        // rename config file
        Emvicy::shellExecute(which('mv') . ' "' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/etc/config/' . $sModuleName . '/config/_example" "' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/etc/config/' . $sModuleName . '/config/' . getenv('MVC_ENV') . '.php"')  ;

        // rename files from *.phtml to *.php using mv command
        Emvicy::shellExecute(
            which('find') . ' ' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/ -depth -name "*.phtml" '
            . ' -exec ' . which('sh') . ' -c \'f="{}"; ' . which('mv') . ' -- "$f" "${f%.phtml}.php"\' \;'
        );

        if (false === $bPrimary)
        {
            self::removePrimaryEssentials($aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName, $aConfig);
        }

        // set rights
        chmod($aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/_install.sh', 0775);
        chmod($aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/_publish.sh', 0775);

        if (true === $bPrimary)
        {
            $sApiKey = \MVC\Strings::uuid4();
            echo " ✔ `apikey`: " . $sApiKey . "\n";

            if (true === Env::write('apikey', $sApiKey))
            {
                echo " ✔ writing `apikey=" . $sApiKey . "` to `/.env` succeded." . "\n";
            }
            else
            {
                echo " ❌ writing `apikey=" . $sApiKey . "` to `/.env` failed." . "\n";
            }
        }

        echo " ✔ module created: " . $sModuleName . "\n\n";
    }

    /**
     * @param string $sModule
     * @param array<array-key, mixed>  $aConfig
     * @return void
     */
    protected static function removePrimaryEssentials(string $sModule = '', array $aConfig = array()): void
    {
        $aRemove = array(
            $aConfig['MVC_MODULE_PRIMARY_ESSENTIAL'],
        );

        foreach ($aRemove as $sRemove)
        {
            $sFileUnlink = str_replace('//', '/', $sModule . '/' . $sRemove);
            nl();
            $bRemove = unlink($sFileUnlink);

            if (true === $bRemove)
            {
                echo ' ✔ removing: ' . $sFileUnlink;
            }
            else
            {
                echo ' ❌ failed removing: ' . $sFileUnlink;
            }

            nl();
        }
    }

    /**
     * @param string $sModuleName
     * @param string $sControllerName
     * @param array<array-key, mixed>  $aConfig
     * @return void
     * @throws \ReflectionException
     */
    public static function createController(string $sModuleName = '', string $sControllerName = '', array $aConfig = array()): void
    {
        $sModuleName = ucfirst(trim($sModuleName));
        $sControllerFile = $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/Controller/' . $sControllerName . '.php';

        echo "creating: " . $sControllerFile . "\n\n";

        // check if not exist yet
        if (file_exists($sControllerFile))
        {
            echo "\nERROR\tController already exists: '" . $sControllerFile . "'. Exit.\n\n";
            exit();
        }

        // copy new module skeleton
        Emvicy::shellExecute(which('cp') . ' ' . $aConfig['MVC_APPLICATION_INIT_DIR'] . '/skeleton/Module/Controller/Index.phtml' . ' ' . $sControllerFile);
        Emvicy::shellExecute(Config::get_MVC_BIN_FIND() . ' ' . $aConfig['MVC_MODULES_DIR'] . '/' . $sModuleName . '/ -name "*.phtml" -exec rename \'s/.phtml$/.php/\' {} \;');

        echo " ✔ Controller created: " . $sControllerFile . "\n\n";
    }
}
