import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import RequestsManager from "@/components/admin/RequestsManager";

export const dynamic = "force-dynamic";

export default function AdminHotelBookingsPage() {
  return (
    <AdminAuthWrapper>
      <RequestsManager type="hotel_requests" />
    </AdminAuthWrapper>
  );
}
