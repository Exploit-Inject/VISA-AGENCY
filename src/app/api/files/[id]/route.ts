import { NextRequest, NextResponse } from "next/server";
import { ObjectId } from "mongodb";
import { getDb } from "@/lib/mongodb";

export async function GET(
  _req: NextRequest,
  { params }: { params: Promise<{ id: string }> }
) {
  try {
    const { id } = await params;
    if (!ObjectId.isValid(id)) {
      return NextResponse.json({ error: "Invalid file ID" }, { status: 400 });
    }

    const db = await getDb();
    const doc = await db.collection("uploaded_files").findOne({ _id: new ObjectId(id) });
    if (!doc || !doc.data) {
      return NextResponse.json({ error: "File not found" }, { status: 404 });
    }

    const raw = doc.data.buffer ? Buffer.from(doc.data.buffer) : Buffer.from(doc.data);
    return new NextResponse(raw, {
      status: 200,
      headers: {
        "Content-Type": String(doc.contentType || "application/octet-stream"),
        "Content-Disposition": `inline; filename="${String(doc.filename || "file")}"`,
        "Cache-Control": "public, max-age=31536000, immutable",
      },
    });
  } catch (error) {
    console.error("File serve error:", error);
    return NextResponse.json({ error: "Failed to serve file" }, { status: 500 });
  }
}
