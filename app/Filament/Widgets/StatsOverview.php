<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use App\Models\Project;
use App\Models\Service;
use App\Models\BlogPost;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Nouveaux Leads', ContactLead::where('status', 'new')->count())
                ->description('Demandes de contact non lues')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('danger'),
            Stat::make('Projets Livrés', Project::where('is_active', true)->count())
                ->description('Réalisations en ligne')
                ->descriptionIcon('heroicon-m-rocket-launch')
                ->color('success'),
            Stat::make('Services Actifs', Service::where('is_active', true)->count())
                ->description('Expertises proposées')
                ->descriptionIcon('heroicon-m-command-line')
                ->color('info'),
            Stat::make('Articles Blog', BlogPost::count())
                ->description('Publications')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
