import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function TermsPage() {
  const settings = await getSettingsMap();
  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />
      <main className="flex-1 section-padding">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
          <h1 className="section-title">Terms & Conditions</h1>
          <p className="text-[#3a3e42] leading-relaxed">
            By using {settings.site_name || "AeroVisa & Travels"}, you agree to provide
            accurate personal and travel information for visa and ticketing processing.
          </p>
          <h2 className="text-xl font-bold text-[#1a1d20]">1. Embassy Discretion</h2>
          <p className="text-[#3a3e42] leading-relaxed">
            Visa approval decisions rest solely with the respective embassy or consulate.
            Our agency provides professional documentation review and submission support.
          </p>
          <h2 className="text-xl font-bold text-[#1a1d20]">2. Fees & Refunds</h2>
          <p className="text-[#3a3e42] leading-relaxed">
            Embassy fees are non-refundable once submitted. Airline and hotel cancellation
            policies depend on the fare class and property rules selected at booking.
          </p>
        </div>
      </main>
      <Footer settings={settings} />
    </div>
  );
}
