import { NextRequest, NextResponse } from "next/server";
import { ObjectId, Sort } from "mongodb";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { ensureSeeded } from "@/lib/seed";

export async function handleList(collectionName: string, sort: Sort = { created_at: -1 }) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  await ensureSeeded();
  const db = await getDb();
  const docs = await db.collection(collectionName).find({}).sort(sort).limit(200).toArray();
  return NextResponse.json(docs.map((d) => ({ ...d, _id: String(d._id) })));
}

export async function handleCreate(
  collectionName: string,
  req: NextRequest,
  transform?: (body: Record<string, unknown>) => Record<string, unknown>
) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const body = (await req.json()) as Record<string, unknown>;
  const doc = transform ? transform(body) : body;
  doc.created_at = new Date();
  const db = await getDb();
  const res = await db.collection(collectionName).insertOne(doc);
  return NextResponse.json({ ...doc, _id: String(res.insertedId) }, { status: 201 });
}

export async function handleUpdate(
  collectionName: string,
  id: string,
  req: NextRequest,
  transform?: (body: Record<string, unknown>) => Record<string, unknown>
) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const body = (await req.json()) as Record<string, unknown>;
  delete body._id;
  const updateFields = transform ? transform(body) : body;
  updateFields.updated_at = new Date();
  const db = await getDb();
  await db.collection(collectionName).updateOne({ _id: new ObjectId(id) }, { $set: updateFields });
  return NextResponse.json({ success: true });
}

export async function handleDelete(collectionName: string, id: string) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const db = await getDb();
  await db.collection(collectionName).deleteOne({ _id: new ObjectId(id) });
  return NextResponse.json({ success: true });
}
