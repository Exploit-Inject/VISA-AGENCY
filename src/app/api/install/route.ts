import { NextRequest, NextResponse } from "next/server";
import fs from "node:fs/promises";
import path from "node:path";
import crypto from "node:crypto";
import { MongoClient } from "mongodb";
import { activateLicense } from "@/lib/license";
import { auth } from "@/lib/auth";
import { ensureSeeded } from "@/lib/seed";

const LOCK_PATH = path.join(process.cwd(), "installed.lock");

async function isInstalled(): Promise<boolean> {
  try {
    await fs.access(LOCK_PATH);
    return true;
  } catch {
    // Check MongoDB installed_at flag for serverless (Vercel)
    if (process.env.MONGODB_URI) {
      try {
        const { getDb } = await import("@/lib/mongodb");
        const db = await getDb();
        const doc = await db.collection("settings").findOne({ setting_key: "installed_at" });
        if (doc?.setting_value) return true;
      } catch {
        // ignore
      }
    }
    return false;
  }
}

export async function GET() {
  const installed = await isInstalled();

  const nodeMajor = Number(process.versions.node.split(".")[0] || 0);
  let rootWritable = false;
  let uploadsWritable = false;
  try {
    const testFile = path.join(process.cwd(), ".write_test_tmp");
    await fs.writeFile(testFile, "ok", "utf8");
    await fs.unlink(testFile);
    rootWritable = true;
  } catch {}
  try {
    const uploadsDir = path.join(process.cwd(), "public", "uploads");
    await fs.mkdir(uploadsDir, { recursive: true });
    const testUp = path.join(uploadsDir, ".write_test_tmp");
    await fs.writeFile(testUp, "ok", "utf8");
    await fs.unlink(testUp);
    uploadsWritable = true;
  } catch {}

  const isServerless = Boolean(process.env.VERCEL) || !rootWritable;

  const checks = [
    {
      label: `Node.js Version (v${process.versions.node})`,
      passed: nodeMajor >= 18,
      detail: "v18+ Required",
    },
    {
      label: "Node Crypto / OpenSSL RSA-SHA256",
      passed: typeof crypto.createVerify === "function",
      detail: "Enabled",
    },
    {
      label: "Environment & Config Storage",
      passed: rootWritable || Boolean(process.env.MONGODB_URI),
      detail: rootWritable
        ? "Writable (.env)"
        : process.env.MONGODB_URI
        ? "Serverless (MongoDB)"
        : "Not Writable",
    },
    {
      label: "Media & Passport Upload Storage",
      passed: uploadsWritable || isServerless,
      detail: uploadsWritable ? "Writable (Disk)" : "MongoDB Fallback Active",
    },
  ];

  return NextResponse.json({
    installed,
    checks,
    hasServerMongoUri: Boolean(process.env.MONGODB_URI),
    defaultAppUrl: process.env.BETTER_AUTH_URL || "http://localhost:3000",
    defaultDbName: process.env.MONGODB_DB_NAME || "travel-agency",
  });
}

export async function POST(req: NextRequest) {
  if (await isInstalled()) {
    return NextResponse.json(
      { success: false, message: "Application is already installed." },
      { status: 403 }
    );
  }

  try {
    const body = await req.json();
    const action = String(body.action || "install");
    const mongodbUri = String(body.mongodb_uri || process.env.MONGODB_URI || "").trim();
    const dbName = String(body.db_name || process.env.MONGODB_DB_NAME || "travel-agency").trim();

    if (action === "test_db") {
      if (!mongodbUri) {
        return NextResponse.json({ success: false, message: "MongoDB URI is required." }, { status: 400 });
      }
      const client = new MongoClient(mongodbUri, { serverSelectionTimeoutMS: 6000 });
      try {
        await client.connect();
        await client.db(dbName).command({ ping: 1 });
        return NextResponse.json({ success: true, message: "MongoDB connection successful!" });
      } catch (err) {
        return NextResponse.json(
          { success: false, message: `Connection failed: ${(err as Error).message}` },
          { status: 400 }
        );
      } finally {
        await client.close().catch(() => {});
      }
    }

    const licenseKey = String(body.license_key || "").trim();
    const appUrl = String(body.app_url || "http://localhost:3000").trim().replace(/\/+$/, "");
    const siteName = String(body.site_name || "ExploVisa").trim();
    const adminUsername = String(body.admin_username || "admin").trim();
    const adminEmail = String(body.admin_email || "").trim();
    const adminPassword = String(body.admin_password || "").trim();
    const domain = req.headers.get("host") || "localhost";

    if (!mongodbUri || !dbName || !licenseKey || !adminEmail || adminPassword.length < 6) {
      return NextResponse.json(
        { success: false, message: "All fields are required (admin password min 6 chars)." },
        { status: 400 }
      );
    }

    const testClient = new MongoClient(mongodbUri, { serverSelectionTimeoutMS: 8000 });
    try {
      await testClient.connect();
      await testClient.db(dbName).command({ ping: 1 });
    } catch (err) {
      return NextResponse.json(
        { success: false, message: `MongoDB connection failed: ${(err as Error).message}` },
        { status: 400 }
      );
    }

    // Set env in memory before activating license & seeding
    process.env.MONGODB_DB_NAME = dbName;
    process.env.MONGODB_URI = mongodbUri;
    process.env.BETTER_AUTH_URL = appUrl;

    const licRes = await activateLicense(licenseKey, domain);
    if (!licRes.success) {
      await testClient.close().catch(() => {});
      return NextResponse.json({ success: false, message: licRes.message }, { status: 400 });
    }

    const secret = process.env.BETTER_AUTH_SECRET || crypto.randomBytes(24).toString("hex");
    process.env.BETTER_AUTH_SECRET = secret;
    process.env.LICENSE_KEY = licenseKey;

    // Write .env when filesystem is writable (local/VPS/cPanel)
    try {
      const envContent = [
        `MONGODB_DB_NAME=${dbName}`,
        `MONGODB_URI=${mongodbUri}`,
        `BETTER_AUTH_SECRET=${secret}`,
        `BETTER_AUTH_URL=${appUrl}`,
        `LICENSE_KEY=${licenseKey}`,
        "",
      ].join("\n");
      await fs.writeFile(path.join(process.cwd(), ".env"), envContent, "utf8");
    } catch {
      // Read-only filesystem on Vercel — env vars live in Vercel settings + MongoDB
    }

    await ensureSeeded();
    const db = testClient.db(dbName);
    await db.collection("settings").updateOne(
      { setting_key: "site_name" },
      { $set: { setting_key: "site_name", setting_value: siteName, updated_at: new Date() } },
      { upsert: true }
    );
    await db.collection("settings").updateOne(
      { setting_key: "installed_at" },
      { $set: { setting_key: "installed_at", setting_value: new Date().toISOString(), updated_at: new Date() } },
      { upsert: true }
    );

    const existingUser = await db.collection("user").findOne({ email: adminEmail });
    if (!existingUser) {
      await auth.api.signUpEmail({
        body: {
          email: adminEmail,
          password: adminPassword,
          name: adminUsername,
          username: adminUsername,
          role: "SuperAdmin",
          permissions: "all",
        },
      });
    } else {
      const ctx = await auth.$context;
      const hashed = await ctx.password.hash(adminPassword);
      await db.collection("user").updateOne(
        { _id: existingUser._id },
        { $set: { name: adminUsername, username: adminUsername, role: "SuperAdmin", permissions: "all" } }
      );
      await db.collection("account").updateOne(
        { userId: existingUser._id, providerId: "credential" },
        { $set: { password: hashed, updatedAt: new Date() } }
      );
    }

    await testClient.close().catch(() => {});

    try {
      await fs.writeFile(LOCK_PATH, `Installed at ${new Date().toISOString()}\n`, "utf8");
    } catch {
      // Read-only filesystem on Vercel — installed_at in MongoDB acts as lock
    }

    return NextResponse.json({
      success: true,
      message: "Installation completed successfully! Redirecting to your website...",
    });
  } catch (error) {
    console.error("Install error:", error);
    return NextResponse.json(
      { success: false, message: "Installation failed. Check server logs." },
      { status: 500 }
    );
  }
}
