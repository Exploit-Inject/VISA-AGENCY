"use client";

import React, { useState } from "react";
import { useRouter } from "next/navigation";
import toast from "react-hot-toast";
import { VisaDoc } from "@/lib/data";

export default function SearchTabsWidget({ countries }: { countries: VisaDoc[] }) {
  const router = useRouter();
  const [activeTab, setActiveTab] = useState<"visa" | "flight" | "hotel">("visa");
  const [visaSearch, setVisaSearch] = useState("");
  const [visaType, setVisaType] = useState("");
  const [loading, setLoading] = useState(false);

  const [flightForm, setFlightForm] = useState({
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

  const [hotelForm, setHotelForm] = useState({
    destination: "",
    check_in: "",
    check_out: "",
    rooms: 1,
    guests: 1,
    full_name: "",
    phone: "",
    email: "",
  });

  const handleVisaSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const params = new URLSearchParams();
    if (visaSearch) params.set("search", visaSearch);
    if (visaType) params.set("type", visaType);
    router.push(`/visa${params.toString() ? `?${params.toString()}` : ""}`);
  };

  const handleFlightSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/submissions/flight", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(flightForm),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        setFlightForm({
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
        if (data.whatsapp_url) {
          window.open(data.whatsapp_url, "_blank", "noopener,noreferrer");
        }
      } else {
        toast.error(data.message || "Submission failed");
      }
    } catch {
      toast.error("Network error submitting flight inquiry.");
    } finally {
      setLoading(false);
    }
  };

  const handleHotelSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/submissions/hotel", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(hotelForm),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        setHotelForm({
          destination: "",
          check_in: "",
          check_out: "",
          rooms: 1,
          guests: 1,
          full_name: "",
          phone: "",
          email: "",
        });
        if (data.whatsapp_url) {
          window.open(data.whatsapp_url, "_blank", "noopener,noreferrer");
        }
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
    <section className="max-w-7xl mx-auto px-3 sm:px-6 search-widget-wrapper">
      <div className="search-card glass-panel bg-white">
        <div className="search-tabs">
          <button
            type="button"
            onClick={() => setActiveTab("visa")}
            className={`search-tab-btn text-sm sm:text-base ${
              activeTab === "visa" ? "active" : ""
            }`}
          >
            <i className="bi bi-passport" /> Apply VISA
          </button>
          <button
            type="button"
            onClick={() => setActiveTab("flight")}
            className={`search-tab-btn text-sm sm:text-base ${
              activeTab === "flight" ? "active" : ""
            }`}
          >
            <i className="bi bi-airplane" /> Book Flight
          </button>
          <button
            type="button"
            onClick={() => setActiveTab("hotel")}
            className={`search-tab-btn text-sm sm:text-base ${
              activeTab === "hotel" ? "active" : ""
            }`}
          >
            <i className="bi bi-building" /> Find Hotels
          </button>
        </div>

        <div className="bg-white p-5 sm:p-8">
          {activeTab === "visa" && (
            <form onSubmit={handleVisaSearch}>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div className="lg:col-span-5">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-geo-alt mr-1" /> Select Destination Country
                  </label>
                  <select
                    className="form-control-custom"
                    value={visaSearch}
                    onChange={(e) => setVisaSearch(e.target.value)}
                  >
                    <option value="">Where do you want to go?</option>
                    {countries.map((c) => (
                      <option key={c._id} value={c.country_name}>
                        {c.country_name}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="lg:col-span-4">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-person-badge mr-1" /> VISA Type
                  </label>
                  <select
                    className="form-control-custom"
                    value={visaType}
                    onChange={(e) => setVisaType(e.target.value)}
                  >
                    <option value="">All VISA Types</option>
                    <option value="Tourist">Tourist VISA</option>
                    <option value="Student">Student VISA</option>
                    <option value="Work">Work Permit</option>
                    <option value="Umrah">Umrah VISA</option>
                  </select>
                </div>
                <div className="sm:col-span-2 lg:col-span-3">
                  <button type="submit" className="btn-primary-custom w-full py-3">
                    <i className="bi bi-search mr-2" /> Search VISA
                  </button>
                </div>
              </div>
            </form>
          )}

          {activeTab === "flight" && (
            <form onSubmit={handleFlightSubmit}>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-geo-alt-fill mr-1" /> From
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    placeholder="Departure City/Airport"
                    value={flightForm.departure_from}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, departure_from: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-geo-fill mr-1" /> To
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    placeholder="Arrival City/Airport"
                    value={flightForm.arrival_to}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, arrival_to: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-calendar-event mr-1" /> Departure Date
                  </label>
                  <input
                    type="date"
                    required
                    className="form-control-custom"
                    value={flightForm.departure_date}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, departure_date: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-calendar-event-fill mr-1" /> Return Date
                  </label>
                  <input
                    type="date"
                    className="form-control-custom"
                    value={flightForm.return_date}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, return_date: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-people mr-1" /> Passengers
                  </label>
                  <input
                    type="number"
                    min={1}
                    required
                    className="form-control-custom"
                    value={flightForm.passengers}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, passengers: Number(e.target.value) })
                    }
                  />
                </div>
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-stars mr-1" /> Cabin Class
                  </label>
                  <select
                    className="form-control-custom"
                    value={flightForm.cabin_class}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, cabin_class: e.target.value })
                    }
                  >
                    <option value="Economy">Economy Class</option>
                    <option value="Premium Economy">Premium Economy</option>
                    <option value="Business">Business Class</option>
                    <option value="First">First Class</option>
                  </select>
                </div>
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-person mr-1" /> Full Name
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    placeholder="Enter Full Name"
                    value={flightForm.full_name}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, full_name: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-telephone mr-1" /> Phone (WhatsApp)
                  </label>
                  <input
                    type="tel"
                    required
                    className="form-control-custom"
                    placeholder="WhatsApp Number"
                    value={flightForm.phone}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, phone: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-3">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-envelope mr-1" /> Email
                  </label>
                  <input
                    type="email"
                    required
                    className="form-control-custom"
                    placeholder="Your Email"
                    value={flightForm.email}
                    onChange={(e) =>
                      setFlightForm({ ...flightForm, email: e.target.value })
                    }
                  />
                </div>
                <div className="sm:col-span-2 lg:col-span-12 flex justify-end">
                  <button
                    type="submit"
                    disabled={loading}
                    className="btn-primary-custom px-8 py-3 w-full sm:w-auto"
                  >
                    <i className="bi bi-send mr-2" />
                    {loading ? "Submitting..." : "Submit Flight Inquiry"}
                  </button>
                </div>
              </div>
            </form>
          )}

          {activeTab === "hotel" && (
            <form onSubmit={handleHotelSubmit}>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
                <div className="lg:col-span-4">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-geo-alt mr-1" /> Destination City / Hotel
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    placeholder="e.g., Dubai, Paris, Singapore"
                    value={hotelForm.destination}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, destination: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-calendar-check mr-1" /> Check-In
                  </label>
                  <input
                    type="date"
                    required
                    className="form-control-custom"
                    value={hotelForm.check_in}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, check_in: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    <i className="bi bi-calendar-x mr-1" /> Check-Out
                  </label>
                  <input
                    type="date"
                    required
                    className="form-control-custom"
                    value={hotelForm.check_out}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, check_out: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    Rooms
                  </label>
                  <input
                    type="number"
                    min={1}
                    required
                    className="form-control-custom"
                    value={hotelForm.rooms}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, rooms: Number(e.target.value) })
                    }
                  />
                </div>
                <div className="lg:col-span-2">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    Guests
                  </label>
                  <input
                    type="number"
                    min={1}
                    required
                    className="form-control-custom"
                    value={hotelForm.guests}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, guests: Number(e.target.value) })
                    }
                  />
                </div>
                <div className="lg:col-span-4">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    Full Name
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    placeholder="Enter Full Name"
                    value={hotelForm.full_name}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, full_name: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-4">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    Phone (WhatsApp)
                  </label>
                  <input
                    type="tel"
                    required
                    className="form-control-custom"
                    placeholder="WhatsApp Number"
                    value={hotelForm.phone}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, phone: e.target.value })
                    }
                  />
                </div>
                <div className="lg:col-span-4">
                  <label className="block text-xs font-medium text-[#5d646a] mb-1.5">
                    Email
                  </label>
                  <input
                    type="email"
                    required
                    className="form-control-custom"
                    placeholder="Your Email"
                    value={hotelForm.email}
                    onChange={(e) =>
                      setHotelForm({ ...hotelForm, email: e.target.value })
                    }
                  />
                </div>
                <div className="sm:col-span-2 lg:col-span-12 flex justify-end">
                  <button
                    type="submit"
                    disabled={loading}
                    className="btn-primary-custom px-8 py-3 w-full sm:w-auto"
                  >
                    <i className="bi bi-building-check mr-2" />
                    {loading ? "Submitting..." : "Request Hotel Quote"}
                  </button>
                </div>
              </div>
            </form>
          )}
        </div>
      </div>
    </section>
  );
}
