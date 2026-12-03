import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { getSettingsMap } from "@/lib/data";
import { buildWhatsAppUrl } from "@/lib/utils";

export async function POST(req: NextRequest) {
  try {
    const body = await req.json();
    const departure_from = String(body.departure_from || "").trim();
    const arrival_to = String(body.arrival_to || "").trim();
    const departure_date = String(body.departure_date || "").trim();
    const return_date = String(body.return_date || "").trim();
    const passengers = Number(body.passengers || 1);
    const cabin_class = String(body.cabin_class || "Economy").trim();
    const full_name = String(body.full_name || "").trim();
    const phone = String(body.phone || "").trim();
    const email = String(body.email || "").trim();

    if (!departure_from || !arrival_to || !departure_date || !full_name || !phone || !email) {
      return NextResponse.json({ success: false, message: "Please fill in all required flight booking fields." }, { status: 400 });
    }

    const db = await getDb();
    await db.collection("flight_requests").insertOne({
      departure_from,
      arrival_to,
      departure_date,
      return_date: return_date || null,
      passengers: Math.max(1, passengers),
      cabin_class,
      full_name,
      phone,
      email,
      status: "Pending",
      created_at: new Date(),
    });

    const settings = await getSettingsMap();
    const waNumber = settings.whatsapp_number || "";
    const waText = `Hello! I submitted a Flight Booking Inquiry.\nRoute: ${departure_from} -> ${arrival_to}\nDate: ${departure_date}\nClass: ${cabin_class}\nPassengers: ${passengers}\nName: ${full_name}\nPhone: ${phone}`;
    const whatsapp_url = waNumber ? buildWhatsAppUrl(waNumber, waText) : "";

    return NextResponse.json({
      success: true,
      message: "Flight inquiry submitted! Our flight desk will send you the best fares shortly.",
      whatsapp_url,
    });
  } catch (error) {
    console.error("Flight submission error:", error);
    return NextResponse.json({ success: false, message: "Failed to submit flight booking inquiry." }, { status: 500 });
  }
}
