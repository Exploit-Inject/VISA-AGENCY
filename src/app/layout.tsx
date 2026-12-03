import type { Metadata } from "next";
import { headers } from "next/headers";
import { redirect } from "next/navigation";
import fs from "node:fs";
import path from "node:path";
import { Outfit, Archivo_Black } from "next/font/google";
import { Toaster } from "react-hot-toast";
import { getSettingsMap } from "@/lib/data";
import { checkLicense } from "@/lib/license";
import LicenseGate from "@/components/LicenseGate";
import { resolveAssetPath } from "@/lib/utils";
import "./globals.css";

const outfit = Outfit({
  subsets: ["latin"],
  weight: ["300", "400", "500", "600", "700"],
  variable: "--font-outfit",
});

const archivoBlack = Archivo_Black({
  subsets: ["latin"],
  weight: ["400"],
  variable: "--font-archivo-black",
});

export async function generateMetadata(): Promise<Metadata> {
  let settings: Record<string, string> = {};
  try {
    settings = await getSettingsMap();
  } catch {
    settings = {};
  }

  const siteName = settings.site_name || "AeroVisa & Travels";
  const siteDesc =
    settings.site_description ||
    "Premium VISA processing, flight reservations, and luxury hotel booking. Fast, reliable, and secure travel solutions.";
  const favicon =
    resolveAssetPath(settings.favicon_url) || "/assets/images/default-favicon.png";

  return {
    title: {
      default: `${siteName} - Premium VISA Processing & Travel Agency`,
      template: `%s | ${siteName}`,
    },
    description: siteDesc,
    icons: {
      icon: favicon,
      shortcut: favicon,
      apple: favicon,
    },
  };
}

export default async function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  let licenseValid = true;
  let licenseError = "";
  let licenseBlocked = false;
  let siteName = "ExploVisa";

  if (process.env.NEXT_PHASE !== "phase-production-build") {
    const hdrs = await headers();
    const pathname = hdrs.get("x-pathname") || "";
    let lockExists = fs.existsSync(path.join(process.cwd(), "installed.lock"));

    if (!lockExists && process.env.MONGODB_URI) {
      try {
        const { getDb } = await import("@/lib/mongodb");
        const db = await getDb();
        const flag = await db.collection("settings").findOne({ setting_key: "installed_at" });
        if (flag?.setting_value) lockExists = true;
      } catch {
        // ignore
      }
    }

    if (!lockExists && pathname !== "/install") {
      redirect("/install");
    }

    if (pathname !== "/install") {
      try {
        const domain = hdrs.get("host") || "localhost";
        const res = await checkLicense(domain);
        licenseValid = res.valid;
        licenseError = res.error || "";
        licenseBlocked = Boolean(res.isBlocked);
        if (!licenseValid) {
          const settings = await getSettingsMap().catch(() => ({} as Record<string, string>));
          siteName = settings.site_name || "ExploVisa";
        }
      } catch {
        // Allow static prerendering when headers() is unavailable
      }
    }
  }

  return (
    <html lang="en" className={`${outfit.variable} ${archivoBlack.variable}`}>
      <head>
        <link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
        />
      </head>
      <body className="antialiased min-h-screen flex flex-col">
        <Toaster
          position="top-right"
          toastOptions={{
            duration: 4000,
            style: {
              borderRadius: "12px",
              background: "#1a1d20",
              color: "#ffffff",
              fontSize: "14px",
            },
          }}
        />
        {licenseValid ? (
          children
        ) : (
          <LicenseGate
            initialError={licenseError}
            isBlocked={licenseBlocked}
            siteName={siteName}
          />
        )}
      </body>
    </html>
  );
}
