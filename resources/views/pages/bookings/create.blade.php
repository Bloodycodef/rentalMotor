@extends('layouts.app')

@section('title', 'Form Pemesanan Sewa Kendaraan - NusantaraRent')
@section('meta_description', 'Form reservasi sewa motor dan mobil. Isi data mudah, cepat, dan admin langsung konfirmasi via WhatsApp.')

@section('content')

    <div class="bg-gradient-to-r from-slate-900 to-emerald-950 text-white py-10 border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">Formulir Reservasi</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Reservasi Sewa Kendaraan
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Lengkapi formulir di bawah ini untuk mengunci jadwal armada pilihan Anda.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xl">
            
            <form action="{{ route('booking.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- STEP 1: Pilih Kendaraan & Opsi -->
                <div>
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                        <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">1</span>
                        <h2 class="text-lg font-bold text-slate-900">Pilihan Kendaraan & Durasi</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Vehicle select -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Unit Kendaraan</label>
                            <select name="vehicle_id" id="booking-vehicle" onchange="updateBookingCalc()" required class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="">-- Pilih Motor atau Mobil --</option>
                                @foreach($vehicles as $veh)
                                    <option value="{{ $veh->id }}" data-price="{{ $veh->price_per_day }}" data-type="{{ $veh->type }}" {{ ($selectedVehicle && $selectedVehicle->id === $veh->id) ? 'selected' : '' }}>
                                        {{ $veh->type === 'motor' ? '🏍️' : '🚗' }} {{ $veh->name }} — Rp {{ number_format($veh->price_per_day, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Rental Type -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Opsi Sewa</label>
                            <select name="rental_type" id="booking-rental-type" onchange="updateBookingCalc()" required class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="lepas_kunci">Lepas Kunci (Self-Drive)</option>
                                <option value="dengan_sopir">Dengan Driver (+ Rp 150.000/hari)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Mulai Sewa</label>
                            <input type="date" name="start_date" id="booking-start-date" required min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}" onchange="updateBookingCalc()" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('start_date') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Selesai Sewa</label>
                            <input type="date" name="end_date" id="booking-end-date" required min="{{ date('Y-m-d') }}" value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}" onchange="updateBookingCalc()" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('end_date') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Data Pelanggan -->
                <div>
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                        <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">2</span>
                        <h2 class="text-lg font-bold text-slate-900">Data Diri Pelanggan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap (Sesuai KTP)</label>
                            <input type="text" name="customer_name" required placeholder="Contoh: Dimas Prasetyo" value="{{ old('customer_name') }}" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp Aktif</label>
                            <input type="tel" name="customer_phone" required placeholder="081234567890" value="{{ old('customer_phone') }}" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('customer_phone') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email (Opsional)</label>
                            <input type="email" name="customer_email" placeholder="nama@email.com" value="{{ old('customer_email') }}" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor KTP / Paspor (Opsional untuk percepat verifikasi)</label>
                        <input type="text" name="id_card_number" placeholder="3404xxxxxx" value="{{ old('id_card_number') }}" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <!-- STEP 3: Lokasi Penjemputan / Antar -->
                <div>
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                        <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">3</span>
                        <h2 class="text-lg font-bold text-slate-900">Lokasi Serah Terima Unit</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Titik Penjemputan / Antar</label>
                            <select name="pickup_location" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="Stasiun Tugu">Stasiun Tugu Yogyakarta (Gratis)</option>
                                <option value="Stasiun Lempuyangan">Stasiun Lempuyangan (Gratis)</option>
                                <option value="Hotel / Homestay">Antar ke Hotel / Homestay (Pusat Kota)</option>
                                <option value="Kantor Rental">Kantor Rental (Ambil Sendiri)</option>
                                <option value="Bandara YIA">Bandara Internasional YIA Kulon Progo</option>
                                <option value="Lokasi Lain">Alamat Khusus Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Detail Alamat / Nama Hotel / No. Kereta</label>
                            <input type="text" name="delivery_address" placeholder="Contoh: Hotel Tentrem Kamar 304, tiba jam 09:00" value="{{ old('delivery_address') }}" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" placeholder="Permintaan ukuran helm (L/M), tipe jas hujan, atau rute tujuan..." class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Price Summary Box -->
                <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-900 to-emerald-950 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-emerald-400 uppercase font-semibold">Total Estimasi Biaya</span>
                        <p id="b-total-display" class="text-3xl font-black text-white mt-0.5">Rp 0</p>
                        <p id="b-days-display" class="text-xs text-slate-300 mt-1">Durasi: 1 Hari</p>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-black rounded-xl shadow-lg transition active:scale-95 text-sm flex items-center justify-center gap-2">
                        <span>Konfirmasi Booking Sekarang &rarr;</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

@endsection

@push('scripts')
<script>
    function updateBookingCalc() {
        const vehicleSelect = document.getElementById('booking-vehicle');
        const selectedOpt = vehicleSelect.options[vehicleSelect.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) {
            document.getElementById('b-total-display').innerText = 'Rp 0';
            return;
        }

        const basePrice = parseFloat(selectedOpt.getAttribute('data-price') || 0);
        const startDate = new Date(document.getElementById('booking-start-date').value);
        const endDate = new Date(document.getElementById('booking-end-date').value);

        let diffTime = endDate.getTime() - startDate.getTime();
        let days = Math.ceil(diffTime / (1000 * 3600 * 24));
        if (days < 1) days = 1;

        const rentalTypeSelect = document.getElementById('booking-rental-type');
        const driverFee = (rentalTypeSelect.value === 'dengan_sopir') ? 150000 : 0;

        const total = (basePrice + driverFee) * days;

        document.getElementById('b-total-display').innerText = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('b-days-display').innerText = 'Durasi: ' + days + ' Hari (' + selectedOpt.text.split('—')[0].trim() + ')';
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateBookingCalc();
    });
</script>
@endpush

