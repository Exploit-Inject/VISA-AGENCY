import { NextRequest } from "next/server";
import { handleDelete, handleUpdate } from "@/lib/admin-crud";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleUpdate("flights", id, req, (b) => ({
    airline_name: String(b.airline_name || ""),
    cabin_class: String(b.cabin_class || "Economy class"),
    departure_code: String(b.departure_code || "").toUpperCase(),
    departure_airport: String(b.departure_airport || ""),
    destination_code: String(b.destination_code || "").toUpperCase(),
    destination_airport: String(b.destination_airport || ""),
    stops: String(b.stops || "Non-stop"),
    price: Number(b.price || 0),
    baggage_info: String(b.baggage_info || ""),
    status: String(b.status || "Active"),
  }));
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return handleDelete("flights", id);
}
