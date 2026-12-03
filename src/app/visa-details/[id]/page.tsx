import React from "react";
import { notFound } from "next/navigation";
import Link from "next/link";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import VisaApplyForm from "@/components/VisaApplyForm";
import { getSettingsMap, getVisaById } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function VisaDetailsPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const { id } = await params;
  const [settings, visa] = await Promise.all([getSettingsMap(), getVisaById(id)]);

  if (!visa) notFound();

  const checklist = (visa.documents || "")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-10 sm:py-14">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <Link
            href="/visa"
            className="text-sm font-medium text-[#ff6b35] inline-flex items-center mb-4"
          >
            <i className="bi bi-arrow-left mr-2" /> Back to All VISA Packages
          </Link>
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
              <span className="inline-block px-3 py-1 rounded-full bg-[#eef5f3] text-[#ff6b35] text-xs font-bold uppercase mb-2">
                {visa.visa_type}
              </span>
              <h1 className="text-3xl sm:text-4xl font-bold text-[#1a1d20]">
                {visa.country_name} VISA Processing
              </h1>
            </div>
            <div className="bg-white border border-[#ebe9e4] rounded-2xl px-6 py-4 shadow-sm">
              <span className="text-xs text-[#5d646a] block">Package Starting From</span>
              <span className="text-2xl font-bold text-[#ff6b35]">
                ${Number(visa.price).toFixed(2)}
              </span>
            </div>
          </div>
        </div>
      </section>

      <main className="flex-1 section-padding">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <div className="lg:col-span-7 space-y-8">
              <div className="rounded-2xl overflow-hidden border border-[#ebe9e4] shadow-sm h-72 sm:h-96">
                <img
                  src={
                    resolveAssetPath(visa.featured_image) ||
                    "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1000&q=80"
                  }
                  alt={visa.country_name}
                  className="w-full h-full object-cover"
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-5">
                  <div className="text-xs text-[#5d646a] mb-1">Processing Time</div>
                  <div className="text-lg font-bold text-[#1a1d20]">
                    <i className="bi bi-clock text-[#ff6b35] mr-2" />
                    {visa.processing_time}
                  </div>
                </div>
                <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-5">
                  <div className="text-xs text-[#5d646a] mb-1">Country Code</div>
                  <div className="text-lg font-bold text-[#1a1d20]">
                    <i className="bi bi-globe text-[#ff6b35] mr-2" />
                    {visa.country_code}
                  </div>
                </div>
              </div>

              <div className="bg-white border border-[#ebe9e4] rounded-2xl p-6 sm:p-8">
                <h2 className="text-xl font-bold text-[#1a1d20] mb-3">
                  Overview & Requirements
                </h2>
                <p className="text-[#3a3e42] leading-relaxed whitespace-pre-line">
                  {visa.requirements}
                </p>
              </div>

              {checklist.length > 0 && (
                <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-6 sm:p-8">
                  <h2 className="text-xl font-bold text-[#1a1d20] mb-4">
                    Required Documents Checklist
                  </h2>
                  <ul className="space-y-2.5 list-none p-0">
                    {checklist.map((item, idx) => (
                      <li key={idx} className="flex items-start gap-2.5 text-[#3a3e42]">
                        <i className="bi bi-check-circle-fill text-[#25d366] mt-0.5 shrink-0" />
                        <span>{item}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              )}

              {visa.fees && (
                <div className="bg-green border border-[#ebe9e4] rounded-2xl p-6 sm:p-8">
                  <h2 className="text-xl font-bold text-[#1a1d20] mb-2">
                    Fee Breakdown
                  </h2>
                  <p className="text-[#3a3e42] leading-relaxed">{visa.fees}</p>
                </div>
              )}

              {visa.gallery && visa.gallery.length > 0 && (
                <div>
                  <h2 className="text-xl font-bold text-[#1a1d20] mb-4">Gallery</h2>
                  <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    {visa.gallery.map((img, i) => (
                      <img
                        key={i}
                        src={resolveAssetPath(img)}
                        alt={`${visa.country_name} ${i + 1}`}
                        className="rounded-xl h-36 w-full object-cover border border-[#ebe9e4]"
                      />
                    ))}
                  </div>
                </div>
              )}
            </div>

            <div className="lg:col-span-5">
              <VisaApplyForm visaId={visa._id} countryName={visa.country_name} />
            </div>
          </div>
        </div>
      </main>

      <Footer settings={settings} />
    </div>
  );
}
