<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_homepage_loads_successfully_with_fleets_and_info(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('NusantaraRent');
        $response->assertSee('Rental Motor', false);
        $response->assertSee('Honda Vario 160 ABS');
        $response->assertSee('Toyota All New Avanza 2024');
        $response->assertSee('Informasi Mengenai Rental', false);
        $response->assertSee('Hitung Estimasi Biaya Sewa');
    }

    public function test_vehicle_catalog_filters_by_type(): void
    {
        $motorResponse = $this->get(route('vehicles.index', ['type' => 'motor']));
        $motorResponse->assertStatus(200);
        $motorResponse->assertSee('Honda Vario 160 ABS');

        $mobilResponse = $this->get(route('vehicles.index', ['type' => 'mobil']));
        $mobilResponse->assertStatus(200);
        $mobilResponse->assertSee('Toyota All New Avanza 2024');
    }

    public function test_vehicle_detail_page_loads_with_specifications(): void
    {
        $vehicle = Vehicle::where('type', 'motor')->first();

        $response = $this->get(route('vehicles.show', $vehicle->slug));

        $response->assertStatus(200);
        $response->assertSee($vehicle->name);
        $response->assertSee($vehicle->formatted_price);
        $response->assertSee('Spesifikasi Lengkap');
        $response->assertSee('Formulir Pemesanan');
    }

    public function test_rental_info_page_displays_policies_and_faqs(): void
    {
        $response = $this->get(route('info.index'));

        $response->assertStatus(200);
        $response->assertSee('Pusat Informasi', false);
        $response->assertSee('Syarat', false);
        $response->assertSee('Layanan Gratis Antar Jemput');
        $response->assertSee('Pertanyaan Umum yang Sering Ditanyakan');
    }

    public function test_customer_can_create_a_booking(): void
    {
        $vehicle = Vehicle::where('type', 'mobil')->first();

        $startDate = now()->addDay()->toDateString();
        $endDate = now()->addDays(3)->toDateString();

        $postData = [
            'vehicle_id' => $vehicle->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'id_card_number' => '3271012345670001',
            'rental_type' => 'lepas_kunci',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'pickup_location' => 'Stasiun Tugu',
            'delivery_address' => 'Pintu Barat jam 08.00 pagi',
            'notes' => 'Tolong siapkan charger hp.',
        ];

        $response = $this->post(route('booking.store'), $postData);

        $booking = Booking::where('customer_phone', '081234567890')->first();
        $this->assertNotNull($booking);
        $this->assertEquals(2, $booking->total_days);
        $this->assertEquals($vehicle->price_per_day * 2, $booking->total_price);

        $response->assertRedirect(route('booking.show', $booking->booking_code));
    }

    public function test_customer_can_track_booking_code(): void
    {
        $booking = Booking::first();

        $response = $this->get(route('booking.check', ['code' => $booking->booking_code]));

        $response->assertStatus(200);
        $response->assertSee($booking->booking_code);
        $response->assertSee($booking->customer_name);
        $response->assertSee($booking->vehicle?->name);
    }

    public function test_admin_panel_is_accessible_to_authenticated_user(): void
    {
        $admin = User::first();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Katalog Kendaraan');
        $response->assertSee('Daftar Booking Pelanggan');
    }
}
