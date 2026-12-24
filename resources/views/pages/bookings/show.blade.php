@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $booking->booking_code . ' - NusantaraRent')

@section('content')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        
        <!-- Header Success Notice -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl mb-4 shadow-sm">
                ✓
            </div>
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Pesanan Berhasil Dicatat</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                Terima Kasih, {{ $booking->customer_name }}!
            </h1>
            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                Reservasi Anda telah kami terima di sistem. Silakan klik tombol WhatsApp di bawah untuk konfirmasi jadwal dan pengantaran unit.
            </p>
        </div>

        <!-- Receipt Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xl space-y-6">
            
            <!-- Booking Code Bar -->
            <div class="flex flex-col sm:flex-row items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200 gap-4">
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Kode Booking Anda:</span>
                    <span class="text-2xl font-black text-slate-900 font-mono">{{ $booking->booking_code }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        Status: {{ ucfirst($booking->status) }}
                    </span>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $booking->booking_code }}'); alert('Kode booking berhasil disalin!');" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition" title="Salin Kode">
                        📋 Salin
                    </button>
                </div>
            </div>

            <!-- Details Table -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Rincian Reservasi Kendaraan
                </h3>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Kendaraan:</span>
                        <span class="font-bold text-slate-900">{{ $booking->vehicle?->name }} ({{ ucfirst($booking->vehicle?->type) }})</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Tipe Sewa:</span>
                        <span class="font-bold text-slate-900">{{ $booking->rental_type === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci (Self-Drive)' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Jadwal Sewa:</span>
                        <span class="font-bold text-slate-900">{{ $booking->start_date?->format('d M Y') }} s/d {{ $booking->end_date?->format('d M Y') }} ({{ $booking->total_days }} Hari)</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Titik Pengantaran:</span>
                        <span class="font-bold text-slate-900">{{ $booking->pickup_location }}</span>
                    </div>
                    @if($booking->delivery_address)
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <span class="text-slate-500">Catatan Lokasi:</span>
                            <span class="text-slate-700 text-right max-w-xs">{{ $booking->delivery_address }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">No. WhatsApp Pelanggan:</span>
                        <span class="font-bold text-slate-900">{{ $booking->customer_phone }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-t-2 border-slate-200 text-base font-black">
                        <span class="text-slate-900">Total Biaya Sewa:</span>
                        <span class="text-emerald-600">{{ $booking->formatted_total_price }}</span>
                    </div>
                </div>
            </div>

            <!-- Big WhatsApp CTA -->
            <div class="pt-4 space-y-3">
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ $booking->whats_app_url }}" target="_blank" class="flex-grow py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-lg shadow-emerald-600/30 transition text-center flex items-center justify-center gap-3 active:scale-95 text-base">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.2.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086.159.058 1.011.477 1.184.564.173.087.289.13.332.203.043.072.043.419-.101.824zM12 2C6.477 2 2 6.477 2 12c0 1.891.524 3.66 1.436 5.176L2 22l4.98-1.382C8.423 21.493 10.155 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.71 0-3.308-.507-4.654-1.378l-.334-.214-3.078.855.855-3.078-.214-.334C3.707 14.508 3.2 12.91 3.2 11.2c0-4.852 3.948-8.8 8.8-8.8s8.8 3.948 8.8 8.8-3.948 8.8-8.8 8.8z"/></svg>
                        <span>Konfirmasi via WhatsApp Sekarang</span>
                    </a>
                    <button type="button" onclick="window.print()" class="px-5 py-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl border border-slate-300 transition text-sm flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Invoice</span>
                    </button>
                </div>

                <p class="text-center text-xs text-slate-500">
                    Pesan otomatis telah disiapkan. Anda cukup menekan tombol kirim di WhatsApp.
                </p>
            </div>

            <!-- Steps next -->
            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-100 text-xs text-emerald-950 space-y-2">
                <span class="font-bold block text-sm">Langkah Selanjutnya:</span>
                <p>1. Hubungi CS melalui tombol WhatsApp di atas untuk konfirmasi tanggal.</p>
                <p>2. Kirimkan foto e-KTP dan SIM aktif untuk verifikasi kilat.</p>
                <p>3. Tim kami mengantar kendaraan Anda di {{ $booking->pickup_location }} sesuai jadwal!</p>
            </div>

            <div class="pt-4 text-center">
                <a href="{{ route('home') }}" class="text-xs font-bold text-slate-500 hover:text-slate-900 transition">
                    &larr; Kembali ke Beranda Utama
                </a>
            </div>

        </div>

    </div>

@endsection

