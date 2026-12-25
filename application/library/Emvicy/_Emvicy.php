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

#---

$oSymfonyComponentConsoleApplication
    ->register('serve')
    ->setAliases(['s'])
    ->setDescription(C_CYAN . "php emvicy serve" . C_RESET . ' => provides a local php-builtIn server')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::serve();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# cron

$oSymfonyComponentConsoleApplication
    ->register('run:cron')
    ->setAliases(['crr'])
    ->setDescription(C_CYAN . "php emvicy run:cron" . C_RESET . ' => runs emvicy cron configuration')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cronrun();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:cron')
    ->setAliases(['crl'])
    ->setDescription(C_CYAN . "php emvicy list:cron" . C_RESET . ' => list cron configuration in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::cronlist();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# queue

$oSymfonyComponentConsoleApplication
    ->register('list:queue')
    ->setAliases(['ql'])
    ->setDescription(C_CYAN . "php emvicy list:queue" . C_RESET . ' => list "Queue Key <=> Worker" configuration in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::queueList();

        return Command::SUCCESS;
    });


#-----------------------------------------------------------------------------------------------------------------------
# policy

$oSymfonyComponentConsoleApplication
    ->register('create:policy')
    ->setAliases(['pc'])
    ->setDescription(C_CYAN . "php emvicy create:policy Bar [?module]" . C_RESET . ' => creates a Policy class `Bar` in the primary module; optional in `module`. ')
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::createPolicy(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName'));

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:policy')
    ->setAliases(['pl'])
    ->setDescription(C_CYAN . "php emvicy list:policy" . C_RESET . ' => list available Policy configurations in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::policyList();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# worker

$oSymfonyComponentConsoleApplication
    ->register('create:queue:worker')
    ->setAliases(['wc'])
    ->setDescription(C_CYAN . "php emvicy create:queue:worker Bar [?module]" . C_RESET . ' => creates a Worker class `Bar` in the primary module; optional in `module`. ')
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::createWorker(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName'));

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('run:queue:worker')
    ->setAliases(['wr'])
    ->setDescription(C_CYAN . "php emvicy run:queue:worker" . C_RESET . ' => runs "Queue Key <=> Worker" configuration')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::workerRun();

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# clear

$oSymfonyComponentConsoleApplication
    ->register('clear:all')
    ->setAliases(['ca'])
    ->setDescription(C_CYAN . "php emvicy clear:all" . C_RESET . ' => clears all contents of temp directories: '
                     . C_GREEN . Config::get_MVC_CACHE_DIR() . C_RESET . ', '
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
    ->setDescription(C_CYAN . "\tphp emvicy clear:cache" . C_RESET . ' => clears all contents of cache directory: ' . C_GREEN . Config::get_MVC_CACHE_DIR() . C_RESET . "\n"
                     . "\t\t\t\t\t"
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
# datatype

$oSymfonyComponentConsoleApplication
    ->register('create:datatype:all')
    ->setAliases(['dt'])
    ->setDescription(C_CYAN . "php emvicy create:datatype:all" . C_RESET . ' => creates datatype classes for all modules')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::datatype();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('create:datatype:module')
    ->setAliases(['dtm'])
    ->setDescription(C_CYAN . "php emvicy create:datatype:module Foo" . C_RESET . ' => creates datatype classes for module `Foo`')
    ->addArgument('module', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::datatype($oInputInterface->getArgument('module'));

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# routes

$oSymfonyComponentConsoleApplication
    ->register('routes:array')
    ->setAliases(['rt'])
    ->setDescription(C_CYAN . "php emvicy routes:array" . C_RESET  . ' => lists available routes as array/var_export')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::routes();

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('routes:json')
    ->setAliases(['rtj'])
    ->setDescription(C_CYAN . "php emvicy routes:json" . C_RESET . ' => lists available routes in JSON format')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::routes('json');

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('list:routes')
    ->setAliases(['rtl'])
    ->setDescription(C_CYAN . "php emvicy list:routes" . C_RESET . ' => lists available routes in a markdown table')
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::routes('list');

        return Command::SUCCESS;
    });

$oSymfonyComponentConsoleApplication
    ->register('routes:call')
    ->setAliases(['rtc'])
    ->setDescription(C_CYAN . "php emvicy routes:call " . C_RESET
                     . ' => calls a route. Example: ' . C_CYAN . 'php emvicy rtc /' . C_RESET
                     . '. Add named parameters like ' . C_CYAN . 'php emvicy rtc / sToken=null iMinutes=0' . C_RESET)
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
    ->register('routes:call-non-blocking')
    ->setAliases(['rtcnb'])
    ->setDescription(C_CYAN . "php emvicy routes:call-non-blocking" . C_RESET . ' => calls a route non-blocking. Example: ' . C_CYAN . 'php emvicy rtcnb /' . C_RESET)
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

#-----------------------------------------------------------------------------------------------------------------------
# check

$oSymfonyComponentConsoleApplication
    ->register('check:lint:all')
    ->setAliases(['cla'])
    ->setDescription(C_CYAN . "php emvicy check:lint:all" . C_RESET . ' => checks the whole application on errors. '
                     . 'Add parameter ' . C_CYAN . 'verbose' . C_RESET . ' for output. '
                     . 'Add parameter ' . C_CYAN . 'vendor' . C_RESET . ' to include vendor folders.'
                     . ' Returns: ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_GREEN . '{"bSuccess":bool,"aMessage":[]}}.' . C_RESET)
    ->addArgument('verbose', InputArgument::OPTIONAL)
    ->addArgument('vendor', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::lint(
            '',
            in_array('verbose', $oInputInterface->getArguments()),
            in_array('vendor', $oInputInterface->getArguments())
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('check:lint:module')
    ->setAliases(['clm'])
    ->setDescription(C_CYAN . "php emvicy check:lint:module Foo" . C_RESET . ' => checks module `Foo` on errors. '
                     . 'Add parameter ' . C_CYAN . 'verbose' . C_RESET . ' for output. '
                     . 'Add parameter ' . C_CYAN . 'vendor' . C_RESET . ' to include vendor folders.'
                     . ' Returns: ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_GREEN . '{"bSuccess":bool,"aMessage":[]}}.' . C_RESET)
    ->addArgument('module', InputArgument::REQUIRED)
    ->addArgument('verbose', InputArgument::OPTIONAL)
    ->addArgument('vendor', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::lint(
            $oInputInterface->getArgument('module'),
            in_array('verbose', $oInputInterface->getArguments()),
            in_array('vendor', $oInputInterface->getArguments())
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('check:test:emvicy')
    ->setAliases(['cte'])
    ->setDescription(C_CYAN . "php emvicy check:test:emvicy" . C_RESET . ' => runs Emvicy PHPUnit self-tests && performs an update dry-run on all `composer.json` files (modules included). '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return: ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_GREEN . '{"bSuccess":bool,"aMessage":[]}}.' . C_RESET)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $sXmlConfigPathAbs = Config::get_MVC_BASE_PATH() . '/application/library/Test/phpunit.xml';
        Emvicy::test(
            $sXmlConfigPathAbs,
            in_array('json', $oInputInterface->getArguments())
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('check:test:module')
    ->setAliases(['ctm'])
    ->setDescription(C_CYAN . "php emvicy check:test:module Foo" . C_RESET . ' => runs modules PHPUnit test in module `Foo`. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return: ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_GREEN . '{"bSuccess":bool,"aMessage":[]}}.' . C_RESET)
    ->addArgument('module', InputArgument::REQUIRED)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        $sXmlConfigPathAbs = Config::get_MVC_BASE_PATH() . '/modules/' . $oInputInterface->getArgument('module') . '/Test/phpunit.xml';
        Emvicy::test(
            $sXmlConfigPathAbs,
            in_array('json', $oInputInterface->getArguments())
        );
        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('check:phpstan:module')
    ->setAliases(['cpm'])
    ->setDescription(C_CYAN . "php emvicy check:phpstan:module Foo [?level]" . C_RESET . ' => checks module `Foo` with phpstan. '
                     . 'Add a check level (0…10) with an int value like ' . C_CYAN . '0' . C_RESET . '.')
    ->addArgument('module', InputArgument::REQUIRED)
    ->addArgument('level', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        // clamp the value between 0 and 10
        $iLevel = min(max((int) $oInputInterface->getArgument('level'), 0), 10);
        Emvicy::phpstan(
            $oInputInterface->getArgument('module'),
            $iLevel
        );
        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# module

$oSymfonyComponentConsoleApplication
    ->register('create:module')
    ->setAliases(['mda'])
    ->setDescription(
        C_CYAN . "\tphp emvicy create:module Foo primary" . C_RESET . " => creates primary module `Foo`\n" .
        "\t\t\t\t\t" . C_CYAN . "php emvicy create:module Bar secondary" . C_RESET . " => creates secondary module `Bar`\n"
    )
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
    ->register('list:module')
    ->setAliases(['mdl'])
    ->setDescription(C_CYAN . "php emvicy list:module" . C_RESET . ' => lists available modules in a markdown table. '
                     . 'Add parameter ' . C_CYAN . 'json' . C_RESET . ' to Return: ' . C_CYAN . 'JSON' . C_RESET . ' ' . C_GREEN . '{"SECONDARY":{"0":"Captcha","1":"DB","2":"Email","4":"Idolon","5":"InfoService","6":"OpenApi"},"PRIMARY":["Emvicy"]}.' . C_RESET)
    ->addArgument('json', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::modules(
            false,
            in_array('json', $oInputInterface->getArguments())
        );

        return Command::SUCCESS;
    });
$oSymfonyComponentConsoleApplication
    ->register('create:module:controller')
    ->setAliases(['mdc'])
    ->setDescription(C_CYAN . "php emvicy create:module:controller Bar [?module]" . C_RESET . " => creates controller `Bar` in the primary module; optional in `module`. ")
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
    ->register('create:module:model')
    ->setAliases(['mdm'])
    ->setDescription(C_CYAN . "php emvicy create:module:model Bar [?module]" . C_RESET . " => creates Model `Bar` in the primary module; optional in `module`. ")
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
    ->register('create:module:view')
    ->setAliases(['mdv'])
    ->setDescription(C_CYAN . "php emvicy create:module:view Bar [?module]" . C_RESET . " => creates View `Bar` in the primary module; optional in `module`. ")
    ->addArgument('sView', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::moduleCreateView(
            sView: $oInputInterface->getArgument('sView'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# database

$oSymfonyComponentConsoleApplication
    ->register('create:db:table')
    ->setAliases(['dbt'])
    ->setDescription(C_CYAN . "php emvicy create:db:table Bar [?module]" . C_RESET . " => creates DB Table `Bar` in the primary module; optional in `module`. ")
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
    ->register('create:db:tableCollection')
    ->setAliases(['dbtc'])
    ->setDescription(C_CYAN . "php emvicy create:db:tableCollection Bar [?module]" . C_RESET . " => creates DB table collection class `Bar` in the primary module; optional in `module`. ")
    ->addArgument('sClass', InputArgument::REQUIRED)
    ->addArgument('sModuleName', InputArgument::OPTIONAL)
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::dbCreateTableClassCollection(
            sClass: $oInputInterface->getArgument('sClass'),
            sModuleName: $oInputInterface->getArgument('sModuleName')
        );

        return Command::SUCCESS;
    });

#-----------------------------------------------------------------------------------------------------------------------
# event

$oSymfonyComponentConsoleApplication
    ->register('list:event')
    ->setAliases(['el'])
    ->setDescription(C_CYAN . " php emvicy list:event" . C_RESET . " => lists all known event listeners in a markdown table")
    ->setCode(function (InputInterface $oInputInterface, OutputInterface $oOutputInterface): int {
        Emvicy::eventListener();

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
                ->setAliases($aSet['aliases'])
                ->setDescription($aSet['description'])
                ->addArgument($aSet['argumentName'], $aSet['argumentMode'])
                ->setCode($aSet['code']);
            ;
        }
    }
}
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

#-----------------------------------------------------------------------------------------------------------------------

try
{
    $oSymfonyComponentConsoleApplication->run();
}
catch (Exception $oException)
{
    echo "\n\n" . $oException->getMessage() . "\n\n";
}