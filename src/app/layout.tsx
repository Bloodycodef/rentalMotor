import type { Metadata } from "next";
import { Plus_Jakarta_Sans } from "next/font/google";
import { Suspense } from "react";
import "./globals.css";
import { Navbar } from "@/components/Navbar";
import { Footer } from "@/components/Footer";
import { buildWhatsAppLink } from "@/data/rentalData";

const plusJakartaSans = Plus_Jakarta_Sans({
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
});

export const metadata: Metadata = {
  title:
    "NusantaraRent - Rental Motor & Mobil Terpercaya | Syarat Mudah & Gratis Antar",
  description:
    "Pusat sewa motor dan mobil terpercaya. Unit tahun muda terawat, syarat mudah tanpa ribet, gratis antar jemput Stasiun & Hotel, siap 24 jam.",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const floatingWaUrl = buildWhatsAppLink(
    "Halo Admin NusantaraRent, saya mau sewa kendaraan."
  );

  return (
    <html lang="id" className="scroll-smooth">
      <body
        className={`${plusJakartaSans.className} bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen`}
      >
        <Suspense
          fallback={
            <div className="h-18 bg-white border-b border-slate-200" />
          }
        >
          <Navbar />
        </Suspense>

        <main className="flex-grow">{children}</main>

        {/* Floating WhatsApp CTA Button */}
        <aside
          aria-label="Bantuan WhatsApp"
          className="fixed bottom-6 right-6 z-50 flex items-center gap-3"
        >
          <a
            href={floatingWaUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="group flex items-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-full shadow-xl shadow-emerald-600/40 hover:shadow-emerald-600/60 transition transform hover:-translate-y-1"
          >
            <span className="relative flex h-3 w-3">
              <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75" />
              <span className="relative inline-flex rounded-full h-3 w-3 bg-white" />
            </span>
            <div className="hidden sm:block text-left">
              <p className="text-[10px] uppercase font-bold text-emerald-200 leading-none">
                Ada Pertanyaan?
              </p>
              <p className="text-xs font-bold leading-tight">
                Chat WhatsApp Admin
              </p>
            </div>
            <svg className="w-6 h-6 fill-current" viewBox="0 0 24 24">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.2.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086.159.058 1.011.477 1.184.564.173.087.289.13.332.203.043.072.043.419-.101.824zM12 2C6.477 2 2 6.477 2 12c0 1.891.524 3.66 1.436 5.176L2 22l4.98-1.382C8.423 21.493 10.155 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.71 0-3.308-.507-4.654-1.378l-.334-.214-3.078.855.855-3.078-.214-.334C3.707 14.508 3.2 12.91 3.2 11.2c0-4.852 3.948-8.8 8.8-8.8s8.8 3.948 8.8 8.8-3.948 8.8-8.8 8.8z" />
            </svg>
          </a>
        </aside>

        <Footer />
      </body>
    </html>
  );
}
