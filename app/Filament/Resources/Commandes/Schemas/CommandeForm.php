<?php

namespace App\Filament\Resources\Commandes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CommandeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('client_id')
                    ->required()
                    ->numeric(),
                TextInput::make('livreur_id')
                    ->numeric(),
                TextInput::make('type_service_id')
                    ->required()
                    ->numeric(),
                TextInput::make('adresse_depart')
                    ->required(),
                TextInput::make('adresse_arrivee')
                    ->required(),
                TextInput::make('lat_depart')
                    ->required()
                    ->numeric(),
                TextInput::make('lng_depart')
                    ->required()
                    ->numeric(),
                TextInput::make('lat_arrivee')
                    ->required()
                    ->numeric(),
                TextInput::make('lng_arrivee')
                    ->required()
                    ->numeric(),
                TextInput::make('prix_total')
                    ->required()
                    ->numeric(),
                TextInput::make('code_otp')
                    ->required(),
                Select::make('statut')
                    ->options([
            'EN_ATTENTE' => 'E n  a t t e n t e',
            'ACCEPTEE' => 'A c c e p t e e',
            'EN_COURSE' => 'E n  c o u r s e',
            'LIVREE' => 'L i v r e e',
            'ANNULEE' => 'A n n u l e e',
        ])
                    ->default('EN_ATTENTE')
                    ->required(),
            ]);
    }
}
