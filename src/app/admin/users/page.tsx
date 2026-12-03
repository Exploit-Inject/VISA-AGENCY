import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import UsersManager from "@/components/admin/UsersManager";

export const dynamic = "force-dynamic";

export default function AdminUsersPage() {
  return (
    <AdminAuthWrapper>
      <UsersManager />
    </AdminAuthWrapper>
  );
}
