<?php

namespace App\Filament\Resources\RentalPolicies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RentalPolicyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi & Kebijakan Rental')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Judul Kebijakan / Informasi')
                                ->placeholder('Contoh: Syarat Sewa Motor Lepas Kunci')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->unique('rental_policies', 'slug', ignoreRecord: true),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('type')
                                ->label('Kategori Informasi')
                                ->options([
                                    'persyaratan' => 'Persyaratan Dokumen',
                                    'prosedur' => 'Prosedur & Cara Sewa',
                                    'fasilitas' => 'Fasilitas & Layanan Tambahan',
                                    'keunggulan' => 'Keunggulan / Garansi Kami',
                                ])
                                ->default('persyaratan')
                                ->required()
                                ->native(false),
                            TextInput::make('badge')
                                ->label('Badge Label (Opsional)')
                                ->placeholder('Wajib / Gratis / Penting'),
                            TextInput::make('icon')
                                ->label('Nama Icon (Opsional)')
                                ->placeholder('shield-check / document / truck'),
                        ]),
                        Textarea::make('summary')
                            ->label('Ringkasan Singkat')
                            ->rows(2)
                            ->columnSpanFull()
                            ->placeholder('Penjelasan singkat yang muncul di kartu pratinjau'),
                        Textarea::make('content')
                            ->label('Isi Lengkap / Poin-Poin')
                            ->rows(6)
                            ->columnSpanFull()
                            ->required()
                            ->placeholder("Tuliskan poin-poin persyaratan atau ketentuan lengkap:\n1. Memiliki e-KTP asli yang berlaku\n2. Memiliki SIM C untuk motor atau SIM A untuk mobil\n3. Tiket kereta/pesawat PP atau bukti reservasi hotel\n4. Menitipkan 2 identitas asli pendukung (NPWP/BPJS/Kartu Mahasiswa/Pegawai)"),
                        Grid::make(2)->schema([
                            TextInput::make('sort_order')
                                ->label('Urutan Tampilan')
                                ->numeric()
                                ->default(0),
                            Toggle::make('is_active')
                                ->label('Aktif / Tampilkan di Website')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
