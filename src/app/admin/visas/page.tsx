import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminVisasPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="VISA Packages"
        subtitle="Create, update, and manage country VISA packages."
        endpoint="/api/admin/visas"
        fields={[
          { name: "country_name", label: "Country Name", type: "text", required: true },
          { name: "country_code", label: "Country Code (e.g. GB, CA)", type: "text", required: true },
          { name: "visa_type", label: "VISA Type", type: "select", options: ["Tourist", "Student", "Work", "Umrah", "Tourist (B1/B2)"] },
          { name: "price", label: "Starting Price ($)", type: "number", required: true },
          { name: "processing_time", label: "Processing Time", type: "text", required: true },
          { name: "status", label: "Status", type: "select", options: ["Active", "Inactive"] },
          { name: "featured_image", label: "Featured Image", type: "image", uploadFolder: "visas" },
          { name: "requirements", label: "Requirements Overview", type: "textarea" },
          { name: "documents", label: "Documents Checklist (comma-separated)", type: "textarea" },
          { name: "fees", label: "Fee Breakdown", type: "textarea" },
        ]}
        displayColumns={[
          { key: "featured_image", label: "Image" },
          { key: "country_name", label: "Country" },
          { key: "visa_type", label: "Type" },
          { key: "price", label: "Price ($)" },
          { key: "processing_time", label: "Processing" },
          { key: "status", label: "Status" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
