import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminBlogsPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="Blog Posts"
        subtitle="Create and publish travel guides, VISA tips, and company news."
        endpoint="/api/admin/blogs"
        fields={[
          { name: "title", label: "Article Title", type: "text", required: true },
          { name: "slug", label: "URL Slug (auto-generated if blank)", type: "text" },
          { name: "category_name", label: "Category Name", type: "select", options: ["Travel Guides", "VISA Tips", "Hotel Reviews", "Company News"] },
          { name: "status", label: "Status", type: "select", options: ["Published", "Draft"] },
          { name: "tags", label: "Tags (comma-separated)", type: "text" },
          { name: "meta_title", label: "SEO Meta Title", type: "text" },
          { name: "featured_image", label: "Featured Cover Image", type: "image", uploadFolder: "blogs" },
          { name: "meta_description", label: "SEO Meta Description", type: "textarea" },
          { name: "content", label: "Article Content (HTML supported)", type: "textarea", required: true },
        ]}
        displayColumns={[
          { key: "featured_image", label: "Cover" },
          { key: "title", label: "Title" },
          { key: "category_name", label: "Category" },
          { key: "status", label: "Status" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
