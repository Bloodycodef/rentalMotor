<?php

namespace App\Filament\Resources\RentalFaqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RentalFaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tanya Jawab (FAQ)')
                    ->schema([
                        TextInput::make('question')
                            ->label('Pertanyaan')
                            ->placeholder('Contoh: Apakah bisa antar jemput ke Stasiun atau Bandara?')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('answer')
                            ->label('Jawaban')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                        Grid::make(3)->schema([
                            Select::make('category')
                                ->label('Kategori')
                                ->options([
                                    'Umum' => 'Umum',
                                    'Persyaratan' => 'Persyaratan & Jaminan',
                                    'Pengantaran' => 'Antar Jemput Kendaraan',
                                    'Pembayaran' => 'Pembayaran & Deposit',
                                    'Bensin & Fasilitas' => 'Bensin & Fasilitas',
                                ])
                                ->default('Umum')
                                ->required()
                                ->native(false),
                            TextInput::make('sort_order')
                                ->label('Urutan')
                                ->numeric()
                                ->default(0),
                            Toggle::make('is_active')
                                ->label('Tampilkan di Website')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
