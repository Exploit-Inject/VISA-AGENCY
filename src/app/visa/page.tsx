import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import VisaDirectoryClient from "@/components/VisaDirectoryClient";
import PromoSection from "@/components/PromoSection";
import { getActiveVisas, getPromoAds, getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function VisaPage({
  searchParams,
}: {
  searchParams: Promise<{ search?: string; type?: string }>;
}) {
  const params = await searchParams;
  const [settings, visas, visaAds] = await Promise.all([
    getSettingsMap(),
    getActiveVisas({ limit: 120 }),
    getPromoAds("visa_ads"),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Global Immigration & E-Visa</span>
          <h1 className="section-title mb-3">Explore VISA Packages</h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Browse our curated global visa destinations with transparent fee structures,
            clear document checklists, and fast-track processing.
          </p>
        </div>
      </section>

      <main className="flex-1">
        <VisaDirectoryClient
          visas={visas}
          initialSearch={params.search || ""}
          initialType={params.type || ""}
        />
        <PromoSection ads={visaAds} id="visa-page-ads" className="bg-soft" />
      </main>

      <Footer settings={settings} />
    </div>
  );
}
