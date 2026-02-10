<?php

namespace App\Filament\Resources\Commandes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CommandeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('client_id')
                    ->numeric(),
                TextEntry::make('livreur_id')
                    ->numeric(),
                TextEntry::make('type_service_id')
                    ->numeric(),
                TextEntry::make('adresse_depart'),
                TextEntry::make('adresse_arrivee'),
                TextEntry::make('lat_depart')
                    ->numeric(),
                TextEntry::make('lng_depart')
                    ->numeric(),
                TextEntry::make('lat_arrivee')
                    ->numeric(),
                TextEntry::make('lng_arrivee')
                    ->numeric(),
                TextEntry::make('prix_total')
                    ->numeric(),
                TextEntry::make('code_otp'),
                TextEntry::make('statut'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
