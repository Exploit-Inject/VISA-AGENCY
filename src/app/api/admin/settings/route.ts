import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { ensureSeeded } from "@/lib/seed";

export async function GET() {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("settings").find({}).toArray();
  const map: Record<string, string> = {};
  for (const r of rows) {
    map[String(r.setting_key)] = String(r.setting_value ?? "");
  }
  return NextResponse.json(map);
}

export async function PUT(req: NextRequest) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const body = (await req.json()) as Record<string, string>;
  const db = await getDb();
  for (const [key, val] of Object.entries(body)) {
    await db.collection("settings").updateOne(
      { setting_key: key },
      { $set: { setting_key: key, setting_value: String(val ?? ""), updated_at: new Date() } },
      { upsert: true }
    );
  }
  return NextResponse.json({ success: true });
}
