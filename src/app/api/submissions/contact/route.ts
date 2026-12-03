import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";

export async function POST(req: NextRequest) {
  try {
    const body = await req.json();
    const name = String(body.name || "").trim();
    const phone = String(body.phone || "").trim();
    const email = String(body.email || "").trim();
    const subject = String(body.subject || "").trim();
    const message = String(body.message || "").trim();

    if (!name || !phone || !email || !subject || !message) {
      return NextResponse.json({ success: false, message: "Please fill in all required fields." }, { status: 400 });
    }

    const db = await getDb();
    await db.collection("contacts").insertOne({
      name,
      phone,
      email,
      subject,
      message,
      status: "New",
      created_at: new Date(),
    });

    return NextResponse.json({
      success: true,
      message: "Thank you for contacting us! Our support team will reply shortly.",
    });
  } catch (error) {
    console.error("Contact submission error:", error);
    return NextResponse.json({ success: false, message: "Failed to send message." }, { status: 500 });
  }
}
