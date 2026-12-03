"use client";

import React, { useEffect, useState } from "react";
import Link from "next/link";
import {
  ResponsiveContainer,
  BarChart,
  Bar,
  XAxis,
  YAxis,
  Tooltip,
  CartesianGrid,
  Legend,
} from "recharts";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";

interface DashboardData {
  counts: {
    visas: number;
    flights: number;
    hotels: number;
    banners: number;
    visaRequests: number;
    flightRequests: number;
    hotelRequests: number;
    blogs: number;
    contacts: number;
  };
  recentVisaRequests: Array<{
    _id: string;
    full_name: string;
    country_name: string;
    phone: string;
    status: string;
    created_at: string;
  }>;
  trends: Array<{
    month: string;
    visas: number;
    flights: number;
    hotels: number;
  }>;
}

export default function AdminDashboardClient() {
  const [data, setData] = useState<DashboardData | null>(null);

  useEffect(() => {
    fetch("/api/admin/dashboard")
      .then((r) => r.json())
      .then((d) => setData(d))
      .catch(console.error);
  }, []);

  if (!data) {
    return (
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        {[1, 2, 3, 4, 5, 6].map((i) => (
          <div key={i} className="h-28 rounded-2xl bg-white border border-[#ebe9e4] animate-pulse" />
        ))}
      </div>
    );
  }

  const kpis = [
    { label: "VISA Packages", val: data.counts.visas, icon: "bi-passport", href: "/admin/visas" },
    { label: "Flight Deals", val: data.counts.flights, icon: "bi-airplane-engines", href: "/admin/flights" },
    { label: "Hotel Listings", val: data.counts.hotels, icon: "bi-building", href: "/admin/hotels" },
    { label: "Published Blogs", val: data.counts.blogs, icon: "bi-journal-richtext", href: "/admin/blogs" },
    { label: "Hero Banners", val: data.counts.banners, icon: "bi-images", href: "/admin/banners" },
    { label: "VISA Requests", val: data.counts.visaRequests, icon: "bi-file-earmark-person", href: "/admin/visa-requests" },
    { label: "Flight Bookings", val: data.counts.flightRequests, icon: "bi-airplane", href: "/admin/flight-bookings" },
    { label: "Hotel Bookings", val: data.counts.hotelRequests, icon: "bi-building-check", href: "/admin/hotel-bookings" },
    { label: "Contact Inquiries", val: data.counts.contacts, icon: "bi-envelope", href: "/admin/contacts" },
  ];

  return (
    <div className="space-y-8">
      <div>
        <h1 className="text-2xl font-bold text-[#1a1d20]">Analytics Dashboard</h1>
        <p className="text-sm text-[#5d646a]">
          Real-time overview of VISA applications, flight/hotel bookings, and content.
        </p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        {kpis.map((k) => (
          <Link key={k.label} href={k.href} className="no-underline">
            <Card className="hover:border-[#ff6b35]/40 transition-all">
              <CardContent className="p-6 flex items-center justify-between">
                <div>
                  <div className="text-xs font-semibold text-[#5d646a] uppercase">
                    {k.label}
                  </div>
                  <div className="text-3xl font-bold text-[#1a1d20] mt-1">{k.val}</div>
                </div>
                <div className="w-12 h-12 rounded-2xl bg-[#ff6b35]/10 text-[#ff6b35] flex items-center justify-center text-xl">
                  <i className={`bi ${k.icon}`} />
                </div>
              </CardContent>
            </Card>
          </Link>
        ))}
      </div>

      <Card>
        <CardHeader>
          <CardTitle>Monthly Inquiry Trends (Last 6 Months)</CardTitle>
        </CardHeader>
        <CardContent className="h-80">
          <ResponsiveContainer width="100%" height="100%">
            <BarChart data={data.trends}>
              <CartesianGrid strokeDasharray="3 3" stroke="#ebe9e4" />
              <XAxis dataKey="month" />
              <YAxis allowDecimals={false} />
              <Tooltip />
              <Legend />
              <Bar dataKey="visas" name="VISA Requests" fill="#ff6b35" radius={[6, 6, 0, 0]} />
              <Bar dataKey="flights" name="Flights" fill="#1a1d20" radius={[6, 6, 0, 0]} />
              <Bar dataKey="hotels" name="Hotels" fill="#25d366" radius={[6, 6, 0, 0]} />
            </BarChart>
          </ResponsiveContainer>
        </CardContent>
      </Card>

      <Card>
        <CardHeader className="flex flex-row items-center justify-between">
          <CardTitle>Recent VISA Applications</CardTitle>
          <Link href="/admin/visa-requests" className="text-xs font-semibold text-[#ff6b35]">
            View All →
          </Link>
        </CardHeader>
        <CardContent>
          {data.recentVisaRequests.length === 0 ? (
            <p className="text-sm text-[#5d646a]">No VISA applications submitted yet.</p>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-sm text-left">
                <thead>
                  <tr className="border-b border-[#ebe9e4] text-xs text-[#5d646a] uppercase">
                    <th className="py-3 pr-4">Applicant</th>
                    <th className="py-3 pr-4">Country</th>
                    <th className="py-3 pr-4">Phone</th>
                    <th className="py-3 pr-4">Status</th>
                  </tr>
                </thead>
                <tbody>
                  {data.recentVisaRequests.map((r) => (
                    <tr key={r._id} className="border-b border-[#ebe9e4]/60">
                      <td className="py-3 pr-4 font-medium">{r.full_name}</td>
                      <td className="py-3 pr-4">{r.country_name}</td>
                      <td className="py-3 pr-4">{r.phone}</td>
                      <td className="py-3 pr-4">
                        <Badge variant="secondary">{r.status}</Badge>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
}
