<?php

namespace Test\Unit;

use MVC\Config;
use MVC\Log;
use MVC\MVCTrait\TraitAttribute;
use MVC\MVCTrait\TraitViewInit;
use MVC\View;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

class LogAndMvcTraitsTest extends TestCase
{
    #[RunInSeparateProcess]
    public function testCronLoggingHonorsItsSwitch(): void
    {
        $default = tempnam(sys_get_temp_dir(), 'mvc-default-');
        $cron = tempnam(sys_get_temp_dir(), 'mvc-cron-');
        $oldConfig = $GLOBALS['aConfig'] ?? [];
        $oldCron = Config::get_MVC_LOG_CRON();
        $oldCronFile = Config::get_MVC_LOG_FILE_CRON();

        try
        {
            $GLOBALS['aConfig']['MVC_LOG_FILE_DIR'] = sys_get_temp_dir();
            $GLOBALS['aConfig']['MVC_LOG_FILE_DEFAULT'] = $default;
            Config::set_MVC_LOG_FILE_CRON($cron);
            $written = [];
            $write = static function ($file, $message) use (&$written): void { $written[] = $file; };

            Config::set_MVC_LOG_CRON(false);
            Log::write('disabled', $cron, false, $write);
            self::assertSame([], $written);

            Config::set_MVC_LOG_CRON(true);
            Log::write('enabled', $cron, false, $write);
            self::assertSame([$cron], $written);
        }
        finally
        {
            Config::set_MVC_LOG_CRON($oldCron);
            Config::set_MVC_LOG_FILE_CRON($oldCronFile);
            $GLOBALS['aConfig'] = $oldConfig;
            unlink($default);
            unlink($cron);
        }
    }

    public function testAttributeTraitReadsClassAttributes(): void
    {
        $subject = new TraitAttributeTestSubject();
        self::assertSame([TraitTestAttribute::class], $subject->trait_getAttributeClass(null, 0, 'name'));
    }

    #[RunInSeparateProcess]
    public function testViewTraitInitializesSingleton(): void
    {
        $view = TraitViewInitTestView::init();
        self::assertSame($view, TraitViewInitTestView::init());
        self::assertSame($view, Config::get_MVC_MODULE_PRIMARY_VIEW());
    }
}

#[\Attribute(\Attribute::TARGET_CLASS)]
class TraitTestAttribute
{
}

#[TraitTestAttribute]
class TraitAttributeTestSubject
{
    use TraitAttribute;
}

class TraitViewInitTestView extends View
{
    use TraitViewInit;

    protected static ?self $_oInstance = null;

    public function __construct()
    {
    }
}