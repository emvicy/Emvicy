<?php

namespace Emvicy;

use MVC\Application;
use MVC\Cache;
use MVC\Config;
use MVC\Convert;
use MVC\DataType\DTRoute;
use MVC\Debug;
use MVC\Dir;
use MVC\Event;
use MVC\File;
use MVC\Generator\DataType;
use MVC\Policy;
use MVC\Process;
use MVC\Route;
use MVC\Strings;

/**
 *
 */
class Emvicy
{
    /**
     * @param string $sCmd
     * @param bool   $bEcho
     * @return string
     */
    public static function shellExecute(string $sCmd = '', bool $bEcho = false): string
    {
        if (true === $bEcho)
        {
            echo $sCmd;
            nl();
        }

        // Remove potential ANSI escape sequences
        $sCmd = preg_replace('/\x1b\[[0-9;]*m/', '', $sCmd) ?? $sCmd;
        $sResult = trim((string) shell_exec($sCmd));

        if (true === $bEcho)
        {
            echo $sResult;
            nl();
        }

        return $sResult;
    }

    /**
     * @return void
     */
    protected static function argToGet(): void
    {
        array_shift($GLOBALS['argv']);
        parse_str(
            implode(
                '&',
                str_replace(':', '=', $GLOBALS['argv'])
            ),
            $_GET
        );
    }

    /**
     * @return bool
     */
    public static function get_force(): bool
    {
        $sForce = substr(strtolower(($_GET['force'] ?? '')), 0, 1);

        if (true === in_array($sForce, array('1','y','j')))
        {
            return true;
        }

        return false;
    }

    /**
     * @return bool
     */
    public static function get_primary(): bool
    {
        $sPrimary = substr(strtolower(($_GET['primary'] ?? 'yes')), 0, 1);

        if (true === in_array($sPrimary, array('0','n')))
        {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public static function get_module(): string
    {
        $sModule = ($_GET['module'] ?? '');

        return ucfirst(strtolower(preg_replace("/[^[:alpha:]]/ui", '', $sModule)));
    }

    /**
     * @param int $iLength
     * @return string
     */
    public static function get_stdin(int $iLength = 10): string
    {
        return trim(fread(STDIN, max(1, $iLength)) ?: '');
    }

    /**
     * @param string|null $sToken
     * @param int|null    $iMinutes
     * @return void
     * @throws \ReflectionException
     */
    public static function clearcache(?string $sToken = null, ?int $iMinutes = 0)
    {
        // if both parameters are empty, flush the cache (erase completely)
        if (true === empty($sToken) && true === empty($iMinutes))
        {
            \MVC\Cache::flushCache();
        }
        else
        {
            \MVC\Cache::autoDeleteCache($sToken, $iMinutes);
        }
    }

    /**
     * @param string|null $sToken
     * @param int|null    $iMinutes
     * @return void
     * @throws \ReflectionException
     */
    public static function cc(?string $sToken = null, ?int $iMinutes = 0): void
    {
        self::clearcache($sToken, $iMinutes);
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function cronrun(): void
    {
        Process::callRoute(
            Config::get_MVC_CRON_ROUTE()
        );
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function cronlist(): void
    {
        $aCron = (Config::MODULE()['cron'] ?? array());
        ksort($aCron);

        echo C_YELLOW . "\n## Cron\n" . C_RESET . "\n";
        echo C_CYAN . "config: " . Config::get_MVC_MODULE_PRIMARY_STAGING_CONFIG_DIR() . C_RESET . "\n\n";

        echo str_pad('| No', 6, ' ')
             . str_pad('| Route', 120, ' ')
             . '|'
             . "\n"
        ;
        echo str_pad('|', 6, '-')
             . str_pad('|', 120, '-')
             . '|'
             . "\n"
        ;
        $iCnt = 1;

        foreach ($aCron as $sRoute)
        {
            echo str_pad('| ' . $iCnt, 6, ' ')
                 . str_pad('| ' . Strings::cutOff($sRoute, 114), 120, ' ')
                 . '|'
                 . "\n"
            ;

            $iCnt++;
        }

        echo "\n";
    }

    /**
     * @return void
     * @throws \DOMException
     * @throws \ReflectionException
     */
    public static function queueList(): void
    {
        $aQueue = (Config::MODULE()['queue'] ?? array());
        ksort($aQueue);

        echo C_YELLOW . "\n## Queue / Worker\n" . C_RESET . "\n";
        echo C_CYAN . "config: " . Config::get_MVC_MODULE_PRIMARY_STAGING_CONFIG_DIR() . C_RESET . "\n\n";

        echo str_pad('| No', 6, ' ')
             . str_pad('| Job / Queue key ', 50, ' ')
             . str_pad('| Worker', 80, ' ')
             . '|'
             . "\n"
        ;
        echo str_pad('|', 6, '-')
             . str_pad('|', 50, '-')
             . str_pad('|', 80, '-')
             . '|'
             . "\n"
        ;
        $iCnt = 1;

        foreach ($aQueue as $sTopic => $aValue)
        {
            foreach ($aValue as $sKey => $sValue)
            {
                echo str_pad('| ' . $iCnt, 6, ' ')
                     . str_pad('| ' . $sKey, 50, ' ')
                     . str_pad('| ' . Strings::cutOff($sValue, 74), 80, ' ')
                     . '|'
                     . "\n"
                ;
                $iCnt++;
            }
        }

        echo "\n";
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function workerRun(): void
    {
        Process::callRoute(
            Config::get_MVC_QUEUE_RUN()
        );
    }

    /**
     * @param string      $sClass
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function createWorker(string $sClass = '', ?string $sModuleName = '')
    {
        $sClass = ucfirst(trim($sClass));
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sClass))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetWorkerFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Model/Worker/' . $sClass . '.php';

        if (true === file_exists($sTargetWorkerFile))
        {
            echo str_pad('❌ Worker class already exists: ', 30, ' ') . $sTargetWorkerFile . "\n";
            echo 'Abort.';
            nl(2);

            return false;
        }

        echo str_pad('Worker class to be created:', 30, ' ') . $sTargetWorkerFile;
        nl();
        echo 'creating ...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetWorkerFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/Worker.phtml',
            $sTargetWorkerFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetWorkerFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{class}" ' . $sTargetWorkerFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{class}/' . $sClass . '/g"'
        );

        echo '✔ Worker class created: ' . $sTargetWorkerFile;nl(2);

        echo '🛈 path to this Worker class:';nl(1);
        echo "\033[0;37m" . str_repeat('~', 3) . 'php' . "\033[0m";nl();
        echo "\033[0;36m" . '\\' . $sModuleName . '\Model\Worker\\' . $sClass . "\033[0m";nl();
        echo "\033[0;37m" . str_repeat('~', 3) . "\033[0m";nl(3);
    }

    /**
     * @param string      $sClass
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function createPolicy(string $sClass = '', ?string $sModuleName = '')
    {
        $sClass = ucfirst(trim($sClass));
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sClass))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetPolicyFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Policy/' . $sClass . '.php';

        if (true === file_exists($sTargetPolicyFile))
        {
            echo str_pad('❌ Policy class already exists: ', 30, ' ') . $sTargetPolicyFile . "\n";
            echo 'Abort.';
            nl(2);

            return false;
        }

        echo str_pad('Policy class to be created:', 30, ' ') . $sTargetPolicyFile;
        nl();
        echo 'creating ...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetPolicyFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/Policy.phtml',
            $sTargetPolicyFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetPolicyFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{class}" ' . $sTargetPolicyFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{class}/' . $sClass . '/g"'
        );

        echo '✔ Policy class created: ' . $sTargetPolicyFile;nl(2);

        echo '🛈 path to this Policy class:';nl(1);
        echo "\033[0;37m" . str_repeat('~', 3) . 'php' . "\033[0m";nl();
        echo "\033[0;36m" . '\\' . $sModuleName . '\Policy\\' . $sClass . "\033[0m";nl();
        echo "\033[0;37m" . str_repeat('~', 3) . "\033[0m";nl(3);
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function policyList(): void
    {
        Application::setServerVarsForCli();
        Route::init();
        Policy::init(bApply: false, bEventRun: false);
        $aPolicy = Policy::getRules();
        ksort($aPolicy);

        echo C_YELLOW . "\n## Policy\n" . C_RESET . "\n";
        echo C_CYAN . "config:\n- " . Config::get_MVC_MODULE_PRIMARY_ETC_DIR() . C_RESET . "\n";
        echo C_CYAN . "- " . Config::get_MVC_MODULE_PRIMARY_POLICY_DIR() . C_RESET . "\n\n";

        echo str_pad('| No', 6, ' ')
             . str_pad('| Class ', 50, ' ')
             . str_pad('| Method ', 30, ' ')
             . str_pad('| Policy', 80, ' ')
             . '|'
             . "\n"
        ;
        echo str_pad('|', 6, '-')
             . str_pad('|', 50, '-')
             . str_pad('|', 30, '-')
             . str_pad('|', 80, '-')
             . '|'
             . "\n"
        ;
        $iCnt = 1;

        foreach ($aPolicy as $sClass => $aValue)
        {
            $sClass = str_replace('\\\\', '\\', $sClass);

            foreach ($aValue as $sMethod => $aPolicy)
            {
                foreach ($aPolicy as $sPolicy)
                {
                    $sPolicy = str_replace('\\\\', '\\', $sPolicy);
                    echo str_pad('| ' . $iCnt, 6, ' ')
                         . str_pad('| ' . Strings::cutOff($sClass, 44), 50, ' ')
                         . str_pad('| ' . Strings::cutOff($sMethod, 24), 30, ' ')
                         . str_pad('| ' . Strings::cutOff($sPolicy, 74), 80, ' ')
                         . '|'
                         . "\n"
                    ;
                    $iCnt++;
                }
            }
        }

        echo "\n";
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function clearlog(): void
    {
        $sDir = Config::get_MVC_LOG_FILE_DIR() . '*';
        array_map('unlink', array_filter((array) glob($sDir)));
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function cl(): void
    {
        self::clearlog();
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function clearsession(): void
    {
        $sDir = Config::get_MVC_SESSION_PATH() . '/*';
        array_map('unlink', array_filter((array) glob($sDir)));
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function cs(): void
    {
        self::clearsession();
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function cleartemp(): void
    {
        $sDir = Config::get_MVC_SMARTY_TEMPLATE_CACHE_DIR(). '/*';
        array_map('unlink', array_filter((array) glob($sDir)));
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function ct(): void
    {
        self::cleartemp();
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function clearall(): void
    {
        self::clearcache();
        self::clearlog();
        self::clearsession();
        self::cleartemp();
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function ca(): void
    {
        self::clearall();
    }

    /**
     * @param bool|null $bForce
     * @param bool|null $bPrimary
     * @param string    $sModule
     * @return false|void
     * @throws \ReflectionException
     */
    public static function moduleCreate(?bool $bForce = null, ?bool $bPrimary = null, string $sModule = '')
    {
        $bForce = (false === isset($bForce)) ? self::get_force() : $bForce;
        $sModule = self::createModuleName($sModule);
        $bPrimary = (false === isset($bPrimary)) ? self::get_primary() : $bPrimary;

        if (true === empty($sModule))
        {
            return false;
        }

        echo str_pad('Module to be created:', 30, ' ') . $sModule;
        nl();
        echo str_pad('Should be a primary module:', 30, ' ') . Convert::boolToString($bPrimary);
        nl();

        if (false === $bForce)
        {
            echo "Accept: (y)/n";
            nl();
            $sStdin = strtolower(self::get_stdin(1));

            echo str_pad('Input:', 30, ' ') . $sStdin;
            nl();

            if ($sStdin !== '' && $sStdin !== 'y')
            {
                echo 'Abort.';
                nl();
                return false;
            }
        }

        echo 'creating...';
        nl();

        $oInstall = Install::run(
            $sModule,
            $GLOBALS['aConfig'],
            $bPrimary
        );
    }

    /**
     * @param string      $sController
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function moduleCreateController(string $sController = '', ?string $sModuleName = '')
    {
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);
        $sController = ucfirst(trim($sController));

        if (true === empty($sModuleName) || true === empty($sController))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetControllerFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Controller/' . $sController . '.php';

        if (true === file_exists($sTargetControllerFile))
        {
            echo str_pad('❌ Controller already exists: ', 30, ' ') . $sTargetControllerFile . "\n";
            echo 'Abort.';
            nl();

            return false;
        }

        echo str_pad('Controller to be created:', 30, ' ') . $sTargetControllerFile;
        nl();
        echo 'creating...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetControllerFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/Controller.phtml',
            $sTargetControllerFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetControllerFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{controller}" ' . $sTargetControllerFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{controller}/' . $sController . '/g"'
        );

        echo '✔ Controller created: ' . $sTargetControllerFile;
        nl();
    }

    /**
     * @param string      $sModel
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function moduleCreateModel(string $sModel = '', ?string $sModuleName = '')
    {
        $sModel = ucfirst(trim($sModel));
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sModel))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetModelFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Model/' . $sModel . '.php';

        if (true === file_exists($sTargetModelFile))
        {
            echo str_pad('❌ Model already exists: ', 30, ' ') . $sTargetModelFile . "\n";
            echo 'Abort.';
            nl();

            return false;
        }

        echo str_pad('Model to be created:', 30, ' ') . $sTargetModelFile;
        nl();
        echo 'creating...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetModelFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/Model.phtml',
            $sTargetModelFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetModelFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{model}" ' . $sTargetModelFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{model}/' . $sModel . '/g"'
        );

        echo '✔ Model created: ' . $sTargetModelFile;
        nl();
    }

    /**
     * @param string      $sView
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function moduleCreateView(string $sView = '', ?string $sModuleName = '')
    {
        $sView = ucfirst(trim($sView));
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sView))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetViewFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/View/' . $sView . '.php';

        if (true === file_exists($sTargetViewFile))
        {
            echo str_pad('❌ View already exists: ', 30, ' ') . $sTargetViewFile . "\n";
            echo 'Abort.';
            nl();

            return false;
        }

        echo str_pad('View to be created:', 30, ' ') . $sTargetViewFile;
        nl();
        echo 'creating...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetViewFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/View.phtml',
            $sTargetViewFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetViewFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{view}" ' . $sTargetViewFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{view}/' . $sView . '/g"'
        );

        echo '✔ View created: ' . $sTargetViewFile;
        nl();
    }

    //------------------------------------------------------------------------------------------------------------------

    /**
     * @param string      $sTable
     * @param string|null $sModuleName
     * @return bool
     * @throws \ReflectionException
     */
    public static function dbCreateTableClass(string $sTable = '', ?string $sModuleName = '')
    {
        $sTable = ucfirst(trim($sTable));
        $sTraitTable = 'Trait' . $sTable;
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sTable))
        {
            return false;
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetTableFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Model/DB/Table/' . $sTable . '.php';
        $sTargetTraitTableFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Model/DB/Collection/' . $sTraitTable . '.php';

        if (true === file_exists($sTargetTableFile))
        {
            echo str_pad('❌ Table class already exists: ', 30, ' ') . $sTargetTableFile . "\n";
            echo 'Abort.';
            nl(2);

            return false;
        }

        echo str_pad('Table class to be created:', 30, ' ') . $sTargetTableFile;
        nl();
        echo 'creating ...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetTableFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/DBTable.phtml',
            $sTargetTableFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{table}" ' . $sTargetTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{table}/' . $sTable . '/g"'
        );

        echo '✔ Table class created: ' . $sTargetTableFile;nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetTraitTableFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/TraitTable.phtml',
            $sTargetTraitTableFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetTraitTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{table}" ' . $sTargetTraitTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{table}/' . $sTable . '/g"'
        );

        echo '✔ TraitTable class created: ' . $sTargetTraitTableFile;nl(2);

        echo '🛈 use this command to access the table directly:';nl(1);
        echo "\033[0;37m" . str_repeat('~', 3) . 'php' . "\033[0m";nl();
        echo "\033[0;36m" . '\\' . $sModuleName . '\Model\DB\Table\\' . $sTable . '::init()' . "\033[0m";nl();
        echo "\033[0;37m" . str_repeat('~', 3) . "\033[0m";nl(3);

        return true;
    }

    /**
     * @param string      $sClass
     * @param string|null $sModuleName
     * @return false|void
     * @throws \ReflectionException
     */
    public static function dbCreateTableClassCollection(string $sClass = '', ?string $sModuleName = '')
    {
        $sClass = ucfirst(trim($sClass));
        (true === empty($sModuleName)) ? $sModuleName = current((self::modules(bReturn: true)['PRIMARY'] ?? [])) : false;
        $sModuleName = self::createModuleName($sModuleName);

        if (true === empty($sModuleName) || true === empty($sClass))
        {
            return false;
        }

        // make sure it has Prefix uppercase 'DB'
        if (false === ('dbc' === substr(strtolower($sClass), 0, 2)))
        {
            $sClass = 'DB' . ucfirst($sClass);
        }

        if (false === file_exists(Config::get_MVC_MODULES_DIR() . '/' . $sModuleName))
        {
            $bPrimary = ((true === empty((self::modules(true)['PRIMARY'] ?? null))) ? true : false);
            self::moduleCreate(
                bForce: true,
                bPrimary: $bPrimary,
                sModule: $sModuleName
            );
        }

        $sTargetTableFile = Config::get_MVC_MODULES_DIR() . '/' . $sModuleName . '/Model/DB/Collection/' . $sClass . '.php';

        if (true === file_exists($sTargetTableFile))
        {
            echo str_pad('❌ DB table collection class already exists: ', 30, ' ') . $sTargetTableFile . "\n";
            echo 'Abort.';
            nl(2);

            return false;
        }

        echo str_pad('DB table collection class to be created:', 30, ' ') . $sTargetTableFile;
        nl();
        echo 'creating ...';
        nl();

        // make sure dir exists
        $oDTFileinfo = File::info($sTargetTableFile);
        Dir::make($oDTFileinfo->get_dirname());

        copy(
            Config::get_MVC_APPLICATION_INIT_DIR() . '/skeleton/DBCollection.phtml',
            $sTargetTableFile
        );

        // replace placeholder
        Emvicy::shellExecute(which('grep') . ' -rl "{module}" ' . $sTargetTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{module}/' . $sModuleName . '/g"'
        );
        Emvicy::shellExecute(which('grep') . ' -rl "{class}" ' . $sTargetTableFile . ' | '
                             . which('xargs') . ' '
                             . which('sed') . ' -i "s/{class}/' . $sClass . '/g"'
        );

        echo '✔ DB table collection class created: ' . $sTargetTableFile;nl(2);

        echo '🛈 use this command to access DB table collection class and its tables:';nl(1);
        echo "\033[0;37m" . str_repeat('~', 3) . 'php' . "\033[0m";nl();
        echo "\033[0;36m" . '\\' . $sModuleName . '\Model\DB\Collection\\' . $sClass . '::use()' . "\033[0m";nl();
        echo "\033[0;37m" . str_repeat('~', 3) . "\033[0m";nl(3);
    }

    /**
     * php emvicy serve
     * @return void
     * @throws \ReflectionException
     */
    public static function serve(): void
    {
        $sCmd = PHP_BINARY . " -S " . Config::get_MVC_PHP_SERVER() . " -t " . Config::get_MVC_WEB_ROOT() . '/public/';
        echo $sCmd;
        hr();
        self::shellExecute($sCmd);
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function s(): void
    {
        self::serve();
    }

    /**
     * @param string $sModule
     * @param int    $iLevel
     * @param bool   $bJson
     * @return void
     * @throws \ReflectionException
     */
    public static function phpstan(string $sModule = '', int $iLevel = 0, bool $bJson = false)
    {
        // clamp the value between 0 and 10
        $iLevel = min(max($iLevel, 0), 10);
        $xPhpstanAbs = Config::get_MVC_APPLICATION_PATH() . '/vendor/bin/phpstan';

        if (false === empty($sModule))
        {
            $sPathAbs = Config::get_MVC_MODULES_DIR() . '/' . $sModule;
            $sNeon = $sPathAbs . '/etc/config/' . $sModule . '/config/phpstan.neon';
            $sCmd = $xPhpstanAbs . ' analyze ';
            (true === $bJson) && $sCmd.=  '--error-format=json --no-progress ';
            (true === file_exists($sNeon)) && $sCmd.=  '-c ' . $sNeon . ' ';
            $sCmd.= ' --level=' . $iLevel . ' ' . $sPathAbs;
        }
        else
        {
            $sCmd = $xPhpstanAbs . ' analyze ';
            (true === $bJson) && $sCmd.=  '--error-format=json --no-progress ';
            $sCmd.=  '-c ' . Config::get_MVC_APPLICATION_PATH() . '/phpstan.neon ';
        }

        $sResult = self::shellExecute($sCmd, !$bJson);
        echo $sResult; nl();
    }

    /**
     * @param string $sModule
     * @param bool   $bJson
     * @param bool   $bVendor
     * @return void
     * @throws \ReflectionException
     */
    public static function lint(string $sModule = '', bool $bJson = false, bool $bVendor = false): void
    {
        // Closure
        $cGetMessage = function (array $aData): array {
            $aResult = [];
            foreach ($aData as $sValue) {
                $iPos = strpos($sValue, ':');
                if ($iPos === false) {continue;}
                $sKey = trim(str_replace('PHP', '', trim(substr($sValue, 0, $iPos))));
                $sValue = trim(substr($sValue, $iPos + 1));
                if (!in_array($sValue, $aResult[$sKey] ?? [], true)) {$aResult[$sKey][] = $sValue;}
            }
            return $aResult;
        };

        $sPath = Config::get_MVC_BASE_PATH();

        if (false === empty($sModule))
        {
            $sPath = Config::get_MVC_MODULES_DIR() . '/' . $sModule;
        }

        if (false === empty(self::get_module()))
        {
            $sPath = Config::get_MVC_MODULES_DIR() . '/' . self::get_module();
        }

        if (false === file_exists($sPath))
        {
            echo 'file does not exist: `' . $sPath . '`' . "\n";
            exit();
        }

        $sCmd = which('find') . " " . $sPath;
        (false === $bVendor) && $sCmd.= " -type d -name vendor -prune -o"; # vendor libs
        $sCmd.= " -type f -name '*.php'";              # php-files
        $sCmd.= " -exec " . PHP_BINARY . " -l {} \;";   # lint
        $sCmd.= " 2>&1";
        $sCmd.= ' | (! ' . which('grep') . ' -v "No syntax errors detected")'; # skip these
        if (false === $bJson)
        {
            echo $sCmd;
        }
        $sResult = self::shellExecute($sCmd, !$bJson);
        $aMessage = $cGetMessage(preg_split("@\n@", $sResult ?: '', -1, PREG_SPLIT_NO_EMPTY) ?: []);

        if (true === $bJson)
        {
            if (true === empty($aMessage))
            {
                self::response(true);
            }
            else
            {
                self::response(false, $aMessage);
            }
        }
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function l(): void
    {
        self::lint();
    }

    /**
     * @param bool  $bSuccess
     * @param array<array-key, mixed> $aMessage
     * @return void
     * @throws \ReflectionException
     */
    public static function response(bool $bSuccess = false, array $aMessage = array()): void
    {
        $aResponse['bSuccess'] = $bSuccess;
        (false === empty($aMessage)) && $aResponse['aMessage'] = $aMessage;

        echo json_encode($aResponse);
    }

    /**
     * @param bool $bNoBlocking default=false. If set to true, composer update runs with --no-blocking option
     * @return void
     * @throws \ReflectionException
     */
    public static function update(bool $bNoBlocking = false): void
    {
        $sNoBlocking = (true === $bNoBlocking) ? ' --no-blocking ' : '';
        $xGit = which('git');

        echo C_YELLOW . "\n## Update\n" . C_RESET . "\n";

        UPDATE_FRAMEWORK: {

            if (false === empty($xGit))
            {
                echo "Emvicy " . getenv('Emvicy');nl();
                $sCmd = $xGit . ' pull';
                $sResult = self::shellExecute($sCmd, false);
                echo $sResult;
            }

            $sCmd = C_YELLOW . 'cd ' . Config::get_MVC_APPLICATION_PATH() . '; ' . PHP_BINARY . ' composer.phar update -q ' . $sNoBlocking . ';' . C_RESET;
            $sResult = self::shellExecute($sCmd, false);
            echo $sResult;nl();
        }

        UPDATE_MODULES_VENDOR_LIBS: {

            $aModule = preg_grep('/^([^.])/', scandir($GLOBALS['aConfig']['MVC_MODULES_DIR']) ?: []) ?: [];

            foreach ($aModule as $sModule)
            {
                nl();echo 'Module: ' . $sModule;nl();
                $sModuleConfigPathAbs = $GLOBALS['aConfig']['MVC_MODULES_DIR'] . '/' . $sModule . '/etc/config/' . $sModule;
                $sComposerJson = $sModuleConfigPathAbs . '/composer.json';

                if (false === empty($xGit))
                {
                    $sCmd = 'cd ' . $GLOBALS['aConfig']['MVC_MODULES_DIR'] . '/' . $sModule . '; ' . $xGit . ' pull;';
                    $sResult = self::shellExecute($sCmd, false);

                    if (false === empty($sResult))
                    {
                        echo $sResult;
                        nl();
                    }
                }

                if (true === file_exists($sComposerJson))
                {
                    $sCmd = 'cd ' . $sModuleConfigPathAbs . '; ' . PHP_BINARY . ' ' . Config::get_MVC_APPLICATION_PATH() . '/composer.phar update -q ' . $sNoBlocking . ';';
                    $sResult = self::shellExecute($sCmd, false);

                    if (false === empty($sResult))
                    {
                        echo $sResult;
                        nl();
                    }
                }
            }
        }

        nl(2);
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function up(): void
    {
        self::update();
    }

    /**
     * @example php emvicy log id=2023070711413964a7ddd36254a nl=true
     * @required grep, awk, sed
     * @param string $sLogId
     * @param bool   $bNewline
     * @return void
     * @throws \ReflectionException
     */
    public static function log(string $sLogId = '', bool $bNewline = true): void
    {
        if (true === empty($sLogId))
        {
            $sLogId = (false === empty(($_GET['id'] ?? null)))? $_GET['id'] : Config::get_MVC_UNIQUE_ID();
        }

        if (true === empty($bNewline))
        {
            $bNewline = (false === empty(($_GET['nl'] ?? null)))
                ? (bool) $_GET['nl']
                : false
            ;
        }

        $sCmd = __DIR__ . '/Emvicy_log.sh ' . $sLogId . ((true === $bNewline) ? ' nl' : '');
        $sLog = trim((string) (shell_exec($sCmd)));
        nl();
        echo $sLog;
        nl(2);
    }

    /**
     * @param bool $bReturn
     * @return void
     */
    public static function md(bool $bReturn = false): void
    {
        self::modules($bReturn);
    }

    /**
     * @param bool $bReturn
     * @param bool $bJson
     * @return array|false|mixed|string|void
     * @throws \DOMException
     */
    public static function modules(bool $bReturn = false, bool $bJson = false)
    {
        $aModuleSet = ($GLOBALS['aConfig']['MVC_MODULE_SET'] ?? array());

        if (true === $bReturn)
        {
            if (true === $bJson)
            {
                return json_encode($aModuleSet);
            }
            else
            {
                return $aModuleSet;
            }
        }
        else
        {
            if (true === $bJson)
            {
                echo json_encode($aModuleSet) . "\n\n";
            }
            else
            {
                $aModuleSet = array_reverse($aModuleSet);

                echo C_YELLOW . "\n## Module\n" . C_RESET . "\n";
                echo C_CYAN . "directory: " . Config::get_MVC_MODULES_DIR() . C_RESET . "\n\n";

                echo str_pad('| No', 6, ' ')
                     . str_pad('| PRIMARY ', 50, ' ')
                     . str_pad('| SECONDARY ', 50, ' ')
                     . '|'
                     . "\n"
                ;
                echo str_pad('|', 6, '-')
                     . str_pad('|', 50, '-')
                     . str_pad('|', 50, '-')
                     . '|'
                     . "\n"
                ;
                $iCnt = 1;

                foreach ($aModuleSet as $sType => $aValue)
                {
                    if ('primary' === strtolower($sType))
                    {
                        echo str_pad('| ' . $iCnt, 6, ' ')
                             . str_pad('| ' . Strings::cutOff(array_first($aValue), 44), 50, ' ')
                             . str_pad('|', 50, ' ')
                             . '|'
                             . "\n"
                        ;
                        $iCnt++;
                    }
                    else
                    {
                        foreach ($aValue as $sModule)
                        {
                            echo str_pad('| ' . $iCnt, 6, ' ')
                                 . str_pad('|', 50, ' ')
                                 . str_pad('| ' . Strings::cutOff($sModule, 44), 50, ' ')
                                 . '|'
                                 . "\n"
                            ;
                            $iCnt++;
                        }
                    }
                }

                echo "\n";
            }
        }
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function dt(): void
    {
        self::datatype();
    }

    /**
     * @param string $sParamModule
     * @return void
     * @throws \ReflectionException
     */
    public static function datatype(string $sParamModule = ''): void
    {
        $sModuleRequested = (false === empty($sParamModule)) ? $sParamModule : ($_GET['module'] ?? null);

        Cache::init(Config::get_MVC_CACHE_CONFIG());
        Cache::autoDeleteCache('DataType', 0);

        echo "\n";

        foreach ($GLOBALS['aConfig']['MVC_MODULE_SET'] as $sType => $aModule)
        {
            foreach ($aModule as $sModule)
            {
                // skip if a certain module was requested
                if (false === is_null($sModuleRequested) && $sModule !== $sModuleRequested)
                {
                    continue;
                }

                echo 'Module: `' . $sModule . '`' . "\n";

                $sDataTypeConfigFile = Config::get_MVC_MODULES_DIR() . '/' . $sModule . '/etc/config/' . $sModule . '/config/_datatype.php';

                if (true === file_exists($sDataTypeConfigFile))
                {
                    (false === isset($aConfig)) ? $aConfig = $GLOBALS['aConfig'] : false;
                    unset($aDataType);
                    require $sDataTypeConfigFile;
                    (true === isset($aDataType)) ? $GLOBALS['aConfig']['MODULE'][$sModule]['DATATYPE'] = $aDataType : false;

                    if (true === is_array($aDataType ?? null))
                    {
                        echo '- generating Datatype Classes for module: `' . $sModule . '`, ';
                        echo 'directory: `' . ($aDataType['dir'] ?? null) . '` ... ';
                        DataType::create()->initConfigArray($aDataType);
                        echo "done ✔\n";
                    }
                }
                else
                {
                    echo '- skip (nothing to do)' . "\n";
                }

                echo str_repeat('-', 120) . "\n";
            }
        }

        echo "\n";
    }

    /**
     * @example php emvicy test:emvicy
     *          php emvicy test:module Foo
     * @param string $sXmlConfigPathAbs
     * @param bool   $bReturnJson
     * @return void
     * @throws \ReflectionException
     */
    public static function test(string $sXmlConfigPathAbs = '', bool $bReturnJson = false): void
    {
        $sCmd = Config::get_MVC_BIN_PHP_BINARY() . ' ' . Config::get_MVC_APPLICATION_PATH() . '/vendor/bin/phpunit';
        (true === $bReturnJson) && $sCmd.= ' --json';
        $sCmd.= ' -c ' . $sXmlConfigPathAbs;
        $sResult = self::shellExecute($sCmd, !$bReturnJson);

        if (true === $bReturnJson)
        {
            echo $sResult;
        }
    }

    /**
     * @return void
     * @throws \ReflectionException
     */
    public static function rt(): void
    {
        self::routes();
    }

    /**
     * @param string $sOption
     * @param bool   $bReturn
     * @return false|string|void
     * @throws \ReflectionException
     */
    public static function routes(string $sOption = '', bool $bReturn = false)
    {
        $sArg = '';

        if (false === empty($sOption))
        {
            $sArg = $sOption;
        }
        elseif(true === isset($GLOBALS['argv']))
        {
            array_shift($GLOBALS['argv']);
            $sArg = implode(' ', $GLOBALS['argv']);
        }

        if ('list' === $sOption)
        {
            echo C_YELLOW . "\n## Route\n" . C_RESET . "\n";
            echo C_CYAN . "config:  \n- " . implode("\n- ", Config::get_MVC_ROUTING_DIR()) . C_RESET . "\n";
            echo C_CYAN . "\n" . 'MVC_ROUTE_CLASS: ' .$GLOBALS['aConfig']['MVC_ROUTE_CLASS'] . C_RESET;
        }

        Route::init();
        $aIndex = Route::get_aMethodRoute();

        if (true === empty($aIndex))
        {
            echo 'no routes found' . "\n";
            return false;
        }

        if (true === $bReturn)
        {
            ob_start();
        }

        if ('list' === $sArg)
        {
            $iMaxLengthRoute = max(array_map('strlen', Route::getIndices()) ?: [0]) + 6;
            $iCnt = 1;
            $aRouteList = array();

            foreach ($aIndex as $sMethod => $aRoute)
            {
                /** @var DTRoute|null $oDTRoute */
                foreach ($aRoute as $sRoute => $oDTRoute)
                {
                    // skip faulty ones
                    if (null === $oDTRoute || false === in_array($sRoute, array_keys(Route::get_aRoute())))
                    {
                        continue;
                    }

                    $aRouteList[] = [
                        'sMethod' => $sMethod,
                        'aMethodsAssigned' => Route::get_aRoute()[$sRoute]->get_methodsAssigned(),
                        'sRoute' => $sRoute,
                        'sTarget' => $oDTRoute->get_class() . '::' . $oDTRoute->get_method(),
                        'sTag' => $oDTRoute->get_tag(),
                    ];
                }
            }

            array_multisort(
                array_column($aRouteList, 'sRoute'),
                SORT_ASC,
                $aRouteList
            );

            echo "\n\n";
            echo str_pad('| No', 6, ' ')
                 . str_pad('| Method', 10, ' ')
                 . str_pad('| Methods assigned', 30, ' ')
                 . str_pad('| Route', $iMaxLengthRoute, ' ')
                 . str_pad('| Target', 60, ' ')
                 . str_pad('| Tag', $iMaxLengthRoute, ' ')
                 . '|'
                . "\n"
            ;
            echo str_pad('|', 6, '-')
                 . str_pad('|', 10, '-')
                 . str_pad('|', 30, '-')
                 . str_pad('|', $iMaxLengthRoute, '-')
                 . str_pad('|', 60, '-')
                 . str_pad('|', $iMaxLengthRoute, '-')
                 . '|'
                . "\n"
            ;

            foreach ($aRouteList as $aSet)
            {
                echo str_pad('| ' . $iCnt, 6, ' ')
                     . str_pad('| ' . $aSet['sMethod'], 10, ' ')
                     . str_pad('| ' . implode(',' , $aSet['aMethodsAssigned']), 30, ' ')
                     . str_pad('| ' . Strings::cutOff($aSet['sRoute'], ($iMaxLengthRoute - 6)), $iMaxLengthRoute, ' ')
                     . str_pad('| ' . $aSet['sTarget'], 60, ' ')
                     . str_pad('| ' . $aSet['sTag'], $iMaxLengthRoute, ' ')
                     . '|'
                    . "\n"
                ;
                $iCnt++;
            }
        }
        elseif ('json' === $sArg)
        {
            echo json_encode(Convert::objectToArray($aIndex));
        }
        else
        {
//            dump($aIndex);
            var_export(Convert::objectToArray($aIndex));
        }
        nl();

        if (true === $bReturn)
        {
            $sList = ob_get_contents();
            ob_end_clean();

            return $sList;
        }
    }

    /**
     * @param string $sOption
     * @param bool $bReturn
     * @return false|string|void
     * @throws \ReflectionException
     */
    public static function eventListener(string $sOption = '', bool $bReturn = false)
    {
        if (false === empty($sOption))
        {
            $sArg = $sOption;
        }
        elseif(true === isset($GLOBALS['argv']))
        {
            array_shift($GLOBALS['argv']);
            $sArg = implode(' ', $GLOBALS['argv']);
        }

        (false === isset(Config::get_MVC_EVENT()['BIND'])) ? Event::init() : false;
        $aBonded = (Config::get_MVC_EVENT()['BIND'] ?? array());
        ksort($aBonded);

        if (true === $bReturn)
        {
            ob_start();
        }

        echo C_YELLOW . "\n## Event\n" . C_RESET . "\n";

        echo str_pad('| No', 6, ' ')
            . str_pad('| Event', 60, ' ')
            . str_pad('| Listener Place (Event bonded at)', 60, ' ')
            . str_pad('| Listener Closure', 180, ' ')
            . '|'
            . "\n"
        ;
        echo str_pad('|', 6, '-')
            . str_pad('|', 60, '-')
            . str_pad('|', 60, '-')
            . str_pad('|', 180, '-')
            . '|'
            . "\n"
        ;
        $iCnt = 1;

        foreach ($aBonded as $sEvent => $aBind)
        {
            foreach ($aBind as $sBind)
            {
                $sBind = Strings::tidy($sBind);
                list($sText, $sSource) = array_map('trim', explode('--> called in:', $sBind));

                list($sGarbage, $sClosure) = array_map('trim', explode('function', $sText));
                $sClosure = 'function' . Strings::tidy($sClosure);

                echo str_pad('| ' . $iCnt, 6, ' ')
                    . str_pad('| ' . Strings::cutOff($sEvent, 54), 60, ' ')
                    . str_pad('| ' . Strings::cutOff($sSource, 54), 60, ' ')
                    . str_pad('| ' . Strings::cutOff($sClosure, 174), 180, ' ')
                    . '|'
                    . "\n"
                ;
            }

            $iCnt++;
        }

        echo "\n";

        if (true === $bReturn)
        {
            $sList = ob_get_contents();
            ob_end_clean();

            return $sList;
        }
    }

    /**
     * @param string $sModule
     * @return string
     */
    public static function createModuleName(string $sModule): string
    {
        return ucfirst(trim((true === empty($sModule)) ? self::get_module() : $sModule));
    }
}
