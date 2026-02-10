<?php

namespace App\Filament\Resources\Tarifs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TarifInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nom'),
                TextEntry::make('prix_base')
                    ->numeric(),
                TextEntry::make('prix_km')
                    ->numeric(),
                TextEntry::make('prix_minute')
                    ->numeric(),
                TextEntry::make('multiplicateur')
                    ->numeric(),
                IconEntry::make('actif')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
