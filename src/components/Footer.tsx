import React from "react";
import Link from "next/link";
import { SettingsMap } from "@/lib/data";
import { buildWhatsAppUrl, resolveAssetPath } from "@/lib/utils";

export default function Footer({ settings }: { settings: SettingsMap }) {
  const siteName = settings.site_name || "ExploVisa";
  const footerPhone = settings.contact_phone || "";
  const footerEmail = settings.contact_email || "";
  const footerAddress = settings.contact_address || "";
  const footerText =
    settings.footer_text || "© 2026 ExploVisa. All rights reserved.";
  const whatsappPhone = settings.whatsapp_number || "";
  const footerLogo = resolveAssetPath(settings.logo_url);
  const footerHotline = settings.hotline_phone || "";
  const customLabel = settings.custom_phone_label || "";
  const customNumber = settings.custom_phone_number || "";
  const footerAbout =
    settings.footer_about_text ||
    "My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations.";

  const floatMsg =
    "Hello! I am visiting your website and would like to inquire about VISA processing and travel services.";

  return (
    <>
      {whatsappPhone && (
        <a
          href={buildWhatsAppUrl(whatsappPhone, floatMsg)}
          className="whatsapp-float animate-bounce"
          target="_blank"
          rel="noopener noreferrer"
          title="Chat with our Expert on WhatsApp"
          aria-label="Chat with our Expert on WhatsApp"
        >
          <i className="bi bi-whatsapp" />
        </a>
      )}

      <footer className="footer-custom mt-auto pt-12 sm:pt-16 lg:pt-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            <div className="sm:col-span-2 lg:col-span-4">
              <h5 className="font-bold text-white mb-4 text-lg sm:text-xl flex items-center">
                <i className="bi bi-airplane-engines text-primary-color mr-2" />
                {siteName}
              </h5>
              <p className="mb-4 text-gray-400 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                {footerAbout}
              </p>

              <div className="flex flex-wrap gap-2.5">
                {settings.social_facebook && (
                  <a
                    href={settings.social_facebook}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="social-icon-btn"
                    aria-label="Facebook"
                  >
                    <i className="bi bi-facebook" />
                  </a>
                )}
                {settings.social_twitter && (
                  <a
                    href={settings.social_twitter}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="social-icon-btn"
                    aria-label="Twitter"
                  >
                    <i className="bi bi-twitter-x" />
                  </a>
                )}
                {settings.social_instagram && (
                  <a
                    href={settings.social_instagram}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="social-icon-btn"
                    aria-label="Instagram"
                  >
                    <i className="bi bi-instagram" />
                  </a>
                )}
                {settings.social_linkedin && (
                  <a
                    href={settings.social_linkedin}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="social-icon-btn"
                    aria-label="LinkedIn"
                  >
                    <i className="bi bi-linkedin" />
                  </a>
                )}
              </div>

              <div className="mt-5">
                {footerLogo ? (
                  <img
                    src={footerLogo}
                    alt={`${siteName} Logo`}
                    className="h-16 sm:h-20 w-auto object-contain max-w-full"
                  />
                ) : (
                  <span className="text-xl font-bold text-white flex items-center">
                    <span className="text-primary-color mr-2">
                      <i className="bi bi-airplane-engines" />
                    </span>
                    {siteName}
                  </span>
                )}
              </div>
            </div>

            <div className="lg:col-span-2">
              <h5 className="font-semibold text-white mb-4 text-base sm:text-lg">
                Our Services
              </h5>
              <ul className="footer-links space-y-2.5 text-sm sm:text-base list-none p-0">
                <li><Link href="/visa">VISA Processing</Link></li>
                <li><Link href="/flight">Flight Reservations</Link></li>
                <li><Link href="/hotel">Hotel Bookings</Link></li>
                <li><Link href="/blog">Travel Blog</Link></li>
                <li><Link href="/about">About Us</Link></li>
              </ul>
            </div>

            <div className="lg:col-span-2">
              <h5 className="font-semibold text-white mb-4 text-base sm:text-lg">
                Support & Legal
              </h5>
              <ul className="footer-links space-y-2.5 text-sm sm:text-base list-none p-0">
                <li><Link href="/faq">FAQs</Link></li>
                <li><Link href="/contact">Contact Support</Link></li>
                <li><Link href="/privacy">Privacy Policy</Link></li>
                <li><Link href="/terms">Terms & Conditions</Link></li>
              </ul>
            </div>

            <div className="sm:col-span-2 lg:col-span-4">
              <h5 className="font-semibold text-white mb-4 text-base sm:text-lg">
                Head Office
              </h5>
              <ul className="list-none p-0 text-gray-400 space-y-3 text-sm sm:text-base">
                {footerAddress && (
                  <li className="flex items-start">
                    <span className="text-primary-color mr-3 shrink-0">
                      <i className="bi bi-geo-alt-fill" />
                    </span>
                    <span className="break-words">{footerAddress}</span>
                  </li>
                )}
                {footerPhone && (
                  <li className="flex items-center">
                    <span className="text-primary-color mr-3 shrink-0">
                      <i className="bi bi-telephone-fill" />
                    </span>
                    <span>{footerPhone}</span>
                  </li>
                )}
                {footerHotline && (
                  <li className="flex items-center">
                    <span className="text-primary-color mr-3 shrink-0">
                      <i className="bi bi-headset" />
                    </span>
                    <span>Hotline: {footerHotline}</span>
                  </li>
                )}
                {customNumber && (
                  <li className="flex items-center">
                    <span className="text-primary-color mr-3 shrink-0">
                      <i className="bi bi-telephone-plus-fill" />
                    </span>
                    <span>
                      {customLabel || "Visa Support"}: {customNumber}
                    </span>
                  </li>
                )}
                {footerEmail && (
                  <li className="flex items-center">
                    <span className="text-primary-color mr-3 shrink-0">
                      <i className="bi bi-envelope-fill" />
                    </span>
                    <span className="break-all">{footerEmail}</span>
                  </li>
                )}
              </ul>
            </div>
          </div>

          <div className="footer-bottom mt-10 sm:mt-12 pt-6 pb-6">
            <div className="flex flex-col md:flex-row items-center justify-between gap-4">
              <div className="text-center md:text-left">
                <span className="text-xs sm:text-sm text-gray-400">{footerText}</span>
              </div>
              <div className="flex flex-col sm:flex-row items-center gap-2 sm:gap-3">
                <span className="text-xs sm:text-sm text-gray-400 whitespace-nowrap">
                  Accepted Payments:
                </span>
                <img
                  src="/assets/images/payments.png"
                  alt="Accepted Payments"
                  className="rounded max-h-14 sm:max-h-20 w-auto object-contain border border-white/10"
                />
              </div>
            </div>
          </div>
        </div>
      </footer>
    </>
  );
}
