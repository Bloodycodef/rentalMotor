<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Vehicle;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RentalStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalMotors = Vehicle::motor()->count();
        $totalMobils = Vehicle::mobil()->count();
        $availableUnits = Vehicle::available()->count();
        $pendingBookings = Booking::pending()->count();
        $totalRevenue = Booking::whereIn('status', ['confirmed', 'ongoing', 'completed'])->sum('total_price');

        return [
            Stat::make('Total Armada Rental', ($totalMotors + $totalMobils).' Unit')
                ->description("{$totalMotors} Motor, {$totalMobils} Mobil")
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),

            Stat::make('Unit Siap Jalan', "{$availableUnits} Unit")
                ->description('Tersedia untuk disewa')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Booking Pending', "{$pendingBookings} Pesanan")
                ->description('Menunggu konfirmasi admin')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingBookings > 0 ? 'warning' : 'gray'),

            Stat::make('Total Omset Rental', 'Rp '.number_format($totalRevenue, 0, ',', '.'))
                ->description('Pesanan terkonfirmasi & selesai')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
