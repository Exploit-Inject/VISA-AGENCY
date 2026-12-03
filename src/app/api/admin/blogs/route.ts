import { NextRequest } from "next/server";
import { handleCreate, handleList } from "@/lib/admin-crud";
import { slugify } from "@/lib/utils";

export async function GET() {
  return handleList("blogs", { created_at: -1 });
}

export async function POST(req: NextRequest) {
  return handleCreate("blogs", req, (b) => ({
    title: String(b.title || ""),
    slug: slugify(String(b.slug || b.title || "")) || `post-${Date.now()}`,
    content: String(b.content || ""),
    category_id: b.category_id ? String(b.category_id) : null,
    category_name: String(b.category_name || ""),
    featured_image: String(b.featured_image || ""),
    meta_title: String(b.meta_title || ""),
    meta_description: String(b.meta_description || ""),
    tags: String(b.tags || ""),
    status: String(b.status || "Published"),
    updated_at: new Date(),
  }));
}
