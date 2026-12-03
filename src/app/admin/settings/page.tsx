import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import SettingsManager from "@/components/admin/SettingsManager";

export const dynamic = "force-dynamic";

export default function AdminSettingsPage() {
  return (
    <AdminAuthWrapper>
      <SettingsManager />
    </AdminAuthWrapper>
  );
}
