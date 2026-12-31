<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminHealth\Tests\Feature;

use Dskripchenko\LaravelAdminHealth\Support\MascotShortcut;
use Dskripchenko\LaravelAdminHealth\Tests\TestCase;
use Dskripchenko\LaravelAdminMascot\Facades\Mascot;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * With the mascot installed. The stand-ins are loaded before the application
 * boots, so the provider's own call is what registers the item.
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class MascotShortcutTest extends TestCase
{
    protected function setUp(): void
    {
        require_once __DIR__.'/../Fixtures/MascotStubs.php';

        parent::setUp();
    }

    public function test_the_provider_adds_one_item_to_the_menu_of_the_mascot(): void
    {
        $this->assertCount(1, Mascot::$items);

        $item = Mascot::$items[0];
        $this->assertSame('health.results', $item->id);
        $this->assertSame('/admin/r/system-health-results', $item->url);
        $this->assertFalse($item->newTab);
        $this->assertSame('admin.system.health.view', $item->permission);
        $this->assertSame(30, $item->order);
    }

    public function test_the_label_is_shipped_in_every_language_of_the_panel(): void
    {
        $label = Mascot::$items[0]->label;

        $this->assertIsArray($label);
        $this->assertSame(['en', 'ru', 'de', 'zh'], array_keys($label));
        $this->assertSame('Health checks', $label['en']);
        $this->assertSame('Проверки состояния', $label['ru']);
    }

    public function test_the_address_follows_the_path_of_the_panel(): void
    {
        config(['admin.path' => '/back-office/']);
        Mascot::$items = [];

        MascotShortcut::register();

        $this->assertSame('/back-office/r/system-health-results', Mascot::$items[0]->url);
    }

    public function test_a_panel_mounted_at_the_root_gets_an_address_from_the_root(): void
    {
        config(['admin.path' => '']);
        Mascot::$items = [];

        MascotShortcut::register();

        $this->assertSame('/r/system-health-results', Mascot::$items[0]->url);
    }

    public function test_the_item_can_be_turned_off(): void
    {
        config(['admin-health.mascot_menu' => false]);
        Mascot::$items = [];

        MascotShortcut::register();

        $this->assertSame([], Mascot::$items);
    }
}
