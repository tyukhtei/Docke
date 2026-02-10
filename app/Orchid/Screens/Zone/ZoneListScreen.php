<?php

namespace App\Orchid\Screens\Zone;

use App\Models\Zone;
use App\Models\Office;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Illuminate\Http\Request;

class ZoneListScreen extends Screen
{
    public $office;

    public function name(): string
    {
        return 'Зоны обслуживания';
    }

    public function description(): ?string
    {
        return 'Управление зонами обслуживания';
    }

    public function query(?int $office = null): iterable
    {
        $query = Zone::with('office');

        if ($office) {
            $this->office = Office::findOrFail($office);
            $query->where('office_id', $office);
        }

        return [
            'zones' => $query->paginate(),
            'office' => $this->office,
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Назад к офисам')
                ->icon('arrow-left')
                ->route('platform.offices.list')
                ->canSee((bool) $this->office),

            Link::make('Создать зону')
                ->icon('plus')
                ->route('platform.zones.create', ['office' => $this->office->id ?? null]),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('zones', [
                TD::make('id', 'ID')
                    ->sort()
                    ->width('100px'),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(TD::FILTER_TEXT)
                    ->render(function (Zone $zone) {
                        return Link::make($zone->name ?: "Зона #{$zone->id}")
                            ->route('platform.zones.edit', $zone);
                    }),

                TD::make('office.name', 'Офис')
                    ->sort()
                    ->canSee(!$this->office)
                    ->render(function (Zone $zone) {
                        return $zone->office->name;
                    }),

                TD::make('priority', 'Приоритет')
                    ->sort(),

                TD::make('is_active', 'Активна')
                    ->sort()
                    ->render(function (Zone $zone) {
                        return $zone->is_active 
                            ? '<span class="badge bg-success">Да</span>' 
                            : '<span class="badge bg-danger">Нет</span>';
                    }),

                TD::make('created_at', 'Создана')
                    ->sort()
                    ->render(function (Zone $zone) {
                        return $zone->created_at->format('d.m.Y H:i');
                    }),

                TD::make('actions', 'Действия')
                    ->render(function (Zone $zone) {
                        return Button::make('Удалить')
                            ->icon('trash')
                            ->method('delete', ['zone' => $zone->id])
                            ->confirm('Вы уверены, что хотите удалить эту зону?');
                    }),
            ]),
        ];
    }

    public function delete(Request $request)
    {
        Zone::findOrFail($request->get('zone'))->delete();

        return redirect()->back();
    }
}

