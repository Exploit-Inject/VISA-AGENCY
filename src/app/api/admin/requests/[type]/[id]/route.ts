import { NextRequest, NextResponse } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";

const ALLOWED_REQ_COLLECTIONS = new Set([
  "visa_requests",
  "flight_requests",
  "hotel_requests",
  "contacts",
]);

export async function PATCH(
  req: NextRequest,
  { params }: { params: Promise<{ type: string; id: string }> }
) {
  const { type, id } = await params;
  if (!ALLOWED_REQ_COLLECTIONS.has(type)) {
    return NextResponse.json({ error: "Invalid request collection" }, { status: 400 });
  }
  return handleUpdate(type, id, req, (b) => ({
    status: String(b.status || "Pending"),
  }));
}

export async function DELETE(
  _req: NextRequest,
  { params }: { params: Promise<{ type: string; id: string }> }
) {
  const { type, id } = await params;
  if (!ALLOWED_REQ_COLLECTIONS.has(type)) {
    return NextResponse.json({ error: "Invalid request collection" }, { status: 400 });
  }
  return handleDelete(type, id);
}
