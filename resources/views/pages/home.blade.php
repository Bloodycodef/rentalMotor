@extends('layouts.app')

@section('title', 'NusantaraRent - Rental Motor & Mobil Terpercaya | Syarat Mudah & Gratis Antar')

@section('content')

    <!-- HERO SECTION -->
    <section class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-emerald-950 text-white pt-12 pb-24 lg:pt-20 lg:pb-32">
        <!-- Background decorative patterns -->
        <div class="absolute inset-0 opacity-15 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-24 w-96 h-96 bg-teal-500 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Headline & Info -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs sm:text-sm font-semibold backdrop-blur-md">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sewa Mudah • Gratis Antar Jemput Stasiun & Hotel</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black tracking-tight leading-[1.15]">
                        Rental Motor & Mobil <br class="hidden sm:inline">
                        <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-200 bg-clip-text text-transparent">
                            Terbaik, Terawat, & Murah
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Jelajahi setiap sudut kota dan destinasi wisata dengan armada tahun muda. Syarat praktis tanpa ribet, bebas mogok, lengkap dengan helm & jas hujan gratis.
                    </p>

                    <!-- Trust Stats Pills -->
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 max-w-lg mx-auto lg:mx-0 pt-2">
                        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                            <p class="text-xl sm:text-2xl font-black text-emerald-400">50+ Unit</p>
                            <p class="text-[11px] sm:text-xs text-slate-300 font-medium">Motor & Mobil</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                            <p class="text-xl sm:text-2xl font-black text-emerald-400">4.9 ★</p>
                            <p class="text-[11px] sm:text-xs text-slate-300 font-medium">400+ Ulasan</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                            <p class="text-xl sm:text-2xl font-black text-emerald-400">100%</p>
                            <p class="text-[11px] sm:text-xs text-slate-300 font-medium">Jaminan Prima</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="#katalog" class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 transition active:scale-95 flex items-center gap-2">
                            <span>Lihat Katalog Kendaraan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <a href="{{ route('info.index') }}" class="px-6 py-3.5 bg-white/10 hover:bg-white/15 text-white font-semibold rounded-xl border border-white/20 transition backdrop-blur-md flex items-center gap-2">
                            <span>Pelajari Syarat & Prosedur</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Quick Booking Search Box -->
                <div class="lg:col-span-5">
                    <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-100">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Booking Cepat</span>
                                <h3 class="text-xl font-extrabold text-slate-900">Cari Kendaraan Anda</h3>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                Unit Tersedia
                            </span>
                        </div>

                        <form action="{{ route('vehicles.index') }}" method="GET" class="mt-5 space-y-4">
                            <!-- Type selection -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tipe Kendaraan</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 has-checked:border-emerald-600 has-checked:bg-emerald-50/50 transition">
                                        <input type="radio" name="type" value="motor" class="text-emerald-600 focus:ring-emerald-500" checked>
                                        <span class="text-sm font-bold text-slate-800">🏍️ Motor</span>
                                    </label>
                                    <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 has-checked:border-emerald-600 has-checked:bg-emerald-50/50 transition">
                                        <input type="radio" name="type" value="mobil" class="text-emerald-600 focus:ring-emerald-500">
                                        <span class="text-sm font-bold text-slate-800">🚗 Mobil</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Transmission -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Transmisi</label>
                                <select name="transmission" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                                    <option value="">Semua Transmisi (Matic & Manual)</option>
                                    <option value="matic">Matic / Otomatis</option>
                                    <option value="manual">Manual</option>
                                </select>
                            </div>

                            <!-- Brand / Keyword -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Kendaraan / Brand</label>
                                <div class="relative">
                                    <input type="text" name="q" placeholder="Contoh: Vario, NMAX, Avanza, Innova..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/30 transition text-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span>Cari & Cek Ketersediaan</span>
                            </button>
                        </form>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>⚡ Konfirmasi Kilat via WhatsApp</span>
                            <span>🔒 Tanpa Biaya Tersembunyi</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- KEY ADVANTAGES PILLARS -->
    <section class="py-12 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- 1 -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Syarat Mudah & Cepat</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Cukup e-KTP dan SIM aktif. Proses verifikasi dokumen hanya 5 menit.</p>
                    </div>
                </div>
                <!-- 2 -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
                    <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-teal-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Gratis Antar Stasiun & Hotel</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Unit langsung diantar ke Stasiun Tugu, Lempuyangan, atau lobi penginapan Anda.</p>
                    </div>
                </div>
                <!-- 3 -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-amber-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Unit Muda & Bebas Mogok</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Keluaran 2023-2024, diservis bengkel resmi berkala. Ada kendala? Ganti unit gratis!</p>
                    </div>
                </div>
                <!-- 4 -->
                <div class="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Layanan Siap 24 Jam</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Admin WhatsApp fast response, bantuan darurat jalanan non-stop 24/7.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VEHICLES FLEET CATALOG (MOTOR & MOBIL) -->
    <section id="katalog" class="py-16 sm:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Katalog Armada Rental</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-1">
                        Pilihan Motor & Mobil Terfavorit
                    </h2>
                    <p class="text-sm text-slate-500 mt-2 max-w-xl">
                        Semua kendaraan sudah melalui inspeksi kelayakan jalan, bersih, wangi, dan lengkap dengan perlengkapan berkendara.
                    </p>
                </div>

                <!-- Tabs switcher -->
                <div class="inline-flex p-1.5 bg-slate-200/80 rounded-2xl self-start md:self-auto">
                    <button type="button" onclick="filterFleet('all')" id="tab-all" class="tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-900 shadow-sm transition">
                        Semua Unit
                    </button>
                    <button type="button" onclick="filterFleet('motor')" id="tab-motor" class="tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 transition">
                        🏍️ Motor
                    </button>
                    <button type="button" onclick="filterFleet('mobil')" id="tab-mobil" class="tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 transition">
                        🚗 Mobil
                    </button>
                </div>
            </div>

            <!-- Vehicles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $allVehicles = $featuredMotors->merge($featuredMobils)->take(9);
                @endphp

                @foreach($allVehicles as $vehicle)
                    <div class="vehicle-card group bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition duration-300 flex flex-col" data-type="{{ $vehicle->type }}">
                        <!-- Image Container -->
                        <div class="relative h-56 w-full overflow-hidden bg-slate-100">
                            <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $vehicle->type === 'motor' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }} shadow-md">
                                    {{ $vehicle->type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}
                                </span>
                                @if($vehicle->is_featured)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md flex items-center gap-1">
                                        ⭐ Unggulan
                                    </span>
                                @endif
                            </div>

                            <div class="absolute top-4 right-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-md text-slate-800 shadow-md">
                                    ★ {{ number_format((float) $vehicle->rating, 1) }}
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-white text-xs">
                                <span class="font-semibold">{{ $vehicle->brand }} • {{ $vehicle->model_year }}</span>
                                <span class="capitalize px-2 py-0.5 rounded bg-black/40 backdrop-blur-xs font-medium">{{ $vehicle->transmission }}</span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition">
                                    <a href="{{ route('vehicles.show', $vehicle->slug) }}">
                                        {{ $vehicle->name }}
                                    </a>
                                </h3>
                            </div>

                            <!-- Specs Pills -->
                            <div class="grid grid-cols-3 gap-2 py-4 my-2 border-y border-slate-100 text-center text-xs text-slate-600">
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">Kapasitas</span>
                                    <span class="font-bold text-slate-800">{{ $vehicle->capacity }} Orang</span>
                                </div>
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">Mesin</span>
                                    <span class="font-bold text-slate-800">{{ $vehicle->engine_capacity ?? '-' }}</span>
                                </div>
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">Transmisi</span>
                                    <span class="font-bold text-slate-800 capitalize">{{ $vehicle->transmission }}</span>
                                </div>
                            </div>

                            <!-- Facilities checkmarks -->
                            @if(!empty($vehicle->facilities_included) && count($vehicle->facilities_included) > 0)
                                <div class="space-y-1 mb-4 flex-grow">
                                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Fasilitas Gratis:</p>
                                    <ul class="text-xs text-slate-600 space-y-1">
                                        @foreach(array_slice($vehicle->facilities_included, 0, 3) as $fac)
                                            <li class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                <span>{{ $fac }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Pricing & Action Buttons -->
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3 mt-auto">
                                <div>
                                    <span class="text-[11px] text-slate-400 block font-medium">Harga Sewa Mulai</span>
                                    <p class="text-lg font-black text-emerald-600 leading-tight">
                                        {{ $vehicle->formatted_price }} <span class="text-xs font-normal text-slate-400">/hari</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('vehicles.show', $vehicle->slug) }}" class="p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('booking.create', ['vehicle_id' => $vehicle->id]) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-600/20 transition active:scale-95">
                                        Pesan Unit
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View All Link -->
            <div class="text-center mt-12">
                <a href="{{ route('vehicles.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white hover:bg-slate-100 text-slate-800 font-bold rounded-2xl border border-slate-300 shadow-sm transition">
                    <span>Lihat Seluruh Armada Kendaraan ({{ $allVehicles->count() }}+ Unit)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION: INFORMASI MENGENAI RENTAL (Interactive Highlight) -->
    <section class="py-16 sm:py-24 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Panduan Lengkap</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2">
                    Informasi Mengenai Rental Motor & Mobil
                </h2>
                <p class="text-base text-slate-600 mt-3">
                    Kami berkomitmen memberikan pengalaman rental yang transparan, amanah, dan tanpa syarat yang menyulitkan.
                </p>
            </div>

            <!-- 4 Grid Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Info 1: Syarat Lepas Kunci -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg mb-4">
                        📋
                    </div>
                    <span class="text-xs font-bold text-rose-600 uppercase tracking-wider">Persyaratan</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">Syarat Sewa Mudah</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Cukup sediakan e-KTP asli, SIM C/A aktif, dan tiket PP / bukti hotel. Tanpa jaminan uang tunai yang berlebihan.
                    </p>
                    <a href="{{ route('info.index') }}#syarat" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1">
                        <span>Baca Syarat Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Info 2: 4 Langkah Prosedur -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg mb-4">
                        ⚡
                    </div>
                    <span class="text-xs font-bold text-teal-600 uppercase tracking-wider">Prosedur</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">4 Langkah Booking</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Pilih unit di web &rarr; Kirim dokumen via WA &rarr; Bayar DP booking &rarr; Unit diantar tepat waktu ke lokasi Anda.
                    </p>
                    <a href="{{ route('info.index') }}#prosedur" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1">
                        <span>Lihat Alur Pemesanan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Info 3: Antar Jemput Gratis -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg mb-4">
                        📍
                    </div>
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Pengantaran</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">Gratis Antar Jemput</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Melayani antar-jemput gratis di Stasiun Tugu, Stasiun Lempuyangan, dan hotel/homestay di pusat kota.
                    </p>
                    <a href="{{ route('info.index') }}#antar-jemput" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1">
                        <span>Titik Pengantaran</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Info 4: Garansi & Fasilitas -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg mb-4">
                        🛡️
                    </div>
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Garansi</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">Bebas Mogok & Terawat</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Gratis 2 helm SNI bersih, jas hujan, phone holder. Garansi ganti unit langsung jika ada kendala di jalan.
                    </p>
                    <a href="{{ route('info.index') }}#fasilitas" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1">
                        <span>Daftar Fasilitas</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Deep Dive Banner inside Info Section -->
            <div class="mt-12 bg-gradient-to-r from-slate-900 to-emerald-950 text-white rounded-3xl p-8 sm:p-10 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
                <div class="space-y-2 text-center md:text-left">
                    <h4 class="text-xl sm:text-2xl font-black">Butuh Bantuan atau Pertanyaan Khusus?</h4>
                    <p class="text-sm text-slate-300 max-w-xl">
                        Konsultasikan rute wisata, pemilihan motor/mobil yang cocok, atau tanyakan ketersediaan tanggal langsung kepada admin kami.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20tanya%20syarat%20dan%20info%20rental" target="_blank" class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg transition active:scale-95 flex items-center gap-2 text-sm">
                        <span>Chat WhatsApp Admin</span>
                    </a>
                    <a href="{{ route('info.index') }}" class="px-5 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/20 transition text-sm">
                        Halaman Informasi Lengkap
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- LIVE RENTAL COST CALCULATOR -->
    <section class="py-16 sm:py-20 bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xl">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Kalkulator Tarif</span>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">Hitung Estimasi Biaya Sewa</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih kendaraan dan tentukan durasi sewa untuk melihat total biaya secara langsung.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Armada Kendaraan</label>
                            <select id="calc-vehicle" onchange="calculateRentalCost()" class="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                                @foreach($allVehicles as $v)
                                    <option value="{{ $v->id }}" data-price="{{ $v->price_per_day }}" data-type="{{ $v->type }}" data-thumb="{{ $v->thumbnail_url }}">
                                        {{ $v->type === 'motor' ? '🏍️' : '🚗' }} {{ $v->name }} — Rp {{ number_format($v->price_per_day, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Durasi Sewa (Hari)</label>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="adjustDays(-1)" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-lg text-slate-700 flex items-center justify-center transition">-</button>
                                <input type="number" id="calc-days" value="1" min="1" max="30" onchange="calculateRentalCost()" class="w-full text-center py-2.5 border border-slate-200 rounded-xl font-bold text-base focus:ring-2 focus:ring-emerald-500 outline-none">
                                <button type="button" onclick="adjustDays(1)" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-lg text-slate-700 flex items-center justify-center transition">+</button>
                            </div>
                        </div>

                        <div id="calc-driver-container" class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" id="calc-driver" onchange="calculateRentalCost()" class="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-800 block">Sertakan Sopir / Driver Profesional</span>
                                    <span class="text-[11px] text-slate-500">+ Rp 150.000 / hari (Khusus Mobil)</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Result Panel -->
                    <div class="bg-gradient-to-br from-slate-900 to-emerald-950 text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between shadow-lg">
                        <div>
                            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider">Ringkasan Estimasi</span>
                            <div class="mt-4 space-y-2 text-sm border-b border-white/10 pb-4">
                                <div class="flex justify-between text-slate-300">
                                    <span>Tarif Harian Dasar</span>
                                    <span id="calc-base-price" class="font-bold text-white">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-slate-300">
                                    <span>Lama Sewa</span>
                                    <span id="calc-days-label" class="font-bold text-white">1 Hari</span>
                                </div>
                                <div class="flex justify-between text-slate-300" id="calc-driver-row">
                                    <span>Biaya Driver</span>
                                    <span id="calc-driver-fee" class="font-bold text-white">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6">
                            <span class="text-xs text-slate-400 block font-medium">Total Estimasi Biaya</span>
                            <p id="calc-total" class="text-3xl font-black text-emerald-400 my-1">Rp 0</p>
                            <p class="text-[11px] text-slate-400 mb-5">Termasuk 2 helm, jas hujan, & antar stasiun/hotel.</p>

                            <a href="#" id="calc-btn-book" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-center block shadow-lg transition active:scale-95 text-sm">
                                Lanjutkan Pesan Unit Ini &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="py-16 sm:py-24 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Ulasan Pelanggan</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2">
                    Apa Kata Mereka yang Sudah Menyewa?
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Kepuasan dan kenyamanan ribuan wisatawan serta profesional menjadi bukti komitmen layanan kami.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($testimonials as $testi)
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200/80 flex flex-col justify-between hover:shadow-lg transition">
                        <div>
                            <!-- Stars -->
                            <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                                @for($i = 0; $i < $testi->rating; $i++)
                                    ★
                                @endfor
                            </div>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                                "{{ $testi->comment }}"
                            </p>
                        </div>
                        <div class="pt-4 mt-6 border-t border-slate-200/60 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-200 text-emerald-800 font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr($testi->customer_name, 0, 2)) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">{{ $testi->customer_name }}</h4>
                                <p class="text-[11px] text-slate-500">{{ $testi->customer_city ?? 'Wisatawan' }} • <span class="text-emerald-600 font-semibold">{{ $testi->vehicle_rented }}</span></p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQ SECTION (Accordion) -->
    <section class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Tanya Jawab</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Jawaban cepat untuk pertanyaan seputar syarat, pembayaran, dan pengantaran rental.
                </p>
            </div>

            <div class="space-y-4">
                @php $allFaqs = $faqs->flatten(); @endphp
                @foreach($allFaqs as $index => $faq)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                        <button type="button" onclick="toggleFaq({{ $index }})" class="w-full px-6 py-4 text-left font-bold text-slate-900 text-sm sm:text-base flex items-center justify-between gap-4 hover:bg-slate-50 transition">
                            <span>{{ $faq->question }}</span>
                            <span id="faq-icon-{{ $index }}" class="text-emerald-600 text-lg transition duration-300 font-bold">+</span>
                        </button>
                        <div id="faq-content-{{ $index }}" class="hidden px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <p class="text-xs text-slate-500">
                    Masih punya pertanyaan lain? 
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20punya%20pertanyaan%20seputar%20rental" target="_blank" class="text-emerald-600 font-bold hover:underline">
                        Tanyakan langsung pada CS WhatsApp kami &rarr;
                    </a>
                </p>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Tab fleet filter
    function filterFleet(type) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
            btn.classList.add('text-slate-600');
        });
        document.getElementById('tab-' + type).classList.add('bg-white', 'text-slate-900', 'shadow-sm');
        document.getElementById('tab-' + type).classList.remove('text-slate-600');

        const cards = document.querySelectorAll('.vehicle-card');
        cards.forEach(card => {
            if (type === 'all' || card.getAttribute('data-type') === type) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // FAQ Accordion Toggle
    function toggleFaq(index) {
        const content = document.getElementById('faq-content-' + index);
        const icon = document.getElementById('faq-icon-' + index);
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            icon.innerText = '−';
        } else {
            content.classList.add('hidden');
            icon.innerText = '+';
        }
    }

    // Live Rental Cost Calculator
    function calculateRentalCost() {
        const vehicleSelect = document.getElementById('calc-vehicle');
        const selectedOpt = vehicleSelect.options[vehicleSelect.selectedIndex];
        if (!selectedOpt) return;

        const basePrice = parseFloat(selectedOpt.getAttribute('data-price') || 0);
        const type = selectedOpt.getAttribute('data-type');
        const daysInput = document.getElementById('calc-days');
        let days = parseInt(daysInput.value) || 1;
        if (days < 1) days = 1;

        const driverCheckbox = document.getElementById('calc-driver');
        const driverContainer = document.getElementById('calc-driver-container');
        const driverRow = document.getElementById('calc-driver-row');

        // Only show driver option for cars (mobil)
        if (type === 'motor') {
            driverContainer.style.display = 'none';
            driverRow.style.display = 'none';
            driverCheckbox.checked = false;
        } else {
            driverContainer.style.display = 'block';
            driverRow.style.display = 'flex';
        }

        const driverFeePerDay = driverCheckbox.checked ? 150000 : 0;
        const total = (basePrice + driverFeePerDay) * days;

        document.getElementById('calc-base-price').innerText = 'Rp ' + basePrice.toLocaleString('id-ID');
        document.getElementById('calc-days-label').innerText = days + ' Hari';
        document.getElementById('calc-driver-fee').innerText = 'Rp ' + (driverFeePerDay * days).toLocaleString('id-ID');
        document.getElementById('calc-total').innerText = 'Rp ' + total.toLocaleString('id-ID');

        // Update book button link
        const bookUrl = "{{ route('booking.create') }}?vehicle_id=" + selectedOpt.value;
        document.getElementById('calc-btn-book').href = bookUrl;
    }

    function adjustDays(delta) {
        const input = document.getElementById('calc-days');
        let val = (parseInt(input.value) || 1) + delta;
        if (val < 1) val = 1;
        input.value = val;
        calculateRentalCost();
    }

    // Run once on load
    document.addEventListener('DOMContentLoaded', () => {
        calculateRentalCost();
    });
</script>
@endpush

