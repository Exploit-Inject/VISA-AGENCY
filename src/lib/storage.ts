import { writeFile, mkdir } from "fs/promises";
import path from "path";
import { Binary } from "mongodb";
import { getDb } from "@/lib/mongodb";

export async function saveUploadedFile(
  buffer: Buffer,
  filename: string,
  contentType: string,
  folder: string
): Promise<string> {
  try {
    const uploadDir = path.join(process.cwd(), "public", "uploads", folder);
    await mkdir(uploadDir, { recursive: true });
    await writeFile(path.join(uploadDir, filename), buffer);
    return `/uploads/${folder}/${filename}`;
  } catch {
    // Fallback for read-only serverless filesystems (e.g. Vercel)
    const db = await getDb();
    const res = await db.collection("uploaded_files").insertOne({
      filename,
      folder,
      contentType: contentType || "application/octet-stream",
      data: new Binary(buffer),
      created_at: new Date(),
    });
    return `/api/files/${String(res.insertedId)}`;
  }
}
