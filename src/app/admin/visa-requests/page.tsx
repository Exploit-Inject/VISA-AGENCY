import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import RequestsManager from "@/components/admin/RequestsManager";

export const dynamic = "force-dynamic";

export default function AdminVisaRequestsPage() {
  return (
    <AdminAuthWrapper>
      <RequestsManager type="visa_requests" />
    </AdminAuthWrapper>
  );
}
