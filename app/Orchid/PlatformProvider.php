<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Color;

class PlatformProvider extends OrchidServiceProvider
{
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);
    }

    public function registerMainMenu(): array
    {
        return [
            Menu::make('Офисы продаж')
                ->icon('building')
                ->route('platform.offices.list')
                ->title('Управление'),

            Menu::make('Зоны обслуживания')
                ->icon('map')
                ->route('platform.zones.list'),

            Menu::make('Пользователи')
                ->icon('people')
                ->route('platform.users.list')
                ->title('Система'),
        ];
    }

    public function registerProfileMenu(): array
    {
        return [
            Menu::make('Профиль')
                ->route('platform.profile')
                ->icon('user'),
        ];
    }

    public function registerPermissions(): array
    {
        return [
            ItemPermission::group('Офисы продаж')
                ->addPermission('platform.offices.list', 'Просмотр офисов')
                ->addPermission('platform.offices.create', 'Создание офисов')
                ->addPermission('platform.offices.edit', 'Редактирование офисов')
                ->addPermission('platform.offices.delete', 'Удаление офисов'),

            ItemPermission::group('Зоны обслуживания')
                ->addPermission('platform.zones.list', 'Просмотр зон')
                ->addPermission('platform.zones.create', 'Создание зон')
                ->addPermission('platform.zones.edit', 'Редактирование зон')
                ->addPermission('platform.zones.delete', 'Удаление зон'),

            ItemPermission::group('Пользователи')
                ->addPermission('platform.users.list', 'Просмотр пользователей')
                ->addPermission('platform.users.create', 'Создание пользователей')
                ->addPermission('platform.users.edit', 'Редактирование пользователей')
                ->addPermission('platform.users.delete', 'Удаление пользователей'),
        ];
    }
}

