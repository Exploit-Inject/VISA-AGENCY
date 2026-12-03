import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminBannersPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="Hero Banners"
        subtitle="Manage homepage slider images, titles, and call-to-action links."
        endpoint="/api/admin/banners"
        fields={[
          { name: "title", label: "Banner Title", type: "text", required: true },
          { name: "subtitle", label: "Badge / Subtitle", type: "text" },
          { name: "link_url", label: "Button Link URL", type: "text" },
          { name: "order_index", label: "Display Order", type: "number" },
          { name: "image_path", label: "Banner Image", type: "image", uploadFolder: "banners", required: true },
        ]}
        displayColumns={[
          { key: "image_path", label: "Image" },
          { key: "title", label: "Title" },
          { key: "subtitle", label: "Subtitle" },
          { key: "order_index", label: "Order" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
