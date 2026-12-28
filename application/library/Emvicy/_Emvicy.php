<?php


use Emvicy\Emvicy;
use MVC\Config;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#-----------------------------

mvcStoreEnv(realpath(Config::get_MVC_APPLICATION_PATH() . '/../') . '/.version');
\MVC\Application::setServerVarsForCli();
$oSymfonyComponentConsoleApplication = new Application('Emvicy ', getenv('Emvicy') . ', PHP ' . phpversion());
$oSymfonyComponentConsoleApplication->getDefinition()->setOptions();
$oSymfonyComponentConsoleApplication->get('help')->setHidden(true);
$oSymfonyComponentConsoleApplication->get('list')->setHidden(true);
$oSymfonyComponentConsoleApplication->get('completion')->setHidden(true);

#-----------------------------------------------------------------------------------------------------------------------

$oSymfonyComponentConsoleApplication
    ->register('log')
    ->setDescription(
        C_CYAN . "php emvicy log 202612221135096b2a525d097ce" . C_RESET . " => aggregates log extract from all logfiles matching to logId `202612221135096b2a525d097ce`; "
        . "add 2nd param " . C_CYAN . "n" . C_RESET . " to interpret existing newlines (\\n) (requires: grep,awk,sort,sed)"
    )
    ->addArgument('id', InputArgument::REQUIRED)
    ->addArgument('nl', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::log(
            $oInputInterface->getArgument('id'),
            ((false === empty($oInputInterface->getArgument('nl')) ? true : false))
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('serve')
    ->setAliases(['s'])
    ->setDescription(C_CYAN . "php emvicy serve" . C_RESET . ' => provides a local php-builtIn server')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::serve();
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('update')
    ->setAliases(['up'])
    ->setDescription(C_CYAN . "php emvicy update" . C_RESET . ' => updates Emvicy (Requires Installation via `git clone`) + all 3rd party libraries. Add ' . C_CYAN . 'noblock' . C_RESET . ' to run composer updates with --no-blocking option')
    ->addArgument('noblock', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $sNoblock = $oInputInterface->getArgument('noblock');
        $bBlocking = ('noblock' === $sNoblock) ? true : false;
        Emvicy::update($bBlocking);
        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# call

$oSymfonyComponentConsoleApplication
    ->register('call:route')
    ->setAliases(['cr'])
    ->setDescription(C_CYAN . "php emvicy call:route [route] [?…args]" . C_RESET
                     . ' => calls a route. Example: ' . C_CYAN . 'php emvicy call:route /api/' . C_RESET
                     . '. Add named parameters like ' . C_CYAN . 'php emvicy call:route /api/ foo=bar' . C_RESET)
    ->addArgument('route', InputArgument::REQUIRED)
    ->addArgument('aParameter', InputArgument::IS_ARRAY)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $aParameter = $oInputInterface->getArgument('aParameter');
        $sParameter = urlencode(implode(',', $aParameter));
        $sCommand = 'cd ' . Config::get_MVC_PUBLIC_PATH() . '; '
                    . Config::get_MVC_BIN_PHP_BINARY() . ' index.php "' . $oInputInterface->getArgument('route')
                    . ((false === empty($sParameter)) ? ('?' . $sParameter) : '')
                    . '"';
        echo shell_exec($sCommand);

        return Command::SUCCESS;
    });

$oSymfonyComponentConsoleApplication
    ->register('call:route-nb')
    ->setAliases(['crnb'])
    ->setDescription(C_CYAN . "php emvicy call:route-nb [route]" . C_RESET . ' => calls a route non-blocking. Example: ' . C_CYAN . 'php emvicy call:route-nb /api/' . C_RESET)
    ->addArgument('route', InputArgument::REQUIRED)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {

        $iPid = \MVC\Process::callRoute(
            sRoute: $oInputInterface->getArgument('route')
        );
        nl();
        echo 'Called Route: ' . $oInputInterface->getArgument('route') . "\n" . 'PID: ' . $iPid;
        nl(2);

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# clear

$oSymfonyComponentConsoleApplication
    ->register('clear:all')
    ->setAliases(['ca'])
    ->setDescription(C_CYAN . "php emvicy clear:all" . C_RESET . "\t" . ' => clears all contents of temp directories: ' . "\n"
                     . "\t\t\t\t\t\t\t" . C_GREEN . Config::get_MVC_CACHE_DIR() . C_RESET . ', '
                     . C_GREEN . Config::get_MVC_LOG_FILE_DIR() . C_RESET . ', '
                     . C_GREEN . Config::get_MVC_SESSION_PATH() . C_RESET . ', '
                     . C_GREEN . Config::get_MVC_SMARTY_TEMPLATE_CACHE_DIR() . C_RESET)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::clearall();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('clear:cache')
    ->setAliases(['cc'])
    ->addArgument('aParameter', InputArgument::IS_ARRAY)
    ->setDescription(C_CYAN . "php emvicy clear:cache [?…args]" . C_RESET . "\t" . ' => clears all contents of cache directory: ' . C_GREEN . Config::get_MVC_CACHE_DIR() . C_RESET . "\n"
                     . "\t\t\t\t\t\t\t\t"
                     . 'You can add parameters like ' . C_CYAN . 'php emvicy clear:cache sToken="Foo" iMinutes=10' . C_RESET . ' (see https://emvicy.com/2.x/cache#autoDeleteCache)')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $aParameter = $oInputInterface->getArgument('aParameter');
        $sToken = ($aParameter[0] ?? '');
        $iMinutes = ($aParameter[1] ?? 0);

        if (str_starts_with($sToken, 'sToken='))
        {
            parse_str($sToken, $aToken);
            $sToken = array_first($aToken);
        }

        if (str_starts_with($iMinutes, 'iMinutes='))
        {
            parse_str($iMinutes, $aMinutes);
            $iMinutes = array_first($aMinutes);
        }

        Emvicy::clearcache($sToken, $iMinutes);

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('clear:log')
    ->setAliases(['cl'])
    ->setDescription(C_CYAN . "php emvicy clear:log" . C_RESET  . ' => clears all contents of log directory: ' . C_GREEN . Config::get_MVC_LOG_FILE_DIR() . C_RESET)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::clearlog();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('clear:session')
    ->setAliases(['cs'])
    ->setDescription(C_CYAN . "php emvicy clear:session" . C_RESET . ' => clears all contents of session directory: ' . C_GREEN . Config::get_MVC_SESSION_PATH() . C_RESET)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::clearsession();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('clear:temp')
    ->setAliases(['ct'])
    ->setDescription(C_CYAN . "php emvicy clear:temp" . C_RESET . ' => clears all contents of smarty temp directory: ' . C_GREEN . Config::get_MVC_SMARTY_TEMPLATE_CACHE_DIR() . C_RESET)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cleartemp();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# list

$oSymfonyComponentConsoleApplication
    ->register('list:all')
    ->setAliases(['la'])
    ->setDescription(C_CYAN . "php emvicy list:all" . C_RESET . ' => lists all configs in markdown tables at once')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cronlist();
        Emvicy::eventListener();
        Emvicy::modules();
        Emvicy::policyList();
        Emvicy::queueList();
        Emvicy::routes('list');
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:cron')
    ->setAliases(['lc'])
    ->setDescription(C_CYAN . "php emvicy list:cron" . C_RESET . ' => list cron configuration in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cronlist();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:event')
    ->setAliases(['le'])
    ->setDescription(C_CYAN . "php emvicy list:event" . C_RESET . " => lists all known event listeners in a markdown table")
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::eventListener();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:module')
    ->setAliases(['lm'])
    ->setDescription(C_CYAN . "php emvicy list:module [?json]" . C_RESET . ' => lists available modules in a markdown table. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to return ' . C_CYAN . 'JSON' . C_RESET . ' Output')
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::modules(
            false,
            in_array('json', $oInputInterface->getArguments())
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:policy')
    ->setAliases(['lp'])
    ->setDescription(C_CYAN . "php emvicy list:policy" . C_RESET . ' => list available Policy configurations in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::policyList();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:routes')
    ->setAliases(['lr'])
    ->setDescription(C_CYAN . "php emvicy list:routes [?json|array]" . C_RESET . ' => lists available routes in a markdown table. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return ' . C_CYAN . 'JSON' . C_RESET . ' Output | '
                     . 'Add parameter ' . C_CYAN . 'array' . C_RESET . ' to Return ' . C_CYAN . 'ARRAY' . C_RESET . ' (var_export) Output.')
    ->addArgument('json', InputArgument::OPTIONAL)
    ->addArgument('array', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        if (in_array('json', $oInputInterface->getArguments())) {
            Emvicy::routes('json');
        }
        elseif (in_array('array', $oInputInterface->getArguments())) {
            Emvicy::routes('array');
        }
        else {
            Emvicy::routes('list');
        }
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:worker')
    ->setAliases(['lw'])
    ->setDescription(C_CYAN . "php emvicy list:worker" . C_RESET . ' => list "Queue Key <=> Worker" configuration in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::queueList();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# make

$oSymfonyComponentConsoleApplication
    ->register('make:datatype:all')
    ->setAliases(['mda'])
    ->setDescription(C_CYAN . "php emvicy make:datatype:all" . C_RESET . ' => creates datatype classes for all modules')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::datatype();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:datatype:module')
    ->setAliases(['mdm'])
    ->setDescription(C_CYAN . "php emvicy make:datatype:module [module]" . C_RESET . ' => creates datatype classes for module [module]')
    ->addArgument('module', InputArgument::REQUIRED)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::datatype($oInputInterface->getArgument('module'));

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:db:table')
    ->setAliases(['mdt'])
    ->setDescription(C_CYAN . "php emvicy make:db:table [name] [?module]" . C_RESET . " => creates DB Table [name] in the primary module; Optional in module [?module]. ")
    ->addArgument('sTable', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::dbCreateTableClass(
            sTable: $oInputInterface->getArgument('sTable'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:db:tableCollection')
    ->setAliases(['mdc'])
    ->setDescription(C_CYAN . "php emvicy make:db:tableCollection [?module]" . C_RESET . " => creates DB table collection class in the primary module; Optional in module [?module]. ")
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::dbCreateTableClassCollection(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:module')
    ->setAliases(['mm'])
    ->setDescription(C_CYAN . "php emvicy make:module [module] [primary|secondary]" . C_RESET . " => creates the module [module] as primary OR secondary")
    ->addArgument('sModule', InputArgument::REQUIRED)
    ->addArgument('sModuleType', InputArgument::REQUIRED)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $sModuleType = $oInputInterface->getArgument('sModuleType');
        $bPrimary = (str_starts_with(strtolower(($sModuleType ?? '')), 'p')) ? true : false;
        Emvicy::moduleCreate(
            bForce: true,
            bPrimary: $bPrimary,
            sModule: $oInputInterface->getArgument('sModule')
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:module:controller')
    ->setAliases(['mmc'])
    ->setDescription(C_CYAN . "php emvicy make:module:controller [name] [?module]" . C_RESET . " => creates controller [name] in the primary module; Optional in module [?module]. ")
    ->addArgument('sController', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::moduleCreateController(
            sController: $oInputInterface->getArgument('sController'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:module:model')
    ->setAliases(['mmm'])
    ->setDescription(C_CYAN . "php emvicy make:module:model [name] [?module]" . C_RESET . " => creates Model [name] in the primary module; Optional in module [?module]. ")
    ->addArgument('sModel', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::moduleCreateModel(
            sModel: $oInputInterface->getArgument('sModel'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:module:view')
    ->setAliases(['mmv'])
    ->setDescription(C_CYAN . "php emvicy make:module:view [name] [?module]" . C_RESET . " => creates View [name] in the primary module; Optional in module [?module]. ")
    ->addArgument('sView', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::moduleCreateView(
            sView: $oInputInterface->getArgument('sView'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:policy')
    ->setAliases(['mp'])
    ->setDescription(C_CYAN . "php emvicy make:policy [name] [?module]" . C_RESET . ' => creates a Policy class [name] in the primary module; Optional in module [?module]. ')
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::createPolicy(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName'));

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('make:worker')
    ->setAliases(['mw'])
    ->setDescription(C_CYAN . "php emvicy make:worker [name] [?module]" . C_RESET . ' => creates a Worker class [name] in the primary module; Optional in module [?module]. ')
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::createWorker(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName'));

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# run

$oSymfonyComponentConsoleApplication
    ->register('run:cron')
    ->setAliases(['rc'])
    ->setDescription(C_CYAN . "php emvicy run:cron" . C_RESET . ' => runs emvicy cron configuration')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cronrun();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('run:worker')
    ->setAliases(['rw'])
    ->setDescription(C_CYAN . "php emvicy run:worker" . C_RESET . ' => runs "Queue Key <=> Worker" configuration')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::workerRun();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# test

$oSymfonyComponentConsoleApplication
    ->register('test:lint')
    ->setAliases(['tli'])
    ->setDescription(C_CYAN . "php emvicy test:lint [?module] [?vendor] [?json]" . C_RESET . ' => Lints whole application. Optional lints module [?module]. '
                     . 'Add parameter ' . C_CYAN . 'vendor' . C_RESET . ' to include vendor folders. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_RESET . ' Output')
    ->addArgument('module', InputArgument::OPTIONAL)
    ->addArgument('vendor', InputArgument::OPTIONAL)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $aModuleSet = ($GLOBALS['aConfig']['MVC_MODULE_SET'] ?? array());
        $sModule = $oInputInterface->getArgument('module');
        $bJson = in_array('json', $oInputInterface->getArguments());
        if (false === in_array($sModule, $aModuleSet['SECONDARY']) && false === in_array($sModule, $aModuleSet['PRIMARY'])) {
            $sModule = '';
        }
        Emvicy::lint(
            $sModule,
            $bJson,
            in_array('vendor', $oInputInterface->getArguments())
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('test:phpstan')
    ->setAliases(['tps'])
    ->setDescription(C_CYAN . "php emvicy test:phpstan [?module] [?0…10] [?json]" . C_RESET . ' => runs phpstan checks on Emvicy Core. Optional in module [module]. '
                     . 'Add a check level (0…10) with an int value like ' . C_CYAN . '0' . C_RESET . '. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return ' . C_CYAN . 'JSON' . C_RESET . ' Output')
    ->addArgument('module', InputArgument::OPTIONAL)
    ->addArgument('level', InputArgument::OPTIONAL)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $aModuleSet = ($GLOBALS['aConfig']['MVC_MODULE_SET'] ?? array());
        $sModule = $oInputInterface->getArgument('module');
        $iLevel = min(max((int) $oInputInterface->getArgument('level'), 0), 10);
        $bJson = in_array('json', $oInputInterface->getArguments());
        if ( (false === in_array($sModule, $aModuleSet['SECONDARY']) && false === in_array($sModule, $aModuleSet['PRIMARY'])) || true === is_numeric($sModule) ) {
            $sModule = '';
        }
        Emvicy::phpstan(
            $sModule,
            $iLevel,
            $bJson,
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('test:phpunit')
    ->setAliases(['tpu'])
    ->setDescription(C_CYAN . "php emvicy test:phpunit [?module] [?json]" . C_RESET . ' => runs PHPUnit on Emvicy Core. '
                     . 'Optional runs PHPUnit test of module [?module]. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_RESET . ' Output')
    ->addArgument('module', InputArgument::OPTIONAL)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $aModuleSet = ($GLOBALS['aConfig']['MVC_MODULE_SET'] ?? array());
        $sModule = $oInputInterface->getArgument('module');
        $bJson = in_array('json', $oInputInterface->getArguments());
        $sXmlConfigPathAbs = Config::get_MVC_BASE_PATH() . '/modules/' . $oInputInterface->getArgument('module') . '/Test/phpunit.xml';
        if (false === in_array($sModule, $aModuleSet['SECONDARY']) && false === in_array($sModule, $aModuleSet['PRIMARY'])) {
            $sXmlConfigPathAbs = Config::get_MVC_BASE_PATH() . '/application/library/Test/phpunit.xml';
        }
        Emvicy::test(
            $sXmlConfigPathAbs,
            $bJson
        );
        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# dynamic console menu extensions

if (false === empty(($GLOBALS['aConfig']['EMVICY_CONSOLE']) ?? []))
{
    foreach (\MVC\Arr::recursiveTrim($GLOBALS['aConfig']['EMVICY_CONSOLE']) as $aSet)
    {
        if (false === empty($aSet['register']) && false === $oSymfonyComponentConsoleApplication->has($aSet['register']))
        {
            $oSymfonyComponentConsoleApplication
                ->register($aSet['register'])
                ->setAliases($aSet['aliases'] ?? [])
                ->setDescription($aSet['description'])
                ->addArgument($aSet['argumentName'], $aSet['argumentMode'])
                ->setCode($aSet['code']);
            ;
        }
    }
}

#-----------------------------------------------------------------------------------------------------------------------

try
{
    $oSymfonyComponentConsoleApplication->run();
}
catch (Exception $oException)
{
    echo "\n\n" . $oException->getMessage() . "\n\n";
}