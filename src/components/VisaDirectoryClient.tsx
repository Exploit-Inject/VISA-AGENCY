"use client";

import React, { useMemo, useState } from "react";
import Link from "next/link";
import { VisaDoc } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

export default function VisaDirectoryClient({
  visas,
  initialSearch = "",
  initialType = "",
}: {
  visas: VisaDoc[];
  initialSearch?: string;
  initialType?: string;
}) {
  const [search, setSearch] = useState(initialSearch);
  const [typeFilter, setTypeFilter] = useState(initialType);
  const [maxPrice, setMaxPrice] = useState<string>("");

  const filtered = useMemo(() => {
    return visas.filter((v) => {
      const matchSearch =
        !search ||
        v.country_name.toLowerCase().includes(search.toLowerCase()) ||
        v.visa_type.toLowerCase().includes(search.toLowerCase());
      const matchType =
        !typeFilter || v.visa_type.toLowerCase().includes(typeFilter.toLowerCase());
      const matchPrice = !maxPrice || Number(v.price) <= Number(maxPrice);
      return matchSearch && matchType && matchPrice;
    });
  }, [visas, search, typeFilter, maxPrice]);

  return (
    <section className="section-padding">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        {/* Filter Bar */}
        <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-5 sm:p-6 mb-10 shadow-sm">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div className="md:col-span-5">
              <label className="block text-xs font-semibold text-[#5d646a] mb-1.5">
                <i className="bi bi-search mr-1" /> Search Country
              </label>
              <input
                type="text"
                className="form-control-custom bg-white"
                placeholder="e.g. United Kingdom, Canada, Thailand..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
              />
            </div>
            <div className="md:col-span-3">
              <label className="block text-xs font-semibold text-[#5d646a] mb-1.5">
                <i className="bi bi-tag mr-1" /> VISA Type
              </label>
              <select
                className="form-control-custom bg-white"
                value={typeFilter}
                onChange={(e) => setTypeFilter(e.target.value)}
              >
                <option value="">All Types</option>
                <option value="Tourist">Tourist</option>
                <option value="Student">Student</option>
                <option value="Work">Work</option>
                <option value="Umrah">Umrah</option>
              </select>
            </div>
            <div className="md:col-span-2">
              <label className="block text-xs font-semibold text-[#5d646a] mb-1.5">
                <i className="bi bi-currency-dollar mr-1" /> Max Price
              </label>
              <input
                type="number"
                className="form-control-custom bg-white"
                placeholder="Any"
                value={maxPrice}
                onChange={(e) => setMaxPrice(e.target.value)}
              />
            </div>
            <div className="md:col-span-2">
              <button
                type="button"
                onClick={() => {
                  setSearch("");
                  setTypeFilter("");
                  setMaxPrice("");
                }}
                className="btn-secondary-custom w-full py-2.5 text-sm"
              >
                Reset
              </button>
            </div>
          </div>
        </div>

        {/* Grid */}
        {filtered.length > 0 ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {filtered.map((visa) => (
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
                    <i className="bi bi-globe mr-1" /> {visa.country_code}
                  </span>
                </div>
                <div className="p-6 flex flex-col flex-1">
                  <span className="text-xs uppercase font-semibold text-[#ff6b35] tracking-wider mb-1">
                    {visa.visa_type}
                  </span>
                  <h2 className="text-xl font-bold text-[#1a1d20] mb-3">
                    {visa.country_name} VISA
                  </h2>
                  <ul className="text-xs sm:text-sm text-[#5d646a] space-y-1.5 mb-4 list-none p-0">
                    <li>
                      <i className="bi bi-clock mr-2 text-[#ff6b35]" />
                      Processing: <strong>{visa.processing_time}</strong>
                    </li>
                    <li>
                      <i className="bi bi-file-earmark-check mr-2 text-[#ff6b35]" />
                      Docs Checklist Included
                    </li>
                  </ul>
                  <div className="mt-auto pt-4 border-t border-[#ebe9e4] flex items-center justify-between gap-2 flex-wrap">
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
                      View & Apply
                    </Link>
                  </div>
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="text-center py-16 bg-soft rounded-2xl border border-[#ebe9e4]">
            <i className="bi bi-exclamation-circle-fill text-4xl text-[#5d646a] mb-3 block" />
            <h3 className="text-xl font-bold text-[#1a1d20] mb-1">No Matching Countries</h3>
            <p className="text-sm text-[#5d646a]">
              No visa destinations match your current filter parameters. Please broaden your search.
            </p>
          </div>
        )}
      </div>
    </section>
  );
}
