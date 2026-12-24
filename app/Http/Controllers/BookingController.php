<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $selectedVehicle = null;
        if ($request->filled('vehicle_id')) {
            $selectedVehicle = Vehicle::find($request->vehicle_id);
        }

        $vehicles = Vehicle::available()->orderBy('type')->orderBy('name')->get();

        return view('pages.bookings.create', compact('selectedVehicle', 'vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:100',
            'id_card_number' => 'nullable|string|max:30',
            'rental_type' => 'required|in:lepas_kunci,dengan_sopir',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'pickup_location' => 'required|string|max:150',
            'delivery_address' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = max(1, $startDate->diffInDays($endDate));

        $dailyPrice = $vehicle->price_per_day;
        $driverFeePerDay = ($validated['rental_type'] === 'dengan_sopir') ? 150000 : 0;
        $totalPrice = ($dailyPrice + $driverFeePerDay) * $totalDays;

        $booking = Booking::create([
            'booking_code' => 'BK-'.strtoupper(Str::random(8)),
            'vehicle_id' => $vehicle->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'id_card_number' => $validated['id_card_number'] ?? null,
            'rental_type' => $validated['rental_type'],
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'total_days' => $totalDays,
            'daily_price' => $dailyPrice,
            'total_price' => $totalPrice,
            'pickup_location' => $validated['pickup_location'],
            'delivery_address' => $validated['delivery_address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('booking.show', $booking->booking_code)
            ->with('success', 'Reservasi berhasil dibuat! Admin kami siap mengonfirmasi melalui WhatsApp.');
    }

    public function show(string $code): View
    {
        $booking = Booking::with('vehicle')->where('booking_code', $code)->firstOrFail();

        return view('pages.bookings.show', compact('booking'));
    }

    public function check(Request $request): View
    {
        $booking = null;
        if ($request->filled('code')) {
            $booking = Booking::with('vehicle')
                ->where('booking_code', trim($request->code))
                ->first();
        }

        return view('pages.bookings.check', compact('booking'));
    }
}
