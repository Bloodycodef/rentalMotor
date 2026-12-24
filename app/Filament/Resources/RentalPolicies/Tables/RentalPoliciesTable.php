<?php

namespace App\Filament\Resources\RentalPolicies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RentalPoliciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Informasi')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->summary),
                TextColumn::make('type')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'persyaratan' => 'danger',
                        'prosedur' => 'info',
                        'fasilitas' => 'success',
                        'keunggulan' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'persyaratan' => 'Persyaratan',
                        'prosedur' => 'Prosedur',
                        'fasilitas' => 'Fasilitas',
                        'keunggulan' => 'Keunggulan',
                        default => ucfirst($state),
                    }),
                TextColumn::make('badge')
                    ->label('Badge')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Kategori')
                    ->options([
                        'persyaratan' => 'Persyaratan',
                        'prosedur' => 'Prosedur',
                        'fasilitas' => 'Fasilitas',
                        'keunggulan' => 'Keunggulan',
                    ]),
            ])
            ->recordActions([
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
