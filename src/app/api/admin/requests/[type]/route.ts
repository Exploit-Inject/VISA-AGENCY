import { NextRequest, NextResponse } from "next/server";
import { getDb } from "@/lib/mongodb";
import { requireAdminSession } from "@/lib/admin-guard";
import { handleList } from "@/lib/admin-crud";

const ALLOWED_REQ_COLLECTIONS = new Set([
  "visa_requests",
  "flight_requests",
  "hotel_requests",
  "contacts",
]);

export async function GET(req: NextRequest, { params }: { params: Promise<{ type: string }> }) {
  const { type } = await params;
  if (!ALLOWED_REQ_COLLECTIONS.has(type)) {
    return NextResponse.json({ error: "Invalid request collection" }, { status: 400 });
  }

  const exportType = req.nextUrl.searchParams.get("export");
  if (exportType === "csv" && type === "visa_requests") {
    const session = await requireAdminSession();
    if (!session) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
    const db = await getDb();
    const rows = await db.collection("visa_requests").find({}).sort({ created_at: -1 }).toArray();
    const header = ["ID", "Country", "Full Name", "Phone", "Email", "Passport Number", "Travel Date", "Status", "Submitted At"];
    const csvRows = [header.join(",")];
    for (const r of rows) {
      const cols = [
        String(r._id),
        `"${String(r.country_name || "").replace(/"/g, '""')}"`,
        `"${String(r.full_name || "").replace(/"/g, '""')}"`,
        `"${String(r.phone || "").replace(/"/g, '""')}"`,
        `"${String(r.email || "").replace(/"/g, '""')}"`,
        `"${String(r.passport_number || "").replace(/"/g, '""')}"`,
        `"${String(r.travel_date || "").replace(/"/g, '""')}"`,
        `"${String(r.status || "").replace(/"/g, '""')}"`,
        `"${r.created_at ? new Date(r.created_at).toISOString() : ""}"`,
      ];
      csvRows.push(cols.join(","));
    }
    return new NextResponse(csvRows.join("\n"), {
      headers: {
        "Content-Type": "text/csv; charset=utf-8",
        "Content-Disposition": 'attachment; filename="visa_requests.csv"',
      },
    });
  }

  return handleList(type, { created_at: -1 });
}
