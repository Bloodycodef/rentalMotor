export type VehicleType = "motor" | "mobil";
export type TransmissionType = "matic" | "manual";

export interface Vehicle {
  id: string;
  name: string;
  slug: string;
  type: VehicleType;
  brand: string;
  modelYear: number;
  transmission: TransmissionType;
  fuelType: string;
  engineCapacity: string;
  capacity: number;
  pricePerDay: number;
  pricePerWeek: number;
  pricePerMonth: number;
  thumbnail: string;
  images: string[];
  features: string[];
  facilitiesIncluded: string[];
  description: string;
  rentalRequirements: string;
  isFeatured: boolean;
  rating: number;
  reviewCount: number;
}

export interface RentalFaq {
  id: string;
  question: string;
  answer: string;
  category: string;
}

export interface Testimonial {
  id: string;
  customerName: string;
  customerCity: string;
  vehicleRented: string;
  rating: number;
  comment: string;
}

export const WHATSAPP_NUMBER = "6281234567890";
export const WHATSAPP_DISPLAY = "0812-3456-7890";

export function formatRupiah(amount: number): string {
  return "Rp " + amount.toLocaleString("id-ID");
}

export function buildWhatsAppLink(message: string): string {
  return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
}

export const vehicles: Vehicle[] = [
  {
    id: "1",
    name: "Honda Vario 160 ABS",
    slug: "honda-vario-160-abs",
    type: "motor",
    brand: "Honda",
    modelYear: 2024,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "160 cc",
    capacity: 2,
    pricePerDay: 95000,
    pricePerWeek: 600000,
    pricePerMonth: 2200000,
    thumbnail:
      "https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80",
    images: [
      "https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80",
    ],
    features: [
      "Smart Key / Keyless",
      "Sistem Rem ABS",
      "USB Charger Port",
      "Bagasi Luas 18 Liter",
      "Lampu Full LED",
    ],
    facilitiesIncluded: [
      "2 Helm SNI Bersih",
      "2 Jas Hujan Tebal",
      "Phone Holder Stang",
      "BBM Awal",
    ],
    description:
      "Honda Vario 160 keluaran terbaru dengan mesin eSP+ bertenaga dan sangat irit. Dilengkapi fitur pengereman ABS untuk keamanan maksimal serta port charger HP selama perjalanan.",
    rentalRequirements: "Wajib e-KTP asli dan SIM C aktif.",
    isFeatured: true,
    rating: 4.9,
    reviewCount: 48,
  },
  {
    id: "2",
    name: "Yamaha NMAX 155 Connected",
    slug: "yamaha-nmax-155-connected",
    type: "motor",
    brand: "Yamaha",
    modelYear: 2024,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "155 cc",
    capacity: 2,
    pricePerDay: 120000,
    pricePerWeek: 750000,
    pricePerMonth: 2700000,
    thumbnail:
      "https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80",
    images: [
      "https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80",
    ],
    features: [
      "Y-Connect Navigation",
      "Traction Control System (TCS)",
      "Bagasi Super Luas 24L",
      "Jok Nyaman untuk Touring",
    ],
    facilitiesIncluded: [
      "2 Helm SNI Standar Touring",
      "2 Jas Hujan Setelan",
      "Phone Holder Waterproof",
    ],
    description:
      "Maxi scooter paling populer untuk keliling kota dan destinasi wisata perbukitan. Posisi riding sangat nyaman dan tidak cepat lelah untuk perjalanan jarak jauh.",
    rentalRequirements: "e-KTP dan SIM C aktif.",
    isFeatured: true,
    rating: 5.0,
    reviewCount: 74,
  },
  {
    id: "3",
    name: "Honda Scoopy Prestige Smart Key",
    slug: "honda-scoopy-prestige-smart-key",
    type: "motor",
    brand: "Honda",
    modelYear: 2023,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "110 cc",
    capacity: 2,
    pricePerDay: 85000,
    pricePerWeek: 520000,
    pricePerMonth: 1900000,
    thumbnail:
      "https://images.unsplash.com/photo-1571188654248-7a89213915f7?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Desain Retro Modern",
      "Smart Key System",
      "USB Power Charger",
      "Idling Stop System (ISS)",
    ],
    facilitiesIncluded: [
      "2 Helm Bogo Stylish",
      "2 Jas Hujan",
      "Phone Holder",
    ],
    description:
      "Motor matic retro favorit anak muda dan wisatawan. Ringan, lincah bermanuver di jalanan kota, dan sangat estetik untuk foto liburan.",
    rentalRequirements: "e-KTP dan SIM C.",
    isFeatured: true,
    rating: 4.9,
    reviewCount: 52,
  },
  {
    id: "4",
    name: "Honda BeAT eSP Deluxe",
    slug: "honda-beat-esp-deluxe",
    type: "motor",
    brand: "Honda",
    modelYear: 2024,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "110 cc",
    capacity: 2,
    pricePerDay: 75000,
    pricePerWeek: 450000,
    pricePerMonth: 1700000,
    thumbnail:
      "https://images.unsplash.com/photo-1508974239320-0a029497e820?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Sangat Hemat BBM (60+ km/L)",
      "Ramping & Gesit",
      "Combi Brake System (CBS)",
      "Power Outlet",
    ],
    facilitiesIncluded: ["2 Helm SNI", "Jas Hujan", "Phone Holder"],
    description:
      "Pilihan sewa paling ekonomis dan hemat bensin. Cocok untuk backpacker, mahasiswa, atau keliling spot kuliner kota tanpa takut macet.",
    rentalRequirements: "e-KTP dan SIM C.",
    isFeatured: false,
    rating: 4.8,
    reviewCount: 39,
  },
  {
    id: "5",
    name: "Vespa Primavera 150 i-Get ABS",
    slug: "vespa-primavera-150-i-get-abs",
    type: "motor",
    brand: "Vespa",
    modelYear: 2023,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "150 cc",
    capacity: 2,
    pricePerDay: 220000,
    pricePerWeek: 1400000,
    pricePerMonth: 4800000,
    thumbnail:
      "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Iconic Italian Design",
      "Mesin i-Get Halus & Bertenaga",
      "Rem ABS Depan",
      "LED Headlamp & Taillight",
    ],
    facilitiesIncluded: [
      "2 Helm Vespa Retro Eksklusif",
      "Jas Hujan Premium",
      "Phone Holder",
    ],
    description:
      "Rasakan pengalaman berkendara penuh gaya dengan Vespa Primavera asli. Sangat cocok untuk sesi foto prewedding, jalan santai senja, atau konten media sosial.",
    rentalRequirements:
      "e-KTP + Paspor / Kartu Pegawai + SIM C aktif + Deposit jaminan.",
    isFeatured: true,
    rating: 5.0,
    reviewCount: 28,
  },
  {
    id: "6",
    name: "Toyota All New Avanza 2024",
    slug: "toyota-all-new-avanza-2024",
    type: "mobil",
    brand: "Toyota",
    modelYear: 2024,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "1500 cc",
    capacity: 7,
    pricePerDay: 350000,
    pricePerWeek: 2200000,
    pricePerMonth: 7500000,
    thumbnail:
      "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80",
    images: [
      "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80",
    ],
    features: [
      "7-Seater Nyaman",
      "AC Double Blower Dingin",
      "Head Unit Touchscreen Bluetooth",
      "Hill Start Assist",
      "Kamera Parkir Mundur",
    ],
    facilitiesIncluded: [
      "Unit Bersih Wangi",
      "Bisa Lepas Kunci atau dengan Sopir",
      "Kabel Charger Multifungsi",
    ],
    description:
      "Mobil MPV keluarga sejuta umat generasi terbaru berpenggerak roda depan (FWD) yang jauh lebih nyaman dan senyap. Ruang kabin luas muat hingga 7 penumpang dengan koper.",
    rentalRequirements: "e-KTP, SIM A, Tiket Transportasi PP / Reservasi Hotel.",
    isFeatured: true,
    rating: 4.9,
    reviewCount: 65,
  },
  {
    id: "7",
    name: "Mitsubishi Xpander Ultimate",
    slug: "mitsubishi-xpander-ultimate",
    type: "mobil",
    brand: "Mitsubishi",
    modelYear: 2023,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "1500 cc",
    capacity: 7,
    pricePerDay: 400000,
    pricePerWeek: 2500000,
    pricePerMonth: 8500000,
    thumbnail:
      "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Ground Clearance Tinggi (220mm)",
      "Suspensi Paling Empuk di Kelasnya",
      "Electric Parking Brake + Brake Hold",
      "Cruise Control",
    ],
    facilitiesIncluded: [
      "Unit Steril & Full AC Dingin",
      "Payung Mobil",
      "P3K & Perlengkapan Darurat",
    ],
    description:
      "Pilihan utama keluarga yang mengutamakan kenyamanan suspensi lembut dan kedap suara. Sangat handal menjelajahi wisata alam pantai maupun pegunungan.",
    rentalRequirements: "e-KTP, SIM A aktif, tiket PP.",
    isFeatured: true,
    rating: 5.0,
    reviewCount: 44,
  },
  {
    id: "8",
    name: "Toyota Innova Reborn 2.4 Diesel",
    slug: "toyota-innova-reborn-diesel",
    type: "mobil",
    brand: "Toyota",
    modelYear: 2023,
    transmission: "matic",
    fuelType: "Diesel",
    engineCapacity: "2400 cc",
    capacity: 7,
    pricePerDay: 550000,
    pricePerWeek: 3500000,
    pricePerMonth: 12500000,
    thumbnail:
      "https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Mesin Diesel 2GD Bertenaga & Irit",
      "Kabin Ekstra Senyap & Luas",
      "Suspensi Tangguh Segala Medan",
      "AC Dingin Merata Tiga Baris",
    ],
    facilitiesIncluded: [
      "Unit Full Servis Dealer Resmi",
      "Charger HP Cepat",
      "Air Mineral",
    ],
    description:
      "Mobil premium keluarga dan dinas terbaik di Indonesia. Torsi mesin diesel yang melimpah membuat tanjakan curam di tempat wisata terasa ringan.",
    rentalRequirements: "e-KTP, SIM A, identitas penjamin kedua.",
    isFeatured: true,
    rating: 5.0,
    reviewCount: 83,
  },
  {
    id: "9",
    name: "Honda Brio RS Automatic",
    slug: "honda-brio-rs-automatic",
    type: "mobil",
    brand: "Honda",
    modelYear: 2024,
    transmission: "matic",
    fuelType: "Bensin",
    engineCapacity: "1200 cc",
    capacity: 5,
    pricePerDay: 300000,
    pricePerWeek: 1900000,
    pricePerMonth: 6500000,
    thumbnail:
      "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "City Car Ramping & Mudah Parkir",
      "Tarikan Responsif i-VTEC",
      "Sangat Hemat BBM",
      "Audio Berkualitas",
    ],
    facilitiesIncluded: [
      "AC Dingin Menggigil",
      "Kabel Audio Aux & Bluetooth",
      "Phone Holder Dashboard",
    ],
    description:
      "City car terlaris yang lincah dan sangat gampang diparkir di gang atau tempat wisata ramai. Pilihan ideal untuk pasangan atau rombongan kecil 2-4 orang.",
    rentalRequirements: "e-KTP dan SIM A aktif.",
    isFeatured: false,
    rating: 4.9,
    reviewCount: 36,
  },
  {
    id: "10",
    name: "Toyota Hiace Commuter 15 Seat",
    slug: "toyota-hiace-commuter-15-seat",
    type: "mobil",
    brand: "Toyota",
    modelYear: 2023,
    transmission: "manual",
    fuelType: "Diesel",
    engineCapacity: "2500 cc",
    capacity: 15,
    pricePerDay: 1100000,
    pricePerWeek: 7000000,
    pricePerMonth: 25000000,
    thumbnail:
      "https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80",
    images: [],
    features: [
      "Kapasitas 15 Penumpang",
      "Paket Sewa Sudah Termasuk Driver Berpengalaman",
      "AC Ducting Tiap Baris Kursi",
      "Reclining Seat",
    ],
    facilitiesIncluded: [
      "Driver Profesional & Ramah Wisata",
      "BBM Opsional / All-In",
      "Unit Full Hiburan Musik",
    ],
    description:
      "Kendaraan microbus terbaik untuk rombongan kantor, wisata keluarga besar, study tour, atau ziarah. Sangat lega, nyaman, dan dikemudikan driver berpengalaman.",
    rentalRequirements: "Reservasi minimal H-2, mencantumkan rute perjalanan.",
    isFeatured: false,
    rating: 4.9,
    reviewCount: 29,
  },
];

export const faqs: RentalFaq[] = [
  {
    id: "1",
    question: "Berapa lama minimal durasi sewa kendaraan?",
    answer:
      "Minimal sewa adalah 1 hari (dihitung 24 jam sejak waktu penyerahan unit). Anda juga bisa menyewa mingguan atau bulanan dengan harga paket yang jauh lebih hemat.",
    category: "Umum",
  },
  {
    id: "2",
    question: "Apakah bisa sewa mobil lepas kunci tanpa sopir?",
    answer:
      "Ya, kami melayani sewa mobil lepas kunci maupun dengan sopir. Untuk lepas kunci, diperlukan verifikasi identitas (SIM A aktif, e-KTP, tiket PP/hotel, dan 2 identitas pendukung).",
    category: "Persyaratan",
  },
  {
    id: "3",
    question: "Apakah motor/mobil bisa diantar ke Stasiun atau Hotel saat kami tiba?",
    answer:
      "Tentu bisa! Tim kami akan stand by menunggu kedatangan Anda di stasiun, bandara, atau mengantar ke lobi hotel tempat Anda menginap sesuai jam yang disepakati.",
    category: "Pengantaran",
  },
  {
    id: "4",
    question: "Bagaimana sistem pembayaran dan apakah butuh uang muka (DP)?",
    answer:
      "Untuk mengunci jadwal dan unit kendaraan, dibutuhkan DP booking mulai Rp 50.000 untuk motor dan Rp 100.000 untuk mobil via transfer bank atau QRIS. Sisa pelunasan dibayarkan saat serah terima unit di lokasi.",
    category: "Pembayaran",
  },
  {
    id: "5",
    question: "Bagaimana jika kendaraan mengalami kendala atau ban bocor di jalan?",
    answer:
      "Segera hubungi tim kami melalui hotline WhatsApp. Kami siap mengirimkan mekanik atau unit pengganti langsung ke lokasi Anda.",
    category: "Umum",
  },
  {
    id: "6",
    question: "Apakah helm dan jas hujan sudah termasuk dalam harga sewa motor?",
    answer:
      "Ya, sudah gratis 2 helm SNI bersih dan jas hujan berkualitas tanpa biaya tambahan.",
    category: "Bensin & Fasilitas",
  },
];

export const testimonials: Testimonial[] = [
  {
    id: "1",
    customerName: "Dimas Prasetyo & Istri",
    customerCity: "Jakarta Selatan",
    vehicleRented: "Yamaha NMAX 155",
    rating: 5,
    comment:
      "Pelayanan luar biasa cepat! NMAX diantar tepat waktu di Stasiun Tugu saat kami turun kereta. Motor masih baru banget, helm bersih gak bau sama sekali, ada holder hp jadi gampang liat peta ke Kaliurang. Pasti langganan lagi!",
  },
  {
    id: "2",
    customerName: "Keluarga Bpk. Hendrawan",
    customerCity: "Surabaya",
    vehicleRented: "Toyota Innova Reborn Diesel",
    rating: 5,
    comment:
      "Sewa Innova untuk liburan keluarga 4 hari keliling pantai Gunungkidul. Mesin dieselnya kuat banget nanjak, AC dingin dan mobil sangat terawat. Proses lepas kuncinya mudah dan amanah.",
  },
  {
    id: "3",
    customerName: "Nadia Amanda",
    customerCity: "Bandung",
    vehicleRented: "Honda Scoopy Smart Key",
    rating: 5,
    comment:
      "Scoopy-nya gemes banget warnanya, bersih dan wangi. Dikasih 2 helm retro bogo lucu buat foto-foto. Adminnya ramah dan responsif saat kami tanya rekomendasi spot kopi lokal.",
  },
  {
    id: "4",
    customerName: "Rizky Alamsyah (Tim Kantor)",
    customerCity: "Semarang",
    vehicleRented: "Toyota Avanza Veloz 2024",
    rating: 5,
    comment:
      "Sewa 2 unit Avanza untuk acara dinas kantor di Jogja. Pelayanan profesional, faktur kwitansi lengkap, mobil rapi dan serah terima sangat tepat waktu. Sangat recommended.",
  },
];
