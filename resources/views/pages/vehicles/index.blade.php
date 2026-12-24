@extends('layouts.app')

@section('title', 'Katalog Armada Rental Motor & Mobil - NusantaraRent')
@section('meta_description', 'Pilihan lengkap rental motor dan mobil matic maupun manual. Armada tahun muda terawat, bersih, dan hemat bahan bakar.')

@section('content')

    <!-- Breadcrumb & Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 to-emerald-950 text-white py-12 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">Katalog Kendaraan</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Armada Rental Motor & Mobil
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl">
                Temukan motor atau mobil yang ideal untuk perjalanan Anda. Dilengkapi fasilitas berkendara lengkap dan gratis antar-jemput stasiun/hotel.
            </p>
        </div>
    </div>

    <!-- Main Catalog Body -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        
        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs mb-10">
            <form action="{{ route('vehicles.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <!-- Tipe -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tipe Kendaraan</label>
                    <select name="type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua (Motor & Mobil)</option>
                        <option value="motor" {{ request('type') === 'motor' ? 'selected' : '' }}>🏍️ Motor</option>
                        <option value="mobil" {{ request('type') === 'mobil' ? 'selected' : '' }}>🚗 Mobil</option>
                    </select>
                </div>

                <!-- Brand -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Merk / Brand</label>
                    <select name="brand" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Merk</option>
                        @foreach($brands as $b)
                            <option value="{{ $b }}" {{ request('brand') === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Transmisi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Transmisi</label>
                    <select name="transmission" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Transmisi</option>
                        <option value="matic" {{ request('transmission') === 'matic' ? 'selected' : '' }}>Matic / Otomatis</option>
                        <option value="manual" {{ request('transmission') === 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                </div>

                <!-- Urutkan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Urutkan</label>
                    <select name="sort" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Rekomendasi / Populer</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
                    </select>
                </div>

                <!-- Action Button -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-grow py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-600/20 transition">
                        Terapkan Filter
                    </button>
                    @if(request()->hasAny(['type', 'brand', 'transmission', 'sort', 'q']))
                        <a href="{{ route('vehicles.index') }}" class="p-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 transition" title="Reset Filter">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Vehicle Grid -->
        @if($vehicles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($vehicles as $vehicle)
                    <div class="group bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-xs hover:shadow-xl transition duration-300 flex flex-col">
                        <!-- Image Container -->
                        <div class="relative h-60 w-full overflow-hidden bg-slate-100">
                            <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $vehicle->type === 'motor' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }} shadow-md">
                                    {{ $vehicle->type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}
                                </span>
                                @if($vehicle->is_featured)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md">
                                        ⭐ Unggulan
                                    </span>
                                @endif
                            </div>

                            <div class="absolute top-4 right-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-slate-800 shadow-md">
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
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-emerald-600 transition">
                                <a href="{{ route('vehicles.show', $vehicle->slug) }}">
                                    {{ $vehicle->name }}
                                </a>
                            </h3>

                            <!-- Specs Pills -->
                            <div class="grid grid-cols-3 gap-2 py-3.5 my-3 border-y border-slate-100 text-center text-xs text-slate-600">
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">Kapasitas</span>
                                    <span class="font-bold text-slate-800">{{ $vehicle->capacity }} Kursi</span>
                                </div>
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">Mesin</span>
                                    <span class="font-bold text-slate-800">{{ $vehicle->engine_capacity ?? '-' }}</span>
                                </div>
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="block text-slate-400 text-[10px]">BBM</span>
                                    <span class="font-bold text-slate-800 capitalize">{{ $vehicle->fuel_type }}</span>
                                </div>
                            </div>

                            <!-- Facilities -->
                            @if(!empty($vehicle->facilities_included) && count($vehicle->facilities_included) > 0)
                                <div class="space-y-1 mb-4 flex-grow">
                                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Fasilitas Gratis Termasuk:</p>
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
                                    <span class="text-[11px] text-slate-400 block font-medium">Tarif Sewa 24 Jam</span>
                                    <p class="text-lg font-black text-emerald-600 leading-tight">
                                        {{ $vehicle->formatted_price }} <span class="text-xs font-normal text-slate-400">/hari</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('vehicles.show', $vehicle->slug) }}" class="p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 transition" title="Detail Unit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('booking.create', ['vehicle_id' => $vehicle->id]) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition active:scale-95">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $vehicles->links() }}
            </div>

        @else
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 p-8">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl mb-4">
                    🔍
                </div>
                <h3 class="text-lg font-bold text-slate-900">Tidak ada kendaraan yang sesuai filter</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Coba sesuaikan filter pencarian Anda atau reset kembali ke semua pilihan armada.
                </p>
                <a href="{{ route('vehicles.index') }}" class="inline-block mt-4 px-6 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-xl shadow-md">
                    Lihat Semua Kendaraan
                </a>
            </div>
        @endif

    </div>

@endsection

