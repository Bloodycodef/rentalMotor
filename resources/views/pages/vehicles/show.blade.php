@extends('layouts.app')

@section('title', 'Sewa ' . $vehicle->name . ' - Rental ' . ucfirst($vehicle->type) . ' NusantaraRent')
@section('meta_description', 'Rental ' . $vehicle->name . ' tahun ' . $vehicle->model_year . ' transmisi ' . $vehicle->transmission . '. Tarif mulai ' . $vehicle->formatted_price . '/hari. Fasilitas lengkap & gratis antar.')

@section('content')

    <!-- Top Breadcrumb -->
    <div class="bg-slate-900 text-white py-6 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('vehicles.index', ['type' => $vehicle->type]) }}" class="hover:text-white transition capitalize">
                    Rental {{ $vehicle->type }}
                </a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">{{ $vehicle->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Main Detail Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Left 7 cols: Photo, Specs, Facilities, Description -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Main Photo Card -->
                <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-md">
                    <div class="relative h-80 sm:h-96 w-full bg-slate-900">
                        <img id="main-image" src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $vehicle->type === 'motor' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }} shadow-md">
                                {{ $vehicle->type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}
                            </span>
                            @if($vehicle->is_featured)
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md">
                                    ⭐ Pilihan Unggulan
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-4 left-6 right-6 flex items-center justify-between text-white">
                            <div>
                                <span class="text-xs uppercase tracking-wider text-slate-300 font-semibold">{{ $vehicle->brand }}</span>
                                <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $vehicle->name }}</h1>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white/95 text-slate-900 text-xs font-bold shadow-md">
                                ★ {{ number_format((float) $vehicle->rating, 1) }} ({{ $vehicle->review_count }} Ulasan)
                            </span>
                        </div>
                    </div>

                    <!-- Additional Gallery Thumbnails -->
                    @if(!empty($vehicle->images) && count($vehicle->images) > 0)
                        <div class="p-4 bg-slate-50 border-t border-slate-200/80 flex gap-3 overflow-x-auto">
                            <button type="button" onclick="document.getElementById('main-image').src='{{ $vehicle->thumbnail_url }}'" class="w-20 h-16 rounded-xl overflow-hidden border-2 border-emerald-500 shrink-0">
                                <img src="{{ $vehicle->thumbnail_url }}" class="w-full h-full object-cover">
                            </button>
                            @foreach($vehicle->images as $img)
                                <button type="button" onclick="document.getElementById('main-image').src='{{ $img }}'" class="w-20 h-16 rounded-xl overflow-hidden border-2 border-transparent hover:border-emerald-500 shrink-0">
                                    <img src="{{ $img }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Price Package Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Harian (24 Jam)</span>
                        <p class="text-xl font-black text-emerald-900 mt-1">{{ $vehicle->formatted_price }}</p>
                        <span class="text-[11px] text-emerald-700">Tarif dasar fleksibel</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-slate-200 text-center">
                        <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Mingguan (7 Hari)</span>
                        <p class="text-xl font-black text-slate-900 mt-1">
                            Rp {{ number_format((float) ($vehicle->price_per_week ?? ($vehicle->price_per_day * 7 * 0.9)), 0, ',', '.') }}
                        </p>
                        <span class="text-[11px] text-emerald-600 font-semibold">Hemat s/d 15%</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-slate-200 text-center">
                        <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Bulanan (30 Hari)</span>
                        <p class="text-xl font-black text-slate-900 mt-1">
                            Rp {{ number_format((float) ($vehicle->price_per_month ?? ($vehicle->price_per_day * 30 * 0.75)), 0, ',', '.') }}
                        </p>
                        <span class="text-[11px] text-emerald-600 font-semibold">Paket Hemat Pelajar/Dinas</span>
                    </div>
                </div>

                <!-- Specifications Table -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span>⚙️ Spesifikasi Lengkap</span>
                    </h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs sm:text-sm">
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Merk / Brand</span>
                            <span class="font-bold text-slate-800">{{ $vehicle->brand }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Tahun Perakitan</span>
                            <span class="font-bold text-slate-800">{{ $vehicle->model_year }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Transmisi</span>
                            <span class="font-bold text-slate-800 capitalize">{{ $vehicle->transmission }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Kapasitas Mesin</span>
                            <span class="font-bold text-slate-800">{{ $vehicle->engine_capacity ?? '-' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Kapasitas Penumpang</span>
                            <span class="font-bold text-slate-800">{{ $vehicle->capacity }} Orang</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <span class="text-slate-400 text-xs block">Bahan Bakar</span>
                            <span class="font-bold text-slate-800 capitalize">{{ $vehicle->fuel_type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Facilities Included -->
                @if(!empty($vehicle->facilities_included) && count($vehicle->facilities_included) > 0)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                        <h2 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                            <span>🎁 Fasilitas Gratis Termasuk dalam Sewa</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            @foreach($vehicle->facilities_included as $fac)
                                <div class="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-50/60 border border-emerald-100 text-slate-800 font-medium">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>{{ $fac }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Description & Special Terms -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                            <span>📝 Deskripsi Unit</span>
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $vehicle->description }}
                        </p>
                    </div>

                    @if($vehicle->rental_requirements)
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm">
                            <strong class="block font-bold text-amber-950 mb-1">Catatan Khusus untuk Kendaraan Ini:</strong>
                            {{ $vehicle->rental_requirements }}
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right 5 cols: Sticky Booking Form -->
            <div class="lg:col-span-5">
                <div class="sticky top-24 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Formulir Pemesanan</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">Sewa {{ $vehicle->name }}</h3>
                        <p class="text-xl font-black text-emerald-600 mt-2">
                            {{ $vehicle->formatted_price }} <span class="text-xs font-normal text-slate-400">/hari</span>
                        </p>
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                        <!-- Nama -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                            <input type="text" name="customer_name" required placeholder="Sesuai KTP" value="{{ old('customer_name') }}" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- WhatsApp -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor WhatsApp Aktif</label>
                            <input type="tel" name="customer_phone" required placeholder="081234567890" value="{{ old('customer_phone') }}" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('customer_phone') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Rental Type (Lepas kunci vs Driver) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Opsi Sewa</label>
                            <select name="rental_type" id="page-rental-type" onchange="updateShowPrice()" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="lepas_kunci" {{ old('rental_type') === 'lepas_kunci' ? 'selected' : '' }}>Lepas Kunci (Self-Drive)</option>
                                @if($vehicle->type === 'mobil')
                                    <option value="dengan_sopir" {{ old('rental_type') === 'dengan_sopir' ? 'selected' : '' }}>Dengan Driver (+ Rp 150.000/hari)</option>
                                @endif
                            </select>
                        </div>

                        <!-- Tanggal Mulai & Selesai -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="page-start-date" required min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}" onchange="updateShowPrice()" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Selesai</label>
                                <input type="date" name="end_date" id="page-end-date" required min="{{ date('Y-m-d') }}" value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}" onchange="updateShowPrice()" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <!-- Lokasi Penjemputan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Titik Pengantaran Unit</label>
                            <select name="pickup_location" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="Stasiun Tugu">Stasiun Tugu Yogyakarta (Gratis)</option>
                                <option value="Stasiun Lempuyangan">Stasiun Lempuyangan (Gratis)</option>
                                <option value="Hotel / Homestay">Antar ke Hotel / Homestay (Pusat Kota)</option>
                                <option value="Kantor Rental">Kantor Rental (Ambil Sendiri)</option>
                                <option value="Bandara YIA">Bandara YIA Kulon Progo</option>
                            </select>
                        </div>

                        <!-- Catatan Alamat / Permintaan Khusus -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Detail Alamat / Catatan (Opsional)</label>
                            <textarea name="delivery_address" rows="2" placeholder="Nama hotel, nomor kereta, atau ukuran helm yang diinginkan..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('delivery_address') }}</textarea>
                        </div>

                        <!-- Price calculation summary -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                            <div class="flex justify-between text-slate-600">
                                <span>Durasi Sewa:</span>
                                <span id="page-calc-days" class="font-bold text-slate-900">1 Hari</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Tarif Dasar:</span>
                                <span class="font-bold text-slate-900">{{ $vehicle->formatted_price }}/hari</span>
                            </div>
                            <div class="flex justify-between text-slate-900 font-extrabold text-sm pt-2 border-t border-slate-200">
                                <span>Total Biaya Sewa:</span>
                                <span id="page-calc-total" class="text-emerald-600">{{ $vehicle->formatted_price }}</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-lg shadow-emerald-600/30 transition text-sm flex items-center justify-center gap-2 active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Konfirmasi & Buat Pesanan</span>
                        </button>
                    </form>

                    <!-- Direct WhatsApp Alternative -->
                    <div class="text-center pt-2">
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20tanya%20ketersediaan%20{{ urlencode($vehicle->name) }}" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline flex items-center justify-center gap-1">
                            <span>Ingin tanya dulu via WhatsApp? Klik di sini &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Related Vehicles -->
        @if($relatedVehicles->count() > 0)
            <div class="mt-20 pt-12 border-t border-slate-200">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Rekomendasi Lain</span>
                        <h3 class="text-2xl font-extrabold text-slate-900">Pilihan {{ ucfirst($vehicle->type) }} Lainnya</h3>
                    </div>
                    <a href="{{ route('vehicles.index', ['type' => $vehicle->type]) }}" class="text-xs font-bold text-emerald-600 hover:underline">
                        Lihat Semua {{ ucfirst($vehicle->type) }} &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedVehicles as $rel)
                        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-lg transition">
                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->name }}" class="w-full h-44 object-cover">
                            <div class="p-5">
                                <h4 class="font-bold text-slate-900 hover:text-emerald-600 transition">
                                    <a href="{{ route('vehicles.show', $rel->slug) }}">{{ $rel->name }}</a>
                                </h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $rel->brand }} • {{ $rel->model_year }} • {{ $rel->transmission }}</p>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <span class="font-bold text-emerald-600 text-sm">{{ $rel->formatted_price }} <span class="text-[10px] text-slate-400 font-normal">/hari</span></span>
                                    <a href="{{ route('vehicles.show', $rel->slug) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-emerald-600 hover:text-white rounded-lg text-xs font-bold text-slate-700 transition">
                                        Pilih
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
<script>
    function updateShowPrice() {
        const basePrice = {{ $vehicle->price_per_day }};
        const startDate = new Date(document.getElementById('page-start-date').value);
        const endDate = new Date(document.getElementById('page-end-date').value);
        
        let diffTime = endDate.getTime() - startDate.getTime();
        let days = Math.ceil(diffTime / (1000 * 3600 * 24));
        if (days < 1) days = 1;

        const rentalTypeSelect = document.getElementById('page-rental-type');
        const driverFee = (rentalTypeSelect && rentalTypeSelect.value === 'dengan_sopir') ? 150000 : 0;

        const total = (basePrice + driverFee) * days;

        document.getElementById('page-calc-days').innerText = days + ' Hari';
        document.getElementById('page-calc-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateShowPrice();
    });
</script>
@endpush

