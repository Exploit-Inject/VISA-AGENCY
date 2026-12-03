import { NextRequest } from "next/server";
import { handleCreate, handleList } from "@/lib/admin-crud";
import { slugify } from "@/lib/utils";

export async function GET() {
  return handleList("blog_categories", { name: 1 });
}

export async function POST(req: NextRequest) {
  return handleCreate("blog_categories", req, (b) => ({
    name: String(b.name || ""),
    slug: slugify(String(b.slug || b.name || "")) || `cat-${Date.now()}`,
  }));
}
