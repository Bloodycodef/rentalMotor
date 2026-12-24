<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentBookingsWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Pesanan Rental Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Booking::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode')
                    ->weight('bold'),
                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->description(fn ($record) => $record->customer_phone),
                TextColumn::make('vehicle.name')
                    ->label('Kendaraan'),
                TextColumn::make('start_date')
                    ->label('Mulai Sewa')
                    ->date('d M Y'),
                TextColumn::make('total_days')
                    ->label('Durasi')
                    ->formatStateUsing(fn ($state) => $state.' Hari'),
                TextColumn::make('total_price')
                    ->label('Total')
                    ->money('IDR', locale: 'id'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'ongoing' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(fn ($record) => $record->whats_app_url, shouldOpenInNewTab: true),
            ]);
    }
}
