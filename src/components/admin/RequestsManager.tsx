"use client";

import React, { useEffect, useState } from "react";
import toast from "react-hot-toast";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { resolveAssetPath } from "@/lib/utils";

type RequestType = "visa_requests" | "flight_requests" | "hotel_requests" | "contacts";

const STATUS_OPTIONS: Record<RequestType, string[]> = {
  visa_requests: ["Pending", "Contacted", "Approved", "Rejected"],
  flight_requests: ["Pending", "Contacted", "Confirmed", "Cancelled"],
  hotel_requests: ["Pending", "Contacted", "Confirmed", "Cancelled"],
  contacts: ["New", "Read", "Replied"],
};

const TITLES: Record<RequestType, string> = {
  visa_requests: "VISA Applications",
  flight_requests: "Flight Booking Inquiries",
  hotel_requests: "Hotel Reservation Inquiries",
  contacts: "Contact Desk Messages",
};

export default function RequestsManager({ type }: { type: RequestType }) {
  const [rows, setRows] = useState<Record<string, unknown>[]>([]);
  const [loading, setLoading] = useState(true);

  const load = async () => {
    setLoading(true);
    try {
      const res = await fetch(`/api/admin/requests/${type}`);
      if (res.ok) {
        setRows(await res.json());
      }
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    load();
  }, [type]);

  const updateStatus = async (id: string, status: string) => {
    const res = await fetch(`/api/admin/requests/${type}/${id}`, {
      method: "PATCH",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ status }),
    });
    if (res.ok) {
      toast.success("Status updated");
      setRows((prev) => prev.map((r) => (r._id === id ? { ...r, status } : r)));
    } else {
      toast.error("Failed to update status");
    }
  };

  const removeRow = async (id: string) => {
    if (!confirm("Delete this record permanently?")) return;
    const res = await fetch(`/api/admin/requests/${type}/${id}`, { method: "DELETE" });
    if (res.ok) {
      toast.success("Record deleted");
      setRows((prev) => prev.filter((r) => r._id !== id));
    } else {
      toast.error("Failed to delete record");
    }
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-[#1a1d20]">{TITLES[type]}</h1>
          <p className="text-sm text-[#5d646a]">
            Review, update statuses, and manage customer submissions.
          </p>
        </div>
        {type === "visa_requests" && (
          <a
            href="/api/admin/requests/visa_requests?export=csv"
            className="btn-primary-custom text-sm px-5 py-2.5 no-underline"
          >
            <i className="bi bi-download mr-2" /> Export CSV
          </a>
        )}
      </div>

      <Card>
        <CardContent className="p-0 overflow-x-auto">
          {loading ? (
            <div className="p-8 text-sm text-[#5d646a]">Loading records...</div>
          ) : rows.length === 0 ? (
            <div className="p-8 text-center text-sm text-[#5d646a]">No records found.</div>
          ) : (
            <table className="w-full text-sm text-left">
              <thead>
                <tr className="border-b border-[#ebe9e4] bg-[#faf9f6] text-xs uppercase text-[#5d646a]">
                  <th className="py-3.5 px-4">Applicant / Contact</th>
                  <th className="py-3.5 px-4">Details</th>
                  <th className="py-3.5 px-4">Date</th>
                  <th className="py-3.5 px-4">Status</th>
                  <th className="py-3.5 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                {rows.map((r) => {
                  const id = String(r._id);
                  return (
                    <tr key={id} className="border-b border-[#ebe9e4]/70 hover:bg-[#faf9f6]/50">
                      <td className="py-3.5 px-4">
                        <div className="font-semibold text-[#1a1d20]">
                          {String(r.full_name || r.name || "")}
                        </div>
                        <div className="text-xs text-[#5d646a]">{String(r.phone || "")}</div>
                        <div className="text-xs text-[#5d646a]">{String(r.email || "")}</div>
                      </td>
                      <td className="py-3.5 px-4 text-xs text-[#3a3e42] space-y-1">
                        {type === "visa_requests" && (
                          <>
                            <div>
                              <strong>Country:</strong> {String(r.country_name || "")}
                            </div>
                            <div>
                              <strong>Passport:</strong> {String(r.passport_number || "")}
                            </div>
                            {Boolean(r.passport_file) && (
                              <a
                                href={resolveAssetPath(String(r.passport_file))}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="inline-flex items-center gap-1 text-[#ff6b35] font-semibold hover:underline"
                              >
                                <i className="bi bi-file-earmark-arrow-down" /> View Passport
                              </a>
                            )}
                          </>
                        )}
                        {type === "flight_requests" && (
                          <>
                            <div>
                              <strong>Route:</strong> {String(r.departure_from)} →{" "}
                              {String(r.arrival_to)}
                            </div>
                            <div>
                              <strong>Class:</strong> {String(r.cabin_class)} ({String(r.passengers)}{" "}
                              pax)
                            </div>
                            <div>
                              <strong>Depart:</strong> {String(r.departure_date)}
                            </div>
                          </>
                        )}
                        {type === "hotel_requests" && (
                          <>
                            <div>
                              <strong>Destination:</strong> {String(r.destination)}
                            </div>
                            <div>
                              <strong>Stay:</strong> {String(r.check_in)} to {String(r.check_out)}
                            </div>
                            <div>
                              <strong>Rooms/Guests:</strong> {String(r.rooms)} rooms,{" "}
                              {String(r.guests)} guests
                            </div>
                          </>
                        )}
                        {type === "contacts" && (
                          <>
                            <div>
                              <strong>Subject:</strong> {String(r.subject)}
                            </div>
                            <div className="max-w-md">{String(r.message)}</div>
                          </>
                        )}
                      </td>
                      <td className="py-3.5 px-4 text-xs text-[#5d646a] whitespace-nowrap">
                        {r.created_at
                          ? new Date(String(r.created_at)).toLocaleDateString()
                          : ""}
                      </td>
                      <td className="py-3.5 px-4">
                        <select
                          value={String(r.status || "")}
                          onChange={(e) => updateStatus(id, e.target.value)}
                          className="rounded-lg border border-[#ebe9e4] bg-white px-2.5 py-1.5 text-xs font-semibold"
                        >
                          {STATUS_OPTIONS[type].map((opt) => (
                            <option key={opt} value={opt}>
                              {opt}
                            </option>
                          ))}
                        </select>
                      </td>
                      <td className="py-3.5 px-4 text-right">
                        <Button
                          variant="destructive"
                          size="sm"
                          onClick={() => removeRow(id)}
                        >
                          <i className="bi bi-trash" />
                        </Button>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          )}
        </CardContent>
      </Card>
    </div>
  );
}
