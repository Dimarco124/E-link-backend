<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Project;

class ProjectsCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Répartition des Réalisations par Catégorie';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Project::select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        if (empty($data)) {
            $data = ['Web & Mobile' => 5, 'Cloud Native' => 3, 'Cybersécurité' => 2];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Projets',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        '#f31505', // E-Link Red
                        '#111827', // Dark Gray
                        '#6b7280', // Gray
                        '#ef4444',
                        '#fca5a5',
                    ],
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
