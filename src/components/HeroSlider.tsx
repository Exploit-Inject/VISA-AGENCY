"use client";

import React, { useEffect, useState } from "react";
import Link from "next/link";
import { BannerDoc } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

const FALLBACK_SLIDES: BannerDoc[] = [
  {
    _id: "fallback-1",
    image_path:
      "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80",
    title: "900+ Airlines | 70+ Countries",
    subtitle: "Connecting You Globally",
    link_url: "/visa",
    order_index: 0,
  },
];

export default function HeroSlider({ banners }: { banners: BannerDoc[] }) {
  const slides = banners.length > 0 ? banners : FALLBACK_SLIDES;
  const [active, setActive] = useState(0);

  useEffect(() => {
    if (slides.length <= 1) return;
    const timer = setInterval(() => {
      setActive((prev) => (prev + 1) % slides.length);
    }, 5500);
    return () => clearInterval(timer);
  }, [slides.length]);

  const prev = () => setActive((p) => (p - 1 + slides.length) % slides.length);
  const next = () => setActive((p) => (p + 1) % slides.length);

  return (
    <section className="hero-slider-container">
      {slides.map((banner, idx) => {
        const bgUrl = resolveAssetPath(banner.image_path) || FALLBACK_SLIDES[0].image_path;
        const href = banner.link_url
          ? banner.link_url.startsWith("http") || banner.link_url.startsWith("/")
            ? banner.link_url
            : `/${banner.link_url.replace(/\.php$/, "")}`
          : "/visa";

        return (
          <div
            key={banner._id}
            className={`hero-slide ${idx === active ? "active" : ""}`}
            style={{ backgroundImage: `url('${bgUrl}')` }}
          >
            <div className="hero-content">
              <div className="max-w-7xl mx-auto w-full px-4 sm:px-6">
                <div className="max-w-3xl">
                  {banner.subtitle && (
                    <span className="inline-block bg-[#ff6b35] text-white px-3.5 py-1.5 rounded-full mb-3 text-xs sm:text-sm font-semibold">
                      {banner.subtitle}
                    </span>
                  )}
                  <h1 className="hero-title">{banner.title}</h1>
                  <p className="hero-subtitle">
                    Experience smooth global transitions with our boutique travel administration,
                    customized routes, and rapid visa configurations.
                  </p>
                  <div className="flex flex-col sm:flex-row gap-3">
                    <Link href={href} className="btn-primary-custom px-6 py-3 text-center">
                      Explore Now
                    </Link>
                    <a
                      href="#why-choose-us"
                      className="border border-white/60 text-white hover:bg-white hover:text-[#1a1d20] px-6 py-3 text-center rounded-2xl font-medium transition-all"
                    >
                      Learn More
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        );
      })}

      {slides.length > 1 && (
        <div className="hero-ctrl">
          <button
            type="button"
            onClick={prev}
            className="hero-ctrl-btn"
            aria-label="Previous Slide"
          >
            <i className="bi bi-chevron-left" />
          </button>
          <button
            type="button"
            onClick={next}
            className="hero-ctrl-btn"
            aria-label="Next Slide"
          >
            <i className="bi bi-chevron-right" />
          </button>
        </div>
      )}
    </section>
  );
}
