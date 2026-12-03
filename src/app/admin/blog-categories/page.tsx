import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminBlogCategoriesPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="Blog Categories"
        subtitle="Organize blog articles by topic."
        endpoint="/api/admin/blog-categories"
        fields={[
          { name: "name", label: "Category Name", type: "text", required: true },
          { name: "slug", label: "Slug (auto-generated if blank)", type: "text" },
        ]}
        displayColumns={[
          { key: "name", label: "Name" },
          { key: "slug", label: "Slug" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
