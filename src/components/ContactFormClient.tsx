"use client";

import React, { useState } from "react";
import toast from "react-hot-toast";

export default function ContactFormClient() {
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    name: "",
    phone: "",
    email: "",
    subject: "",
    message: "",
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/submissions/contact", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(form),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        setForm({ name: "", phone: "", email: "", subject: "", message: "" });
      } else {
        toast.error(data.message || "Failed to send message");
      }
    } catch {
      toast.error("Network error sending message.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="bg-white border border-[#ebe9e4] rounded-2xl p-6 sm:p-8 shadow-md">
      <h2 className="text-2xl font-bold text-[#1a1d20] mb-2">Send Us a Message</h2>
      <p className="text-sm text-[#5d646a] mb-6">
        Have questions about visa requirements, group fares, or custom packages? Write to us.
      </p>
      <form onSubmit={handleSubmit} className="space-y-4">
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label className="block text-xs font-semibold text-[#5d646a] mb-1">
              Your Name *
            </label>
            <input
              type="text"
              required
              className="form-control-custom"
              placeholder="Full Name"
              value={form.name}
              onChange={(e) => setForm({ ...form, name: e.target.value })}
            />
          </div>
          <div>
            <label className="block text-xs font-semibold text-[#5d646a] mb-1">
              Phone Number *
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
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
          <div>
            <label className="block text-xs font-semibold text-[#5d646a] mb-1">
              Subject *
            </label>
            <input
              type="text"
              required
              className="form-control-custom"
              placeholder="e.g. UK Visa Inquiry"
              value={form.subject}
              onChange={(e) => setForm({ ...form, subject: e.target.value })}
            />
          </div>
        </div>
        <div>
          <label className="block text-xs font-semibold text-[#5d646a] mb-1">
            Message *
          </label>
          <textarea
            rows={5}
            required
            className="form-control-custom"
            placeholder="Write your message here..."
            value={form.message}
            onChange={(e) => setForm({ ...form, message: e.target.value })}
          />
        </div>
        <button
          type="submit"
          disabled={loading}
          className="btn-primary-custom px-8 py-3.5"
        >
          <i className="bi bi-send mr-2" />
          {loading ? "Sending..." : "Send Message"}
        </button>
      </form>
    </div>
  );
}
