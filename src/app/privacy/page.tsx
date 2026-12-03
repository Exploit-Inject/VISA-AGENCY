import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function PrivacyPage() {
  const settings = await getSettingsMap();
  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />
      <main className="flex-1 section-padding">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
          <h1 className="section-title">Privacy Policy</h1>
          <p className="text-[#3a3e42] leading-relaxed">
            {settings.site_name || "AeroVisa & Travels"} respects your privacy and protects
            all personal and passport documentation submitted through our platform.
          </p>
          <h2 className="text-xl font-bold text-[#1a1d20]">1. Information We Collect</h2>
          <p className="text-[#3a3e42] leading-relaxed">
            We collect contact details, passport numbers, travel itineraries, and uploaded
            passport scans solely for processing your visa, flight, and hotel requests.
          </p>
          <h2 className="text-xl font-bold text-[#1a1d20]">2. Document Security</h2>
          <p className="text-[#3a3e42] leading-relaxed">
            Uploaded files are stored with randomized filenames in access-restricted
            directories and are only accessible to authorized visa specialists.
          </p>
        </div>
      </main>
      <Footer settings={settings} />
    </div>
  );
}
