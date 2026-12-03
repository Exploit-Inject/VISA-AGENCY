import { notFound } from "next/navigation";
import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

const AD_TITLES: Record<string, string> = {
  company_ads: "Home Promo Ads",
  about_ads: "About Section Promo Ads",
  visa_ads: "VISA Page Promo Ads",
  flight_ads: "Flight Page Promo Ads",
};

export default async function AdminAdsPage({
  params,
}: {
  params: Promise<{ type: string }>;
}) {
  const { type } = await params;
  if (!AD_TITLES[type]) notFound();

  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title={AD_TITLES[type]}
        subtitle="Manage responsive image or MP4 video promo sections."
        endpoint={`/api/admin/ads/${type}`}
        fields={[
          { name: "title", label: "Promo Title", type: "text" },
          { name: "media_type", label: "Media Type", type: "select", options: ["image", "video"] },
          { name: "layout", label: "Layout Style", type: "select", options: ["text_right", "text_left", "full_width"] },
          { name: "order_index", label: "Order Index", type: "number" },
          { name: "button_text", label: "Button Text", type: "text" },
          { name: "button_url", label: "Button URL", type: "text" },
          { name: "media_path", label: "Media (Image or MP4 Video)", type: "image", uploadFolder: "ads" },
          { name: "description", label: "Description", type: "textarea" },
        ]}
        displayColumns={[
          { key: "media_path", label: "Media" },
          { key: "title", label: "Title" },
          { key: "layout", label: "Layout" },
          { key: "media_type", label: "Type" },
          { key: "order_index", label: "Order" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
