import React from "react";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import BlogListClient from "@/components/BlogListClient";
import { getBlogCategories, getPublishedBlogs, getSettingsMap } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function BlogPage() {
  const [settings, blogs, categories] = await Promise.all([
    getSettingsMap(),
    getPublishedBlogs(120),
    getBlogCategories(),
  ]);

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <section className="bg-soft border-b border-[#ebe9e4] py-12 sm:py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center">
          <span className="section-subtitle block">Travel Chronicles</span>
          <h1 className="section-title mb-3">VISA Guides, Tips & News</h1>
          <p className="text-[#5d646a] max-w-2xl mx-auto text-sm sm:text-base">
            Expert insights on international visa documentation, embassy policies, and luxury travel.
          </p>
        </div>
      </section>

      <main className="flex-1">
        <BlogListClient blogs={blogs} categories={categories} />
      </main>

      <Footer settings={settings} />
    </div>
  );
}
