"use client";

import React, { useState } from "react";

const TESTIMONIALS = [
  {
    text: "ExploVisa processed my Schengen visa in just 10 days! Their document checklist was crystal clear, and the WhatsApp support team answered every question within minutes.",
    name: "Tariqul Islam",
    role: "Business Traveler, Dhaka",
    avatar: "/assets/images/Male.png",
  },
  {
    text: "Got an incredible Business Class deal to London plus hotel booking near Strand. Truly seamless end-to-end travel management.",
    name: "Nusrat Jahan",
    role: "Corporate Executive",
    avatar: "/assets/images/female.png",
  },
  {
    text: "Our family Umrah package and UK tourist visas were handled with utmost professionalism. Zero hidden charges and complete transparency.",
    name: "Mahmudul Hasan",
    role: "Family Traveler",
    avatar: "/assets/images/Male.png",
  },
];

const FAQS = [
  {
    q: "How long does standard VISA processing take?",
    a: "Processing times vary by embassy: Thailand and Malaysia eVisas take 2–5 working days, while UK, US, and Schengen visas typically take 10–20 working days after biometrics.",
  },
  {
    q: "Can I submit my passport scan online securely?",
    a: "Yes! Our VISA application form validates file types (PDF, JPG, PNG) and stores your documents securely for our visa officers to review.",
  },
  {
    q: "Do you provide flight and hotel itineraries for visa applications?",
    a: "Yes, we arrange verifiable flight itineraries and hotel reservation vouchers tailored for embassy visa submissions.",
  },
  {
    q: "How can I track my application or contact an agent urgently?",
    a: "After submitting any form, you can connect directly with our dedicated WhatsApp hotline for real-time updates and priority assistance.",
  },
];

export default function TestimonialsAndFaq() {
  const [openFaq, setOpenFaq] = useState<number | null>(0);

  return (
    <>
      {/* Testimonials Section */}
      <section className="section-padding bg-soft">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="text-center mb-12">
            <span className="section-subtitle block">Client Stories</span>
            <h2 className="section-title">Trusted by Global Travelers</h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {TESTIMONIALS.map((t, i) => (
              <div key={i} className="testimonial-card flex flex-col justify-between">
                <div>
                  <div className="text-[#f39c12] text-sm mb-4 flex gap-1">
                    <i className="bi bi-star-fill" />
                    <i className="bi bi-star-fill" />
                    <i className="bi bi-star-fill" />
                    <i className="bi bi-star-fill" />
                    <i className="bi bi-star-fill" />
                  </div>
                  <p className="italic text-[#3a3e42] leading-relaxed mb-6">
                    &ldquo;{t.text}&rdquo;
                  </p>
                </div>
                <div className="flex items-center gap-3.5">
                  <img
                    src={t.avatar}
                    alt={t.name}
                    className="w-12 h-12 rounded-full object-cover border border-[#ebe9e4]"
                  />
                  <div>
                    <div className="font-semibold text-[#1a1d20]">{t.name}</div>
                    <div className="text-xs text-[#5d646a]">{t.role}</div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ Accordion Section */}
      <section className="section-padding">
        <div className="max-w-4xl mx-auto px-4 sm:px-6">
          <div className="text-center mb-10">
            <span className="section-subtitle block">Quick Answers</span>
            <h2 className="section-title">Frequently Asked Questions</h2>
          </div>

          <div className="space-y-4">
            {FAQS.map((item, idx) => {
              const isOpen = openFaq === idx;
              return (
                <div
                  key={idx}
                  className="border border-[#ebe9e4] rounded-2xl overflow-hidden bg-white shadow-sm"
                >
                  <button
                    type="button"
                    onClick={() => setOpenFaq(isOpen ? null : idx)}
                    className={`w-full px-6 py-5 text-left font-semibold flex items-center justify-between transition-colors cursor-pointer ${
                      isOpen ? "bg-[#faf9f6] text-[#ff6b35]" : "bg-white text-[#1a1d20]"
                    }`}
                  >
                    <span>{item.q}</span>
                    <i
                      className={`bi bi-chevron-down transition-transform ${
                        isOpen ? "rotate-180 text-[#ff6b35]" : ""
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <div className="px-6 py-5 text-sm sm:text-base text-[#3a3e42] leading-relaxed border-t border-[#ebe9e4]">
                      {item.a}
                    </div>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      </section>
    </>
  );
}
