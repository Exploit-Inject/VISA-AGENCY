import { NextRequest } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleUpdate("banners", id, req, (b) => ({
    image_path: String(b.image_path || ""),
    title: String(b.title || ""),
    subtitle: String(b.subtitle || ""),
    link_url: String(b.link_url || "/visa"),
    order_index: Number(b.order_index || 0),
  }));
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleDelete("banners", id);
}
