<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class BookingsTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Status Pemesanan Rental';

    protected function getData(): array
    {
        $pending = Booking::where('status', 'pending')->count();
        $confirmed = Booking::where('status', 'confirmed')->count();
        $ongoing = Booking::where('status', 'ongoing')->count();
        $completed = Booking::where('status', 'completed')->count();
        $cancelled = Booking::where('status', 'cancelled')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pesanan',
                    'data' => [$pending, $confirmed, $ongoing, $completed, $cancelled],
                    'backgroundColor' => [
                        '#f59e0b', // warning (pending)
                        '#0284c7', // info (confirmed)
                        '#10b981', // primary (ongoing)
                        '#059669', // success (completed)
                        '#ef4444', // danger (cancelled)
                    ],
                ],
            ],
            'labels' => ['Pending', 'Terkonfirmasi', 'Sedang Jalan', 'Selesai', 'Batal'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
