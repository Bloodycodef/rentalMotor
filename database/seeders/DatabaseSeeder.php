<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\RentalFaq;
use App\Models\RentalPolicy;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@rental.com'],
            [
                'name' => 'Admin Rental Motor & Mobil',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Vehicles
        $vehicles = [
            // MOTOR
            [
                'name' => 'Honda Vario 160 ABS',
                'slug' => 'honda-vario-160-abs',
                'type' => 'motor',
                'brand' => 'Honda',
                'model_year' => 2024,
                'license_plate' => 'AB 2841 YZ',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '160 cc',
                'capacity' => 2,
                'price_per_day' => 95000,
                'price_per_week' => 600000,
                'price_per_month' => 2200000,
                'thumbnail' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80',
                ],
                'features' => ['Smart Key / Keyless', 'Sistem Rem ABS', 'USB Charger Port', 'Bagasi Luas 18 Liter', 'Lampu Full LED'],
                'facilities_included' => ['2 Helm SNI Bersih', '2 Jas Hujan Tebal', 'Phone Holder Stang', 'BBM Awal'],
                'description' => 'Honda Vario 160 keluaran terbaru dengan mesin eSP+ bertenaga dan sangat irit. Dilengkapi fitur pengereman ABS untuk keamanan maksimal serta port charger HP selama perjalanan.',
                'rental_requirements' => 'Wajib e-KTP asli dan SIM C aktif.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.95,
                'review_count' => 48,
            ],
            [
                'name' => 'Yamaha NMAX 155 Connected',
                'slug' => 'yamaha-nmax-155-connected',
                'type' => 'motor',
                'brand' => 'Yamaha',
                'model_year' => 2024,
                'license_plate' => 'AB 5923 QA',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '155 cc',
                'capacity' => 2,
                'price_per_day' => 120000,
                'price_per_week' => 750000,
                'price_per_month' => 2700000,
                'thumbnail' => 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80',
                ],
                'features' => ['Y-Connect Navigation', 'Traction Control System (TCS)', 'Bagasi Super Luas 24L', 'Jok Nyaman untuk Touring'],
                'facilities_included' => ['2 Helm SNI Standar Touring', '2 Jas Hujan Setelan', 'Phone Holder Waterproof'],
                'description' => 'Maxi scooter paling populer untuk keliling kota dan destinasi wisata perbukitan. Posisi riding sangat nyaman dan tidak cepat lelah untuk perjalanan jarak jauh.',
                'rental_requirements' => 'e-KTP dan SIM C aktif.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.98,
                'review_count' => 74,
            ],
            [
                'name' => 'Honda Scoopy Prestige Smart Key',
                'slug' => 'honda-scoopy-prestige-smart-key',
                'type' => 'motor',
                'brand' => 'Honda',
                'model_year' => 2023,
                'license_plate' => 'AB 4120 XK',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '110 cc',
                'capacity' => 2,
                'price_per_day' => 85000,
                'price_per_week' => 520000,
                'price_per_month' => 1900000,
                'thumbnail' => 'https://images.unsplash.com/photo-1571188654248-7a89213915f7?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Desain Retro Modern', 'Smart Key System', 'USB Power Charger', 'Idling Stop System (ISS)'],
                'facilities_included' => ['2 Helm Bogo Stylish', '2 Jas Hujan', 'Phone Holder'],
                'description' => 'Motor matic retro favorit anak muda dan wisatawan. Ringan, lincah bermanuver di jalanan kota, dan sangat estetik untuk foto liburan.',
                'rental_requirements' => 'e-KTP dan SIM C.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.90,
                'review_count' => 52,
            ],
            [
                'name' => 'Honda BeAT eSP Deluxe',
                'slug' => 'honda-beat-esp-deluxe',
                'type' => 'motor',
                'brand' => 'Honda',
                'model_year' => 2024,
                'license_plate' => 'AB 3762 PR',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '110 cc',
                'capacity' => 2,
                'price_per_day' => 75000,
                'price_per_week' => 450000,
                'price_per_month' => 1700000,
                'thumbnail' => 'https://images.unsplash.com/photo-1508974239320-0a029497e820?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Sangat Hemat BBM (60+ km/L)', 'Ramping & Gesit', 'Combi Brake System (CBS)', 'Power Outlet'],
                'facilities_included' => ['2 Helm SNI', 'Jas Hujan', 'Phone Holder'],
                'description' => 'Pilihan sewa paling ekonomis dan hemat bensin. Cocok untuk backpacker, mahasiswa, atau keliling spot kuliner kota tanpa takut macet.',
                'rental_requirements' => 'e-KTP dan SIM C.',
                'status' => 'available',
                'is_featured' => false,
                'rating' => 4.85,
                'review_count' => 39,
            ],
            [
                'name' => 'Vespa Primavera 150 i-Get ABS',
                'slug' => 'vespa-primavera-150-i-get-abs',
                'type' => 'motor',
                'brand' => 'Vespa',
                'model_year' => 2023,
                'license_plate' => 'AB 6619 BS',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '150 cc',
                'capacity' => 2,
                'price_per_day' => 220000,
                'price_per_week' => 1400000,
                'price_per_month' => 4800000,
                'thumbnail' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Iconic Italian Design', 'Mesin i-Get Halus & Bertenaga', 'Rem ABS Depan', 'LED Headlamp & Taillight'],
                'facilities_included' => ['2 Helm Vespa Retro Eksklusif', 'Jas Hujan Premium', 'Phone Holder'],
                'description' => 'Rasakan pengalaman berkendara penuh gaya dengan Vespa Primavera asli. Sangat cocok untuk sesi foto prewedding, jalan santai senja, atau konten media sosial.',
                'rental_requirements' => 'e-KTP + Paspor / Kartu Pegawai + SIM C aktif + Deposit jaminan.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.97,
                'review_count' => 28,
            ],

            // MOBIL
            [
                'name' => 'Toyota All New Avanza 2024',
                'slug' => 'toyota-all-new-avanza-2024',
                'type' => 'mobil',
                'brand' => 'Toyota',
                'model_year' => 2024,
                'license_plate' => 'AB 1120 MN',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '1500 cc',
                'capacity' => 7,
                'price_per_day' => 350000,
                'price_per_week' => 2200000,
                'price_per_month' => 7500000,
                'thumbnail' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80',
                ],
                'features' => ['7-Seater Nyaman', 'AC Double Blower Dingin', 'Head Unit Touchscreen Bluetooth', 'Hill Start Assist', 'Kamera Parkir Mundur'],
                'facilities_included' => ['Unit Bersih Wangi', 'Bisa Lepas Kunci atau dengan Sopir', 'Kabel Charger Multifungsi'],
                'description' => 'Mobil MPV keluarga sejuta umat generasi terbaru berpenggerak roda depan (FWD) yang jauh lebih nyaman dan senyap. Ruang kabin luas muat hingga 7 penumpang dengan koper.',
                'rental_requirements' => 'e-KTP, SIM A, Tiket Transportasi PP / Reservasi Hotel.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.92,
                'review_count' => 65,
            ],
            [
                'name' => 'Mitsubishi Xpander Ultimate',
                'slug' => 'mitsubishi-xpander-ultimate',
                'type' => 'mobil',
                'brand' => 'Mitsubishi',
                'model_year' => 2023,
                'license_plate' => 'AB 1890 OP',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '1500 cc',
                'capacity' => 7,
                'price_per_day' => 400000,
                'price_per_week' => 2500000,
                'price_per_month' => 8500000,
                'thumbnail' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Ground Clearance Tinggi (220mm)', 'Suspensi Paling Empuk di Kelasnya', 'Electric Parking Brake + Brake Hold', 'Cruise Control'],
                'facilities_included' => ['Unit Steril & Full AC Dingin', 'Payung Mobil', 'P3K & Perlengkapan Darurat'],
                'description' => 'Pilihan utama keluarga yang mengutamakan kenyamanan suspensi lembut dan kedap suara. Sangat handal menjelajahi wisata alam pantai maupun pegunungan.',
                'rental_requirements' => 'e-KTP, SIM A aktif, tiket PP.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.96,
                'review_count' => 44,
            ],
            [
                'name' => 'Toyota Innova Reborn 2.4 Diesel',
                'slug' => 'toyota-innova-reborn-diesel',
                'type' => 'mobil',
                'brand' => 'Toyota',
                'model_year' => 2023,
                'license_plate' => 'AB 1445 KL',
                'transmission' => 'matic',
                'fuel_type' => 'diesel',
                'engine_capacity' => '2400 cc',
                'capacity' => 7,
                'price_per_day' => 550000,
                'price_per_week' => 3500000,
                'price_per_month' => 12500000,
                'thumbnail' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Mesin Diesel 2GD Bertenaga & Irit', 'Kabin Ekstra Senyap & Luas', 'Suspensi Tangguh Segala Medan', 'AC Dingin Merata Tiga Baris'],
                'facilities_included' => ['Unit Full Servis Dealer Resmi', 'Charger HP Cepat', 'Air Mineral'],
                'description' => 'Mobil premium keluarga dan dinas terbaik di Indonesia. Torsi mesin diesel yang melimpah membuat tanjakan curam di tempat wisata terasa ringan.',
                'rental_requirements' => 'e-KTP, SIM A, identitas penjamin kedua.',
                'status' => 'available',
                'is_featured' => true,
                'rating' => 4.99,
                'review_count' => 83,
            ],
            [
                'name' => 'Honda Brio RS Automatic',
                'slug' => 'honda-brio-rs-automatic',
                'type' => 'mobil',
                'brand' => 'Honda',
                'model_year' => 2024,
                'license_plate' => 'AB 1732 CT',
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'engine_capacity' => '1200 cc',
                'capacity' => 5,
                'price_per_day' => 300000,
                'price_per_week' => 1900000,
                'price_per_month' => 6500000,
                'thumbnail' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['City Car Ramping & Mudah Parkir', 'Tarikan Responsif i-VTEC', 'Sangat Hemat BBM', 'Audio Berkualitas'],
                'facilities_included' => ['AC Dingin Menggigil', 'Kabel Audio Aux & Bluetooth', 'Phone Holder Dashboard'],
                'description' => 'City car terlaris yang lincah dan sangat gampang diparkir di gang atau tempat wisata ramai. Pilihan ideal untuk pasangan atau rombongan kecil 2-4 orang.',
                'rental_requirements' => 'e-KTP dan SIM A aktif.',
                'status' => 'available',
                'is_featured' => false,
                'rating' => 4.88,
                'review_count' => 36,
            ],
            [
                'name' => 'Toyota Hiace Commuter 15 Seat',
                'slug' => 'toyota-hiace-commuter-15-seat',
                'type' => 'mobil',
                'brand' => 'Toyota',
                'model_year' => 2023,
                'license_plate' => 'AB 7701 DW',
                'transmission' => 'manual',
                'fuel_type' => 'diesel',
                'engine_capacity' => '2500 cc',
                'capacity' => 15,
                'price_per_day' => 1100000,
                'price_per_week' => 7000000,
                'price_per_month' => 25000000,
                'thumbnail' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80',
                'images' => [],
                'features' => ['Kapasitas 15 Penumpang', 'Paket Sewa Sudah Termasuk Driver Berpengalaman', 'AC Ducting Tiap Baris Kursi', 'Reclining Seat'],
                'facilities_included' => ['Driver Profesional & Ramah Wisata', 'BBM Opsional / All-In', 'Unit Full Hiburan Musik'],
                'description' => 'Kendaraan microbus terbaik untuk rombongan kantor, wisata keluarga besar, study tour, atau ziarah. Sangat lega, nyaman, dan dikemudikan driver berpengalaman.',
                'rental_requirements' => 'Reservasi minimal H-2, mencantumkan rute perjalanan.',
                'status' => 'available',
                'is_featured' => false,
                'rating' => 4.94,
                'review_count' => 29,
            ],
        ];

        foreach ($vehicles as $item) {
            Vehicle::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // 3. Rental Policies (Informasi Rental Lengkap)
        $policies = [
            [
                'title' => 'Syarat & Dokumen Sewa Lepas Kunci',
                'slug' => 'syarat-sewa-lepas-kunci',
                'type' => 'persyaratan',
                'badge' => 'Wajib & Mudah',
                'icon' => 'document-check',
                'summary' => 'Persyaratan mudah dan cepat tanpa deposit berlebihan. Cukup sediakan dokumen identitas asli.',
                'content' => "Untuk sewa lepas kunci (self-drive), penyewa wajib menyediakan dokumen berikut untuk proses verifikasi kilat:\n\n".
                    "1. e-KTP Asli (wajib berlaku)\n".
                    "2. SIM C (untuk rental motor) atau SIM A (untuk rental mobil) yang masih aktif\n".
                    "3. Tiket transportasi pulang-pergi (Kereta Api / Pesawat) atau bukti reservasi hotel / penginapan\n".
                    "4. Menitipkan 2 identitas asli pendukung selama masa sewa, pilihan: NPWP, BPJS, Kartu Pegawai, Kartu Mahasiswa, KK, atau Paspor\n\n".
                    'Semua dokumen akan kami kembalikan utuh dan aman saat unit selesai disewa.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Prosedur & Cara Pemesanan Mudah',
                'slug' => 'prosedur-pemesanan',
                'type' => 'prosedur',
                'badge' => 'Proses 5 Menit',
                'icon' => 'clock',
                'summary' => 'Hanya butuh 4 langkah mudah dari pemesanan online hingga kunci kendaraan di tangan Anda.',
                'content' => "Cara rental kendaraan di tempat kami sangat praktis:\n\n".
                    "Langkah 1 - Pilih Kendaraan: Lihat katalog motor atau mobil kami dan tentukan unit yang sesuai kebutuhan serta jadwal sewa Anda.\n".
                    "Langkah 2 - Isi Form Reservasi / WhatsApp: Isi data pemesanan di website atau hubungi admin via WhatsApp untuk konfirmasi ketersediaan.\n".
                    "Langkah 3 - Verifikasi Dokumen & DP: Kirim foto dokumen identitas dan bayar DP booking minimal Rp 50.000 (motor) atau Rp 100.000 (mobil).\n".
                    'Langkah 4 - Pengantaran Unit: Tim kami mengantarkan unit bersih langsung ke lokasi kedatangan Anda (Stasiun, Bandara, atau Hotel) tepat waktu!',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Layanan Gratis Antar Jemput Unit',
                'slug' => 'layanan-gratis-antar-jemput',
                'type' => 'fasilitas',
                'badge' => 'Gratis & Tepat Waktu',
                'icon' => 'truck',
                'summary' => 'Nikmati kemudahan serah terima unit di Stasiun, Bandara, Terminal, maupun Hotel tempat Anda menginap.',
                'content' => "Kami menyediakan fasilitas antar-jemput unit secara GRATIS untuk area:\n\n".
                    "- Stasiun Tugu Yogyakarta & Stasiun Lempuyangan (Gratis untuk sewa min. 2 hari)\n".
                    "- Hotel / Homestay / Kost di dalam ringroad kota\n".
                    "- Titik temu wisata populer di pusat kota\n\n".
                    'Catatan: Untuk pengantaran ke Bandara Internasional YIA Kulon Progo dikenakan biaya operasional bahan bakar tambahan yang sangat terjangkau.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Fasilitas Lengkap Tanpa Biaya Tersembunyi',
                'slug' => 'fasilitas-lengkap-gratis',
                'type' => 'fasilitas',
                'badge' => 'Semua Termasuk',
                'icon' => 'sparkles',
                'summary' => 'Setiap unit motor dilengkapi helm SNI bersih, jas hujan tebal, dan phone holder holder HP.',
                'content' => "Kami memastikan perjalanan Anda aman dan nyaman dengan fasilitas cuma-cuma:\n\n".
                    "- 2 Helm SNI bersih dan wangi (tersedia model bogo atau standar)\n".
                    "- 2 Jas Hujan tebal (tipe setelan baju-celana dan ponco anti bocor)\n".
                    "- 1 Phone Holder kokoh terpasang di stang untuk navigasi Google Maps\n".
                    "- Kondisi bensin terisi awal\n".
                    '- Unit mobil sudah dilengkapi kabel audio bluetooth/aux, charger USB, dan pengharum kabin.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Garansi Kendaraan Prima & Bebas Mogok',
                'slug' => 'garansi-kendaraan-prima',
                'type' => 'keunggulan',
                'badge' => 'Jaminan 100%',
                'icon' => 'shield-check',
                'summary' => 'Semua armada menjalani inspeksi rutin sebelum diserahkan. Ada kendala? Kami ganti unit gratis!',
                'content' => "Keamanan dan kepuasan Anda adalah prioritas nomor satu kami:\n\n".
                    "1. Seluruh armada motor dan mobil diservis berkala di bengkel resmi (ganti oli, cek rem, ban, aki, suspensi).\n".
                    "2. Jika terjadi kendala mesin di jalan selama masa sewa normal, tim teknisi kami siap meluncur atau mengganti unit pengganti secara langsung tanpa biaya tambahan.\n".
                    '3. Layanan bantuan darurat jalan (Roadside Assistance) 24 jam via kontak admin kami.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($policies as $pol) {
            RentalPolicy::updateOrCreate(['slug' => $pol['slug']], $pol);
        }

        // 4. Rental FAQs
        $faqs = [
            [
                'question' => 'Berapa lama minimal durasi sewa kendaraan?',
                'answer' => 'Minimal sewa adalah 1 hari (dihitung 24 jam sejak waktu penyerahan unit). Anda juga bisa menyewa mingguan atau bulanan dengan harga paket yang jauh lebih hemat.',
                'category' => 'Umum',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah bisa sewa mobil lepas kunci tanpa sopir?',
                'answer' => 'Ya, kami melayani sewa mobil lepas kunci maupun dengan sopir. Untuk lepas kunci, diperlukan verifikasi identitas (SIM A aktif, e-KTP, tiket PP/hotel, dan 2 identitas pendukung).',
                'category' => 'Persyaratan',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah motor/mobil bisa diantar ke Stasiun atau Hotel saat kami tiba?',
                'answer' => 'Tentu bisa! Tim kami akan stand by menunggu kedatangan Anda di stasiun, bandara, atau mengantar ke lobi hotel tempat Anda menginap sesuai jam yang disepakati.',
                'category' => 'Pengantaran',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana sistem pembayaran dan apakah butuh uang muka (DP)?',
                'answer' => 'Untuk mengunci jadwal dan unit kendaraan, dibutuhkan DP booking mulai Rp 50.000 untuk motor dan Rp 100.000 untuk mobil via transfer bank atau QRIS. Sisa pelunasan dibayarkan saat serah terima unit di lokasi.',
                'category' => 'Pembayaran',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana jika kendaraan mengalami kendala atau ban bocor di jalan?',
                'answer' => 'Segera hubungi tim kami melalui hotline WhatsApp. Kami siap mengirimkan mekanik atau unit pengganti langsung ke lokasi Anda.',
                'category' => 'Umum',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah helm dan jas hujan sudah termasuk dalam harga sewa motor?',
                'answer' => 'Ya, sudah gratis 2 helm SNI bersih dan jas hujan berkualitas tanpa biaya tambahan.',
                'category' => 'Bensin & Fasilitas',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            RentalFaq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        // 5. Testimonials
        $testimonials = [
            [
                'customer_name' => 'Dimas Prasetyo & Istri',
                'customer_city' => 'Jakarta Selatan',
                'vehicle_rented' => 'Yamaha NMAX 155',
                'rating' => 5,
                'comment' => 'Pelayanan luar biasa cepat! NMAX diantar tepat waktu di Stasiun Tugu saat kami turun kereta. Motor masih baru banget, helm bersih gak bau sama sekali, ada holder hp jadi gampang liat peta ke Kaliurang. Pasti langganan lagi!',
                'is_published' => true,
            ],
            [
                'customer_name' => 'Keluarga Bpk. Hendrawan',
                'customer_city' => 'Surabaya',
                'vehicle_rented' => 'Toyota Innova Reborn Diesel',
                'rating' => 5,
                'comment' => 'Sewa Innova untuk liburan keluarga 4 hari keliling pantai Gunungkidul. Mesin dieselnya kuat banget nanjak, AC dingin dan mobil sangat terawat. Proses lepas kuncinya mudah dan amanah.',
                'is_published' => true,
            ],
            [
                'customer_name' => 'Nadia Amanda',
                'customer_city' => 'Bandung',
                'vehicle_rented' => 'Honda Scoopy Smart Key',
                'rating' => 5,
                'comment' => 'Scoopy-nya gemes banget warnanya, bersih dan wangi. Dikasih 2 helm retro bogo lucu buat foto-foto. Adminnya ramah dan responsif saat kami tanya rekomendasi spot kopi lokal.',
                'is_published' => true,
            ],
            [
                'customer_name' => 'Rizky Alamsyah (Tim Kantor)',
                'customer_city' => 'Semarang',
                'vehicle_rented' => 'Toyota Avanza Veloz 2024',
                'rating' => 5,
                'comment' => 'Sewa 2 unit Avanza untuk acara dinas kantor di Jogja. Pelayanan profesional, faktur kwitansi lengkap, mobil rapi dan serah terima sangat tepat waktu. Sangat recommended.',
                'is_published' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['customer_name' => $t['customer_name']], $t);
        }

        // 6. Sample Bookings
        $vario = Vehicle::where('slug', 'honda-vario-160-abs')->first();
        $avanza = Vehicle::where('slug', 'toyota-all-new-avanza-2024')->first();

        if ($vario) {
            Booking::updateOrCreate(
                ['booking_code' => 'BK-VR160-01'],
                [
                    'vehicle_id' => $vario->id,
                    'customer_name' => 'Aditya Pratama',
                    'customer_phone' => '081288991234',
                    'customer_email' => 'aditya@gmail.com',
                    'id_card_number' => '3276012809930001',
                    'rental_type' => 'lepas_kunci',
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addDays(2)->toDateString(),
                    'total_days' => 2,
                    'daily_price' => $vario->price_per_day,
                    'total_price' => $vario->price_per_day * 2,
                    'pickup_location' => 'Stasiun Tugu',
                    'delivery_address' => 'Pintu Barat Stasiun Tugu, jam 08.00 pagi',
                    'notes' => 'Tolong sediakan helm ukuran L dan M.',
                    'status' => 'confirmed',
                ]
            );
        }

        if ($avanza) {
            Booking::updateOrCreate(
                ['booking_code' => 'BK-AVZ-02'],
                [
                    'vehicle_id' => $avanza->id,
                    'customer_name' => 'Siti Nurhaliza',
                    'customer_phone' => '085712345678',
                    'customer_email' => 'siti.nur@gmail.com',
                    'id_card_number' => '3171054308890002',
                    'rental_type' => 'dengan_sopir',
                    'start_date' => now()->addDays(1)->toDateString(),
                    'end_date' => now()->addDays(3)->toDateString(),
                    'total_days' => 2,
                    'daily_price' => $avanza->price_per_day,
                    'total_price' => ($avanza->price_per_day + 150000) * 2, // plus driver fee
                    'pickup_location' => 'Hotel / Homestay',
                    'delivery_address' => 'Hotel Tentrem Yogyakarta, Kamar 412',
                    'notes' => 'Perjalanan wisata keluarga dengan anak kecil.',
                    'status' => 'pending',
                ]
            );
        }
    }
}
