<?php

namespace App\Orchid\Screens\Zone;

use App\Http\Requests\ZoneRequest;
use App\Models\Zone;
use App\Models\Office;
use App\Services\GeoService;
use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;

class ZoneEditScreen extends Screen
{
    public $zone;
    public $office;

    private GeoService $geoService;

    public function __construct(GeoService $geoService)
    {
        $this->geoService = $geoService;
    }

    public function name(): string
    {
        return $this->zone->exists ? 'Редактировать зону' : 'Создать зону';
    }

    public function description(): string
    {
        return 'Управление зоной обслуживания';
    }

    public function query(Zone $zone, ?int $office = null): array
    {
        $this->zone = $zone;
        
        if ($office && !$zone->exists) {
            $this->office = Office::findOrFail($office);
        } else {
            $this->office = $zone->office;
        }

        $geojson = null;
        if ($zone->exists) {
            $geojson = $zone->getGeometryAsGeoJson();
        }

        return [
            'zone' => $zone,
            'office' => $this->office,
            'geojson' => $geojson,
            'offices' => Office::whereRaw('"is_active" IS TRUE')->get(),
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make('Назад')
                ->icon('arrow-left')
                ->route('platform.zones.list', ['office' => $this->office->id ?? null]),

            Button::make('Сохранить')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::rows([
                Select::make('zone.office_id')
                    ->title('Офис продаж')
                    ->required()
                    ->fromQuery(Office::active(), 'name', 'id')
                    ->help('Выберите офис продаж для этой зоны'),

                Input::make('zone.name')
                    ->title('Название')
                    ->placeholder('Название зоны (необязательно)'),

                TextArea::make('zone.description')
                    ->title('Описание')
                    ->rows(3)
                    ->placeholder('Описание зоны'),

                Input::make('zone.priority')
                    ->title('Приоритет')
                    ->type('number')
                    ->help('Приоритет зоны (больше = выше приоритет). Если точка попадает в несколько зон, выбирается зона с наибольшим приоритетом.'),

                CheckBox::make('zone.is_active')
                    ->title('Активна')
                    ->sendTrueOrFalse(),
            ]),

            Layout::view('platform.zones.map'),
        ];
    }

    public function save(Zone $zone, ZoneRequest $request)
    {
        $data = $request->validated()['zone'];

        if ($geojson = $request->validated()['geojson'] ?? null) {
            $geojson = json_decode($geojson, true);
            if ($geojson && $this->geoService->validateGeoJson($geojson)) {
                $zone->setGeometry($geojson);
            } else {
                return redirect()->back()->withErrors(['geojson' => 'Некорректный формат GeoJSON']);
            }
        }

        $zone->fill($data);
        $zone->save();

        return redirect()->route('platform.zones.list', ['office' => $zone->office_id]);
    }
}

