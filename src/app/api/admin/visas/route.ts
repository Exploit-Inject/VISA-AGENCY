import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { ensureSeeded } from "@/lib/seed";

export async function GET() {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  await ensureSeeded();
  const db = await getDb();
  const visas = await db.collection("visas").find({}).sort({ created_at: -1 }).limit(200).toArray();
  const gallery = await db.collection("visa_gallery").find({}).toArray();
  const galleryMap: Record<string, string[]> = {};
  for (const g of gallery) {
    const vid = String(g.visa_id);
    if (!galleryMap[vid]) galleryMap[vid] = [];
    galleryMap[vid].push(String(g.image_path));
  }
  return NextResponse.json(
    visas.map((v) => ({
      ...v,
      _id: String(v._id),
      gallery: galleryMap[String(v._id)] || [],
    }))
  );
}

export async function POST(req: NextRequest) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const body = await req.json();
  const gallery = Array.isArray(body.gallery) ? (body.gallery as string[]) : [];
  const doc = {
    country_name: String(body.country_name || ""),
    country_code: String(body.country_code || "").toUpperCase(),
    visa_type: String(body.visa_type || "Tourist"),
    price: Number(body.price || 0),
    requirements: String(body.requirements || ""),
    processing_time: String(body.processing_time || ""),
    documents: String(body.documents || ""),
    fees: String(body.fees || ""),
    featured_image: String(body.featured_image || ""),
    status: String(body.status || "Active"),
    created_at: new Date(),
  };
  const db = await getDb();
  const res = await db.collection("visas").insertOne(doc);
  const visaId = String(res.insertedId);
  if (gallery.length > 0) {
    await db.collection("visa_gallery").insertMany(
      gallery.map((img) => ({ visa_id: visaId, image_path: img, created_at: new Date() }))
    );
  }
  return NextResponse.json({ ...doc, _id: visaId, gallery }, { status: 201 });
}
