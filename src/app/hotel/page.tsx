import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import HotelBookingForm from "@/components/HotelBookingForm";
import { getActiveHotels, getSettingsMap } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function HotelPage({
  searchParams,
}: {
  searchParams: Promise<{ destination?: string }>;
}) {
  const params = await searchParams;
  const [settings, hotels] = await Promise.all([
    getSettingsMap(),
    getActiveHotels(120),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Worldwide Accommodation</span>
          <h1 className="section-title mb-3">Luxury Hotels & Stays</h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Curated 4-star and 5-star properties worldwide at exclusive agency rates.
          </p>
        </div>
      </section>

      <main className="flex-1">
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <HotelBookingForm initialDestination={params.destination || ""} />
          </div>
        </section>

        <section className="section-padding bg-soft">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <h2 className="section-title mb-8">Featured Properties</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {hotels.map((h) => (
                <div key={h._id} className="hotel-card flex flex-col">
                  <div className="hotel-img-wrapper">
                    <img
                      src={
                        resolveAssetPath(h.featured_image) ||
                        "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80"
                      }
                      alt={h.hotel_name}
                      className="hotel-img"
                    />
                    <span className="hotel-rating">
                      <i className="bi bi-star-fill mr-1" />
                      {Number(h.rating).toFixed(1)}
                    </span>
                  </div>
                  <div className="p-5 flex flex-col flex-1">
                    <h3 className="text-lg font-bold text-[#1a1d20] mb-1">
                      {h.hotel_name}
                    </h3>
                    <p className="text-xs text-[#5d646a] mb-4">
                      <i className="bi bi-geo-alt text-[#ff6b35] mr-1" />
                      {h.location}
                    </p>
                    <div className="mt-auto pt-3 border-t border-[#ebe9e4] flex items-center justify-between">
                      <span className="text-lg font-bold text-[#1a1d20]">
                        ${Number(h.price).toFixed(0)}{" "}
                        <span className="text-xs font-normal text-[#5d646a]">/ night</span>
                      </span>
                      <a
                        href={`?destination=${encodeURIComponent(h.hotel_name)}`}
                        className="btn-primary-custom text-xs px-4 py-2"
                      >
                        Inquire Now
                      </a>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      </main>

      <Footer settings={settings} />
    </div>
  );
}
