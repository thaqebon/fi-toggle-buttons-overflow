<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class Settings extends Page
{
    protected string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('data')
                    ->table([
                        TableColumn::make('Title'),
                        TableColumn::make('Cycle')->width('10%'),
                    ])
                    ->schema([
                        TextInput::make('name'),
                        ToggleButtons::make('cycle')
                            ->options([
                                'monthly' => 'Monthly',
                                'annually' => 'Annually',
                            ])
                            ->grouped()
                            ->inline(),
                    ]),
            ])
            ->statePath('data');
    }
}
