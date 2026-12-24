"use client";

import Link from "next/link";
import { useSearchParams } from "next/navigation";
import { Suspense, useMemo, useState } from "react";
import { vehicles } from "@/data/rentalData";
import { VehicleCard } from "@/components/VehicleCard";

function CatalogContent() {
  const searchParams = useSearchParams();

  const initialType = searchParams.get("type") ?? "";
  const initialTransmission = searchParams.get("transmission") ?? "";
  const initialQuery = searchParams.get("q") ?? "";

  const [typeFilter, setTypeFilter] = useState<string>(initialType);
  const [brandFilter, setBrandFilter] = useState<string>("");
  const [transmissionFilter, setTransmissionFilter] =
    useState<string>(initialTransmission);
  const [sortOrder, setSortOrder] = useState<string>("popular");
  const [keyword, setKeyword] = useState<string>(initialQuery);

  const brands = useMemo(
    () => Array.from(new Set(vehicles.map((v) => v.brand))),
    []
  );

  const filteredVehicles = useMemo(() => {
    const result = vehicles.filter((v) => {
      if (typeFilter && v.type !== typeFilter) return false;
      if (brandFilter && v.brand !== brandFilter) return false;
      if (transmissionFilter && v.transmission !== transmissionFilter)
        return false;
      if (keyword.trim()) {
        const q = keyword.toLowerCase();
        const matches =
          v.name.toLowerCase().includes(q) ||
          v.brand.toLowerCase().includes(q) ||
          v.description.toLowerCase().includes(q);
        if (!matches) return false;
      }
      return true;
    });

    if (sortOrder === "price_asc") {
      return [...result].sort((a, b) => a.pricePerDay - b.pricePerDay);
    }
    if (sortOrder === "price_desc") {
      return [...result].sort((a, b) => b.pricePerDay - a.pricePerDay);
    }
    return [...result].sort(
      (a, b) =>
        Number(b.isFeatured) - Number(a.isFeatured) || b.rating - a.rating
    );
  }, [typeFilter, brandFilter, transmissionFilter, sortOrder, keyword]);

  const resetFilters = () => {
    setTypeFilter("");
    setBrandFilter("");
    setTransmissionFilter("");
    setSortOrder("popular");
    setKeyword("");
  };

  return (
    <>
      {/* Header Banner */}
      <div className="bg-gradient-to-r from-slate-900 to-emerald-950 text-white py-12 border-b border-slate-800">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav className="flex items-center gap-2 text-xs text-slate-400 mb-3">
            <Link href="/" className="hover:text-white transition">
              Beranda
            </Link>
            <span>/</span>
            <span className="text-emerald-400 font-semibold">
              Katalog Kendaraan
            </span>
          </nav>
          <h1 className="text-3xl sm:text-4xl font-extrabold tracking-tight">
            Armada Rental Motor &amp; Mobil
          </h1>
          <p className="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl">
            Temukan motor atau mobil yang ideal untuk perjalanan Anda.
            Dilengkapi fasilitas berkendara lengkap dan gratis antar-jemput
            stasiun/hotel.
          </p>
        </div>
      </div>

      {/* Main Catalog Body */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        {/* Filter Bar */}
        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs mb-10">
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
              <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Tipe Kendaraan
              </label>
              <select
                value={typeFilter}
                onChange={(e) => setTypeFilter(e.target.value)}
                className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
              >
                <option value="">Semua (Motor &amp; Mobil)</option>
                <option value="motor">Motor</option>
                <option value="mobil">Mobil</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Merk / Brand
              </label>
              <select
                value={brandFilter}
                onChange={(e) => setBrandFilter(e.target.value)}
                className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
              >
                <option value="">Semua Merk</option>
                {brands.map((b) => (
                  <option key={b} value={b}>
                    {b}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Transmisi
              </label>
              <select
                value={transmissionFilter}
                onChange={(e) => setTransmissionFilter(e.target.value)}
                className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
              >
                <option value="">Semua Transmisi</option>
                <option value="matic">Matic / Otomatis</option>
                <option value="manual">Manual</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Urutkan
              </label>
              <select
                value={sortOrder}
                onChange={(e) => setSortOrder(e.target.value)}
                className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
              >
                <option value="popular">Rekomendasi / Populer</option>
                <option value="price_asc">Harga: Termurah</option>
                <option value="price_desc">Harga: Tertinggi</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Cari Kata Kunci
              </label>
              <div className="flex gap-2">
                <input
                  type="text"
                  value={keyword}
                  onChange={(e) => setKeyword(e.target.value)}
                  placeholder="Vario, Avanza..."
                  className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-emerald-500 outline-none"
                />
                {(typeFilter ||
                  brandFilter ||
                  transmissionFilter ||
                  keyword) && (
                  <button
                    type="button"
                    onClick={resetFilters}
                    className="px-3 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-600 transition shrink-0"
                  >
                    Reset
                  </button>
                )}
              </div>
            </div>
          </div>
        </div>

        {/* Grid */}
        {filteredVehicles.length > 0 ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {filteredVehicles.map((vehicle) => (
              <VehicleCard key={vehicle.id} vehicle={vehicle} />
            ))}
          </div>
        ) : (
          <div className="text-center py-16 bg-white rounded-3xl border border-slate-200 p-8">
            <h3 className="text-lg font-bold text-slate-900">
              Tidak ada kendaraan yang sesuai filter
            </h3>
            <p className="text-sm text-slate-500 mt-1 max-w-md mx-auto">
              Coba sesuaikan filter pencarian Anda atau reset kembali ke semua
              pilihan armada.
            </p>
            <button
              type="button"
              onClick={resetFilters}
              className="mt-4 px-6 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-xl shadow-md"
            >
              Lihat Semua Kendaraan
            </button>
          </div>
        )}
      </div>
    </>
  );
}

export default function VehiclesPage() {
  return (
    <Suspense
      fallback={
        <div className="max-w-7xl mx-auto px-4 py-16 text-center text-sm text-slate-500">
          Memuat katalog kendaraan...
        </div>
      }
    >
      <CatalogContent />
    </Suspense>
  );
}
