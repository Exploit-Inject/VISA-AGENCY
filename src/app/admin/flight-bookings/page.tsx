import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import RequestsManager from "@/components/admin/RequestsManager";

export const dynamic = "force-dynamic";

export default function AdminFlightBookingsPage() {
  return (
    <AdminAuthWrapper>
      <RequestsManager type="flight_requests" />
    </AdminAuthWrapper>
  );
}
