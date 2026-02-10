<?php

use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\Office\OfficeListScreen;
use App\Orchid\Screens\Office\OfficeEditScreen;
use App\Orchid\Screens\Zone\ZoneListScreen;
use App\Orchid\Screens\Zone\ZoneEditScreen;
use Tabuna\Breadcrumbs\Trail;
use Illuminate\Support\Facades\Route;

Route::screen('/', PlatformScreen::class)
    ->name('platform.main')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Главная'));

Route::screen('offices', OfficeListScreen::class)
    ->name('platform.offices.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.main')->push('Офисы продаж'));

Route::screen('offices/create', OfficeEditScreen::class)
    ->name('platform.offices.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.offices.list')->push('Создать офис'));

Route::screen('offices/{office}/edit', OfficeEditScreen::class)
    ->name('platform.offices.edit')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.offices.list')->push('Редактировать офис'));

Route::screen('zones', ZoneListScreen::class)
    ->name('platform.zones.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.main')->push('Зоны обслуживания'));

Route::screen('zones/create', ZoneEditScreen::class)
    ->name('platform.zones.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.zones.list')->push('Создать зону'));

Route::screen('zones/{zone}/edit', ZoneEditScreen::class)
    ->name('platform.zones.edit')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.zones.list')->push('Редактировать зону'));

use App\Orchid\Screens\User\UserListScreen;
use App\Orchid\Screens\User\UserEditScreen;
use App\Orchid\Screens\User\UserProfileScreen;

Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile');

Route::screen('users', UserListScreen::class)
    ->name('platform.users.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.main')->push('Пользователи'));

Route::screen('users/create', UserEditScreen::class)
    ->name('platform.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.users.list')->push('Создать пользователя'));

Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.users.edit')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.users.list')->push('Редактировать пользователя'));

