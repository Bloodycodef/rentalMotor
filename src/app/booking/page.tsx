"use client";

import Link from "next/link";
import { useSearchParams } from "next/navigation";
import { Suspense, useState } from "react";
import {
  buildWhatsAppLink,
  formatRupiah,
  vehicles,
} from "@/data/rentalData";

function BookingFormContent() {
  const searchParams = useSearchParams();
  const initialSlug = searchParams.get("vehicle") ?? vehicles[0].slug;
  const initialDays = Math.max(1, parseInt(searchParams.get("days") ?? "1") || 1);

  const initialVehicle =
    vehicles.find((v) => v.slug === initialSlug) ?? vehicles[0];

  const [selectedSlug, setSelectedSlug] = useState<string>(initialVehicle.slug);
  const [rentalType, setRentalType] = useState<"lepas_kunci" | "dengan_sopir">(
    "lepas_kunci"
  );
  const [days, setDays] = useState<number>(initialDays);
  const [startDate, setStartDate] = useState<string>(
    new Date().toISOString().split("T")[0]
  );
  const [customerName, setCustomerName] = useState("");
  const [customerPhone, setCustomerPhone] = useState("");
  const [pickupLocation, setPickupLocation] = useState("Stasiun Tugu");
  const [deliveryAddress, setDeliveryAddress] = useState("");
  const [notes, setNotes] = useState("");

  const selectedVehicle =
    vehicles.find((v) => v.slug === selectedSlug) ?? vehicles[0];
  const isMobil = selectedVehicle.type === "mobil";
  const driverFee = isMobil && rentalType === "dengan_sopir" ? 150000 : 0;
  const totalPrice =
    (selectedVehicle.pricePerDay + driverFee) * Math.max(1, days);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const msg =
      `Halo Admin NusantaraRent, saya ingin konfirmasi pemesanan sewa:\n\n` +
      `Kendaraan: *${selectedVehicle.name}* (${selectedVehicle.type.toUpperCase()})\n` +
      `Opsi Sewa: ${
        isMobil && rentalType === "dengan_sopir"
          ? "Dengan Driver"
          : "Lepas Kunci (Self-Drive)"
      }\n` +
      `Tanggal Mulai: ${startDate}\n` +
      `Durasi Sewa: ${days} Hari\n` +
      `Nama Pelanggan: ${customerName}\n` +
      `No. WhatsApp: ${customerPhone}\n` +
      `Titik Pengantaran: ${pickupLocation}\n` +
      (deliveryAddress ? `Detail Alamat/Hotel: ${deliveryAddress}\n` : "") +
      (notes ? `Catatan: ${notes}\n` : "") +
      `\nTotal Estimasi Biaya: *${formatRupiah(totalPrice)}*\n\n` +
      `Mohon konfirmasi jadwal dan ketersediaan unitnya. Terima kasih!`;

    window.open(buildWhatsAppLink(msg), "_blank", "noopener,noreferrer");
  };

  return (
    <>
      <div className="bg-gradient-to-r from-slate-900 to-emerald-950 text-white py-10 border-b border-slate-800">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav className="flex items-center gap-2 text-xs text-slate-400 mb-2">
            <Link href="/" className="hover:text-white transition">
              Beranda
            </Link>
            <span>/</span>
            <span className="text-emerald-400 font-semibold">
              Formulir Reservasi
            </span>
          </nav>
          <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
            Reservasi Sewa Kendaraan
          </h1>
          <p className="text-xs sm:text-sm text-slate-300 mt-1">
            Lengkapi formulir di bawah ini untuk langsung terhubung dan
            konfirmasi jadwal armada via WhatsApp.
          </p>
        </div>
      </div>

      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div className="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xl">
          <form onSubmit={handleSubmit} className="space-y-8">
            {/* STEP 1 */}
            <div>
              <div className="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                <span className="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">
                  1
                </span>
                <h2 className="text-lg font-bold text-slate-900">
                  Pilihan Kendaraan &amp; Durasi
                </h2>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Pilih Unit Kendaraan
                  </label>
                  <select
                    value={selectedSlug}
                    onChange={(e) => setSelectedSlug(e.target.value)}
                    required
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
                  >
                    {vehicles.map((veh) => (
                      <option key={veh.id} value={veh.slug}>
                        [{veh.type === "motor" ? "Motor" : "Mobil"}] {veh.name}{" "}
                        — {formatRupiah(veh.pricePerDay)}/hari
                      </option>
                    ))}
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Opsi Sewa
                  </label>
                  <select
                    value={isMobil ? rentalType : "lepas_kunci"}
                    onChange={(e) =>
                      setRentalType(
                        e.target.value as "lepas_kunci" | "dengan_sopir"
                      )
                    }
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
                  >
                    <option value="lepas_kunci">
                      Lepas Kunci (Self-Drive)
                    </option>
                    {isMobil && (
                      <option value="dengan_sopir">
                        Dengan Driver (+ Rp 150.000/hari)
                      </option>
                    )}
                  </select>
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Tanggal Mulai Sewa
                  </label>
                  <input
                    type="date"
                    required
                    value={startDate}
                    onChange={(e) => setStartDate(e.target.value)}
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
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
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>
              </div>
            </div>

            {/* STEP 2 */}
            <div>
              <div className="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                <span className="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">
                  2
                </span>
                <h2 className="text-lg font-bold text-slate-900">
                  Data Diri Pelanggan
                </h2>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Lengkap (Sesuai KTP)
                  </label>
                  <input
                    type="text"
                    required
                    value={customerName}
                    onChange={(e) => setCustomerName(e.target.value)}
                    placeholder="Contoh: Dimas Prasetyo"
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nomor WhatsApp Aktif
                  </label>
                  <input
                    type="tel"
                    required
                    value={customerPhone}
                    onChange={(e) => setCustomerPhone(e.target.value)}
                    placeholder="081234567890"
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>
              </div>
            </div>

            {/* STEP 3 */}
            <div>
              <div className="flex items-center gap-3 pb-3 border-b border-slate-100 mb-5">
                <span className="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-sm">
                  3
                </span>
                <h2 className="text-lg font-bold text-slate-900">
                  Lokasi Serah Terima Unit
                </h2>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Titik Penjemputan / Antar
                  </label>
                  <select
                    value={pickupLocation}
                    onChange={(e) => setPickupLocation(e.target.value)}
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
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
                      Bandara Internasional YIA Kulon Progo
                    </option>
                    <option value="Lokasi Lain">Alamat Khusus Lainnya</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Detail Alamat / Nama Hotel / No. Kereta
                  </label>
                  <input
                    type="text"
                    value={deliveryAddress}
                    onChange={(e) => setDeliveryAddress(e.target.value)}
                    placeholder="Contoh: Hotel Tentrem Kamar 304, tiba jam 09:00"
                    className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                  />
                </div>
              </div>

              <div className="mt-4">
                <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                  Catatan Tambahan (Opsional)
                </label>
                <textarea
                  rows={2}
                  value={notes}
                  onChange={(e) => setNotes(e.target.value)}
                  placeholder="Permintaan ukuran helm (L/M), tipe jas hujan, atau rute tujuan..."
                  className="w-full px-3.5 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                />
              </div>
            </div>

            {/* Price Summary Box */}
            <div className="p-6 rounded-2xl bg-gradient-to-r from-slate-900 to-emerald-950 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
              <div>
                <span className="text-xs text-emerald-400 uppercase font-semibold">
                  Total Estimasi Biaya
                </span>
                <p className="text-3xl font-black text-white mt-0.5">
                  {formatRupiah(totalPrice)}
                </p>
                <p className="text-xs text-slate-300 mt-1">
                  Durasi: {days} Hari ({selectedVehicle.name})
                </p>
              </div>

              <button
                type="submit"
                className="w-full sm:w-auto px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-black rounded-xl shadow-lg transition active:scale-95 text-sm flex items-center justify-center gap-2"
              >
                <span>Kirim Booking via WhatsApp &rarr;</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </>
  );
}

export default function BookingPage() {
  return (
    <Suspense
      fallback={
        <div className="max-w-4xl mx-auto px-4 py-16 text-center text-sm text-slate-500">
          Memuat formulir reservasi...
        </div>
      }
    >
      <BookingFormContent />
    </Suspense>
  );
}
