import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminHotelsPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="Hotel Listings"
        subtitle="Manage luxury hotels and resort packages."
        endpoint="/api/admin/hotels"
        fields={[
          { name: "hotel_name", label: "Hotel Name", type: "text", required: true },
          { name: "location", label: "Location", type: "text", required: true },
          { name: "rating", label: "Rating (1.0 - 5.0)", type: "number", required: true },
          { name: "price", label: "Price per Night ($)", type: "number", required: true },
          { name: "status", label: "Status", type: "select", options: ["Active", "Inactive"] },
          { name: "featured_image", label: "Featured Image", type: "image", uploadFolder: "ads" },
        ]}
        displayColumns={[
          { key: "featured_image", label: "Image" },
          { key: "hotel_name", label: "Hotel" },
          { key: "location", label: "Location" },
          { key: "rating", label: "Rating" },
          { key: "price", label: "Price ($)" },
          { key: "status", label: "Status" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
