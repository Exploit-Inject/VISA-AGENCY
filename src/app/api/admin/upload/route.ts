import { NextRequest, NextResponse } from "next/server";
import crypto from "crypto";
import { requireAdminSession } from "@/lib/admin-guard";
import { saveUploadedFile } from "@/lib/storage";

const ALLOWED_FOLDERS = new Set(["banners", "blogs", "visas", "ads", "settings"]);
const ALLOWED_EXTS = new Set(["jpg", "jpeg", "png", "webp", "gif", "svg", "mp4", "ico"]);

export async function POST(req: NextRequest) {
  const session = await requireAdminSession();
  if (!session) {
    return NextResponse.json({ error: "Unauthorized" }, { status: 401 });
  }

  try {
    const formData = await req.formData();
    const file = formData.get("file") as File | null;
    const folderRaw = String(formData.get("folder") || "settings");
    const folder = ALLOWED_FOLDERS.has(folderRaw) ? folderRaw : "settings";

    if (!file || file.size === 0) {
      return NextResponse.json({ error: "No file uploaded" }, { status: 400 });
    }

    const ext = file.name.split(".").pop()?.toLowerCase() || "";
    if (!ALLOWED_EXTS.has(ext)) {
      return NextResponse.json({ error: "Unsupported file format" }, { status: 400 });
    }

    const filename = `${crypto.randomUUID()}.${ext}`;
    const buffer = Buffer.from(await file.arrayBuffer());
    const url = await saveUploadedFile(
      buffer,
      filename,
      file.type || "application/octet-stream",
      folder
    );

    return NextResponse.json({ url });
  } catch (error) {
    console.error("Upload error:", error);
    return NextResponse.json({ error: "Upload failed" }, { status: 500 });
  }
}
