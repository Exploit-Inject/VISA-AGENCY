import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { auth } from "@/lib/auth";

const MASTER_RECOVERY_KEY = "AERO_SECURE_RECOVERY_2026";

export async function POST(req: NextRequest) {
  try {
    const body = await req.json();
    const recovery_key = String(body.recovery_key || "").trim();
    const email = String(body.email || "admin@travelagency.com").trim();
    const new_password = String(body.new_password || "").trim();

    if (recovery_key !== MASTER_RECOVERY_KEY) {
      return NextResponse.json({ success: false, message: "Invalid Master Recovery Key." }, { status: 403 });
    }

    if (new_password.length < 6) {
      return NextResponse.json({ success: false, message: "Password must be at least 6 characters." }, { status: 400 });
    }

    const db = await getDb();
    const user = await db.collection("user").findOne({ email });
    if (!user) {
      return NextResponse.json({ success: false, message: "Admin account not found for that email." }, { status: 404 });
    }

    const ctx = await auth.$context;
    const hashedPassword = await ctx.password.hash(new_password);
    await db.collection("account").updateOne(
      { userId: user._id, providerId: "credential" },
      { $set: { password: hashedPassword, updatedAt: new Date() } }
    );

    return NextResponse.json({ success: true, message: "Password has been reset successfully. You can now log in." });
  } catch (error) {
    console.error("Recovery error:", error);
    return NextResponse.json({ success: false, message: "Failed to reset password." }, { status: 500 });
  }
}
