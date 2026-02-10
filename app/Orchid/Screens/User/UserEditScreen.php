<?php

namespace App\Orchid\Screens\User;

use App\Models\User;
use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Password;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserEditScreen extends Screen
{
    public $user;

    public function name(): string
    {
        return 'Управление пользователем';
    }

    public function description(): ?string
    {
        return 'Создание и редактирование пользователя';
    }

    public function query(User $user): iterable
    {
        $this->user = $user;
        
        return [
            'user' => $user,
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Назад')
                ->icon('arrow-left')
                ->route('platform.users.list'),

            Button::make('Сохранить')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('user.name')
                    ->title('Имя')
                    ->required()
                    ->placeholder('Введите имя пользователя'),

                Input::make('user.email')
                    ->title('Email')
                    ->required()
                    ->type('email')
                    ->placeholder('Введите email')
                    ->help('Уникальный email пользователя'),

                Password::make('user.password')
                    ->title('Пароль')
                    ->placeholder('Введите пароль')
                    ->help('Оставьте пустым, если не хотите менять пароль')
                    ->canSee(!$this->user->exists),

                Password::make('password')
                    ->title('Новый пароль')
                    ->placeholder('Введите новый пароль')
                    ->help('Оставьте пустым, если не хотите менять пароль')
                    ->canSee($this->user->exists),
            ]),
        ];
    }

    public function save(User $user, Request $request)
    {
        $data = $request->get('user');

        if ($user->exists) {
            $password = $request->get('password');
            if ($password) {
                $data['password'] = Hash::make($password);
            }
        } else {
            if (empty($data['password'])) {
                return redirect()->back()->withErrors(['user.password' => 'Пароль обязателен для нового пользователя']);
            }
            $data['password'] = Hash::make($data['password']);
        }

        $user->fill($data);
        $user->save();

        return redirect()->route('platform.users.list');
    }
}
