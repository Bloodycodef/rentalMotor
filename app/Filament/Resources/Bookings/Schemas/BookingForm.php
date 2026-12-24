<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Vehicle;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pesanan & Pelanggan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('booking_code')
                                ->label('Kode Booking')
                                ->default(fn () => 'BK-'.strtoupper(Str::random(8)))
                                ->required()
                                ->readOnly(),
                            Select::make('vehicle_id')
                                ->label('Pilihan Kendaraan')
                                ->relationship('vehicle', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $vehicle = Vehicle::find($state);
                                    if ($vehicle) {
                                        $set('daily_price', $vehicle->price_per_day);
                                    }
                                }),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('customer_name')
                                ->label('Nama Pelanggan')
                                ->required(),
                            TextInput::make('customer_phone')
                                ->label('No. WhatsApp')
                                ->tel()
                                ->placeholder('081234567890')
                                ->required(),
                            TextInput::make('customer_email')
                                ->label('Email (Opsional)')
                                ->email(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('id_card_number')
                                ->label('Nomor Identitas (NIK KTP / SIM / Paspor)')
                                ->placeholder('3404xxxxxx'),
                            Select::make('rental_type')
                                ->label('Opsi Rental')
                                ->options([
                                    'lepas_kunci' => 'Lepas Kunci (Self Drive)',
                                    'dengan_sopir' => 'Dengan Sopir / Driver',
                                ])
                                ->default('lepas_kunci')
                                ->required()
                                ->native(false),
                        ]),
                    ]),

                Section::make('Durasi & Biaya Sewa')
                    ->schema([
                        Grid::make(3)->schema([
                            DatePicker::make('start_date')
                                ->label('Tanggal Mulai')
                                ->required()
                                ->default(now()->toDateString()),
                            DatePicker::make('end_date')
                                ->label('Tanggal Selesai')
                                ->required()
                                ->default(now()->addDays(1)->toDateString()),
                            TextInput::make('total_days')
                                ->label('Total Hari')
                                ->numeric()
                                ->default(1)
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('daily_price')
                                ->label('Tarif Harian')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                            TextInput::make('total_price')
                                ->label('Total Biaya Sewa')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                        ]),
                    ]),

                Section::make('Pengantaran & Status')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('pickup_location')
                                ->label('Lokasi Penjemputan / Antar')
                                ->options([
                                    'Kantor Rental' => 'Kantor Rental (Ambil Sendiri)',
                                    'Stasiun Tugu' => 'Stasiun Tugu Yogyakarta',
                                    'Stasiun Lempuyangan' => 'Stasiun Lempuyangan',
                                    'Bandara YIA' => 'Bandara YIA Kulon Progo',
                                    'Hotel / Homestay' => 'Antar ke Hotel / Homestay',
                                    'Lainnya' => 'Alamat Khusus Lainnya',
                                ])
                                ->default('Kantor Rental')
                                ->required()
                                ->native(false),
                            Select::make('status')
                                ->label('Status Reservasi')
                                ->options([
                                    'pending' => 'Pending (Menunggu Verifikasi)',
                                    'confirmed' => 'Terkonfirmasi (DP / Disetujui)',
                                    'ongoing' => 'Sedang Jalan (Unit Digunakan)',
                                    'completed' => 'Selesai (Unit Kembali)',
                                    'cancelled' => 'Dibatalkan',
                                ])
                                ->default('pending')
                                ->required()
                                ->native(false),
                        ]),
                        Textarea::make('delivery_address')
                            ->label('Detail Alamat Pengantaran / Catatan Hotel')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('Catatan Tambahan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
