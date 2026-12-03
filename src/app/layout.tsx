import type { Metadata } from "next";
import { Outfit, Archivo_Black } from "next/font/google";
import { Toaster } from "react-hot-toast";
import { getSettingsMap } from "@/lib/data";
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

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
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
        {children}
      </body>
    </html>
  );
}
