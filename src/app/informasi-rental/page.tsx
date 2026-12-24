import Link from "next/link";
import { buildWhatsAppLink, faqs } from "@/data/rentalData";

export default function InformasiRentalPage() {
  const categories = Array.from(new Set(faqs.map((f) => f.category)));

  return (
    <>
      {/* Hero Header */}
      <div className="bg-gradient-to-r from-slate-900 via-slate-900 to-emerald-950 text-white py-14 border-b border-slate-800">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav className="flex items-center gap-2 text-xs text-slate-400 mb-3">
            <Link href="/" className="hover:text-white transition">
              Beranda
            </Link>
            <span>/</span>
            <span className="text-emerald-400 font-semibold">
              Informasi Mengenai Rental
            </span>
          </nav>
          <h1 className="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight">
            Pusat Informasi &amp; Ketentuan Rental
          </h1>
          <p className="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Segala hal yang perlu Anda ketahui mengenai syarat sewa lepas kunci,
            tata cara pemesanan, pengantaran unit di stasiun/hotel, serta
            garansi keselamatan berkendara.
          </p>

          <div className="flex flex-wrap gap-2 pt-6">
            <a
              href="#syarat"
              className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition"
            >
              Syarat &amp; Dokumen
            </a>
            <a
              href="#prosedur"
              className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition"
            >
              Cara Pemesanan
            </a>
            <a
              href="#antar-jemput"
              className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition"
            >
              Antar Jemput Gratis
            </a>
            <a
              href="#fasilitas"
              className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition"
            >
              Garansi &amp; Fasilitas
            </a>
            <a
              href="#faq"
              className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/10 transition"
            >
              Tanya Jawab (FAQ)
            </a>
          </div>
        </div>
      </div>

      {/* Main Content Container */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-16">
        {/* 1. SYARAT & KETENTUAN */}
        <section id="syarat" className="scroll-mt-24">
          <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div className="max-w-3xl">
              <span className="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 uppercase tracking-wider mb-2">
                Wajib &amp; Praktis
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                1. Syarat &amp; Dokumen Sewa Lepas Kunci
              </h2>
              <p className="text-sm text-slate-600 mt-2">
                Kami tidak memberlakukan jaminan uang deposit yang memberatkan.
                Anda cukup menyiapkan dokumen identitas asli sebagai verifikasi
                legalitas dan jaminan keselamatan bersama.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
              <div className="p-6 rounded-2xl bg-amber-50/50 border border-amber-200/80">
                <h3 className="text-lg font-bold text-slate-900 mb-4">
                  Persyaratan Sewa Motor:
                </h3>
                <ul className="space-y-3 text-xs sm:text-sm text-slate-700">
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>e-KTP Asli</strong> (wajib masih berlaku atas
                      nama penyewa).
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>SIM C Aktif</strong> (asli diperlihatkan saat
                      serah terima unit).
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>Tiket Kedatangan &amp; Kepulangan</strong> (Kereta
                      Api / Pesawat) atau bukti reservasi hotel/homestay.
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      Menitipkan <strong>2 identitas pendukung asli</strong>{" "}
                      selama masa sewa (NPWP, BPJS, Paspor, KTM, atau Kartu
                      Pegawai).
                    </span>
                  </li>
                </ul>
              </div>

              <div className="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/80">
                <h3 className="text-lg font-bold text-slate-900 mb-4">
                  Persyaratan Sewa Mobil:
                </h3>
                <ul className="space-y-3 text-xs sm:text-sm text-slate-700">
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>e-KTP Asli</strong> penyewa utama.
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>SIM A Aktif</strong> yang masih berlaku.
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <strong>Tiket Perjalanan PP</strong> dan bukti booking
                      hotel.
                    </span>
                  </li>
                  <li className="flex items-start gap-2.5">
                    <span className="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                      ✓
                    </span>
                    <span>
                      <em>
                        Jika sewa dengan supir, persyaratan lepas kunci tidak
                        diperlukan.
                      </em>
                    </span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>

        {/* 2. PROSEDUR */}
        <section id="prosedur" className="scroll-mt-24">
          <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div className="max-w-3xl mb-10">
              <span className="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 uppercase tracking-wider mb-2">
                Alur Sewa Praktis
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                2. Empat Langkah Mudah Pemesanan
              </h2>
              <p className="text-sm text-slate-600 mt-2">
                Pemesanan hanya membutuhkan waktu kurang dari 5 menit tanpa
                perlu datang ke kantor.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
              {[
                {
                  step: "1",
                  title: "Pilih Kendaraan",
                  desc: "Jelajahi katalog motor atau mobil kami. Tentukan unit yang pas dengan kapasitas penumpang dan kenyamanan Anda.",
                },
                {
                  step: "2",
                  title: "Isi Form / Chat WA",
                  desc: "Kirim tanggal mulai, durasi sewa, dan titik pengantaran melalui form online di website atau chat WhatsApp langsung.",
                },
                {
                  step: "3",
                  title: "Verifikasi & DP",
                  desc: "Admin memverifikasi foto dokumen dan mengunci jadwal unit setelah DP booking minimal Rp 50.000 via transfer/QRIS.",
                },
                {
                  step: "4",
                  title: "Unit Diantar",
                  desc: "Tim kami mengantarkan unit bersih dan wangi ke lokasi stasiun/hotel Anda tepat waktu. Cek kondisi fisik dan siap jalan!",
                },
              ].map((item) => (
                <div
                  key={item.step}
                  className="p-6 rounded-2xl bg-slate-50 border border-slate-200"
                >
                  <span className="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base mb-4">
                    {item.step}
                  </span>
                  <h3 className="font-bold text-slate-900 text-base mb-2">
                    {item.title}
                  </h3>
                  <p className="text-xs text-slate-600 leading-relaxed">
                    {item.desc}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* 3. ANTAR JEMPUT */}
        <section id="antar-jemput" className="scroll-mt-24">
          <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div className="max-w-3xl mb-8">
              <span className="inline-block px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 uppercase tracking-wider mb-2">
                Kemudahan Maksimal
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                3. Layanan Gratis Antar Jemput Kendaraan
              </h2>
              <p className="text-sm text-slate-600 mt-2">
                Anda tidak perlu mengeluarkan ongkos ojek online untuk mengambil
                kendaraan. Kami antar langsung ke titik kedatangan Anda.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 className="font-bold text-slate-900 text-base">
                  Stasiun Kereta Api
                </h3>
                <p className="text-xs text-slate-600 mt-2 leading-relaxed">
                  <strong>Gratis 100%</strong> di Stasiun Tugu Yogyakarta (Pintu
                  Timur &amp; Pintu Barat) serta Stasiun Lempuyangan. Begitu
                  turun kereta, unit sudah stand by.
                </p>
              </div>
              <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 className="font-bold text-slate-900 text-base">
                  Hotel &amp; Penginapan
                </h3>
                <p className="text-xs text-slate-600 mt-2 leading-relaxed">
                  <strong>Gratis 100%</strong> di seluruh hotel, homestay,
                  guesthouse, dan apartemen dalam area lingkar kota ringroad.
                </p>
              </div>
              <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 className="font-bold text-slate-900 text-base">
                  Bandara Internasional YIA
                </h3>
                <p className="text-xs text-slate-600 mt-2 leading-relaxed">
                  Melayani pengantaran ke Bandara YIA Kulon Progo dengan
                  penyesuaian biaya operasional tol &amp; bahan bakar yang sangat
                  terjangkau.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* 4. FASILITAS & GARANSI */}
        <section id="fasilitas" className="scroll-mt-24">
          <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div className="max-w-3xl mb-8">
              <span className="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-2">
                Perlindungan &amp; Kenyamanan
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                4. Fasilitas Termasuk &amp; Garansi Bebas Mogok
              </h2>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
              <div className="space-y-3 text-xs sm:text-sm text-slate-700">
                <h3 className="font-bold text-slate-900 text-base mb-2">
                  Perlengkapan Gratis:
                </h3>
                <div className="p-3 rounded-xl bg-slate-50">
                  <strong>2 Helm SNI Bersih:</strong> Model bogo stylish atau
                  standar half-face higienis tidak bau.
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <strong>2 Jas Hujan Berkualitas:</strong> Tipe setelan baju
                  celana tebal anti tembus air.
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <strong>Phone Holder Stang:</strong> Kokoh dan aman untuk
                  melihat petunjuk Google Maps.
                </div>
                <div className="p-3 rounded-xl bg-slate-50">
                  <strong>Kondisi Bensin Awal:</strong> Kendaraan terisi bensin
                  awal untuk langsung digunakan.
                </div>
              </div>

              <div className="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3 text-xs sm:text-sm text-emerald-950">
                <h3 className="font-bold text-emerald-950 text-base">
                  Garansi Bebas Khawatir (Safety First):
                </h3>
                <p>
                  <strong>1. Unit Diservis Resmi:</strong> Oli, rem, ban, aki,
                  dan kelistrikan dicek secara berkala setiap 2 minggu.
                </p>
                <p>
                  <strong>2. Ganti Unit Pengganti:</strong> Jika terjadi kendala
                  mekanis pada mesin selama masa sewa normal, tim teknisi kami
                  segera mengantar unit pengganti tanpa biaya tambahan.
                </p>
                <p>
                  <strong>3. Layanan Hotline 24 Jam:</strong> Admin dan mekanik
                  kami siaga 24 jam mendampingi perjalanan Anda.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* 5. FAQ */}
        <section id="faq" className="scroll-mt-24">
          <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div className="max-w-3xl mb-8">
              <span className="inline-block px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 uppercase tracking-wider mb-2">
                Tanya Jawab
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                5. Pertanyaan Umum yang Sering Ditanyakan
              </h2>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              {categories.map((category) => (
                <div key={category} className="space-y-3">
                  <h3 className="text-sm font-bold text-emerald-700 uppercase tracking-wider">
                    {category}
                  </h3>
                  {faqs
                    .filter((f) => f.category === category)
                    .map((f) => (
                      <div
                        key={f.id}
                        className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80"
                      >
                        <h4 className="font-bold text-slate-900 text-sm mb-1.5">
                          {f.question}
                        </h4>
                        <p className="text-xs text-slate-600 leading-relaxed">
                          {f.answer}
                        </p>
                      </div>
                    ))}
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Bottom CTA */}
        <div className="bg-gradient-to-r from-emerald-600 to-teal-700 text-white rounded-3xl p-8 sm:p-12 text-center space-y-4 shadow-xl">
          <h3 className="text-2xl sm:text-3xl font-extrabold">
            Siap Menjelajahi Kota Bersama NusantaraRent?
          </h3>
          <p className="text-sm text-emerald-100 max-w-xl mx-auto">
            Pesan armada pilihan Anda sekarang juga sebelum kehabisan tanggal
            dan dapatkan promo harga terbaik.
          </p>
          <div className="pt-2 flex flex-wrap justify-center gap-4">
            <Link
              href="/booking"
              className="px-8 py-3.5 bg-white text-emerald-800 font-extrabold rounded-2xl shadow-lg hover:bg-slate-100 transition active:scale-95 text-sm"
            >
              Pesan Sewa Sekarang &rarr;
            </Link>
            <a
              href={buildWhatsAppLink(
                "Halo Admin, saya mau sewa motor/mobil"
              )}
              target="_blank"
              rel="noopener noreferrer"
              className="px-8 py-3.5 bg-emerald-800/60 hover:bg-emerald-800 text-white font-bold rounded-2xl border border-emerald-400/30 transition text-sm"
            >
              Konsultasi via WhatsApp
            </a>
          </div>
        </div>
      </div>
    </>
  );
}
