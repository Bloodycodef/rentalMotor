"use client";

import Link from "next/link";
import { notFound } from "next/navigation";
import { use, useState } from "react";
import { CheckCircle2 } from "lucide-react";
import {
  buildWhatsAppLink,
  formatRupiah,
  vehicles,
} from "@/data/rentalData";

export default function VehicleDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = use(params);
  const vehicle = vehicles.find((v) => v.slug === slug);

  if (!vehicle) {
    notFound();
  }

  const [activeImage, setActiveImage] = useState<string>(vehicle.thumbnail);
  const [customerName, setCustomerName] = useState("");
  const [customerPhone, setCustomerPhone] = useState("");
  const [rentalType, setRentalType] = useState<"lepas_kunci" | "dengan_sopir">(
    "lepas_kunci"
  );
  const [days, setDays] = useState(1);
  const [pickupLocation, setPickupLocation] = useState("Stasiun Tugu");
  const [notes, setNotes] = useState("");

  const driverFee =
    vehicle.type === "mobil" && rentalType === "dengan_sopir" ? 150000 : 0;
  const totalPrice = (vehicle.pricePerDay + driverFee) * Math.max(1, days);

  const handleBookViaWhatsApp = (e: React.FormEvent) => {
    e.preventDefault();
    const message =
      `Halo Admin NusantaraRent, saya ingin memesan rental:\n\n` +
      `Kendaraan: *${vehicle.name}*\n` +
      `Nama Penyewa: ${customerName || "-"}\n` +
      `No. WhatsApp: ${customerPhone || "-"}\n` +
      `Opsi Sewa: ${
        rentalType === "dengan_sopir"
          ? "Dengan Driver"
          : "Lepas Kunci (Self-Drive)"
      }\n` +
      `Durasi: ${days} Hari\n` +
      `Titik Antar: ${pickupLocation}\n` +
      `Estimasi Total: *${formatRupiah(totalPrice)}*\n` +
      (notes ? `Catatan: ${notes}\n` : "") +
      `\nMohon info ketersediaannya ya, terima kasih!`;

    window.open(buildWhatsAppLink(message), "_blank", "noopener,noreferrer");
  };

  const relatedVehicles = vehicles
    .filter((v) => v.type === vehicle.type && v.id !== vehicle.id)
    .slice(0, 3);

  return (
    <>
      {/* Top Breadcrumb */}
      <div className="bg-slate-900 text-white py-6 border-b border-slate-800">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav className="flex items-center gap-2 text-xs text-slate-400">
            <Link href="/" className="hover:text-white transition">
              Beranda
            </Link>
            <span>/</span>
            <Link
              href={`/kendaraan?type=${vehicle.type}`}
              className="hover:text-white transition capitalize"
            >
              Rental {vehicle.type}
            </Link>
            <span>/</span>
            <span className="text-emerald-400 font-semibold">
              {vehicle.name}
            </span>
          </nav>
        </div>
      </div>

      {/* Main Detail Section */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
          {/* Left 7 cols */}
          <div className="lg:col-span-7 space-y-8">
            <div className="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-md">
              <div className="relative h-80 sm:h-96 w-full bg-slate-900">
                <img
                  src={activeImage}
                  alt={vehicle.name}
                  className="w-full h-full object-cover"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent" />

                <div className="absolute top-4 left-4 flex gap-2">
                  <span
                    className={`px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-md ${
                      vehicle.type === "motor"
                        ? "bg-amber-500"
                        : "bg-emerald-600"
                    }`}
                  >
                    {vehicle.type === "motor" ? "Motor" : "Mobil"}
                  </span>
                  {vehicle.isFeatured && (
                    <span className="px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md">
                      Pilihan Unggulan
                    </span>
                  )}
                </div>

                <div className="absolute bottom-4 left-6 right-6 flex items-center justify-between text-white">
                  <div>
                    <span className="text-xs uppercase tracking-wider text-slate-300 font-semibold">
                      {vehicle.brand}
                    </span>
                    <h1 className="text-2xl sm:text-3xl font-extrabold">
                      {vehicle.name}
                    </h1>
                  </div>
                  <span className="px-3 py-1 rounded-full bg-white/95 text-slate-900 text-xs font-bold shadow-md">
                    ★ {vehicle.rating.toFixed(1)} ({vehicle.reviewCount} Ulasan)
                  </span>
                </div>
              </div>

              {vehicle.images.length > 0 && (
                <div className="p-4 bg-slate-50 border-t border-slate-200/80 flex gap-3 overflow-x-auto">
                  {[vehicle.thumbnail, ...vehicle.images]
                    .filter((img, i, arr) => arr.indexOf(img) === i)
                    .map((img) => (
                      <button
                        key={img}
                        type="button"
                        onClick={() => setActiveImage(img)}
                        className={`w-20 h-16 rounded-xl overflow-hidden border-2 shrink-0 transition ${
                          activeImage === img
                            ? "border-emerald-500"
                            : "border-transparent hover:border-emerald-400"
                        }`}
                      >
                        <img
                          src={img}
                          alt={vehicle.name}
                          className="w-full h-full object-cover"
                        />
                      </button>
                    ))}
                </div>
              )}
            </div>

            {/* Price Package Cards */}
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div className="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                <span className="text-xs font-bold text-emerald-700 uppercase tracking-wider">
                  Harian (24 Jam)
                </span>
                <p className="text-xl font-black text-emerald-900 mt-1">
                  {formatRupiah(vehicle.pricePerDay)}
                </p>
                <span className="text-[11px] text-emerald-700">
                  Tarif dasar fleksibel
                </span>
              </div>
              <div className="p-4 rounded-2xl bg-white border border-slate-200 text-center">
                <span className="text-xs font-bold text-slate-600 uppercase tracking-wider">
                  Mingguan (7 Hari)
                </span>
                <p className="text-xl font-black text-slate-900 mt-1">
                  {formatRupiah(vehicle.pricePerWeek)}
                </p>
                <span className="text-[11px] text-emerald-600 font-semibold">
                  Hemat s/d 15%
                </span>
              </div>
              <div className="p-4 rounded-2xl bg-white border border-slate-200 text-center">
                <span className="text-xs font-bold text-slate-600 uppercase tracking-wider">
                  Bulanan (30 Hari)
                </span>
                <p className="text-xl font-black text-slate-900 mt-1">
                  {formatRupiah(vehicle.pricePerMonth)}
                </p>
                <span className="text-[11px] text-emerald-600 font-semibold">
                  Paket Hemat Pelajar/Dinas
                </span>
              </div>
            </div>

            {/* Specifications Table */}
            <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
              <h2 className="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                Spesifikasi Lengkap
              </h2>
              <div className="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs sm:text-sm">
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Merk / Brand
                  </span>
                  <span className="font-bold text-slate-800">
                    {vehicle.brand}
                  </span>
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Tahun Perakitan
                  </span>
                  <span className="font-bold text-slate-800">
                    {vehicle.modelYear}
                  </span>
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Transmisi
                  </span>
                  <span className="font-bold text-slate-800 capitalize">
                    {vehicle.transmission}
                  </span>
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Kapasitas Mesin
                  </span>
                  <span className="font-bold text-slate-800">
                    {vehicle.engineCapacity}
                  </span>
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Kapasitas Penumpang
                  </span>
                  <span className="font-bold text-slate-800">
                    {vehicle.capacity} Orang
                  </span>
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <span className="text-slate-400 text-xs block">
                    Bahan Bakar
                  </span>
                  <span className="font-bold text-slate-800">
                    {vehicle.fuelType}
                  </span>
                </div>
              </div>
            </div>

            {/* Facilities Included */}
            {vehicle.facilitiesIncluded.length > 0 && (
              <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                <h2 className="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                  Fasilitas Gratis Termasuk dalam Sewa
                </h2>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                  {vehicle.facilitiesIncluded.map((fac) => (
                    <div
                      key={fac}
                      className="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-50/60 border border-emerald-100 text-slate-800 font-medium"
                    >
                      <CheckCircle2 className="w-5 h-5 text-emerald-600 shrink-0" />
                      <span>{fac}</span>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {/* Description & Special Terms */}
            <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
              <div>
                <h2 className="text-lg font-bold text-slate-900 mb-3">
                  Deskripsi Unit
                </h2>
                <p className="text-sm text-slate-600 leading-relaxed">
                  {vehicle.description}
                </p>
              </div>

              {vehicle.rentalRequirements && (
                <div className="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm">
                  <strong className="block font-bold text-amber-950 mb-1">
                    Catatan Khusus untuk Kendaraan Ini:
                  </strong>
                  {vehicle.rentalRequirements}
                </div>
              )}
            </div>
          </div>

          {/* Right 5 cols: Sticky Booking Form */}
          <div className="lg:col-span-5">
            <div className="sticky top-24 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl space-y-6">
              <div className="border-b border-slate-100 pb-4">
                <span className="text-xs font-bold text-emerald-600 uppercase tracking-wider">
                  Formulir Pemesanan
                </span>
                <h3 className="text-2xl font-black text-slate-900 mt-1">
                  Sewa {vehicle.name}
                </h3>
                <p className="text-xl font-black text-emerald-600 mt-2">
                  {formatRupiah(vehicle.pricePerDay)}{" "}
                  <span className="text-xs font-normal text-slate-400">
                    /hari
                  </span>
                </p>
              </div>

              <form onSubmit={handleBookViaWhatsApp} className="space-y-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Nama Lengkap
                  </label>
                  <input
                    type="text"
                    required
                    value={customerName}
                    onChange={(e) => setCustomerName(e.target.value)}
                    placeholder="Sesuai KTP"
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Nomor WhatsApp Aktif
                  </label>
                  <input
                    type="tel"
                    required
                    value={customerPhone}
                    onChange={(e) => setCustomerPhone(e.target.value)}
                    placeholder="081234567890"
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Opsi Sewa
                  </label>
                  <select
                    value={rentalType}
                    onChange={(e) =>
                      setRentalType(
                        e.target.value as "lepas_kunci" | "dengan_sopir"
                      )
                    }
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
                  >
                    <option value="lepas_kunci">
                      Lepas Kunci (Self-Drive)
                    </option>
                    {vehicle.type === "mobil" && (
                      <option value="dengan_sopir">
                        Dengan Driver (+ Rp 150.000/hari)
                      </option>
                    )}
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Durasi Sewa (Hari)
                  </label>
                  <input
                    type="number"
                    min={1}
                    max={30}
                    required
                    value={days}
                    onChange={(e) =>
                      setDays(Math.max(1, parseInt(e.target.value) || 1))
                    }
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Titik Pengantaran Unit
                  </label>
                  <select
                    value={pickupLocation}
                    onChange={(e) => setPickupLocation(e.target.value)}
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  >
                    <option value="Stasiun Tugu">
                      Stasiun Tugu Yogyakarta (Gratis)
                    </option>
                    <option value="Stasiun Lempuyangan">
                      Stasiun Lempuyangan (Gratis)
                    </option>
                    <option value="Hotel / Homestay">
                      Antar ke Hotel / Homestay (Pusat Kota)
                    </option>
                    <option value="Kantor Rental">
                      Kantor Rental (Ambil Sendiri)
                    </option>
                    <option value="Bandara YIA">
                      Bandara YIA Kulon Progo
                    </option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Catatan Tambahan (Opsional)
                  </label>
                  <textarea
                    rows={2}
                    value={notes}
                    onChange={(e) => setNotes(e.target.value)}
                    placeholder="Nama hotel, nomor kereta, atau ukuran helm..."
                    className="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                  <div className="flex justify-between text-slate-600">
                    <span>Durasi Sewa:</span>
                    <span className="font-bold text-slate-900">
                      {days} Hari
                    </span>
                  </div>
                  <div className="flex justify-between text-slate-600">
                    <span>Tarif Dasar:</span>
                    <span className="font-bold text-slate-900">
                      {formatRupiah(vehicle.pricePerDay)}/hari
                    </span>
                  </div>
                  <div className="flex justify-between text-slate-900 font-extrabold text-sm pt-2 border-t border-slate-200">
                    <span>Total Estimasi Biaya:</span>
                    <span className="text-emerald-600">
                      {formatRupiah(totalPrice)}
                    </span>
                  </div>
                </div>

                <button
                  type="submit"
                  className="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-lg shadow-emerald-600/30 transition text-sm flex items-center justify-center gap-2 active:scale-95"
                >
                  <span>Pesan Sekarang via WhatsApp</span>
                </button>
              </form>
            </div>
          </div>
        </div>

        {/* Related Vehicles */}
        {relatedVehicles.length > 0 && (
          <div className="mt-20 pt-12 border-t border-slate-200">
            <div className="flex items-center justify-between mb-8">
              <div>
                <span className="text-xs font-bold text-emerald-600 uppercase tracking-widest">
                  Rekomendasi Lain
                </span>
                <h3 className="text-2xl font-extrabold text-slate-900 capitalize">
                  Pilihan {vehicle.type} Lainnya
                </h3>
              </div>
              <Link
                href={`/kendaraan?type=${vehicle.type}`}
                className="text-xs font-bold text-emerald-600 hover:underline capitalize"
              >
                Lihat Semua {vehicle.type} &rarr;
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {relatedVehicles.map((rel) => (
                <div
                  key={rel.id}
                  className="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-lg transition"
                >
                  <img
                    src={rel.thumbnail}
                    alt={rel.name}
                    className="w-full h-44 object-cover"
                  />
                  <div className="p-5">
                    <h4 className="font-bold text-slate-900 hover:text-emerald-600 transition">
                      <Link href={`/kendaraan/${rel.slug}`}>{rel.name}</Link>
                    </h4>
                    <p className="text-xs text-slate-500 mt-1 capitalize">
                      {rel.brand} • {rel.modelYear} • {rel.transmission}
                    </p>
                    <div className="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                      <span className="font-bold text-emerald-600 text-sm">
                        {formatRupiah(rel.pricePerDay)}{" "}
                        <span className="text-[10px] text-slate-400 font-normal">
                          /hari
                        </span>
                      </span>
                      <Link
                        href={`/kendaraan/${rel.slug}`}
                        className="px-3 py-1.5 bg-slate-100 hover:bg-emerald-600 hover:text-white rounded-lg text-xs font-bold text-slate-700 transition"
                      >
                        Pilih
                      </Link>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </>
  );
}
