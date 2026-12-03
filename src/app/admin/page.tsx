import React from "react";
import { redirect } from "next/navigation";
import AdminShell from "@/components/admin/AdminShell";
import AdminDashboardClient from "@/components/admin/AdminDashboardClient";
import { getAdminSession } from "@/lib/admin-guard";
import { getSettingsMap } from "@/lib/data";
import { ensureSeeded } from "@/lib/seed";

export const dynamic = "force-dynamic";

export default async function AdminPage() {
  await ensureSeeded();
  const session = await getAdminSession();
  if (!session) {
    redirect("/admin/login");
  }

  const user = session.user as { email?: string; role?: string };
  const settings = await getSettingsMap();

  return (
    <AdminShell
      userEmail={user.email}
      userRole={user.role}
      siteName={settings.site_name || "ExploVisa"}
    >
      <AdminDashboardClient />
    </AdminShell>
  );
}
