<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ulasan & Testimoni Pelanggan')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('customer_name')
                                ->label('Nama Pelanggan')
                                ->required(),
                            TextInput::make('customer_city')
                                ->label('Kota / Asal')
                                ->placeholder('Jakarta / Surabaya / dll.'),
                            TextInput::make('vehicle_rented')
                                ->label('Kendaraan yang Disewa')
                                ->placeholder('Vario 160 / Innova Reborn'),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('rating')
                                ->label('Bintang Rating')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(5)
                                ->default(5)
                                ->required(),
                            Toggle::make('is_published')
                                ->label('Tampilkan di Website')
                                ->default(true),
                        ]),
                        Textarea::make('comment')
                            ->label('Ulasan / Komentar')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
