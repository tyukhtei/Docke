<?php

namespace App\Orchid\Screens\User;

use App\Models\User;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Link;

class UserListScreen extends Screen
{
    public function name(): string
    {
        return 'Пользователи';
    }

    public function description(): string
    {
        return 'Управление пользователями системы';
    }

    public function query(): iterable
    {
        return [
            'users' => User::paginate(),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать пользователя')
                ->icon('plus')
                ->route('platform.users.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('users', [
                TD::make('id', 'ID')
                    ->sort()
                    ->width('100px'),

                TD::make('name', 'Имя')
                    ->sort()
                    ->filter(TD::FILTER_TEXT)
                    ->render(function (User $user) {
                        return Link::make($user->name)
                            ->route('platform.users.edit', $user);
                    }),

                TD::make('email', 'Email')
                    ->sort()
                    ->filter(TD::FILTER_TEXT),

                TD::make('created_at', 'Создан')
                    ->sort()
                    ->render(function (User $user) {
                        return $user->created_at->format('d.m.Y H:i');
                    }),
            ]),
        ];
    }
}
