@extends('layouts.app')

@section('title', 'Cek Status Booking Kendaraan - NusantaraRent')
@section('meta_description', 'Lacak status reservasi sewa motor atau mobil Anda dengan memasukkan kode booking.')

@section('content')

    <div class="bg-gradient-to-r from-slate-900 to-emerald-950 text-white py-12 border-b border-slate-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Tracking Reservasi</span>
            <h1 class="text-3xl font-extrabold tracking-tight mt-1">Cek Status Pemesanan</h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-2">
                Masukkan kode booking yang Anda terima saat mendaftar (contoh: BK-VR160-01).
            </p>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-md">
            
            <form action="{{ route('booking.check') }}" method="GET" class="flex gap-2 mb-6">
                <input type="text" name="code" value="{{ request('code') }}" required placeholder="Masukkan Kode Booking (misal: BK-XXXXXXXX)" class="flex-grow px-4 py-3 border border-slate-200 rounded-xl text-sm font-semibold uppercase focus:ring-2 focus:ring-emerald-500 outline-none">
                <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md transition">
                    Cek Status
                </button>
            </form>

            @if(request()->filled('code'))
                @if($booking)
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase">Kode Booking</span>
                                <p class="text-xl font-black text-slate-900 font-mono">{{ $booking->booking_code }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <div class="space-y-2 text-xs sm:text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Nama Pelanggan:</span>
                                <span class="font-bold text-slate-900">{{ $booking->customer_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Kendaraan:</span>
                                <span class="font-bold text-slate-900">{{ $booking->vehicle?->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Jadwal Sewa:</span>
                                <span class="font-bold text-slate-900">{{ $booking->start_date?->format('d M Y') }} s/d {{ $booking->end_date?->format('d M Y') }} ({{ $booking->total_days }} Hari)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Total Biaya:</span>
                                <span class="font-bold text-emerald-600">{{ $booking->formatted_total_price }}</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                            <a href="{{ route('booking.show', $booking->booking_code) }}" class="text-xs font-bold text-emerald-600 hover:underline">
                                Lihat Invoice Lengkap &rarr;
                            </a>
                            <a href="{{ $booking->whats_app_url }}" target="_blank" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition">
                                Hubungi Admin WA
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 text-center text-rose-900">
                        <p class="font-bold text-sm">Kode booking "{{ request('code') }}" tidak ditemukan.</p>
                        <p class="text-xs text-rose-700 mt-1">Pastikan kode yang dimasukkan sudah benar atau hubungi admin via WhatsApp untuk bantuan pengecekan manual.</p>
                    </div>
                @endif
            @endif

        </div>
    </div>

@endsection

