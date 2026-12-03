"use client";

import React, { useEffect, useState } from "react";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { SettingsMap } from "@/lib/data";
import { buildWhatsAppUrl, resolveAssetPath } from "@/lib/utils";

const NAV_LINKS = [
  { href: "/", label: "Home" },
  { href: "/visa", label: "VISA" },
  { href: "/flight", label: "Flight" },
  { href: "/hotel", label: "Hotel" },
  { href: "/blog", label: "Blog" },
  { href: "/about", label: "About" },
  { href: "/contact", label: "Contact Us" },
];

export default function Navbar({ settings }: { settings: SettingsMap }) {
  const pathname = usePathname();
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40);
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  const siteName = settings.site_name || "ExploVisa";
  const siteLogo = resolveAssetPath(settings.logo_url);
  const brandMode = settings.header_brand_mode || "both";
  const showLogo = Boolean(siteLogo) && brandMode !== "text_only";
  const showText = !siteLogo || brandMode !== "logo_only";
  const whatsappNumber = settings.whatsapp_number || "";
  const hotlineDisplay = settings.hotline_phone || settings.contact_phone || "WhatsApp";

  const isActive = (href: string) => {
    if (href === "/") return pathname === "/";
    return pathname.startsWith(href);
  };

  return (
    <>
      <header className="fixed top-0 left-0 right-0 w-full z-50">
        <nav
          className={`navbar-custom glass-panel transition-all ${
            scrolled ? "scrolled py-2" : "py-2.5 lg:py-3"
          }`}
        >
          <div className="max-w-[1440px] mx-auto px-3 sm:px-5 lg:px-6 xl:px-10 flex items-center justify-between gap-2 flex-wrap lg:flex-nowrap">
            <Link
              href="/"
              className="flex items-center m-0 min-w-0 max-w-[calc(100%-56px)] lg:max-w-none no-underline"
            >
              {showLogo ? (
                <>
                  <img
                    src={siteLogo}
                    alt={`${siteName} Logo`}
                    className={`${showText ? "mr-2" : ""} shrink-0 w-auto object-contain transition-all ${
                      scrolled ? "h-10 sm:h-12" : "h-11 sm:h-14 lg:h-16 xl:h-[70px]"
                    }`}
                  />
                  {showText && (
                    <span className="font-logo text-[#1a1d20] flex items-center text-base sm:text-lg lg:text-xl xl:text-2xl truncate">
                      {siteName}
                    </span>
                  )}
                </>
              ) : (
                <span className="font-logo text-[#1a1d20] flex items-center text-lg sm:text-xl xl:text-2xl truncate">
                  <span className="text-primary-color mr-2">
                    <i className="bi bi-airplane-engines" />
                  </span>
                  <span className="truncate">{siteName}</span>
                </span>
              )}
            </Link>

            <button
              type="button"
              onClick={() => setMobileOpen((prev) => !prev)}
              className="lg:hidden p-2 rounded-lg border border-gray-200 bg-white/80 shrink-0"
              aria-label="Toggle navigation"
              aria-expanded={mobileOpen}
            >
              <i className={`bi ${mobileOpen ? "bi-x-lg" : "bi-list"} text-xl text-[#1a1d20]`} />
            </button>

            <div
              className={`${
                mobileOpen ? "flex" : "hidden"
              } lg:flex flex-col lg:flex-row lg:items-center w-full lg:w-auto lg:flex-1 justify-between mt-3 lg:mt-0 pb-3 lg:pb-0`}
            >
              <ul className="mx-auto mb-3 lg:mb-0 flex flex-col lg:flex-row lg:items-center gap-1 xl:gap-2 list-none p-0">
                {NAV_LINKS.map((item) => (
                  <li key={item.href}>
                    <Link
                      href={item.href}
                      onClick={() => setMobileOpen(false)}
                      className={`nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap ${
                        isActive(item.href) ? "active" : ""
                      }`}
                    >
                      {item.label}
                    </Link>
                  </li>
                ))}
              </ul>

              <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 lg:gap-2 shrink-0">
                {whatsappNumber && (
                  <a
                    href={buildWhatsAppUrl(
                      whatsappNumber,
                      "Hello, I want to inquire about visa/travel services."
                    )}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="btn-hotline-custom text-white text-sm xl:text-base px-4 py-2.5 whitespace-nowrap"
                  >
                    <i className="bi bi-whatsapp mr-2" />
                    {hotlineDisplay}
                  </a>
                )}
                <Link
                  href="/visa"
                  onClick={() => setMobileOpen(false)}
                  className="btn-primary-custom text-white text-sm xl:text-base px-4 xl:px-5 py-2.5 whitespace-nowrap"
                >
                  Apply Now
                </Link>
              </div>
            </div>
          </div>
        </nav>
      </header>
      <div className="pt-[68px] sm:pt-[80px] lg:pt-[90px] xl:pt-[98px]" />
    </>
  );
}
