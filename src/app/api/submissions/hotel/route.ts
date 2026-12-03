import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { getSettingsMap } from "@/lib/data";
import { buildWhatsAppUrl } from "@/lib/utils";

export async function POST(req: NextRequest) {
  try {
    const body = await req.json();
    const destination = String(body.destination || "").trim();
    const check_in = String(body.check_in || "").trim();
    const check_out = String(body.check_out || "").trim();
    const guests = Number(body.guests || 1);
    const rooms = Number(body.rooms || 1);
    const full_name = String(body.full_name || "").trim();
    const phone = String(body.phone || "").trim();
    const email = String(body.email || "").trim();

    if (!destination || !check_in || !check_out || !full_name || !phone || !email) {
      return NextResponse.json({ success: false, message: "Please fill in all required hotel reservation fields." }, { status: 400 });
    }

    const db = await getDb();
    await db.collection("hotel_requests").insertOne({
      destination,
      check_in,
      check_out,
      guests: Math.max(1, guests),
      rooms: Math.max(1, rooms),
      full_name,
      phone,
      email,
      status: "Pending",
      created_at: new Date(),
    });

    const settings = await getSettingsMap();
    const waNumber = settings.whatsapp_number || "";
    const waText = `Hello! I submitted a Hotel Reservation Inquiry.\nDestination: ${destination}\nCheck-in: ${check_in}\nCheck-out: ${check_out}\nRooms: ${rooms}, Guests: ${guests}\nName: ${full_name}\nPhone: ${phone}`;
    const whatsapp_url = waNumber ? buildWhatsAppUrl(waNumber, waText) : "";

    return NextResponse.json({
      success: true,
      message: "Hotel reservation inquiry submitted! Our hospitality team will send curated options shortly.",
      whatsapp_url,
    });
  } catch (error) {
    console.error("Hotel submission error:", error);
    return NextResponse.json({ success: false, message: "Failed to submit hotel inquiry." }, { status: 500 });
  }
}
