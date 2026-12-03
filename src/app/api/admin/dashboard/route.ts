import { NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { ensureSeeded } from "@/lib/seed";

export async function GET() {
  const session = await requireAdminSession();
  if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  await ensureSeeded();

  const db = await getDb();
  const [
    visas,
    flights,
    hotels,
    banners,
    visaRequests,
    flightRequests,
    hotelRequests,
    blogs,
    contacts,
  ] = await Promise.all([
    db.collection("visas").countDocuments(),
    db.collection("flights").countDocuments(),
    db.collection("hotels").countDocuments(),
    db.collection("banners").countDocuments(),
    db.collection("visa_requests").countDocuments(),
    db.collection("flight_requests").countDocuments(),
    db.collection("hotel_requests").countDocuments(),
    db.collection("blogs").countDocuments(),
    db.collection("contacts").countDocuments(),
  ]);

  const recentVisaRequests = await db
    .collection("visa_requests")
    .find({})
    .sort({ created_at: -1 })
    .limit(5)
    .toArray();

  // Build last 6 months trend for Recharts
  const months: { month: string; visas: number; flights: number; hotels: number }[] = [];
  const now = new Date();
  for (let i = 5; i >= 0; i--) {
    const start = new Date(now.getFullYear(), now.getMonth() - i, 1);
    const end = new Date(now.getFullYear(), now.getMonth() - i + 1, 1);
    const label = start.toLocaleString("en-US", { month: "short", year: "2-digit" });
    const [vCount, fCount, hCount] = await Promise.all([
      db.collection("visa_requests").countDocuments({ created_at: { $gte: start, $lt: end } }),
      db.collection("flight_requests").countDocuments({ created_at: { $gte: start, $lt: end } }),
      db.collection("hotel_requests").countDocuments({ created_at: { $gte: start, $lt: end } }),
    ]);
    months.push({ month: label, visas: vCount, flights: fCount, hotels: hCount });
  }

  return NextResponse.json({
    counts: {
      visas,
      flights,
      hotels,
      banners,
      visaRequests,
      flightRequests,
      hotelRequests,
      blogs,
      contacts,
    },
    recentVisaRequests: recentVisaRequests.map((r) => ({ ...r, _id: String(r._id) })),
    trends: months,
  });
}
