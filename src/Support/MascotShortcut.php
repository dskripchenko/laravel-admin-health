<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminHealth\Support;

use Dskripchenko\LaravelAdminHealth\Resources\HealthResultResource;
use Dskripchenko\LaravelAdminMascot\Facades\Mascot;
use Dskripchenko\LaravelAdminMascot\Menu\MascotItem;

/**
 * A shortcut to the health checks in the menu of the mascot, when the mascot is
 * installed (dskripchenko/laravel-admin-mascot, a suggestion, never a
 * requirement). Without it nothing happens.
 */
final class MascotShortcut
{
    public const ID = 'health.results';

    public const PERMISSION = 'admin.system.health.view';

    public static function register(): void
    {
        if (! (bool) config('admin-health.mascot_menu', true) || ! class_exists(Mascot::class)) {
            return;
        }

        $path = trim((string) config('admin.path', 'admin'), '/');
        $prefix = $path === '' ? '' : '/'.$path;

        Mascot::menu()->add(
            MascotItem::make(self::ID, [
                'en' => 'Health checks',
                'ru' => 'Проверки состояния',
                'de' => 'Zustandsprüfungen',
                'zh' => '健康检查',
            ])
                // The mascot links to a plain address, not to a route of the
                // panel, so the panel's own prefix goes in. A panel mounted at
                // the root has an empty one, and "//r/..." would be refused as
                // a protocol-relative address.
                ->url($prefix.'/r/'.HealthResultResource::slug())
                ->permission(self::PERMISSION)
                ->order(30),
        );
    }
}
