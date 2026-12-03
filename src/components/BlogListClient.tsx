"use client";

import React, { useMemo, useState } from "react";
import Link from "next/link";
import { BlogCategoryDoc, BlogDoc } from "@/lib/data";
import { resolveAssetPath, stripHtml } from "@/lib/utils";

export default function BlogListClient({
  blogs,
  categories,
}: {
  blogs: BlogDoc[];
  categories: BlogCategoryDoc[];
}) {
  const [search, setSearch] = useState("");
  const [selectedCat, setSelectedCat] = useState("");

  const filtered = useMemo(() => {
    return blogs.filter((b) => {
      const matchSearch =
        !search ||
        b.title.toLowerCase().includes(search.toLowerCase()) ||
        (b.tags || "").toLowerCase().includes(search.toLowerCase());
      const matchCat =
        !selectedCat ||
        b.category_id === selectedCat ||
        b.category_name === selectedCat;
      return matchSearch && matchCat;
    });
  }, [blogs, search, selectedCat]);

  return (
    <section className="section-padding">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
          <div className="lg:col-span-8">
            {filtered.length > 0 ? (
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                {filtered.map((b) => (
                  <Link
                    key={b._id}
                    href={`/blog/${b.slug}`}
                    className="blog-card flex flex-col no-underline"
                  >
                    <div className="h-52 overflow-hidden">
                      <img
                        src={
                          resolveAssetPath(b.featured_image) ||
                          "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80"
                        }
                        alt={b.title}
                        className="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                      />
                    </div>
                    <div className="p-6 flex flex-col flex-1">
                      <div className="flex items-center justify-between text-xs text-[#5d646a] mb-2">
                        <span>{new Date(b.created_at).toLocaleDateString()}</span>
                        {b.category_name && (
                          <span className="px-2.5 py-0.5 rounded-full bg-[#eef5f3] text-[#ff6b35] font-semibold">
                            {b.category_name}
                          </span>
                        )}
                      </div>
                      <h2 className="text-lg font-bold text-[#1a1d20] mb-2">
                        {b.title}
                      </h2>
                      <p className="text-sm text-[#5d646a] line-clamp-3 mb-4">
                        {stripHtml(b.content).slice(0, 140)}...
                      </p>
                      <span className="mt-auto text-sm font-semibold text-[#ff6b35] inline-flex items-center gap-1">
                        Read Full Article <i className="bi bi-arrow-right" />
                      </span>
                    </div>
                  </Link>
                ))}
              </div>
            ) : (
              <div className="text-center py-16 bg-soft rounded-2xl border border-[#ebe9e4]">
                <i className="bi bi-journal-x text-4xl text-[#5d646a] mb-3 block" />
                <h3 className="text-lg font-bold">No Articles Found</h3>
                <p className="text-sm text-[#5d646a]">
                  Try adjusting your search or category filter.
                </p>
              </div>
            )}
          </div>

          <aside className="lg:col-span-4 space-y-6">
            <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-6">
              <h3 className="text-base font-bold text-[#1a1d20] mb-3">Search Articles</h3>
              <input
                type="text"
                className="form-control-custom bg-white"
                placeholder="Search guides, visas, hotels..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
              />
            </div>

            <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-6">
              <h3 className="text-base font-bold text-[#1a1d20] mb-3">Categories</h3>
              <ul className="space-y-2 list-none p-0">
                <li>
                  <button
                    type="button"
                    onClick={() => setSelectedCat("")}
                    className={`w-full text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer ${
                      selectedCat === ""
                        ? "bg-[#ff6b35] text-white"
                        : "bg-white text-[#1a1d20] hover:bg-gray-100"
                    }`}
                  >
                    All Categories
                  </button>
                </li>
                {categories.map((c) => (
                  <li key={c._id}>
                    <button
                      type="button"
                      onClick={() => setSelectedCat(c._id)}
                      className={`w-full text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer ${
                        selectedCat === c._id
                          ? "bg-[#ff6b35] text-white"
                          : "bg-white text-[#1a1d20] hover:bg-gray-100"
                      }`}
                    >
                      {c.name}
                    </button>
                  </li>
                ))}
              </ul>
            </div>
          </aside>
        </div>
      </div>
    </section>
  );
}
