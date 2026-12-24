"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
import {
  CheckCircle2,
  Clock,
  MapPin,
  Search,
  ShieldCheck,
  Zap,
} from "lucide-react";
import {
  buildWhatsAppLink,
  faqs,
  formatRupiah,
  testimonials,
  vehicles,
} from "@/data/rentalData";
import { VehicleCard } from "@/components/VehicleCard";

export function HomeClient() {
  const router = useRouter();

  // Quick search form
  const [searchType, setSearchType] = useState<"motor" | "mobil">("motor");
  const [searchTransmission, setSearchTransmission] = useState("");
  const [searchQuery, setSearchQuery] = useState("");

  // Fleet filter tab
  const [fleetTab, setFleetTab] = useState<"all" | "motor" | "mobil">("all");

  // Calculator state
  const [calcVehicleId, setCalcVehicleId] = useState<string>(vehicles[0].id);
  const [calcDays, setCalcDays] = useState<number>(1);
  const [calcDriver, setCalcDriver] = useState<boolean>(false);

  // FAQ Accordion state
  const [openFaqIndex, setOpenFaqIndex] = useState<number | null>(0);

  const handleQuickSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const params = new URLSearchParams();
    if (searchType) params.set("type", searchType);
    if (searchTransmission) params.set("transmission", searchTransmission);
    if (searchQuery.trim()) params.set("q", searchQuery.trim());
    router.push(`/kendaraan?${params.toString()}`);
  };

  const displayedVehicles = vehicles
    .filter((v) => fleetTab === "all" || v.type === fleetTab)
    .slice(0, 9);

  const selectedCalcVehicle =
    vehicles.find((v) => v.id === calcVehicleId) ?? vehicles[0];
  const isMobilCalc = selectedCalcVehicle.type === "mobil";
  const effectiveDriver = isMobilCalc && calcDriver;
  const driverFeePerDay = effectiveDriver ? 150000 : 0;
  const totalCalcPrice =
    (selectedCalcVehicle.pricePerDay + driverFeePerDay) * Math.max(1, calcDays);

  const waInfoUrl = buildWhatsAppLink(
    "Halo Admin, saya ingin tanya syarat dan info rental"
  );

  return (
    <>
      {/* HERO SECTION */}
      <section className="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-emerald-950 text-white pt-12 pb-24 lg:pt-20 lg:pb-32">
        <div className="absolute inset-0 opacity-15 pointer-events-none">
          <div className="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500 rounded-full blur-3xl" />
          <div className="absolute top-1/2 -right-24 w-96 h-96 bg-teal-500 rounded-full blur-3xl" />
        </div>

        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            {/* Left Column: Headline & Info */}
            <div className="lg:col-span-7 space-y-6 text-center lg:text-left">
              <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs sm:text-sm font-semibold backdrop-blur-md">
                <span className="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse" />
                <span>Sewa Mudah • Gratis Antar Jemput Stasiun &amp; Hotel</span>
              </div>

              <h1 className="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black tracking-tight leading-[1.15]">
                Rental Motor &amp; Mobil{" "}
                <br className="hidden sm:inline" />
                <span className="bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-200 bg-clip-text text-transparent">
                  Terbaik, Terawat, &amp; Murah
                </span>
              </h1>

              <p className="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                Jelajahi setiap sudut kota dan destinasi wisata dengan armada
                tahun muda. Syarat praktis tanpa ribet, bebas mogok, lengkap
                dengan helm &amp; jas hujan gratis.
              </p>

              {/* Trust Stats Pills */}
              <div className="grid grid-cols-3 gap-3 sm:gap-4 max-w-lg mx-auto lg:mx-0 pt-2">
                <div className="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                  <p className="text-xl sm:text-2xl font-black text-emerald-400">
                    50+ Unit
                  </p>
                  <p className="text-[11px] sm:text-xs text-slate-300 font-medium">
                    Motor &amp; Mobil
                  </p>
                </div>
                <div className="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                  <p className="text-xl sm:text-2xl font-black text-emerald-400">
                    4.9 ★
                  </p>
                  <p className="text-[11px] sm:text-xs text-slate-300 font-medium">
                    400+ Ulasan
                  </p>
                </div>
                <div className="bg-white/5 backdrop-blur-md rounded-2xl p-3 border border-white/10 text-center">
                  <p className="text-xl sm:text-2xl font-black text-emerald-400">
                    100%
                  </p>
                  <p className="text-[11px] sm:text-xs text-slate-300 font-medium">
                    Jaminan Prima
                  </p>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                <a
                  href="#katalog"
                  className="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 transition active:scale-95 inline-flex items-center gap-2"
                >
                  <span>Lihat Katalog Kendaraan</span>
                </a>
                <Link
                  href="/informasi-rental"
                  className="px-6 py-3.5 bg-white/10 hover:bg-white/15 text-white font-semibold rounded-xl border border-white/20 transition backdrop-blur-md inline-flex items-center gap-2"
                >
                  <span>Pelajari Syarat &amp; Prosedur</span>
                </Link>
              </div>
            </div>

            {/* Right Column: Quick Booking Search Box */}
            <div className="lg:col-span-5">
              <div className="bg-white text-slate-900 rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-100">
                <div className="flex items-center justify-between pb-4 border-b border-slate-100">
                  <div>
                    <span className="text-xs font-bold text-emerald-600 uppercase tracking-wider">
                      Booking Cepat
                    </span>
                    <h3 className="text-xl font-extrabold text-slate-900">
                      Cari Kendaraan Anda
                    </h3>
                  </div>
                  <span className="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    Unit Tersedia
                  </span>
                </div>

                <form onSubmit={handleQuickSearch} className="mt-5 space-y-4">
                  {/* Type selection */}
                  <div>
                    <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                      Tipe Kendaraan
                    </label>
                    <div className="grid grid-cols-2 gap-3">
                      <label
                        className={`flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition ${
                          searchType === "motor"
                            ? "border-emerald-600 bg-emerald-50/50"
                            : "border-slate-200 hover:border-emerald-500"
                        }`}
                      >
                        <input
                          type="radio"
                          name="type"
                          value="motor"
                          checked={searchType === "motor"}
                          onChange={() => setSearchType("motor")}
                          className="text-emerald-600 focus:ring-emerald-500"
                        />
                        <span className="text-sm font-bold text-slate-800">
                          Motor
                        </span>
                      </label>
                      <label
                        className={`flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition ${
                          searchType === "mobil"
                            ? "border-emerald-600 bg-emerald-50/50"
                            : "border-slate-200 hover:border-emerald-500"
                        }`}
                      >
                        <input
                          type="radio"
                          name="type"
                          value="mobil"
                          checked={searchType === "mobil"}
                          onChange={() => setSearchType("mobil")}
                          className="text-emerald-600 focus:ring-emerald-500"
                        />
                        <span className="text-sm font-bold text-slate-800">
                          Mobil
                        </span>
                      </label>
                    </div>
                  </div>

                  {/* Transmission */}
                  <div>
                    <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                      Transmisi
                    </label>
                    <select
                      value={searchTransmission}
                      onChange={(e) => setSearchTransmission(e.target.value)}
                      className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                      <option value="">
                        Semua Transmisi (Matic &amp; Manual)
                      </option>
                      <option value="matic">Matic / Otomatis</option>
                      <option value="manual">Manual</option>
                    </select>
                  </div>

                  {/* Brand / Keyword */}
                  <div>
                    <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                      Nama Kendaraan / Brand
                    </label>
                    <div className="relative">
                      <input
                        type="text"
                        value={searchQuery}
                        onChange={(e) => setSearchQuery(e.target.value)}
                        placeholder="Contoh: Vario, NMAX, Avanza, Innova..."
                        className="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                      />
                      <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" />
                    </div>
                  </div>

                  <button
                    type="submit"
                    className="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/30 transition text-sm flex items-center justify-center gap-2"
                  >
                    <Search className="w-4 h-4" />
                    <span>Cari &amp; Cek Ketersediaan</span>
                  </button>
                </form>

                <div className="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                  <span>Konfirmasi Kilat via WhatsApp</span>
                  <span>Tanpa Biaya Tersembunyi</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* KEY ADVANTAGES PILLARS */}
      <section className="py-12 bg-white border-b border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div className="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
              <div className="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition">
                <CheckCircle2 className="w-6 h-6" />
              </div>
              <div>
                <h4 className="font-bold text-slate-900 text-sm">
                  Syarat Mudah &amp; Cepat
                </h4>
                <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                  Cukup e-KTP dan SIM aktif. Proses verifikasi dokumen hanya 5
                  menit.
                </p>
              </div>
            </div>

            <div className="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
              <div className="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-teal-600 group-hover:text-white transition">
                <MapPin className="w-6 h-6" />
              </div>
              <div>
                <h4 className="font-bold text-slate-900 text-sm">
                  Gratis Antar Stasiun &amp; Hotel
                </h4>
                <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                  Unit langsung diantar ke Stasiun Tugu, Lempuyangan, atau lobi
                  penginapan Anda.
                </p>
              </div>
            </div>

            <div className="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
              <div className="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-amber-600 group-hover:text-white transition">
                <Zap className="w-6 h-6" />
              </div>
              <div>
                <h4 className="font-bold text-slate-900 text-sm">
                  Unit Muda &amp; Bebas Mogok
                </h4>
                <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                  Keluaran 2023-2024, diservis bengkel resmi berkala. Ada
                  kendala? Ganti unit gratis!
                </p>
              </div>
            </div>

            <div className="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-200/80 transition group">
              <div className="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition">
                <Clock className="w-6 h-6" />
              </div>
              <div>
                <h4 className="font-bold text-slate-900 text-sm">
                  Layanan Siap 24 Jam
                </h4>
                <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                  Admin WhatsApp fast response, bantuan darurat jalanan non-stop
                  24/7.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* VEHICLES FLEET CATALOG */}
      <section id="katalog" className="py-16 sm:py-20 bg-slate-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
              <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
                Katalog Armada Rental
              </span>
              <h2 className="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-1">
                Pilihan Motor &amp; Mobil Terfavorit
              </h2>
              <p className="text-sm text-slate-500 mt-2 max-w-xl">
                Semua kendaraan sudah melalui inspeksi kelayakan jalan, bersih,
                wangi, dan lengkap dengan perlengkapan berkendara.
              </p>
            </div>

            {/* Tabs switcher */}
            <div className="inline-flex p-1.5 bg-slate-200/80 rounded-2xl self-start md:self-auto">
              {(["all", "motor", "mobil"] as const).map((tab) => (
                <button
                  key={tab}
                  type="button"
                  onClick={() => setFleetTab(tab)}
                  className={`px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition ${
                    fleetTab === tab
                      ? "bg-white text-slate-900 shadow-sm"
                      : "text-slate-600 hover:text-slate-900"
                  }`}
                >
                  {tab === "all"
                    ? "Semua Unit"
                    : tab === "motor"
                    ? "Motor"
                    : "Mobil"}
                </button>
              ))}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {displayedVehicles.map((vehicle) => (
              <VehicleCard key={vehicle.id} vehicle={vehicle} />
            ))}
          </div>

          <div className="text-center mt-12">
            <Link
              href="/kendaraan"
              className="inline-flex items-center gap-2 px-8 py-3.5 bg-white hover:bg-slate-100 text-slate-800 font-bold rounded-2xl border border-slate-300 shadow-sm transition"
            >
              <span>Lihat Seluruh Armada Kendaraan ({vehicles.length} Unit)</span>
              <span>&rarr;</span>
            </Link>
          </div>
        </div>
      </section>

      {/* INFORMASI MENGENAI RENTAL */}
      <section className="py-16 sm:py-24 bg-white border-y border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center max-w-3xl mx-auto mb-16">
            <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
              Panduan Lengkap
            </span>
            <h2 className="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2">
              Informasi Mengenai Rental Motor &amp; Mobil
            </h2>
            <p className="text-base text-slate-600 mt-3">
              Kami berkomitmen memberikan pengalaman rental yang transparan,
              amanah, dan tanpa syarat yang menyulitkan.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div className="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
              <div className="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg mb-4">
                01
              </div>
              <span className="text-xs font-bold text-rose-600 uppercase tracking-wider">
                Persyaratan
              </span>
              <h3 className="text-lg font-bold text-slate-900 mt-1 mb-2">
                Syarat Sewa Mudah
              </h3>
              <p className="text-xs text-slate-600 leading-relaxed mb-4">
                Cukup sediakan e-KTP asli, SIM C/A aktif, dan tiket PP / bukti
                hotel. Tanpa jaminan uang tunai yang berlebihan.
              </p>
              <Link
                href="/informasi-rental#syarat"
                className="text-xs font-bold text-emerald-600 hover:underline inline-flex items-center gap-1"
              >
                <span>Baca Syarat Lengkap &rarr;</span>
              </Link>
            </div>

            <div className="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
              <div className="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg mb-4">
                02
              </div>
              <span className="text-xs font-bold text-teal-600 uppercase tracking-wider">
                Prosedur
              </span>
              <h3 className="text-lg font-bold text-slate-900 mt-1 mb-2">
                4 Langkah Booking
              </h3>
              <p className="text-xs text-slate-600 leading-relaxed mb-4">
                Pilih unit di web &rarr; Kirim dokumen via WA &rarr; Bayar DP
                booking &rarr; Unit diantar tepat waktu ke lokasi Anda.
              </p>
              <Link
                href="/informasi-rental#prosedur"
                className="text-xs font-bold text-emerald-600 hover:underline inline-flex items-center gap-1"
              >
                <span>Lihat Alur Pemesanan &rarr;</span>
              </Link>
            </div>

            <div className="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
              <div className="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg mb-4">
                03
              </div>
              <span className="text-xs font-bold text-blue-600 uppercase tracking-wider">
                Pengantaran
              </span>
              <h3 className="text-lg font-bold text-slate-900 mt-1 mb-2">
                Gratis Antar Jemput
              </h3>
              <p className="text-xs text-slate-600 leading-relaxed mb-4">
                Melayani antar-jemput gratis di Stasiun Tugu, Stasiun
                Lempuyangan, dan hotel/homestay di pusat kota.
              </p>
              <Link
                href="/informasi-rental#antar-jemput"
                className="text-xs font-bold text-emerald-600 hover:underline inline-flex items-center gap-1"
              >
                <span>Titik Pengantaran &rarr;</span>
              </Link>
            </div>

            <div className="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition">
              <div className="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg mb-4">
                <ShieldCheck className="w-6 h-6" />
              </div>
              <span className="text-xs font-bold text-amber-600 uppercase tracking-wider">
                Garansi
              </span>
              <h3 className="text-lg font-bold text-slate-900 mt-1 mb-2">
                Bebas Mogok &amp; Terawat
              </h3>
              <p className="text-xs text-slate-600 leading-relaxed mb-4">
                Gratis 2 helm SNI bersih, jas hujan, phone holder. Garansi ganti
                unit langsung jika ada kendala di jalan.
              </p>
              <Link
                href="/informasi-rental#fasilitas"
                className="text-xs font-bold text-emerald-600 hover:underline inline-flex items-center gap-1"
              >
                <span>Daftar Fasilitas &rarr;</span>
              </Link>
            </div>
          </div>

          <div className="mt-12 bg-gradient-to-r from-slate-900 to-emerald-950 text-white rounded-3xl p-8 sm:p-10 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
            <div className="space-y-2 text-center md:text-left">
              <h4 className="text-xl sm:text-2xl font-black">
                Butuh Bantuan atau Pertanyaan Khusus?
              </h4>
              <p className="text-sm text-slate-300 max-w-xl">
                Konsultasikan rute wisata, pemilihan motor/mobil yang cocok, atau
                tanyakan ketersediaan tanggal langsung kepada admin kami.
              </p>
            </div>
            <div className="flex flex-wrap items-center gap-3 shrink-0">
              <a
                href={waInfoUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg transition active:scale-95 text-sm"
              >
                Chat WhatsApp Admin
              </a>
              <Link
                href="/informasi-rental"
                className="px-5 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/20 transition text-sm"
              >
                Halaman Informasi Lengkap
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* LIVE RENTAL COST CALCULATOR */}
      <section className="py-16 sm:py-20 bg-slate-50">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xl">
            <div className="text-center max-w-xl mx-auto mb-8">
              <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
                Kalkulator Tarif
              </span>
              <h3 className="text-2xl font-extrabold text-slate-900 mt-1">
                Hitung Estimasi Biaya Sewa
              </h3>
              <p className="text-xs sm:text-sm text-slate-500 mt-1">
                Pilih kendaraan dan tentukan durasi sewa untuk melihat total
                biaya secara langsung.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
              <div className="space-y-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Pilih Armada Kendaraan
                  </label>
                  <select
                    value={calcVehicleId}
                    onChange={(e) => setCalcVehicleId(e.target.value)}
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
                  >
                    {vehicles.map((v) => (
                      <option key={v.id} value={v.id}>
                        [{v.type === "motor" ? "Motor" : "Mobil"}] {v.name} —{" "}
                        {formatRupiah(v.pricePerDay)}/hari
                      </option>
                    ))}
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Durasi Sewa (Hari)
                  </label>
                  <div className="flex items-center gap-3">
                    <button
                      type="button"
                      onClick={() => setCalcDays((d) => Math.max(1, d - 1))}
                      className="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-lg text-slate-700 flex items-center justify-center transition"
                    >
                      -
                    </button>
                    <input
                      type="number"
                      min={1}
                      max={30}
                      value={calcDays}
                      onChange={(e) =>
                        setCalcDays(Math.max(1, parseInt(e.target.value) || 1))
                      }
                      className="w-full text-center py-2.5 border border-slate-200 rounded-xl font-bold text-base focus:ring-2 focus:ring-emerald-500 outline-none"
                    />
                    <button
                      type="button"
                      onClick={() => setCalcDays((d) => Math.min(30, d + 1))}
                      className="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-lg text-slate-700 flex items-center justify-center transition"
                    >
                      +
                    </button>
                  </div>
                </div>

                {isMobilCalc && (
                  <div className="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
                    <label className="flex items-center gap-3 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={calcDriver}
                        onChange={(e) => setCalcDriver(e.target.checked)}
                        className="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4"
                      />
                      <div>
                        <span className="text-xs font-bold text-slate-800 block">
                          Sertakan Sopir / Driver Profesional
                        </span>
                        <span className="text-[11px] text-slate-500">
                          + Rp 150.000 / hari (Khusus Mobil)
                        </span>
                      </div>
                    </label>
                  </div>
                )}
              </div>

              {/* Result Panel */}
              <div className="bg-gradient-to-br from-slate-900 to-emerald-950 text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between shadow-lg">
                <div>
                  <span className="text-xs font-semibold text-emerald-400 uppercase tracking-wider">
                    Ringkasan Estimasi
                  </span>
                  <div className="mt-4 space-y-2 text-sm border-b border-white/10 pb-4">
                    <div className="flex justify-between text-slate-300">
                      <span>Tarif Harian Dasar</span>
                      <span className="font-bold text-white">
                        {formatRupiah(selectedCalcVehicle.pricePerDay)}
                      </span>
                    </div>
                    <div className="flex justify-between text-slate-300">
                      <span>Lama Sewa</span>
                      <span className="font-bold text-white">
                        {calcDays} Hari
                      </span>
                    </div>
                    {isMobilCalc && (
                      <div className="flex justify-between text-slate-300">
                        <span>Biaya Driver</span>
                        <span className="font-bold text-white">
                          {formatRupiah(driverFeePerDay * calcDays)}
                        </span>
                      </div>
                    )}
                  </div>
                </div>

                <div className="pt-6">
                  <span className="text-xs text-slate-400 block font-medium">
                    Total Estimasi Biaya
                  </span>
                  <p className="text-3xl font-black text-emerald-400 my-1">
                    {formatRupiah(totalCalcPrice)}
                  </p>
                  <p className="text-[11px] text-slate-400 mb-5">
                    Termasuk 2 helm, jas hujan, &amp; antar stasiun/hotel.
                  </p>

                  <Link
                    href={`/booking?vehicle=${selectedCalcVehicle.slug}&days=${calcDays}`}
                    className="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-center block shadow-lg transition active:scale-95 text-sm"
                  >
                    Lanjutkan Pesan Unit Ini &rarr;
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* TESTIMONIALS SECTION */}
      <section className="py-16 sm:py-24 bg-white border-t border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center max-w-3xl mx-auto mb-16">
            <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
              Ulasan Pelanggan
            </span>
            <h2 className="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2">
              Apa Kata Mereka yang Sudah Menyewa?
            </h2>
            <p className="text-sm text-slate-500 mt-2">
              Kepuasan dan kenyamanan ribuan wisatawan serta profesional menjadi
              bukti komitmen layanan kami.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {testimonials.map((testi) => (
              <div
                key={testi.id}
                className="bg-slate-50 rounded-3xl p-6 border border-slate-200/80 flex flex-col justify-between hover:shadow-lg transition"
              >
                <div>
                  <div className="flex items-center gap-1 text-amber-400 text-sm mb-3">
                    {"★".repeat(testi.rating)}
                  </div>
                  <p className="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                    &ldquo;{testi.comment}&rdquo;
                  </p>
                </div>
                <div className="pt-4 mt-6 border-t border-slate-200/60 flex items-center gap-3">
                  <div className="w-9 h-9 rounded-full bg-emerald-200 text-emerald-800 font-bold flex items-center justify-center text-xs">
                    {testi.customerName.slice(0, 2).toUpperCase()}
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-slate-900">
                      {testi.customerName}
                    </h4>
                    <p className="text-[11px] text-slate-500">
                      {testi.customerCity} •{" "}
                      <span className="text-emerald-600 font-semibold">
                        {testi.vehicleRented}
                      </span>
                    </p>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ SECTION */}
      <section className="py-16 sm:py-20 bg-slate-50 border-t border-slate-200">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
              Tanya Jawab
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
              Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            <p className="text-sm text-slate-500 mt-2">
              Jawaban cepat untuk pertanyaan seputar syarat, pembayaran, dan
              pengantaran rental.
            </p>
          </div>

          <div className="space-y-4">
            {faqs.map((faq, idx) => {
              const isOpen = openFaqIndex === idx;
              return (
                <div
                  key={faq.id}
                  className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs"
                >
                  <button
                    type="button"
                    onClick={() => setOpenFaqIndex(isOpen ? null : idx)}
                    className="w-full px-6 py-4 text-left font-bold text-slate-900 text-sm sm:text-base flex items-center justify-between gap-4 hover:bg-slate-50 transition"
                  >
                    <span>{faq.question}</span>
                    <span className="text-emerald-600 text-lg font-bold">
                      {isOpen ? "−" : "+"}
                    </span>
                  </button>
                  {isOpen && (
                    <div className="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                      {faq.answer}
                    </div>
                  )}
                </div>
              );
            })}
          </div>

          <div className="text-center mt-10">
            <p className="text-xs text-slate-500">
              Masih punya pertanyaan lain?{" "}
              <a
                href={buildWhatsAppLink(
                  "Halo Admin, saya punya pertanyaan seputar rental"
                )}
                target="_blank"
                rel="noopener noreferrer"
                className="text-emerald-600 font-bold hover:underline"
              >
                Tanyakan langsung pada CS WhatsApp kami &rarr;
              </a>
            </p>
          </div>
        </div>
      </section>
    </>
  );
}
