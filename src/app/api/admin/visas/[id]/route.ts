import { NextRequest, NextResponse } from "next/server";
import { ObjectId } from "mongodb";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const { id } = await params;
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const body = await req.json();
  const gallery = Array.isArray(body.gallery) ? (body.gallery as string[]) : null;
  const updateDoc = {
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
    updated_at: new Date(),
  };
  const db = await getDb();
  await db.collection("visas").updateOne({ _id: new ObjectId(id) }, { $set: updateDoc });
  if (gallery !== null) {
    await db.collection("visa_gallery").deleteMany({ visa_id: id });
    if (gallery.length > 0) {
      await db.collection("visa_gallery").insertMany(
        gallery.map((img) => ({ visa_id: id, image_path: img, created_at: new Date() }))
      );
    }
  }
  return NextResponse.json({ success: true });
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const { id } = await params;
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const db = await getDb();
  await db.collection("visas").deleteOne({ _id: new ObjectId(id) });
  await db.collection("visa_gallery").deleteMany({ visa_id: id });
  return NextResponse.json({ success: true });
}
