import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import ContactFormClient from "@/components/ContactFormClient";
import { getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function ContactPage() {
  const settings = await getSettingsMap();

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Get In Touch</span>
          <h1 className="section-title mb-3">Contact Our Travel Experts</h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Visit our head office or reach out online for immediate visa and ticketing consultation.
          </p>
        </div>
      </section>

      <main className="flex-1 section-padding">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div className="lg:col-span-5 space-y-5">
              <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-6">
                <h3 className="font-bold text-lg text-[#1a1d20] mb-4">
                  Head Office Information
                </h3>
                <ul className="space-y-4 list-none p-0 text-sm text-[#3a3e42]">
                  <li className="flex items-start gap-3">
                    <i className="bi bi-geo-alt-fill text-[#ff6b35] text-lg" />
                    <span>{settings.contact_address}</span>
                  </li>
                  <li className="flex items-center gap-3">
                    <i className="bi bi-telephone-fill text-[#ff6b35] text-lg" />
                    <span>{settings.contact_phone}</span>
                  </li>
                  <li className="flex items-center gap-3">
                    <i className="bi bi-envelope-fill text-[#ff6b35] text-lg" />
                    <span>{settings.contact_email}</span>
                  </li>
                </ul>
              </div>

              <div className="rounded-2xl overflow-hidden border border-[#ebe9e4] h-72">
                <iframe
                  title="Office Location"
                  src="https://www.google.com/maps?q=Gulshan,+Dhaka,+Bangladesh&output=embed"
                  className="w-full h-full border-0"
                  loading="lazy"
                />
              </div>
            </div>

            <div className="lg:col-span-7">
              <ContactFormClient />
            </div>
          </div>
        </div>
      </main>

      <Footer settings={settings} />
    </div>
  );
}
