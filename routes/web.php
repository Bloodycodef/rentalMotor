<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalInfoController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Beranda Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Kendaraan (Motor & Mobil)
Route::get('/kendaraan', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/kendaraan/{slug}', [VehicleController::class, 'show'])->name('vehicles.show');

// Informasi Lengkap Rental (Syarat, Prosedur, Fasilitas, FAQ)
Route::get('/informasi-rental', [RentalInfoController::class, 'index'])->name('info.index');

// Reservasi / Booking
Route::get('/booking/baru', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{code}', [BookingController::class, 'show'])->name('booking.show');
Route::get('/cek-booking', [BookingController::class, 'check'])->name('booking.check');
