import Link from "next/link";
import { Eye } from "lucide-react";
import { formatRupiah, Vehicle } from "@/data/rentalData";

export function VehicleCard({ vehicle }: { vehicle: Vehicle }) {
  return (
    <div className="group bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition duration-300 flex flex-col">
      {/* Image Container */}
      <div className="relative h-56 w-full overflow-hidden bg-slate-100">
        <img
          src={vehicle.thumbnail}
          alt={vehicle.name}
          className="w-full h-full object-cover group-hover:scale-105 transition duration-500"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent" />

        {/* Badges */}
        <div className="absolute top-4 left-4 flex flex-wrap gap-2">
          <span
            className={`px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-md ${
              vehicle.type === "motor" ? "bg-amber-500" : "bg-emerald-600"
            }`}
          >
            {vehicle.type === "motor" ? "Motor" : "Mobil"}
          </span>
          {vehicle.isFeatured && (
            <span className="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-md">
              Unggulan
            </span>
          )}
        </div>

        <div className="absolute top-4 right-4">
          <span className="px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-slate-800 shadow-md">
            ★ {vehicle.rating.toFixed(1)}
          </span>
        </div>

        <div className="absolute bottom-3 left-4 right-4 flex items-center justify-between text-white text-xs">
          <span className="font-semibold">
            {vehicle.brand} • {vehicle.modelYear}
          </span>
          <span className="capitalize px-2 py-0.5 rounded bg-black/40 backdrop-blur-xs font-medium">
            {vehicle.transmission}
          </span>
        </div>
      </div>

      {/* Card Body */}
      <div className="p-6 flex flex-col flex-grow">
        <h3 className="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition">
          <Link href={`/kendaraan/${vehicle.slug}`}>{vehicle.name}</Link>
        </h3>

        {/* Specs Pills */}
        <div className="grid grid-cols-3 gap-2 py-4 my-2 border-y border-slate-100 text-center text-xs text-slate-600">
          <div className="bg-slate-50 p-2 rounded-xl">
            <span className="block text-slate-400 text-[10px]">Kapasitas</span>
            <span className="font-bold text-slate-800">
              {vehicle.capacity} Orang
            </span>
          </div>
          <div className="bg-slate-50 p-2 rounded-xl">
            <span className="block text-slate-400 text-[10px]">Mesin</span>
            <span className="font-bold text-slate-800">
              {vehicle.engineCapacity}
            </span>
          </div>
          <div className="bg-slate-50 p-2 rounded-xl">
            <span className="block text-slate-400 text-[10px]">Transmisi</span>
            <span className="font-bold text-slate-800 capitalize">
              {vehicle.transmission}
            </span>
          </div>
        </div>

        {/* Facilities */}
        {vehicle.facilitiesIncluded.length > 0 && (
          <div className="space-y-1 mb-4 flex-grow">
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              Fasilitas Gratis:
            </p>
            <ul className="text-xs text-slate-600 space-y-1">
              {vehicle.facilitiesIncluded.slice(0, 3).map((fac) => (
                <li key={fac} className="flex items-center gap-1.5">
                  <svg
                    className="w-3.5 h-3.5 text-emerald-500 shrink-0"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fillRule="evenodd"
                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                      clipRule="evenodd"
                    />
                  </svg>
                  <span>{fac}</span>
                </li>
              ))}
            </ul>
          </div>
        )}

        {/* Pricing & Action Buttons */}
        <div className="pt-4 border-t border-slate-100 flex items-center justify-between gap-3 mt-auto">
          <div>
            <span className="text-[11px] text-slate-400 block font-medium">
              Harga Sewa Mulai
            </span>
            <p className="text-lg font-black text-emerald-600 leading-tight">
              {formatRupiah(vehicle.pricePerDay)}{" "}
              <span className="text-xs font-normal text-slate-400">/hari</span>
            </p>
          </div>
          <div className="flex items-center gap-2">
            <Link
              href={`/kendaraan/${vehicle.slug}`}
              className="p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition"
              title="Lihat Detail"
            >
              <Eye className="w-4 h-4" />
            </Link>
            <Link
              href={`/booking?vehicle=${vehicle.slug}`}
              className="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-600/20 transition active:scale-95"
            >
              Pesan Unit
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}
