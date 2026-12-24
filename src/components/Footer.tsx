import Link from "next/link";
import { WHATSAPP_DISPLAY } from "@/data/rentalData";

export function Footer() {
  return (
    <footer className="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
          {/* Col 1: About & Info */}
          <div className="lg:col-span-2 space-y-4">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-white font-black">
                NR
              </div>
              <span className="text-xl font-bold text-white tracking-tight">
                Nusantara<span className="text-emerald-400">Rent</span>
              </span>
            </div>
            <p className="text-sm text-slate-400 leading-relaxed max-w-sm">
              Layanan rental motor dan mobil terkemuka dengan unit tahun muda
              terawat, bersih, dan siap jalan. Melayani sewa harian, mingguan,
              bulanan untuk kebutuhan wisata, dinas, dan harian.
            </p>
            <div className="flex items-center gap-3 pt-2">
              <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                Terverifikasi Resmi
              </span>
              <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-teal-500/10 text-teal-400 border border-teal-500/20">
                Buka 24 Jam
              </span>
            </div>
          </div>

          {/* Col 2: Layanan Rental */}
          <div>
            <h4 className="text-sm font-bold text-white uppercase tracking-wider mb-4">
              Layanan Armada
            </h4>
            <ul className="space-y-2 text-sm text-slate-400">
              <li>
                <Link
                  href="/kendaraan?type=motor"
                  className="hover:text-emerald-400 transition"
                >
                  Rental Motor Matic
                </Link>
              </li>
              <li>
                <Link
                  href="/kendaraan?type=motor"
                  className="hover:text-emerald-400 transition"
                >
                  Rental Maxi Scooter
                </Link>
              </li>
              <li>
                <Link
                  href="/kendaraan?type=mobil"
                  className="hover:text-emerald-400 transition"
                >
                  Rental Mobil Lepas Kunci
                </Link>
              </li>
              <li>
                <Link
                  href="/kendaraan?type=mobil"
                  className="hover:text-emerald-400 transition"
                >
                  Rental Mobil + Supir
                </Link>
              </li>
              <li>
                <Link
                  href="/kendaraan"
                  className="hover:text-emerald-400 transition"
                >
                  Semua Katalog Armada
                </Link>
              </li>
            </ul>
          </div>

          {/* Col 3: Informasi Rental */}
          <div>
            <h4 className="text-sm font-bold text-white uppercase tracking-wider mb-4">
              Informasi Rental
            </h4>
            <ul className="space-y-2 text-sm text-slate-400">
              <li>
                <Link
                  href="/informasi-rental#syarat"
                  className="hover:text-emerald-400 transition"
                >
                  Syarat &amp; Ketentuan
                </Link>
              </li>
              <li>
                <Link
                  href="/informasi-rental#prosedur"
                  className="hover:text-emerald-400 transition"
                >
                  Cara &amp; Prosedur Sewa
                </Link>
              </li>
              <li>
                <Link
                  href="/informasi-rental#antar-jemput"
                  className="hover:text-emerald-400 transition"
                >
                  Area Antar Jemput Gratis
                </Link>
              </li>
              <li>
                <Link
                  href="/informasi-rental#faq"
                  className="hover:text-emerald-400 transition"
                >
                  Tanya Jawab (FAQ)
                </Link>
              </li>
              <li>
                <Link
                  href="/booking"
                  className="hover:text-emerald-400 transition"
                >
                  Formulir Booking Online
                </Link>
              </li>
            </ul>
          </div>

          {/* Col 4: Kontak & Hub */}
          <div>
            <h4 className="text-sm font-bold text-white uppercase tracking-wider mb-4">
              Hubungi Kami
            </h4>
            <ul className="space-y-3 text-sm text-slate-400">
              <li>
                Jl. Sosrowijayan No. 45, Malioboro, Yogyakarta (Dekat Stasiun
                Tugu)
              </li>
              <li>{WHATSAPP_DISPLAY} (WhatsApp 24 Jam)</li>
              <li>kontak@nusantararent.com</li>
            </ul>
          </div>
        </div>

        {/* Bottom Copyright */}
        <div className="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
          <p>
            &copy; {new Date().getFullYear()} NusantaraRent. Semua Hak
            Dilindungi Undang-Undang.
          </p>
          <div className="flex items-center gap-4">
            <Link
              href="/informasi-rental"
              className="hover:text-emerald-400 transition"
            >
              Kebijakan Privasi
            </Link>
            <span>•</span>
            <Link
              href="/informasi-rental"
              className="hover:text-emerald-400 transition"
            >
              Syarat Layanan
            </Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
