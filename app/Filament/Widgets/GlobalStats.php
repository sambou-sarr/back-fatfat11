<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

// Models
use App\Models\Client;
use App\Models\Commande;
use App\Models\Document;
use App\Models\Livreur;
use App\Models\Tarif;
use App\Models\TypeService;
use App\Models\User;

class GlobalStats extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Clients', Client::count())
                ->description('Clients enregistrés')
                ->icon('heroicon-o-user-group')
                ->color('success'),

            Stat::make('Commandes', Commande::count())
                ->description('Total des commandes')
                ->icon('heroicon-o-shopping-cart')
                ->color('primary'),

            Stat::make('Documents', Document::count())
                ->description('Documents générés')
                ->icon('heroicon-o-document-text')
                ->color('info'),

            Stat::make('Livreurs', Livreur::count())
                ->description('Livreurs actifs')
                ->icon('heroicon-o-truck')
                ->color('warning'),

            Stat::make('Tarifs', Tarif::count())
                ->description('Grilles tarifaires')
                ->icon('heroicon-o-currency-dollar')
                ->color('danger'),

            Stat::make('Types de services', TypeService::count())
                ->description('Services disponibles')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('gray'),

            Stat::make('Utilisateurs', User::count())
                ->description('Comptes utilisateurs')
                ->icon('heroicon-o-users')
                ->color('success'),
        ];
    }
}