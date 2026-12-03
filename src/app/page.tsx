import React from "react";
import Link from "next/link";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import HeroSlider from "@/components/HeroSlider";
import SearchTabsWidget from "@/components/SearchTabsWidget";
import PromoSection from "@/components/PromoSection";
import TestimonialsAndFaq from "@/components/TestimonialsAndFaq";
import {
  getActiveFlights,
  getActiveHotels,
  getActiveVisas,
  getBanners,
  getPromoAds,
  getPublishedBlogs,
  getSettingsMap,
} from "@/lib/data";
import { resolveAssetPath, stripHtml } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function HomePage() {
  const [
    settings,
    banners,
    popularVisas,
    popularHotels,
    popularFlights,
    latestBlogs,
    companyAds,
    aboutAds,
    visaAds,
    flightAds,
  ] = await Promise.all([
    getSettingsMap(),
    getBanners(),
    getActiveVisas({ excludeSaudi: true, limit: 18 }),
    getActiveHotels(27),
    getActiveFlights(18),
    getPublishedBlogs(9),
    getPromoAds("company_ads"),
    getPromoAds("about_ads"),
    getPromoAds("visa_ads"),
    getPromoAds("flight_ads"),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <main className="flex-1">
        {/* 1. Hero Banner Slider */}
        <HeroSlider banners={banners} />

        {/* 2. Integrated Search Widget */}
        <SearchTabsWidget countries={popularVisas} />

        {/* 3. About Ads / Promo */}
        <PromoSection ads={aboutAds} id="about-ads-section" className="pb-0" />

        {/* 4. Popular VISA Destinations */}
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="section-subtitle block">Explore Destinations</span>
                <h2 className="section-title">Popular VISA Destinations</h2>
              </div>
              <Link href="/visa" className="btn-secondary-custom text-sm px-5 py-2.5">
                View All Countries <i className="bi bi-arrow-right ml-2" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {popularVisas.map((visa) => (
                <div key={visa._id} className="country-card flex flex-col">
                  <div className="country-card-img-wrapper">
                    <img
                      src={
                        resolveAssetPath(visa.featured_image) ||
                        "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80"
                      }
                      alt={visa.country_name}
                      className="country-card-img"
                    />
                    <span className="country-badge">
                      <i className="bi bi-clock mr-1" /> {visa.processing_time}
                    </span>
                  </div>
                  <div className="p-6 flex flex-col flex-1">
                    <span className="text-xs uppercase font-semibold text-[#ff6b35] tracking-wider mb-1">
                      {visa.visa_type}
                    </span>
                    <h3 className="text-xl font-bold text-[#1a1d20] mb-2">
                      {visa.country_name} VISA
                    </h3>
                    <p className="text-sm text-[#5d646a] line-clamp-2 mb-4">
                      {visa.requirements}
                    </p>
                    <div className="mt-auto pt-4 border-t border-[#ebe9e4] flex items-center justify-between gap-2">
                      <div>
                        <span className="block text-xs text-[#5d646a]">Starts from</span>
                        <span className="text-lg font-bold text-[#1a1d20]">
                          ${Number(visa.price).toFixed(2)}
                        </span>
                      </div>
                      <Link
                        href={`/visa-details/${visa._id}`}
                        className="btn-primary-custom text-sm px-4 py-2"
                      >
                        Apply Now
                      </Link>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* 5. Services Showcase */}
        <section className="section-padding bg-soft">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="text-center mb-12">
              <span className="section-subtitle block">What We Offer</span>
              <h2 className="section-title">
                Comprehensive Travel Solutions{" "}
                <i className="bi bi-airplane-fill plane-icon ml-2" />
              </h2>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {[
                {
                  icon: "bi-passport",
                  title: "VISA Consultancy",
                  desc: "Expert documentation review, embassy appointment scheduling, and high approval rate.",
                  href: "/visa",
                },
                {
                  icon: "bi-airplane-engines",
                  title: "Air Ticketing",
                  desc: "Competitive fares across 900+ global airlines for Economy, Business, and First Class.",
                  href: "/flight",
                },
                {
                  icon: "bi-building",
                  title: "Hotel Reservations",
                  desc: "Handpicked luxury resorts, boutique stays, and embassy-compliant hotel vouchers.",
                  href: "/hotel",
                },
                {
                  icon: "bi-globe-americas",
                  title: "Custom Packages",
                  desc: "Tailored corporate, family, and Umrah itineraries with 24/7 dedicated concierge.",
                  href: "/contact",
                },
              ].map((s, idx) => (
                <Link key={idx} href={s.href} className="service-box block no-underline">
                  <div className="w-14 h-14 rounded-2xl bg-white border border-[#ebe9e4] flex items-center justify-center text-[#ff6b35] text-2xl mb-5">
                    <i className={`bi ${s.icon}`} />
                  </div>
                  <h3 className="text-lg font-bold text-[#1a1d20] mb-2">{s.title}</h3>
                  <p className="text-sm text-[#5d646a] leading-relaxed">{s.desc}</p>
                </Link>
              ))}
            </div>
          </div>
        </section>

        {/* 6. Visa Ads */}
        <PromoSection ads={visaAds} id="visa-ads-section" />

        {/* 7. Popular Flight Deals */}
        <section className="section-padding bg-soft">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="section-subtitle block">Airlines & Routes</span>
                <h2 className="section-title">Featured Flight Deals</h2>
              </div>
              <Link href="/flight" className="btn-secondary-custom text-sm px-5 py-2.5">
                Book Custom Flight <i className="bi bi-arrow-right ml-2" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {popularFlights.map((flight) => (
                <div key={flight._id} className="flight-card flex flex-col justify-between">
                  <div>
                    <div className="flex items-center justify-between mb-4">
                      <span className="font-bold text-[#1a1d20]">{flight.airline_name}</span>
                      <span className="text-xs px-2.5 py-1 rounded-full bg-[#eef5f3] text-[#1a1d20] font-medium">
                        {flight.cabin_class}
                      </span>
                    </div>
                    <div className="flex items-center justify-between my-4">
                      <div>
                        <div className="text-xl font-bold text-[#1a1d20]">
                          {flight.departure_code}
                        </div>
                        <div className="text-xs text-[#5d646a]">
                          {flight.departure_airport}
                        </div>
                      </div>
                      <div className="flex flex-col items-center px-2">
                        <span className="text-[11px] text-[#ff6b35] font-semibold">
                          {flight.stops}
                        </span>
                        <i className="bi bi-airplane text-[#ff6b35] text-lg" />
                      </div>
                      <div className="text-right">
                        <div className="text-xl font-bold text-[#1a1d20]">
                          {flight.destination_code}
                        </div>
                        <div className="text-xs text-[#5d646a]">
                          {flight.destination_airport}
                        </div>
                      </div>
                    </div>
                  </div>
                  <div className="pt-4 border-t border-[#ebe9e4] flex items-center justify-between">
                    <div>
                      <span className="text-xs text-[#5d646a] block">
                        {flight.baggage_info || "Baggage Included"}
                      </span>
                      <span className="text-lg font-bold text-[#1a1d20]">
                        ${Number(flight.price).toFixed(0)}
                      </span>
                    </div>
                    <Link
                      href={`/flight?from=${encodeURIComponent(
                        flight.departure_airport
                      )}&to=${encodeURIComponent(flight.destination_airport)}`}
                      className="btn-primary-custom text-xs px-4 py-2"
                    >
                      Inquire
                    </Link>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* 8. Flight Ads */}
        <PromoSection ads={flightAds} id="flight-ads-section" />

        {/* 9. Luxury Hotels */}
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="section-subtitle block">Handpicked Stays</span>
                <h2 className="section-title">Luxury Hotels & Resorts</h2>
              </div>
              <Link href="/hotel" className="btn-secondary-custom text-sm px-5 py-2.5">
                Request Hotel Quote <i className="bi bi-arrow-right ml-2" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {popularHotels.map((hotel) => (
                <div key={hotel._id} className="hotel-card flex flex-col">
                  <div className="hotel-img-wrapper">
                    <img
                      src={
                        resolveAssetPath(hotel.featured_image) ||
                        "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80"
                      }
                      alt={hotel.hotel_name}
                      className="hotel-img"
                    />
                    <span className="hotel-rating">
                      <i className="bi bi-star-fill mr-1" />
                      {Number(hotel.rating).toFixed(1)}
                    </span>
                  </div>
                  <div className="p-5 flex flex-col flex-1">
                    <h3 className="text-lg font-bold text-[#1a1d20] mb-1">
                      {hotel.hotel_name}
                    </h3>
                    <p className="text-xs text-[#5d646a] mb-4">
                      <i className="bi bi-geo-alt text-[#ff6b35] mr-1" />
                      {hotel.location}
                    </p>
                    <div className="mt-auto pt-3 border-t border-[#ebe9e4] flex items-center justify-between">
                      <div>
                        <span className="text-xs text-[#5d646a]">Per night from </span>
                        <span className="text-lg font-bold text-[#1a1d20]">
                          ${Number(hotel.price).toFixed(0)}
                        </span>
                      </div>
                      <Link
                        href={`/hotel?destination=${encodeURIComponent(hotel.hotel_name)}`}
                        className="btn-primary-custom text-xs px-4 py-2"
                      >
                        Book Stay
                      </Link>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* 10. Why Choose Us */}
        <section id="why-choose-us" className="section-padding bg-green">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="text-center mb-12">
              <span className="section-subtitle block">Why ExploVisa</span>
              <h2 className="section-title">Why Travelers Choose Us</h2>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {[
                {
                  icon: "bi-shield-check",
                  title: "98.5% Visa Approval Rate",
                  desc: "Every application undergoes strict pre-submission verification by our senior immigration specialists.",
                },
                {
                  icon: "bi-lightning-charge",
                  title: "Fast-Track Processing",
                  desc: "Priority appointment booking, streamlined checklists, and real-time WhatsApp status notifications.",
                },
                {
                  icon: "bi-headset",
                  title: "24/7 Concierge Support",
                  desc: "Dedicated travel advisors available around the clock for itinerary changes and urgent assistance.",
                },
              ].map((f, i) => (
                <div key={i} className="feature-card">
                  <div className="feature-icon-wrapper">
                    <i className={`bi ${f.icon}`} />
                  </div>
                  <h3 className="text-xl font-bold text-[#1a1d20] mb-3">{f.title}</h3>
                  <p className="text-sm text-[#5d646a] leading-relaxed">{f.desc}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* 11. Company Ads */}
        <PromoSection ads={companyAds} id="company-ads-section" />

        {/* 12. Latest Travel Blogs */}
        <section className="section-padding">
          <div className="max-w-7xl mx-auto px-4 sm:px-6">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
              <div>
                <span className="section-subtitle block">Travel Chronicles</span>
                <h2 className="section-title">Latest Guides & VISA Tips</h2>
              </div>
              <Link href="/blog" className="btn-secondary-custom text-sm px-5 py-2.5">
                Read All Articles <i className="bi bi-arrow-right ml-2" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {latestBlogs.map((blog) => (
                <Link
                  key={blog._id}
                  href={`/blog/${blog.slug}`}
                  className="blog-card flex flex-col no-underline"
                >
                  <div className="h-52 overflow-hidden">
                    <img
                      src={
                        resolveAssetPath(blog.featured_image) ||
                        "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80"
                      }
                      alt={blog.title}
                      className="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                    />
                  </div>
                  <div className="p-6 flex flex-col flex-1">
                    <div className="flex items-center justify-between text-xs text-[#5d646a] mb-2">
                      <span>{new Date(blog.created_at).toLocaleDateString()}</span>
                      {blog.category_name && (
                        <span className="px-2.5 py-0.5 rounded-full bg-[#eef5f3] text-[#ff6b35] font-semibold">
                          {blog.category_name}
                        </span>
                      )}
                    </div>
                    <h3 className="text-lg font-bold text-[#1a1d20] mb-2 line-clamp-2">
                      {blog.title}
                    </h3>
                    <p className="text-sm text-[#5d646a] line-clamp-2 mb-4">
                      {stripHtml(blog.content).slice(0, 120)}...
                    </p>
                    <span className="mt-auto text-sm font-semibold text-[#ff6b35] inline-flex items-center gap-1">
                      Read More <i className="bi bi-arrow-right" />
                    </span>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>

        {/* 13. Testimonials & FAQ */}
        <TestimonialsAndFaq />
      </main>

      <Footer settings={settings} />
    </div>
  );
}
