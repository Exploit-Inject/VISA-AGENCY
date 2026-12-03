import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import PromoSection from "@/components/PromoSection";
import { getPromoAds, getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function AboutPage() {
  const [settings, aboutAds] = await Promise.all([
    getSettingsMap(),
    getPromoAds("about_ads"),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">About Our Agency</span>
          <h1 className="section-title mb-3">
            {settings.site_name || "ExploVisa"}
          </h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Your trusted partner for global VISA consultancy, corporate flight mapping,
            and curated luxury hotel reservations.
          </p>
        </div>
      </section>

      <main className="flex-1">
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-14">
              {[
                { num: "15,000+", label: "Visas Approved" },
                { num: "98.5%", label: "Approval Success Rate" },
                { num: "70+", label: "Countries Covered" },
                { num: "900+", label: "Airline Partners" },
              ].map((stat, i) => (
                <div
                  key={i}
                  className="bg-soft border border-[#ebe9e4] rounded-2xl p-6 text-center"
                >
                  <div className="text-3xl sm:text-4xl font-bold text-[#ff6b35] mb-1">
                    {stat.num}
                  </div>
                  <div className="text-sm font-semibold text-[#1a1d20]">{stat.label}</div>
                </div>
              ))}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
              <div>
                <span className="section-subtitle block">Our Mission</span>
                <h2 className="section-title mb-4">
                  Making Global Travel Seamless & Stress-Free
                </h2>
                <p className="text-[#3a3e42] leading-relaxed mb-4">
                  {settings.footer_about_text ||
                    "We combine deep embassy documentation expertise with personalized travel concierge service to ensure every journey starts smoothly."}
                </p>
                <p className="text-[#5d646a] leading-relaxed">
                  From Schengen, UK, US, and Canadian tourist visas to Umrah pilgrimages and
                  executive flight itineraries, our dedicated consultants guide you at every step.
                </p>
              </div>
              <div className="rounded-2xl overflow-hidden border border-[#ebe9e4] shadow-md h-80">
                <img
                  src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1000&q=80"
                  alt="Our Team"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>
          </div>
        </section>

        <PromoSection ads={aboutAds} id="about-page-ads" className="bg-soft" />
      </main>

      <Footer settings={settings} />
    </div>
  );
}
