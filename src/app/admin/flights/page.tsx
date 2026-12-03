import AdminAuthWrapper from "@/components/admin/AdminAuthWrapper";
import ResourceCrudManager from "@/components/admin/ResourceCrudManager";

export const dynamic = "force-dynamic";

export default function AdminFlightsPage() {
  return (
    <AdminAuthWrapper>
      <ResourceCrudManager
        title="Flight Deals"
        subtitle="Manage featured airline routes and fares."
        endpoint="/api/admin/flights"
        fields={[
          { name: "airline_name", label: "Airline Name", type: "text", required: true },
          { name: "cabin_class", label: "Cabin Class", type: "select", options: ["Economy class", "Premium Economy", "Business class", "First class"] },
          { name: "departure_code", label: "Departure Code (e.g. DAC)", type: "text", required: true },
          { name: "departure_airport", label: "Departure City/Airport", type: "text", required: true },
          { name: "destination_code", label: "Destination Code (e.g. DXB)", type: "text", required: true },
          { name: "destination_airport", label: "Destination City/Airport", type: "text", required: true },
          { name: "stops", label: "Stops", type: "select", options: ["Non-stop", "1 Stop", "2 Stops"] },
          { name: "price", label: "Price ($)", type: "number", required: true },
          { name: "baggage_info", label: "Baggage Info", type: "text" },
          { name: "status", label: "Status", type: "select", options: ["Active", "Inactive"] },
        ]}
        displayColumns={[
          { key: "airline_name", label: "Airline" },
          { key: "departure_code", label: "From" },
          { key: "destination_code", label: "To" },
          { key: "cabin_class", label: "Class" },
          { key: "price", label: "Price ($)" },
          { key: "status", label: "Status" },
        ]}
      />
    </AdminAuthWrapper>
  );
}
