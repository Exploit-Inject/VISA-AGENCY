import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import RequestsManager from "@/components/admin/RequestsManager";

export const dynamic = "force-dynamic";

export default function AdminContactsPage() {
  return (
    <AdminAuthWrapper>
      <RequestsManager type="contacts" />
    </AdminAuthWrapper>
  );
}
