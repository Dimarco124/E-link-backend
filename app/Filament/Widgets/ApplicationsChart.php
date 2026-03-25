<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ApplicationsChart extends ChartWidget
{
    protected static ?string $heading = 'Croissance des Candidatures (Vue Simulée)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Candidatures reçues',
                    'data' => [4, 7, 5, 12, 8, 15, 20, 25, 23, 18, 30, 42],
                    'borderColor' => '#f31505',
                    'backgroundColor' => 'rgba(243, 21, 5, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
