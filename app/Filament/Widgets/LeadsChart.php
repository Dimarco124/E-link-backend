<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class LeadsChart extends ChartWidget
{
    protected static ?string $heading = 'Evolution des Leads';
    protected static string $color = 'danger';

    protected function getData(): array
    {
        // Simple data if Trend package is not installed
        // We will mock it or use a simple query
        
        $data = ContactLead::selectRaw('DATE(created_at) as date, count(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(7)
            ->get()
            ->reverse();

        return [
            'datasets' => [
                [
                    'label' => 'Messages reçus',
                    'data' => $data->pluck('total')->toArray(),
                    'fill' => 'start',
                ],
            ],
            'labels' => $data->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
