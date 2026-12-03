import { NextRequest, NextResponse } from "next/server";
import { handleCreate, handleList } from "@/lib/admin-crud";

const ALLOWED_AD_COLLECTIONS = new Set(["company_ads", "about_ads", "visa_ads", "flight_ads"]);

export async function GET(_req: NextRequest, { params }: { params: Promise<{ type: string }> }) {
  const { type } = await params;
  if (!ALLOWED_AD_COLLECTIONS.has(type)) {
    return NextResponse.json({ error: "Invalid ad collection" }, { status: 400 });
  }
  return handleList(type, { order_index: 1 });
}

export async function POST(req: NextRequest, { params }: { params: Promise<{ type: string }> }) {
  const { type } = await params;
  if (!ALLOWED_AD_COLLECTIONS.has(type)) {
    return NextResponse.json({ error: "Invalid ad collection" }, { status: 400 });
  }
  return handleCreate(type, req, (b) => ({
    media_path: String(b.media_path || ""),
    media_type: b.media_type === "video" ? "video" : "image",
    title: String(b.title || ""),
    description: String(b.description || ""),
    layout: ["text_left", "text_right", "full_width"].includes(String(b.layout))
      ? String(b.layout)
      : "text_right",
    button_text: String(b.button_text || ""),
    button_url: String(b.button_url || ""),
    order_index: Number(b.order_index || 0),
  }));
}
