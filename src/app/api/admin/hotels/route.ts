import { NextRequest } from "next/server";
import { handleCreate, handleList } from "@/lib/admin-crud";

export async function GET() {
  return handleList("hotels", { _id: -1 });
}

export async function POST(req: NextRequest) {
  return handleCreate("hotels", req, (b) => ({
    hotel_name: String(b.hotel_name || ""),
    location: String(b.location || ""),
    rating: Number(b.rating || 5.0),
    price: Number(b.price || 0),
    featured_image: String(b.featured_image || ""),
    status: String(b.status || "Active"),
  }));
}
