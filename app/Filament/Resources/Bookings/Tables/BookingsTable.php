<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->weight('bold')
                    ->copyable()
                    ->copyMessage('Kode booking disalin!'),
                TextColumn::make('vehicle.name')
                    ->label('Kendaraan')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => ucfirst($record->vehicle?->type ?? '').' - '.($record->rental_type === 'dengan_sopir' ? 'Driver' : 'Lepas Kunci')),
                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->description(fn ($record) => $record->customer_phone),
                TextColumn::make('start_date')
                    ->label('Jadwal Sewa')
                    ->formatStateUsing(fn ($record) => $record->start_date?->format('d M').' - '.$record->end_date?->format('d M Y').' ('.$record->total_days.' hari)')
                    ->sortable(),
                TextColumn::make('pickup_location')
                    ->label('Lokasi Antar')
                    ->limit(20)
                    ->tooltip(fn ($record) => $record->pickup_location.' '.$record->delivery_address),
                TextColumn::make('total_price')
                    ->label('Total Biaya')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->weight('semibold'),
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
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'confirmed' => 'Terkonfirmasi',
                        'ongoing' => 'Sedang Jalan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Dipesan Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Terkonfirmasi',
                        'ongoing' => 'Sedang Jalan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                SelectFilter::make('rental_type')
                    ->label('Tipe Sewa')
                    ->options([
                        'lepas_kunci' => 'Lepas Kunci',
                        'dengan_sopir' => 'Dengan Sopir',
                    ]),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(fn ($record) => $record->whats_app_url, shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
