import { NextRequest } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleUpdate("hotels", id, req, (b) => ({
    hotel_name: String(b.hotel_name || ""),
    location: String(b.location || ""),
    rating: Number(b.rating || 5.0),
    price: Number(b.price || 0),
    featured_image: String(b.featured_image || ""),
    status: String(b.status || "Active"),
  }));
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleDelete("hotels", id);
}
