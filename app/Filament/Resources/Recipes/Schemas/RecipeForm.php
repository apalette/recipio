<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre'),
                TextInput::make('subtitle')
                    ->label('Sous-titre'),
                FileUpload::make('photo_path')
                    ->image()
                    ->imageEditor(),
                Fieldset::make('Durée')
                    ->schema([
                        TextInput::make('time_min')
                            ->label('Minimum')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(60 * 10),
                        TextInput::make('time_max')
                            ->label('Maximum')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(60 * 10)
                            ->after('time_min')
                    ])
            ]);
    }
}
