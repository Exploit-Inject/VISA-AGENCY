import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { auth } from "@/lib/auth";
import { ensureSeeded } from "@/lib/seed";

export async function GET() {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  await ensureSeeded();
  const db = await getDb();
  const users = await db.collection("user").find({}).sort({ createdAt: -1 }).toArray();
  return NextResponse.json(
    users.map((u) => ({
      _id: String(u._id),
      name: String(u.name || ""),
      username: String(u.username || u.name || ""),
      email: String(u.email || ""),
      role: String(u.role || "Editor"),
      permissions: String(u.permissions || "limited"),
      createdAt: u.createdAt,
    }))
  );
}

export async function POST(req: NextRequest) {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  const body = await req.json();
  const username = String(body.username || "").trim();
  const email = String(body.email || "").trim();
  const password = String(body.password || "").trim();
  const role = String(body.role || "Editor").trim();

  if (!username || !email || password.length < 6) {
    return NextResponse.json(
      { error: "Username, valid email, and password (6+ chars) are required." },
      { status: 400 }
    );
  }

  try {
    await auth.api.signUpEmail({
      body: {
        email,
        password,
        name: username,
        username,
        role,
        permissions: role === "SuperAdmin" ? "all" : "limited",
      },
    });
    return NextResponse.json({ success: true }, { status: 201 });
  } catch (error) {
    console.error("Create user error:", error);
    return NextResponse.json({ error: "Failed to create admin user (email may already exist)." }, { status: 400 });
  }
}
