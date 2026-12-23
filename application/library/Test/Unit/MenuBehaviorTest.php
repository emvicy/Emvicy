<?php

namespace Test\Unit;

use App\Model\Menu;
use PHPUnit\Framework\TestCase;

class MenuBehaviorTest extends TestCase
{
    public function testEntriesWithoutPropertiesUseIndependentDefaults(): void
    {
        $html = Menu::buildBootstrap5Menu([
            '/first' => ['sText' => 'First', 'sUrl' => '/custom'],
            '/second' => [],
        ]);

        self::assertStringContainsString('href="/custom"', $html);
        self::assertStringContainsString('href="/second"', $html);
        self::assertSame(1, substr_count($html, 'First'));
    }

    public function testSubmenuIsNotLostWhenFollowedByScalarProperties(): void
    {
        $html = Menu::buildBootstrap5Menu([
            '/parent' => ['sub' => ['/child' => ['sText' => 'Child']], 'sText' => 'Parent'],
        ]);

        self::assertStringContainsString('dropdown-toggle', $html);
        self::assertStringContainsString('Child', $html);
        self::assertStringContainsString('Parent', $html);
    }
}