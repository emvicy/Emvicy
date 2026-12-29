 
## Changelog

**added**
**changed**
**deprecated**
**removed**
**fixed**
**security**

------------------------------------------------------------------------------------------------------------------------

## [Released]

### [3.0.0] - 2026-12-29, https://github.com/emvicy/Emvicy/releases/tag/3.0.0

#### Key Features

- Performance Optimization: faster loading
- Logging
  - buffered File logging per default; The LogHandler is customizable via Closure
- DB:
  - `\MVC\DB\Model\Db::createDatabase`: create a database
  - `\MVC\DB\Model\Db::databaseExists`: check if database exists
  - `\MVC\DB\Model\Db::isConnected`: check if database connection is established
  - `\MVC\DB\Model\Db::tableExists`
  - `\MVC\DB\Model\Db::moveColumn`: now provides moving columns after id_foreignTable columns also 
- CLI `php emvicy` 
  - reorganized in sections `call`, `clear`, `list`, `make`, `run`, `test`
  - all `list` commands now return markdown tables as default
  - The new `php emvicy `test`-section bundles `php lint`, `phpstan` and `PHPUnit` functionality. Plus they all can return Output in `json` format.
- `\MVC\Equiv\*` Classes convert A specification to B types
- phpstan Level 8
- php lint, phpstan and PHPUnit Integration
- `composer create-project` support

#### Changelog

**added**

- `php emvicy list:all`: lists all configs as markdown tables at once
- `php emvicy check:phpstan:module Foo [?level]`: checks module `Foo` with phpstan. Add a check level (0…10) with an int value like 0.`
- `php emvicy lint:{all|module} [verbose, vendor]`: optional parameter `verbose` prints on STDOUT, `vendor` includes vendor folders for linting.
- `php emvicy test:emvicy`: performs an update dry-run on all `composer.json` files (modules included) && runs Emvicy PHPUnit self-tests. 2nd parameter `json` to return json `{"bSuccess":bool,"aMessage":[]}}
- `php emvicy test:module {test}`: 2nd parameter `json` to return json `{"bSuccess":bool,"aMessage":[]}}`
- Config `$aConfig['MVC_LOG_CLOSURE']`: Default Closure for `Log::write(…)` to handle log messages (writes to a file)
  - `\MVC\Config::get_MVC_LOG_CLOSURE()`
  - `\MVC\Config::set_MVC_LOG_CLOSURE()`
  - `\MVC\Config::get_MVC_VIEW_TEMPLATE_DIR_CURRENT`
  - `\MVC\Config::set_MVC_VIEW_TEMPLATE_DIR_CURRENT`
  - `\MVC\Config::get_MVC_VIEW_TEMPLATE_DIR_ARRAY`
  - `\MVC\Config::set_MVC_VIEW_TEMPLATE_DIR_ARRAY`
  - Config `$aConfig['MVC_LOG_BUFFER_AMOUNT']`: Default amount of log messages to buffer before flushing to file (default: 10)
- Event `mvc.route.handleFallback.fail`
- `php emvicy update`: optinal parameter `noblock` runs composer updates with `--no-blocking` option
- `\cliOnly`: exits if incoming request is not cli; you may pass a closure to be executed instead
- `\MVC\DataType\DTCacheConfig`
- `{Table}::use()->seed()`: seeds the table with default data
  - `\App\Table\User::seed`
  - `\App\Table\Group::seed`
- `\MVC\Strings::markupPurify`: returns body content of html markup
- `\MVC\Strings::markupRepair`: repairs markup in a string
- `\MVC\File::shrink`: shrinks a (php) file
- `\MVC\Strings::randomAscii`: Returns a random ASCII string (default range: ASCII 33–126, possible range: ASCII 0–126) of the specified length
- `\MVC\Equiv\OpenApiToPhp`: converts OpenAPI specification to PHP types
- `\MVC\Equiv\PhpToOpenApi`: converts PHP types to OpenAPI specification
- `\MVC\Equiv\SqlToOpenApi`: converts SQL types to OpenAPI specification
- `\MVC\Equiv\SqlToPhp`: converts SQL types to PHP types
- when creating a new primary module, an `apikey` with random UUID4 value is created and saved to `.env` file
- `application/library/MVC/Application.php:31`: set fallback for `MVC_UNIQUE_ID` if not set yet
- `\MVC\Env
  - `\MVC\Env::write`: writes to .env file
  - `\MVC\Env::store`: reads environment key/values from a given file and stores them via putenv
  - `\MVC\Env::getKeyValueArray`: returns an array of environment key/values
- `\MVC\DB\Model\Db::isConnected`: check if database connection is established
- `\MVC\DB\Model\Db::databaseExists`: check if database exists
- `\MVC\DB\Model\Db::createDatabase`: create a database
- `\MVC\_ConcreteRoute::add_Route`: add route

**changed**

- `application/phpstan.neon`: update analysis exclusions by marking shrink-generated files with `(?)` and adding public vendor directory patterns.
- `\MVC\Log::write`: add 4th parameter `?Closure $cClosure = null` allowing to override the default file_put_contents(…) behavior
- `php emvicy routes:call [rtc]`:
  - renamed into `php emvicy call:route [route] [?…args]`, short `[cr]`
  - Add named parameters like `php emvicy call:route /api/ foo bar` OR `php emvicy cr / foo=111 bar=222`
- `\MVC\Cache::autoDeleteCache`: 
  - second parameter changed from `string|null` to `int|null`
  - can remove all kind of content in cache dir (folders as well)
  - secures shell command (sToken)
  - fires event `Event::run('mvc.cache.autoDeleteCache', [$sToken, $iMinutes, $bDeleted, $sFile]);`
  - Logs into `cache.log`
  - can be called by `php emvicy clear:cache sToken="sToken" iMinutes=10`
- `\MVC\Convert::objectToArray`: embedded Closures are now also converted (to string)
- `\MVC\DB\Model\Db::moveColumn`: now provides moving columns after id_foreignTable columns also
- `\mvcStoreEnv`: sets the keys/vars as env as before, now also returns an array of environment key/values; uses `\MVC\Env::store`
- `\MVC\DB\Model\Db->exists()` => `\MVC\DB\Model\Db->tableExists()`
- `application/library/MVC/Generator/DataType.php:182`: setter `add_DTclass` => `add_class()`
- `\MVC\MVCAbstract\AbstractRouteConcrete`: visibility of static properties changed from public to protected
- `application/library/MVC/InfoTool.php:238`: use getter

**deprecated**

- `\MVC\Config::get_MVC_VIEW_TEMPLATE_DIR`: use instead: `\MVC\Config::get_MVC_VIEW_TEMPLATE_DIR_CURRENT`
- `\MVC\Closure::dump`: use instead: `\MVC\Closure::toString`

**removed**

- `php emvicy version`
- `\Emvicy\Emvicy::init`
- Event `mvc.controller.runTargetClassPreconstruct.fail`
- `\MVC\Cache`:
  - `\MVC\Cache::$bCaching`
  - `\MVC\Cache::$iDeleteAfterMinutes`
  - `\MVC\Cache::$sCacheDir`
  - `\MVC\Cache::$sBinRemove`
  - `\MVC\Cache::$sBinFind`
  - `\MVC\Cache::$sBinGrep`  
- `application/composer.json`: `"ezyang/htmlpurifier": "v4.*"`
- `\MVC\DB\Model\Openapi::getType`; use instead: `\MVC\Equiv\PhpToOpenApi::getEquivalentType`
- Config
  - `config/_mvc.php`: 
    - `$aConfig['MVC_UNIQUE_ID']`
    - `$aConfig['MVC_SMARTY_TEMPLATE_DIR']`
  - `\MVC\Config::get_MVC_SMARTY_TEMPLATE_DIR`
- `\MVC\Process::callRouteAsync`
- `\MVC\Arr::changeKeyCaseRecursively`
- `\MVC\Asset::init`: 'backwards compatibility (prior 2026-04-06); returns first element of array' `if (true === empty($sPathAbs)) ..`
- `\MVC\Request::setCurrentRequest`
- `\MVC\Request::getUriProtocol`
- `\MVC\Request::detectSsl`
- `\MVC\Request::redirect`
- `\MVC\Request::isCli`
- `\MVC\Request::isHttp`
- `\MVC\Request::getServerRequestUri`
- `\MVC\Request::getCurrentRequest`
- `\MVC\Request::getServerRequestMethod`
- `\MVC\Request::getPathArray`
- `\MVC\Request::getPathParam`
- `\MVC\Request::setPathParam`
- `\MVC\Request::getHeaderArray`
- `\MVC\Request::getHeaderValueOnKey`
- `\MVC\Request::getIpAddress`
- `\MVC\Strings::markdown`
- `\MVC\Strings::isXml`
- `\MVC\Strings::createPassword`
- `\MVC\View::setAbsolutePathToTemplateDir`
- `\MVC\DataType\DTConfig::add_DTClass`
- `\whereis`
- `\get`
- `\MVC\RouteIntervall`

**fixed**

- `\MVC\Generator\DataType`: avoid duplicate `|null` PHPDoc types for nullable properties, use values updated by `before` events in generated array setters, and initialize nullable arrays before appending elements.
- phpstan Level 8 Emvicy Core
- `application/library/MVC/Debug.php`: Variable $oStart on left side of ?? always exists and is not nullable.
- `application/library/MVC/InfoTool.php`: Variable $_POST on left side of ?? always exists and is not nullable.
- `application/library/MVC/Strings.php`: Constants HLH_* not found                                            
  `application/library/Test/Unit/HttpHeaderBehaviorTest.php`: inner function not supported by phpstan
- `library/MVC/Generator/DataType.php`: Access to an undefined property `MVC\Generator\DataType::$aProperty`.
- `library/MVC/DB/Model/Db.php`: Access to an undefined property `MVC\DB\Model\Db::$aField`.
- `\MVC\DB\DataType\DB\Field::$oType`: invalid type
- `\MVC\DB\DataType\DB\Field::set_oType`: invalid parameter type
- `\MVC\DB\DataType\DB\Field::get_oType`: invalid return type
- `php emvicy log {id}` (`\Emvicy\Emvicy::log`): sort ascending is not correct
- `\MVC\Log::write`: parameter `bNewline` iss not always taken into account correctly
- `\MVC\Policy::apply`: `stop()` commands in policies halt execution; Fix: remove those commands
- `\MVC\Event::execute`: Event::run() with parameter/package `false` triggers error message
- `\MVC\Debug::info`, `public/Emvicy/styles/Emvicy.css:304`: prevent highlightjs from styling output
- `\MVC\Generator\DataType::createSetter`: fixes issue with nullable types
