<?php

namespace App\Filament\Resources\Commandes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommandesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('client_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('livreur_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('type_service_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('adresse_depart')
                    ->searchable(),
                TextColumn::make('adresse_arrivee')
                    ->searchable(),
                TextColumn::make('lat_depart')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lng_depart')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lat_arrivee')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lng_arrivee')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('prix_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('code_otp')
                    ->searchable(),
                TextColumn::make('statut'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
