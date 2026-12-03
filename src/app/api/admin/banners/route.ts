import { NextRequest } from "next/server";
import { handleCreate, handleList } from "@/lib/admin-crud";

export async function GET() {
  return handleList("banners", { order_index: 1 });
}

export async function POST(req: NextRequest) {
  return handleCreate("banners", req, (b) => ({
    image_path: String(b.image_path || ""),
    title: String(b.title || ""),
    subtitle: String(b.subtitle || ""),
    link_url: String(b.link_url || "/visa"),
    order_index: Number(b.order_index || 0),
  }));
}
