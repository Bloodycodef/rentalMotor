<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rental Motor & Mobil Terpercaya - Armada Lengkap & Syarat Mudah')</title>
    <meta name="description" content="@yield('meta_description', 'Pusat sewa motor dan mobil terpercaya. Unit tahun muda terawat, syarat mudah tanpa ribet, gratis antar jemput Stasiun & Hotel, siap 24 jam.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Top Announcement Bar -->
    <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white text-xs sm:text-sm py-2 px-4 shadow-sm border-b border-emerald-500/40">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-1.5 sm:gap-4 text-center sm:text-left">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 transition cursor-default">
                    <strong>Promo Spesial:</strong> Sewa Motor mulai <strong>Rp 75.000/hari</strong> &amp; Mobil <strong>Rp 300.000/hari</strong> • Gratis Antar Stasiun
                </span>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-emerald-100">
                <span class="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 transition cursor-default">
                    Buka 24 Jam Setiap Hari
                </span>
                <span class="hidden md:inline opacity-40">|</span>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20tanya%20rental%20kendaraan" target="_blank" class="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 hover:text-white transition font-semibold">
                    CS WhatsApp: 0812-3456-7890
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition font-black text-lg">
                        NR
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            Nusantara<span class="text-emerald-600">Rent</span>
                        </span>
                        <p class="text-[11px] font-semibold text-slate-500 -mt-1 tracking-wider uppercase">Rental Motor & Mobil</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl border border-transparent hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50 transition {{ request()->routeIs('home') ? 'border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('vehicles.index', ['type' => 'motor']) }}" class="px-3.5 py-2 rounded-xl border border-transparent hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50 transition {{ request()->fullUrlIs('*type=motor*') ? 'border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold' : '' }}">
                        Rental Motor
                    </a>
                    <a href="{{ route('vehicles.index', ['type' => 'mobil']) }}" class="px-3.5 py-2 rounded-xl border border-transparent hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50 transition {{ request()->fullUrlIs('*type=mobil*') ? 'border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold' : '' }}">
                        Rental Mobil
                    </a>
                    <a href="{{ route('info.index') }}" class="px-3.5 py-2 rounded-xl border border-transparent hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50 transition {{ request()->routeIs('info.index') ? 'border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold' : '' }}">
                        Informasi Rental
                    </a>
                    <a href="{{ route('booking.check') }}" class="px-3.5 py-2 rounded-xl border border-transparent hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50 transition {{ request()->routeIs('booking.check') ? 'border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold' : '' }}">
                        Cek Status
                    </a>
                </nav>

                <!-- Actions: Booking CTA & Admin Link -->
                <div class="hidden sm:flex items-center gap-3">
                    <a href="/admin" class="text-xs font-semibold px-3.5 py-2 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/40 rounded-xl transition" title="Manajemen Produk & Pesanan">
                        Panel Admin
                    </a>
                    <a href="{{ route('booking.create') }}" class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl border border-emerald-600 hover:border-emerald-700 shadow-md shadow-emerald-600/25 hover:shadow-lg hover:shadow-emerald-600/35 transition active:scale-95">
                        Pesan Sekarang
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl border border-transparent hover:border-slate-300 hover:bg-slate-100 transition focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-2">
            <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Beranda</a>
            <a href="{{ route('vehicles.index', ['type' => 'motor']) }}" class="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Rental Motor</a>
            <a href="{{ route('vehicles.index', ['type' => 'mobil']) }}" class="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Rental Mobil</a>
            <a href="{{ route('info.index') }}" class="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Informasi Rental & Syarat</a>
            <a href="{{ route('booking.check') }}" class="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Cek Status Pesanan</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('booking.create') }}" class="w-full text-center px-4 py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-md border border-emerald-600 hover:bg-emerald-700 transition">
                    Pesan Sewa Sekarang
                </a>
                <a href="/admin" class="w-full text-center px-4 py-2.5 bg-slate-100 text-slate-700 font-semibold rounded-xl text-sm border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 transition">
                    Panel Admin (Filament)
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-900 px-4 py-3 text-sm">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-b border-rose-200 text-rose-900 px-4 py-3 text-sm">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold">&times;</button>
            </div>
        </div>
    @endif

    <!-- Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp CTA Button -->
    <aside aria-label="Bantuan WhatsApp" class="fixed bottom-6 right-6 z-50 flex items-center gap-3">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20NusantaraRent,%20saya%20mau%20sewa%20kendaraan." target="_blank" class="group flex items-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-full shadow-xl shadow-emerald-600/40 hover:shadow-emerald-600/60 transition transform hover:-translate-y-1">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
            </span>
            <div class="hidden sm:block text-left">
                <p class="text-[10px] uppercase font-bold text-emerald-200 leading-none">Ada Pertanyaan?</p>
                <p class="text-xs font-bold leading-tight">Chat WhatsApp Admin</p>
            </div>
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.2.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086.159.058 1.011.477 1.184.564.173.087.289.13.332.203.043.072.043.419-.101.824zM12 2C6.477 2 2 6.477 2 12c0 1.891.524 3.66 1.436 5.176L2 22l4.98-1.382C8.423 21.493 10.155 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.71 0-3.308-.507-4.654-1.378l-.334-.214-3.078.855.855-3.078-.214-.334C3.707 14.508 3.2 12.91 3.2 11.2c0-4.852 3.948-8.8 8.8-8.8s8.8 3.948 8.8 8.8-3.948 8.8-8.8 8.8z"/>
            </svg>
        </a>
    </aside>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
                <!-- Col 1: About & Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-white font-bold">
                            NR
                        </div>
                        <span class="text-xl font-bold text-white tracking-tight">Nusantara<span class="text-emerald-400">Rent</span></span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Layanan rental motor dan mobil terkemuka dengan unit tahun muda terawat, bersih, dan siap jalan. Melayani sewa harian, mingguan, bulanan untuk kebutuhan wisata, dinas, dan harian.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            ✓ Terverifikasi Resmi
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-teal-500/10 text-teal-400 border border-teal-500/20">
                            ✓ Buka 24 Jam
                        </span>
                    </div>
                </div>

                <!-- Col 2: Layanan Rental -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Layanan Armada</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('vehicles.index', ['type' => 'motor']) }}" class="hover:text-emerald-400 transition">Rental Motor Matic</a></li>
                        <li><a href="{{ route('vehicles.index', ['type' => 'motor']) }}" class="hover:text-emerald-400 transition">Rental Maxi Scooter</a></li>
                        <li><a href="{{ route('vehicles.index', ['type' => 'mobil']) }}" class="hover:text-emerald-400 transition">Rental Mobil Lepas Kunci</a></li>
                        <li><a href="{{ route('vehicles.index', ['type' => 'mobil']) }}" class="hover:text-emerald-400 transition">Rental Mobil + Supir</a></li>
                        <li><a href="{{ route('vehicles.index') }}" class="hover:text-emerald-400 transition">Paket Wisata & Dinas</a></li>
                    </ul>
                </div>

                <!-- Col 3: Informasi Rental -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Informasi Rental</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('info.index') }}#syarat" class="hover:text-emerald-400 transition">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('info.index') }}#prosedur" class="hover:text-emerald-400 transition">Cara & Prosedur Sewa</a></li>
                        <li><a href="{{ route('info.index') }}#antar-jemput" class="hover:text-emerald-400 transition">Area Antar Jemput Gratis</a></li>
                        <li><a href="{{ route('info.index') }}#faq" class="hover:text-emerald-400 transition">Tanya Jawab (FAQ)</a></li>
                        <li><a href="{{ route('booking.check') }}" class="hover:text-emerald-400 transition">Cek Status Booking</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Hub -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Hubungi Kami</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Jl. Sosrowijayan No. 45, Malioboro, Yogyakarta (Dekat Stasiun Tugu)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>0812-3456-7890 (WhatsApp 24 Jam)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>kontak@nusantararent.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Filament Link -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} NusantaraRent. Semua Hak Dilindungi Undang-Undang.</p>
                <div class="flex items-center gap-4">
                    <a href="/admin" class="hover:text-emerald-400 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Login Admin Filament</span>
                    </a>
                    <span>•</span>
                    <a href="{{ route('info.index') }}" class="hover:text-emerald-400 transition">Kebijakan Privasi</a>
                    <span>•</span>
                    <a href="{{ route('info.index') }}" class="hover:text-emerald-400 transition">Syarat Layanan</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

