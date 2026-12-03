import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import TestimonialsAndFaq from "@/components/TestimonialsAndFaq";
import { getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function FaqPage() {
  const settings = await getSettingsMap();
  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />
      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Help Center</span>
          <h1 className="section-title mb-3">Frequently Asked Questions</h1>
        </div>
      </section>
      <main className="flex-1">
        <TestimonialsAndFaq />
      </main>
      <Footer settings={settings} />
    </div>
  );
}
