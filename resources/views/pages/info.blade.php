@extends('layouts.app')

@section('title', 'Informasi Mengenai Rental Motor & Mobil - Syarat, Prosedur, & Ketentuan')
@section('meta_description', 'Panduan lengkap sewa motor dan mobil di NusantaraRent. Syarat lepas kunci, prosedur sewa 5 menit, layanan antar jemput gratis stasiun, dan FAQ.')

@section('content')

    <!-- Hero Header -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-900 to-emerald-950 text-white py-14 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">Informasi Mengenai Rental</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight">
                Pusat Informasi & Ketentuan Rental
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl leading-relaxed">
                Segala hal yang perlu Anda ketahui mengenai syarat sewa lepas kunci, tata cara pemesanan, pengantaran unit di stasiun/hotel, serta garansi keselamatan berkendara.
            </p>

            <!-- Quick Navigation Pills -->
            <div class="flex flex-wrap gap-2 pt-6">
                <a href="#syarat" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition">
                    📋 Syarat & Dokumen
                </a>
                <a href="#prosedur" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition">
                    ⚡ Cara Pemesanan
                </a>
                <a href="#antar-jemput" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition">
                    📍 Antar Jemput Gratis
                </a>
                <a href="#fasilitas" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition">
                    🛡️ Garansi & Fasilitas
                </a>
                <a href="#faq" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition">
                    ❓ Tanya Jawab (FAQ)
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-16">

        <!-- 1. SYARAT & KETENTUAN SEWA -->
        <section id="syarat" class="scroll-mt-24">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <div class="max-w-3xl">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 uppercase tracking-wider mb-2">
                        Wajib & Praktis
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        1. Syarat & Dokumen Sewa Lepas Kunci
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Kami tidak memberlakukan jaminan uang deposit yang memberatkan. Anda cukup menyiapkan dokumen identitas asli sebagai verifikasi legalitas dan jaminan keselamatan bersama.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                    <!-- Motor Requirements -->
                    <div class="p-6 rounded-2xl bg-amber-50/50 border border-amber-200/80">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-2xl">🏍️</span>
                            <h3 class="text-lg font-bold text-slate-900">Persyaratan Sewa Motor:</h3>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>e-KTP Asli</strong> (wajib masih berlaku atas nama penyewa).</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>SIM C Aktif</strong> (asli diperlihatkan saat serah terima unit).</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>Tiket Kedatangan & Kepulangan</strong> (Kereta Api / Pesawat) atau bukti reservasi hotel/homestay.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span>Menitipkan <strong>2 identitas pendukung asli</strong> selama masa sewa, contoh: NPWP, BPJS, Paspor, Kartu Mahasiswa, atau Kartu Pegawai.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Mobil Requirements -->
                    <div class="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/80">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-2xl">🚗</span>
                            <h3 class="text-lg font-bold text-slate-900">Persyaratan Sewa Mobil:</h3>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>e-KTP Asli</strong> penyewa utama.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>SIM A Aktif</strong> yang masih berlaku.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><strong>Tiket Perjalanan PP</strong> dan bukti booking hotel.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span>Akun media sosial aktif (Instagram / LinkedIn / Facebook) untuk verifikasi kilat.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                <span><em>Jika sewa dengan supir, persyaratan lepas kunci tidak diperlukan.</em></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center gap-3">
                    <span class="text-xl">🔒</span>
                    <span><strong>Keamanan Terjamin:</strong> Seluruh dokumen identitas jaminan disimpan di brankas aman kantor kami dan akan diserahkan kembali secara utuh seketika saat kendaraan dikembalikan.</span>
                </div>
            </div>
        </section>

        <!-- 2. PROSEDUR & CARA PEMESANAN -->
        <section id="prosedur" class="scroll-mt-24">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <div class="max-w-3xl mb-10">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 uppercase tracking-wider mb-2">
                        Alur Sewa Praktis
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        2. Empat Langkah Mudah Pemesanan
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Pemesanan hanya membutuhkan waktu kurang dari 5 menit tanpa perlu datang ke kantor.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
                    <!-- Step 1 -->
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base mb-4">1</span>
                            <h3 class="font-bold text-slate-900 text-base mb-2">Pilih Kendaraan</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Jelajahi katalog motor atau mobil kami. Tentukan unit yang pas dengan kapasitas penumpang dan kenyamanan Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base mb-4">2</span>
                            <h3 class="font-bold text-slate-900 text-base mb-2">Isi Form / Chat WA</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Kirim tanggal mulai, durasi sewa, dan titik pengantaran melalui form online di website atau chat WhatsApp langsung.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base mb-4">3</span>
                            <h3 class="font-bold text-slate-900 text-base mb-2">Verifikasi & DP</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Admin memverifikasi foto dokumen dan mengunci jadwal unit setelah DP booking minimal Rp 50.000 via transfer/QRIS.
                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base mb-4">4</span>
                            <h3 class="font-bold text-slate-900 text-base mb-2">Unit Diantar</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tim kami mengantarkan unit bersih dan wangi ke lokasi stasiun/hotel Anda tepat waktu. Cek kondisi fisik dan siap jalan!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. LAYANAN GRATIS ANTAR JEMPUT -->
        <section id="antar-jemput" class="scroll-mt-24">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <div class="max-w-3xl mb-8">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 uppercase tracking-wider mb-2">
                        Kemudahan Maksimal
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        3. Layanan Gratis Antar Jemput Kendaraan
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Anda tidak perlu mengeluarkan ongkos ojek online untuk mengambil kendaraan. Kami antar langsung ke titik kedatangan Anda.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xl mb-3">
                            🚆
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Stasiun Kereta Api</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            <strong>Gratis 100%</strong> di Stasiun Tugu Yogyakarta (Pintu Timur & Pintu Barat) serta Stasiun Lempuyangan. Begitu turun kereta, unit sudah stand by.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl mb-3">
                            🏨
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Hotel & Penginapan</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            <strong>Gratis 100%</strong> di seluruh hotel, homestay, guesthouse, dan apartemen dalam area lingkar kota ringroad.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xl mb-3">
                            ✈️
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Bandara Internasional YIA</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Melayani pengantaran ke Bandara YIA Kulon Progo dengan penyesuaian biaya operasional tol & bahan bakar yang sangat terjangkau.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. FASILITAS & GARANSI -->
        <section id="fasilitas" class="scroll-mt-24">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <div class="max-w-3xl mb-8">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-2">
                        Perlindungan & Kenyamanan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        4. Fasilitas Termasuk & Garansi Bebas Mogok
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Kami mengutamakan keselamatan dan kenyamanan Anda selama berkendara.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <h3 class="font-bold text-slate-900 text-base">Perlengkapan yang Anda Dapatkan Gratis:</h3>
                        <div class="space-y-2 text-xs sm:text-sm text-slate-700">
                            <div class="p-3 rounded-xl bg-slate-50 flex items-center gap-3">
                                <span class="text-lg">🪖</span>
                                <span><strong>2 Helm SNI Bersih:</strong> Tersedia model bogo stylish atau standar half-face higienis tidak bau.</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 flex items-center gap-3">
                                <span class="text-lg">🌧️</span>
                                <span><strong>2 Jas Hujan Berkualitas:</strong> Tipe setelan baju celana tebal anti tembus air.</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 flex items-center gap-3">
                                <span class="text-lg">📱</span>
                                <span><strong>Phone Holder Stang:</strong> Kokoh dan aman untuk melihat petunjuk Google Maps.</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 flex items-center gap-3">
                                <span class="text-lg">⛽</span>
                                <span><strong>Kondisi Bensin Awal:</strong> Kendaraan terisi bensin awal untuk langsung dapat digunakan.</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="font-bold text-slate-900 text-base">Garansi Bebas Khawatir (Safety First):</h3>
                        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3 text-xs sm:text-sm text-emerald-950">
                            <p><strong>1. Unit Diservis Resmi:</strong> Oli, rem, ban, aki, dan kelistrikan dicek secara berkala setiap 2 minggu.</p>
                            <p><strong>2. Ganti Unit Pengganti:</strong> Jika terjadi kendala mekanis pada mesin selama masa sewa normal, tim teknisi kami segera mengantar motor/mobil pengganti tanpa dipungut biaya apapun.</p>
                            <p><strong>3. Layanan Hotline 24 Jam:</strong> Admin dan mekanik kami siaga 24 jam untuk mendampingi perjalanan Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. FAQ LENGKAP -->
        <section id="faq" class="scroll-mt-24">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <div class="max-w-3xl mb-8">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 uppercase tracking-wider mb-2">
                        Tanya Jawab
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        5. Pertanyaan Umum yang Sering Ditanyakan
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($faqs as $category => $items)
                        <div class="space-y-3">
                            <h3 class="text-sm font-bold text-emerald-700 uppercase tracking-wider">{{ $category }}</h3>
                            @foreach($items as $f)
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                    <h4 class="font-bold text-slate-900 text-sm mb-1.5">{{ $f->question }}</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $f->answer }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white rounded-3xl p-8 sm:p-12 text-center space-y-4 shadow-xl">
            <h3 class="text-2xl sm:text-3xl font-extrabold">Siap Menjelajahi Kota Bersama NusantaraRent?</h3>
            <p class="text-sm text-emerald-100 max-w-xl mx-auto">
                Pesan armada pilihan Anda sekarang juga sebelum kehabisan tanggal dan dapatkan promo harga terbaik.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-4">
                <a href="{{ route('booking.create') }}" class="px-8 py-3.5 bg-white text-emerald-800 font-extrabold rounded-2xl shadow-lg hover:bg-slate-100 transition active:scale-95 text-sm">
                    Pesan Sewa Sekarang &rarr;
                </a>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20sewa%20motor/mobil" target="_blank" class="px-8 py-3.5 bg-emerald-800/60 hover:bg-emerald-800 text-white font-bold rounded-2xl border border-emerald-400/30 transition text-sm">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>

    </div>

@endsection

