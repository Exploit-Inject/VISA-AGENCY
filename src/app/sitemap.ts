import type { MetadataRoute } from "next";
import { getActiveVisas, getPublishedBlogs } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const baseUrl = process.env.BETTER_AUTH_URL || "http://localhost:3000";
  const [visas, blogs] = await Promise.all([getActiveVisas(), getPublishedBlogs()]);

  const staticRoutes = ["", "/visa", "/flight", "/hotel", "/blog", "/about", "/contact", "/faq", "/privacy", "/terms"].map(
    (route) => ({
      url: `${baseUrl}${route}`,
      lastModified: new Date(),
      changeFrequency: "weekly" as const,
      priority: route === "" ? 1 : 0.8,
    })
  );

  const visaRoutes = visas.map((v) => ({
    url: `${baseUrl}/visa-details/${v._id}`,
    lastModified: new Date(),
    changeFrequency: "weekly" as const,
    priority: 0.8,
  }));

  const blogRoutes = blogs.map((b) => ({
    url: `${baseUrl}/blog/${b.slug}`,
    lastModified: new Date(b.created_at),
    changeFrequency: "weekly" as const,
    priority: 0.7,
  }));

  return [...staticRoutes, ...visaRoutes, ...blogRoutes];
}
