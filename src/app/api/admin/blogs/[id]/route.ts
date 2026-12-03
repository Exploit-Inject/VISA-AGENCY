import { NextRequest } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";
import { slugify } from "@/lib/utils";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleUpdate("blogs", id, req, (b) => ({
    title: String(b.title || ""),
    slug: slugify(String(b.slug || b.title || "")),
    content: String(b.content || ""),
    category_id: b.category_id ? String(b.category_id) : null,
    category_name: String(b.category_name || ""),
    featured_image: String(b.featured_image || ""),
    meta_title: String(b.meta_title || ""),
    meta_description: String(b.meta_description || ""),
    tags: String(b.tags || ""),
    status: String(b.status || "Published"),
  }));
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleDelete("blogs", id);
}
