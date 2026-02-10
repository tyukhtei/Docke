<?php

namespace App\Orchid\Screens\Office;

use App\Models\Office;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Link;

class OfficeListScreen extends Screen
{
    public function name(): string
    {
        return 'Офисы продаж';
    }

    public function description(): string
    {
        return 'Управление офисами продаж';
    }

    public function query(): iterable
    {
        return [
            'offices' => Office::withCount('zones')->paginate(),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать офис')
                ->icon('plus')
                ->route('platform.offices.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('offices', [
                TD::make('id', 'ID')
                    ->sort()
                    ->width('100px'),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(TD::FILTER_TEXT)
                    ->render(function (Office $office) {
                        return Link::make($office->name)
                            ->route('platform.offices.edit', $office);
                    }),

                TD::make('code', 'Код')
                    ->sort()
                    ->filter(TD::FILTER_TEXT),

                TD::make('zones_count', 'Зон')
                    ->sort(),

                TD::make('is_active', 'Активен')
                    ->sort()
                    ->render(function (Office $office) {
                        return $office->is_active 
                            ? '<span class="badge bg-success">Да</span>' 
                            : '<span class="badge bg-danger">Нет</span>';
                    }),

                TD::make('created_at', 'Создан')
                    ->sort()
                    ->render(function (Office $office) {
                        return $office->created_at->format('d.m.Y H:i');
                    }),
            ]),
        ];
    }
}

