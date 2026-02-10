<?php

namespace App\Orchid\Screens\Office;

use App\Http\Requests\OfficeRequest;
use App\Models\Office;
use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;

class OfficeEditScreen extends Screen
{
    public function name(): ?string
    {
        return 'Офис продаж';
    }

    public function description(): ?string
    {
        return 'Управление офисом продаж';
    }

    public $office;

    public function query(Office $office): array
    {
        $this->office = $office;
        
        return [
            'office' => $office,
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make('Назад')
                ->icon('arrow-left')
                ->route('platform.offices.list'),

            Button::make('Сохранить')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::rows([
                Input::make('office.name')
                    ->title('Название')
                    ->required()
                    ->placeholder('Введите название офиса'),

                Input::make('office.code')
                    ->title('Код')
                    ->required()
                    ->placeholder('Введите код офиса')
                    ->help('Уникальный код офиса'),

                CheckBox::make('office.is_active')
                    ->title('Активен')
                    ->sendTrueOrFalse(),

                TextArea::make('office.description')
                    ->title('Описание')
                    ->rows(3)
                    ->placeholder('Описание офиса'),

                Input::make('office.address')
                    ->title('Адрес')
                    ->placeholder('Адрес офиса'),

                Input::make('office.phone')
                    ->title('Телефон')
                    ->placeholder('Телефон офиса'),

                Input::make('office.email')
                    ->title('Email')
                    ->type('email')
                    ->placeholder('Email офиса'),

				Input::make('office.id')
					->type('hidden'),
			]),

            Layout::rows([
                Link::make('Управление зонами')
                    ->icon('map')
                    ->route('platform.zones.list', ['office' => $this->office->id ?? null])
                    ->canSee($this->office->exists),
            ])->canSee($this->office->exists),
        ];
    }

    public function save(Office $office, OfficeRequest $request)
    {
        $data = $request->validated('office');

        $office->fill($data);
        $office->save();

        return redirect()->route('platform.offices.list');
    }
}

