"use client";

import Link from "next/link";
import { usePathname, useSearchParams } from "next/navigation";
import { useState } from "react";
import { buildWhatsAppLink, WHATSAPP_DISPLAY } from "@/data/rentalData";

export function Navbar() {
  const [mobileOpen, setMobileOpen] = useState(false);
  const pathname = usePathname();
  const searchParams = useSearchParams();
  const typeParam = searchParams.get("type");

  const waUrl = buildWhatsAppLink(
    "Halo Admin, saya mau tanya rental kendaraan"
  );

  const navLinkClass = (active: boolean) =>
    `px-3.5 py-2 rounded-xl border transition ${
      active
        ? "border-emerald-600 text-emerald-700 bg-emerald-50/80 font-bold"
        : "border-transparent text-slate-700 hover:border-emerald-500 hover:text-emerald-700 hover:bg-emerald-50/50"
    }`;

  return (
    <>
      {/* Top Announcement Bar */}
      <div className="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white text-xs sm:text-sm py-2 px-4 shadow-sm border-b border-emerald-500/40">
        <div className="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-1.5 sm:gap-4 text-center sm:text-left">
          <div className="flex items-center gap-2">
            <span className="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 transition cursor-default">
              <strong>Promo Spesial:</strong> Sewa Motor mulai{" "}
              <strong>Rp 75.000/hari</strong> &amp; Mobil{" "}
              <strong>Rp 300.000/hari</strong> • Gratis Antar Stasiun
            </span>
          </div>
          <div className="flex items-center gap-2 text-xs font-medium text-emerald-100">
            <span className="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 transition cursor-default">
              Buka 24 Jam Setiap Hari
            </span>
            <span className="hidden md:inline opacity-40">|</span>
            <a
              href={waUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="px-2.5 py-1 rounded-lg border border-transparent hover:border-white/40 hover:bg-white/10 hover:text-white transition font-semibold"
            >
              CS WhatsApp: {WHATSAPP_DISPLAY}
            </a>
          </div>
        </div>
      </div>

      {/* Main Navigation Header */}
      <header className="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between h-18 py-3">
            {/* Brand / Logo */}
            <Link href="/" className="flex items-center gap-3 group">
              <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition font-black text-lg">
                NR
              </div>
              <div>
                <span className="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                  Nusantara<span className="text-emerald-600">Rent</span>
                </span>
                <p className="text-[11px] font-semibold text-slate-500 -mt-1 tracking-wider uppercase">
                  Rental Motor &amp; Mobil
                </p>
              </div>
            </Link>

            {/* Desktop Menu */}
            <nav className="hidden md:flex items-center gap-2 text-sm font-semibold">
              <Link href="/" className={navLinkClass(pathname === "/")}>
                Beranda
              </Link>
              <Link
                href="/kendaraan?type=motor"
                className={navLinkClass(
                  pathname.startsWith("/kendaraan") && typeParam === "motor"
                )}
              >
                Rental Motor
              </Link>
              <Link
                href="/kendaraan?type=mobil"
                className={navLinkClass(
                  pathname.startsWith("/kendaraan") && typeParam === "mobil"
                )}
              >
                Rental Mobil
              </Link>
              <Link
                href="/informasi-rental"
                className={navLinkClass(pathname === "/informasi-rental")}
              >
                Informasi Rental
              </Link>
              <Link
                href="/booking"
                className={navLinkClass(pathname === "/booking")}
              >
                Booking Online
              </Link>
            </nav>

            {/* Actions: Booking CTA */}
            <div className="hidden sm:flex items-center gap-3">
              <Link
                href="/booking"
                className="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl border border-emerald-600 hover:border-emerald-700 shadow-md shadow-emerald-600/25 hover:shadow-lg hover:shadow-emerald-600/35 transition active:scale-95"
              >
                Pesan Sekarang
              </Link>
            </div>

            {/* Mobile Hamburger Button */}
            <button
              type="button"
              onClick={() => setMobileOpen(!mobileOpen)}
              aria-label="Toggle menu"
              className="md:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl border border-transparent hover:border-slate-300 hover:bg-slate-100 transition focus:outline-none"
            >
              <svg
                className="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M4 6h16M4 12h16m-7 6h7"
                />
              </svg>
            </button>
          </div>
        </div>

        {/* Mobile Drawer Menu */}
        {mobileOpen && (
          <div className="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5 space-y-2">
            <Link
              href="/"
              onClick={() => setMobileOpen(false)}
              className="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition"
            >
              Beranda
            </Link>
            <Link
              href="/kendaraan?type=motor"
              onClick={() => setMobileOpen(false)}
              className="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition"
            >
              Rental Motor
            </Link>
            <Link
              href="/kendaraan?type=mobil"
              onClick={() => setMobileOpen(false)}
              className="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition"
            >
              Rental Mobil
            </Link>
            <Link
              href="/informasi-rental"
              onClick={() => setMobileOpen(false)}
              className="block px-3.5 py-2 rounded-xl text-base font-semibold text-slate-700 border border-transparent hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition"
            >
              Informasi Rental &amp; Syarat
            </Link>
            <div className="pt-3 border-t border-slate-100">
              <Link
                href="/booking"
                onClick={() => setMobileOpen(false)}
                className="block w-full text-center px-4 py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-md border border-emerald-600 hover:bg-emerald-700 transition"
              >
                Pesan Sewa Sekarang
              </Link>
            </div>
          </div>
        )}
      </header>
    </>
  );
}
