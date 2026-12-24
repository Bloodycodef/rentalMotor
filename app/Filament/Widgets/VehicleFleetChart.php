<?php

namespace App\Filament\Widgets;

use App\Models\Vehicle;
use Filament\Widgets\ChartWidget;

class VehicleFleetChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Komposisi Armada (Motor & Mobil)';

    protected function getData(): array
    {
        $motorCount = Vehicle::motor()->count();
        $mobilCount = Vehicle::mobil()->count();

        return [
            'datasets' => [
                [
                    'label' => 'Total Unit',
                    'data' => [$motorCount, $mobilCount],
                    'backgroundColor' => [
                        '#f59e0b', // Motor - amber
                        '#059669', // Mobil - emerald
                    ],
                ],
            ],
            'labels' => ['Motor ('.$motorCount.' Unit)', 'Mobil ('.$mobilCount.' Unit)'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
