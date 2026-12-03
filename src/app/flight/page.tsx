import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import FlightBookingForm from "@/components/FlightBookingForm";
import PromoSection from "@/components/PromoSection";
import { getActiveFlights, getPromoAds, getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function FlightPage({
  searchParams,
}: {
  searchParams: Promise<{ from?: string; to?: string }>;
}) {
  const params = await searchParams;
  const [settings, flights, flightAds] = await Promise.all([
    getSettingsMap(),
    getActiveFlights(120),
    getPromoAds("flight_ads"),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Global Air Ticketing</span>
          <h1 className="section-title mb-3">Flight Reservations & Deals</h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Direct and connecting routes across 900+ international airlines with flexible
            ticketing and priority lounge options.
          </p>
        </div>
      </section>

      <main className="flex-1">
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <FlightBookingForm
              initialFrom={params.from || ""}
              initialTo={params.to || ""}
            />
          </div>
        </section>

        <PromoSection ads={flightAds} id="flight-page-ads" className="bg-soft" />

        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <h2 className="section-title mb-8">Popular Routes & Fares</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {flights.map((f) => (
                <div key={f._id} className="flight-card flex flex-col justify-between">
                  <div>
                    <div className="flex items-center justify-between mb-4">
                      <span className="font-bold text-[#1a1d20]">{f.airline_name}</span>
                      <span className="text-xs px-2.5 py-1 rounded-full bg-[#eef5f3] font-medium">
                        {f.cabin_class}
                      </span>
                    </div>
                    <div className="flex items-center justify-between my-4">
                      <div>
                        <div className="text-xl font-bold">{f.departure_code}</div>
                        <div className="text-xs text-[#5d646a]">{f.departure_airport}</div>
                      </div>
                      <div className="flex flex-col items-center">
                        <span className="text-[11px] text-[#ff6b35] font-semibold">
                          {f.stops}
                        </span>
                        <i className="bi bi-airplane text-[#ff6b35]" />
                      </div>
                      <div className="text-right">
                        <div className="text-xl font-bold">{f.destination_code}</div>
                        <div className="text-xs text-[#5d646a]">{f.destination_airport}</div>
                      </div>
                    </div>
                  </div>
                  <div className="pt-4 border-t border-[#ebe9e4] flex items-center justify-between">
                    <div>
                      <span className="text-xs text-[#5d646a] block">{f.baggage_info}</span>
                      <span className="text-lg font-bold">${Number(f.price).toFixed(0)}</span>
                    </div>
                    <a
                      href={`?from=${encodeURIComponent(f.departure_airport)}&to=${encodeURIComponent(
                        f.destination_airport
                      )}`}
                      className="btn-primary-custom text-xs px-4 py-2"
                    >
                      Select Route
                    </a>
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
