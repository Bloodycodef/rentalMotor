<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar Kendaraan')
                    ->description('Detail spesifikasi utama motor atau mobil')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Kendaraan')
                                ->placeholder('Contoh: Honda PCX 160 / Toyota Avanza')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $set('slug', Str::slug($state));
                                }),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique('vehicles', 'slug', ignoreRecord: true),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('type')
                                ->label('Tipe Kendaraan')
                                ->options([
                                    'motor' => 'Motor',
                                    'mobil' => 'Mobil',
                                ])
                                ->required()
                                ->native(false),
                            TextInput::make('brand')
                                ->label('Merk / Brand')
                                ->placeholder('Honda, Yamaha, Toyota, dll.')
                                ->required(),
                            TextInput::make('model_year')
                                ->label('Tahun Perakitan')
                                ->numeric()
                                ->minValue(2010)
                                ->maxValue(2030)
                                ->default(date('Y')),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('transmission')
                                ->label('Transmisi')
                                ->options([
                                    'matic' => 'Matic (Otomatis)',
                                    'manual' => 'Manual',
                                ])
                                ->default('matic')
                                ->required()
                                ->native(false),
                            Select::make('fuel_type')
                                ->label('Bahan Bakar')
                                ->options([
                                    'bensin' => 'Bensin (Pertalite/Pertamax)',
                                    'diesel' => 'Diesel',
                                    'listrik' => 'Listrik (EV)',
                                ])
                                ->default('bensin')
                                ->required()
                                ->native(false),
                            TextInput::make('license_plate')
                                ->label('Nomor Plat (Opsional)')
                                ->placeholder('AB 1234 XY'),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('engine_capacity')
                                ->label('Kapasitas Mesin')
                                ->placeholder('Contoh: 155 cc atau 1500 cc'),
                            TextInput::make('capacity')
                                ->label('Kapasitas Penumpang')
                                ->numeric()
                                ->default(2)
                                ->required(),
                        ]),
                    ]),

                Section::make('Tarif & Ketersediaan')
                    ->description('Pengaturan harga sewa per periode dan status unit')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('price_per_day')
                                ->label('Harga per Hari')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->helperText('Tarif sewa dasar 24 jam'),
                            TextInput::make('price_per_week')
                                ->label('Harga per Minggu')
                                ->numeric()
                                ->prefix('Rp')
                                ->helperText('Kosongkan bila otomatis 7x tarif harian'),
                            TextInput::make('price_per_month')
                                ->label('Harga per Bulan')
                                ->numeric()
                                ->prefix('Rp')
                                ->helperText('Paket bulanan hemat'),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('status')
                                ->label('Status Unit')
                                ->options([
                                    'available' => 'Tersedia',
                                    'rented' => 'Sedang Disewa',
                                    'maintenance' => 'Servis / Perbaikan',
                                ])
                                ->default('available')
                                ->required()
                                ->native(false),
                            TextInput::make('rating')
                                ->label('Rating Unit')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(5)
                                ->step(0.1)
                                ->default(5.0),
                            TextInput::make('review_count')
                                ->label('Jumlah Ulasan')
                                ->numeric()
                                ->default(12),
                        ]),
                        Toggle::make('is_featured')
                            ->label('Tampilkan sebagai Produk Unggulan / Rekomendasi di Halaman Utama')
                            ->default(false),
                    ]),

                Section::make('Media & Foto')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Foto Utama Kendaraan')
                            ->image()
                            ->disk('public')
                            ->directory('vehicles/thumbnails')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->helperText('Format JPG/PNG/WebP, disarankan rasio 16:9 atau 4:3.'),
                        FileUpload::make('images')
                            ->label('Galeri Foto Tambahan')
                            ->multiple()
                            ->image()
                            ->disk('public')
                            ->directory('vehicles/gallery')
                            ->reorderable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Fasilitas & Deskripsi')
                    ->schema([
                        TagsInput::make('facilities_included')
                            ->label('Fasilitas Termasuk dalam Sewa')
                            ->placeholder('Tekan enter untuk menambah (misal: 2 Helm SNI, 2 Jas Hujan, Phone Holder)')
                            ->columnSpanFull(),
                        TagsInput::make('features')
                            ->label('Fitur & Keunggulan Spesifikasi')
                            ->placeholder('Tekan enter (misal: Keyless Smart Key, Port USB Charger, Bagasi 30L, ABS)')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Kondisi kendaraan sangat terawat, servis berkala resmi, nyaman untuk perjalanan dalam maupun luar kota.'),
                        Textarea::make('rental_requirements')
                            ->label('Catatan Persyaratan Khusus Kendaraan Ini (Opsional)')
                            ->rows(2)
                            ->columnSpanFull()
                            ->placeholder('Contoh: Wajib deposit jaminan untuk mobil lepas kunci luar kota.'),
                    ]),
            ]);
    }
}
