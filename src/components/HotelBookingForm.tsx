"use client";

import React, { useState } from "react";
import toast from "react-hot-toast";

export default function HotelBookingForm({
  initialDestination = "",
}: {
  initialDestination?: string;
}) {
  const [loading, setLoading] = useState(false);
  const [waUrl, setWaUrl] = useState("");
  const [form, setForm] = useState({
    destination: initialDestination,
    check_in: "",
    check_out: "",
    rooms: 1,
    guests: 1,
    full_name: "",
    phone: "",
    email: "",
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/submissions/hotel", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(form),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        if (data.whatsapp_url) setWaUrl(data.whatsapp_url);
        setForm({
          destination: "",
          check_in: "",
          check_out: "",
          rooms: 1,
          guests: 1,
          full_name: "",
          phone: "",
          email: "",
        });
      } else {
        toast.error(data.message || "Submission failed");
      }
    } catch {
      toast.error("Network error submitting hotel inquiry.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="bg-white border border-[#ebe9e4] rounded-2xl p-6 sm:p-8 shadow-md">
      <h2 className="text-2xl font-bold text-[#1a1d20] mb-2">
        Book Luxury Hotels & Resorts
      </h2>
      <p className="text-sm text-[#5d646a] mb-6">
        Get corporate rates on 5-star resorts or verifiable hotel reservations for visa applications.
      </p>

      <form onSubmit={handleSubmit} className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div className="sm:col-span-2">
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Destination / Hotel Name *
          </label>
          <input
            type="text"
            required
            className="form-control-custom"
            placeholder="e.g. Dubai, Paris, Marina Bay Sands"
            value={form.destination}
            onChange={(e) => setForm({ ...form, destination: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Check-In Date *
          </label>
          <input
            type="date"
            required
            className="form-control-custom"
            value={form.check_in}
            onChange={(e) => setForm({ ...form, check_in: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Check-Out Date *
          </label>
          <input
            type="date"
            required
            className="form-control-custom"
            value={form.check_out}
            onChange={(e) => setForm({ ...form, check_out: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Rooms *
          </label>
          <input
            type="number"
            min={1}
            required
            className="form-control-custom"
            value={form.rooms}
            onChange={(e) => setForm({ ...form, rooms: Number(e.target.value) })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Guests *
          </label>
          <input
            type="number"
            min={1}
            required
            className="form-control-custom"
            value={form.guests}
            onChange={(e) => setForm({ ...form, guests: Number(e.target.value) })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Full Name *
          </label>
          <input
            type="text"
            required
            className="form-control-custom"
            placeholder="Your Full Name"
            value={form.full_name}
            onChange={(e) => setForm({ ...form, full_name: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Phone (WhatsApp) *
          </label>
          <input
            type="tel"
            required
            className="form-control-custom"
            placeholder="+880 17..."
            value={form.phone}
            onChange={(e) => setForm({ ...form, phone: e.target.value })}
          />
        </div>
        <div className="sm:col-span-2">
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Email Address *
          </label>
          <input
            type="email"
            required
            className="form-control-custom"
            placeholder="you@example.com"
            value={form.email}
            onChange={(e) => setForm({ ...form, email: e.target.value })}
          />
        </div>

        <div className="sm:col-span-2 lg:col-span-4 flex flex-col sm:flex-row gap-3 pt-2">
          <button
            type="submit"
            disabled={loading}
            className="btn-primary-custom px-8 py-3.5"
          >
            <i className="bi bi-building-check mr-2" />
            {loading ? "Submitting..." : "Submit Hotel Inquiry"}
          </button>
          {waUrl && (
            <a
              href={waUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-hotline-custom px-6 py-3.5"
            >
              <i className="bi bi-whatsapp mr-2" />
              Confirm on WhatsApp
            </a>
          )}
        </div>
      </form>
    </div>
  );
}
