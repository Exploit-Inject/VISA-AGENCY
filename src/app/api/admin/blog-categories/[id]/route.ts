import { NextRequest } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";
import { slugify } from "@/lib/utils";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleUpdate("blog_categories", id, req, (b) => ({
    name: String(b.name || ""),
    slug: slugify(String(b.slug || b.name || "")),
  }));
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleDelete("blog_categories", id);
}
