<?php

namespace App\Filament\Resources\Tarifs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TarifForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('prix_base')
                    ->required()
                    ->numeric(),
                TextInput::make('prix_km')
                    ->required()
                    ->numeric(),
                TextInput::make('prix_minute')
                    ->required()
                    ->numeric(),
                TextInput::make('multiplicateur')
                    ->required()
                    ->numeric()
                    ->default(1.0),
                Toggle::make('actif')
                    ->required(),
            ]);
    }
}
