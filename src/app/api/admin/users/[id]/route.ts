import { NextRequest, NextResponse } from "next/server";
import { ObjectId } from "mongodb";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { auth } from "@/lib/auth";

export async function PATCH(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const { id } = await params;
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const body = await req.json();
  const db = await getDb();
  const oid = new ObjectId(id);

  const updateFields: Record<string, unknown> = {
    updatedAt: new Date(),
  };
  if (body.role) {
    updateFields.role = String(body.role);
    updateFields.permissions = body.role === "SuperAdmin" ? "all" : "limited";
  }
  if (body.username) {
    updateFields.username = String(body.username);
    updateFields.name = String(body.username);
  }

  await db.collection("user").updateOne({ _id: oid }, { $set: updateFields });

  if (body.password && String(body.password).length >= 6) {
    const ctx = await auth.$context;
    const hashed = await ctx.password.hash(String(body.password));
    await db.collection("account").updateOne(
      { userId: oid, providerId: "credential" },
      { $set: { password: hashed, updatedAt: new Date() } }
    );
  }

  return NextResponse.json({ success: true });
}

export async function DELETE(_req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const { id } = await params;
  if (!ObjectId.isValid(id)) return NextResponse.json({ error: "Invalid ID" }, { status: 400 });
  const db = await getDb();
  const oid = new ObjectId(id);
  await db.collection("user").deleteOne({ _id: oid });
  await db.collection("account").deleteMany({ userId: oid });
  await db.collection("session").deleteMany({ userId: oid });
  return NextResponse.json({ success: true });
}
