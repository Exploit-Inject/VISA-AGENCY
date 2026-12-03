"use client";

import React, { useState } from "react";
import toast from "react-hot-toast";

export default function FlightBookingForm({
  initialFrom = "",
  initialTo = "",
}: {
  initialFrom?: string;
  initialTo?: string;
}) {
  const [loading, setLoading] = useState(false);
  const [waUrl, setWaUrl] = useState("");
  const [form, setForm] = useState({
    departure_from: initialFrom,
    arrival_to: initialTo,
    departure_date: "",
    return_date: "",
    passengers: 1,
    cabin_class: "Economy",
    full_name: "",
    phone: "",
    email: "",
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/submissions/flight", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(form),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        if (data.whatsapp_url) setWaUrl(data.whatsapp_url);
        setForm({
          departure_from: "",
          arrival_to: "",
          departure_date: "",
          return_date: "",
          passengers: 1,
          cabin_class: "Economy",
          full_name: "",
          phone: "",
          email: "",
        });
      } else {
        toast.error(data.message || "Submission failed");
      }
    } catch {
      toast.error("Network error submitting flight inquiry.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="bg-white border border-[#ebe9e4] rounded-2xl p-6 sm:p-8 shadow-md">
      <h2 className="text-2xl font-bold text-[#1a1d20] mb-2">
        Request Custom Flight Itinerary
      </h2>
      <p className="text-sm text-[#5d646a] mb-6">
        Share your route and travel dates—our ticketing specialists will source the best negotiated fares.
      </p>

      <form onSubmit={handleSubmit} className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Departure From *
          </label>
          <input
            type="text"
            required
            className="form-control-custom"
            placeholder="e.g. Dhaka (DAC)"
            value={form.departure_from}
            onChange={(e) => setForm({ ...form, departure_from: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Arrival To *
          </label>
          <input
            type="text"
            required
            className="form-control-custom"
            placeholder="e.g. London (LHR)"
            value={form.arrival_to}
            onChange={(e) => setForm({ ...form, arrival_to: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Cabin Class *
          </label>
          <select
            className="form-control-custom"
            value={form.cabin_class}
            onChange={(e) => setForm({ ...form, cabin_class: e.target.value })}
          >
            <option value="Economy">Economy Class</option>
            <option value="Premium Economy">Premium Economy</option>
            <option value="Business">Business Class</option>
            <option value="First">First Class</option>
          </select>
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Departure Date *
          </label>
          <input
            type="date"
            required
            className="form-control-custom"
            value={form.departure_date}
            onChange={(e) => setForm({ ...form, departure_date: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Return Date (Optional)
          </label>
          <input
            type="date"
            className="form-control-custom"
            value={form.return_date}
            onChange={(e) => setForm({ ...form, return_date: e.target.value })}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Passengers *
          </label>
          <input
            type="number"
            min={1}
            required
            className="form-control-custom"
            value={form.passengers}
            onChange={(e) => setForm({ ...form, passengers: Number(e.target.value) })}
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
        <div>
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

        <div className="sm:col-span-2 lg:col-span-3 flex flex-col sm:flex-row gap-3 pt-2">
          <button
            type="submit"
            disabled={loading}
            className="btn-primary-custom px-8 py-3.5"
          >
            <i className="bi bi-airplane mr-2" />
            {loading ? "Submitting..." : "Submit Flight Inquiry"}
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
