import React from "react";
import { notFound } from "next/navigation";
import Link from "next/link";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { getBlogBySlug, getPublishedBlogs, getSettingsMap } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function BlogDetailsPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const [settings, blog, recent] = await Promise.all([
    getSettingsMap(),
    getBlogBySlug(slug),
    getPublishedBlogs(5),
  ]);

  if (!blog) notFound();

  return (
    <div className="min-h-screen flex flex-col bg-white">
      <Navbar settings={settings} />

      <main className="flex-1 section-padding">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <Link
            href="/blog"
            className="text-sm font-medium text-[#ff6b35] inline-flex items-center mb-6"
          >
            <i className="bi bi-arrow-left mr-2" /> Back to Blog
          </Link>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article className="lg:col-span-8">
              <div className="flex items-center gap-3 text-xs text-[#5d646a] mb-3">
                {blog.category_name && (
                  <span className="px-3 py-1 rounded-full bg-[#eef5f3] text-[#ff6b35] font-semibold">
                    {blog.category_name}
                  </span>
                )}
                <span>{new Date(blog.created_at).toLocaleDateString()}</span>
              </div>
              <h1 className="text-2xl sm:text-4xl font-bold text-[#1a1d20] mb-6 leading-tight">
                {blog.title}
              </h1>

              {blog.featured_image && (
                <div className="rounded-2xl overflow-hidden border border-[#ebe9e4] mb-8 max-h-[440px]">
                  <img
                    src={resolveAssetPath(blog.featured_image)}
                    alt={blog.title}
                    className="w-full h-full object-cover"
                  />
                </div>
              )}

              <div
                className="blog-details-content text-[#3a3e42]"
                dangerouslySetInnerHTML={{ __html: blog.content }}
              />
            </article>

            <aside className="lg:col-span-4 space-y-6">
              <div className="bg-soft border border-[#ebe9e4] rounded-2xl p-6">
                <h3 className="text-lg font-bold text-[#1a1d20] mb-4">Recent Posts</h3>
                <div className="space-y-4">
                  {recent
                    .filter((r) => r.slug !== blog.slug)
                    .slice(0, 4)
                    .map((r) => (
                      <Link
                        key={r._id}
                        href={`/blog/${r.slug}`}
                        className="flex items-center gap-3 group no-underline"
                      >
                        <img
                          src={
                            resolveAssetPath(r.featured_image) ||
                            "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=200&q=80"
                          }
                          alt={r.title}
                          className="w-16 h-14 rounded-lg object-cover shrink-0"
                        />
                        <div>
                          <div className="text-sm font-semibold text-[#1a1d20] group-hover:text-[#ff6b35] line-clamp-2">
                            {r.title}
                          </div>
                          <div className="text-xs text-[#5d646a]">
                            {new Date(r.created_at).toLocaleDateString()}
                          </div>
                        </div>
                      </Link>
                    ))}
                </div>
              </div>
            </aside>
          </div>
        </div>
      </main>

      <Footer settings={settings} />
    </div>
  );
}
