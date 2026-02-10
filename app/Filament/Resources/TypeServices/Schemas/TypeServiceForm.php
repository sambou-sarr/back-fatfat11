<?php

namespace App\Filament\Resources\TypeServices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TypeServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('icone'),
            ]);
    }
}
