import { NextRequest, NextResponse } from "next/server";
import { writeFile, mkdir } from "fs/promises";
import path from "path";
import crypto from "crypto";
import { ObjectId } from "mongodb";
import { getDb } from "@/lib/mongodb";
import { getSettingsMap } from "@/lib/data";
import { buildWhatsAppUrl } from "@/lib/utils";

const ALLOWED_EXTS = new Set(["pdf", "jpg", "jpeg", "png"]);
const MAX_SIZE = 5 * 1024 * 1024; // 5MB

export async function POST(req: NextRequest) {
  try {
    const formData = await req.formData();
    const visa_id = String(formData.get("visa_id") || "").trim();
    const full_name = String(formData.get("full_name") || "").trim();
    const phone = String(formData.get("phone") || "").trim();
    const email = String(formData.get("email") || "").trim();
    const passport_number = String(formData.get("passport_number") || "").trim();
    const travel_date = String(formData.get("travel_date") || "").trim();
    const message = String(formData.get("message") || "").trim();
    const file = formData.get("passport_file") as File | null;

    if (!full_name || !phone || !email || !passport_number || !travel_date) {
      return NextResponse.json({ success: false, message: "Please fill in all required fields." }, { status: 400 });
    }

    if (!file || file.size === 0) {
      return NextResponse.json({ success: false, message: "Please upload your passport scan (PDF, JPG, or PNG)." }, { status: 400 });
    }

    if (file.size > MAX_SIZE) {
      return NextResponse.json({ success: false, message: "Passport file size must not exceed 5MB." }, { status: 400 });
    }

    const ext = file.name.split(".").pop()?.toLowerCase() || "";
    if (!ALLOWED_EXTS.has(ext)) {
      return NextResponse.json({ success: false, message: "Only PDF, JPG, and PNG files are allowed." }, { status: 400 });
    }

    const uploadDir = path.join(process.cwd(), "public", "uploads", "passports");
    await mkdir(uploadDir, { recursive: true });
    const filename = `${crypto.randomUUID()}.${ext}`;
    const buffer = Buffer.from(await file.arrayBuffer());
    await writeFile(path.join(uploadDir, filename), buffer);
    const passport_file = `uploads/passports/${filename}`;

    const db = await getDb();
    let countryName = "Selected Country";
    if (visa_id && ObjectId.isValid(visa_id)) {
      const visaDoc = await db.collection("visas").findOne({ _id: new ObjectId(visa_id) });
      if (visaDoc) countryName = String(visaDoc.country_name);
    }

    await db.collection("visa_requests").insertOne({
      visa_id: visa_id || null,
      country_name: countryName,
      full_name,
      phone,
      email,
      passport_number,
      travel_date,
      passport_file,
      message,
      status: "Pending",
      created_at: new Date(),
    });

    const settings = await getSettingsMap();
    const waNumber = settings.whatsapp_number || "";
    const waText = `Hello! I have just submitted a VISA Application for ${countryName}.\nName: ${full_name}\nPassport: ${passport_number}\nTravel Date: ${travel_date}\nPhone: ${phone}`;
    const whatsapp_url = waNumber ? buildWhatsAppUrl(waNumber, waText) : "";

    return NextResponse.json({
      success: true,
      message: "Your VISA application has been submitted successfully! Our team will contact you shortly.",
      whatsapp_url,
    });
  } catch (error) {
    console.error("Visa submission error:", error);
    return NextResponse.json({ success: false, message: "Failed to submit VISA application." }, { status: 500 });
  }
}
