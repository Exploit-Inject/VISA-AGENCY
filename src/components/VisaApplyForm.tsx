"use client";

import React, { useState } from "react";
import toast from "react-hot-toast";

export default function VisaApplyForm({
  visaId,
  countryName,
}: {
  visaId: string;
  countryName: string;
}) {
  const [loading, setLoading] = useState(false);
  const [waUrl, setWaUrl] = useState("");
  const [form, setForm] = useState({
    full_name: "",
    phone: "",
    email: "",
    passport_number: "",
    travel_date: "",
    message: "",
  });
  const [passportFile, setPassportFile] = useState<File | null>(null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!passportFile) {
      toast.error("Please attach your passport scan (PDF, JPG, or PNG).");
      return;
    }
    setLoading(true);
    try {
      const fd = new FormData();
      fd.append("visa_id", visaId);
      fd.append("full_name", form.full_name);
      fd.append("phone", form.phone);
      fd.append("email", form.email);
      fd.append("passport_number", form.passport_number);
      fd.append("travel_date", form.travel_date);
      fd.append("message", form.message);
      fd.append("passport_file", passportFile);

      const res = await fetch("/api/submissions/visa", {
        method: "POST",
        body: fd,
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        setForm({
          full_name: "",
          phone: "",
          email: "",
          passport_number: "",
          travel_date: "",
          message: "",
        });
        setPassportFile(null);
        if (data.whatsapp_url) {
          setWaUrl(data.whatsapp_url);
        }
      } else {
        toast.error(data.message || "Submission failed");
      }
    } catch {
      toast.error("Network error submitting VISA application.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="bg-white border border-[#ebe9e4] rounded-2xl p-6 sm:p-8 shadow-md sticky top-28">
      <h3 className="text-xl font-bold text-[#1a1d20] mb-1">
        Apply for {countryName} VISA
      </h3>
      <p className="text-xs sm:text-sm text-[#5d646a] mb-6">
        Fill out the form below and attach your passport copy for instant review.
      </p>

      <form onSubmit={handleSubmit} className="space-y-4">
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Full Name *
          </label>
          <input
            type="text"
            required
            className="form-control-custom"
            placeholder="As shown on passport"
            value={form.full_name}
            onChange={(e) => setForm({ ...form, full_name: e.target.value })}
          />
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label className="block text-xs font-semibold text-[#5d646a] mb-1">
              Passport Number *
            </label>
            <input
              type="text"
              required
              className="form-control-custom"
              placeholder="e.g. A12345678"
              value={form.passport_number}
              onChange={(e) => setForm({ ...form, passport_number: e.target.value })}
            />
          </div>
          <div>
            <label className="block text-xs font-semibold text-[#5d646a] mb-1">
              Intended Travel Date *
            </label>
            <input
              type="date"
              required
              className="form-control-custom"
              value={form.travel_date}
              onChange={(e) => setForm({ ...form, travel_date: e.target.value })}
            />
          </div>
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Passport Scan (PDF, JPG, PNG — max 5MB) *
          </label>
          <input
            type="file"
            required
            accept=".pdf,.jpg,.jpeg,.png"
            className="form-control-custom text-xs"
            onChange={(e) => setPassportFile(e.target.files?.[0] || null)}
          />
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Additional Notes
          </label>
          <textarea
            rows={3}
            className="form-control-custom"
            placeholder="Any specific travel dates or questions..."
            value={form.message}
            onChange={(e) => setForm({ ...form, message: e.target.value })}
          />
        </div>

        <button
          type="submit"
          disabled={loading}
          className="btn-primary-custom w-full py-3.5 text-base"
        >
          <i className="bi bi-send-check mr-2" />
          {loading ? "Submitting Application..." : "Submit VISA Application"}
        </button>

        {waUrl && (
          <a
            href={waUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="btn-hotline-custom w-full py-3 text-sm mt-2"
          >
            <i className="bi bi-whatsapp mr-2" />
            Send Confirmation on WhatsApp
          </a>
        )}
      </form>
    </div>
  );
}
