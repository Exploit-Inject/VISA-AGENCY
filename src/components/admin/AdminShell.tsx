"use client";

import React, { useState } from "react";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import toast from "react-hot-toast";
import { signOut } from "@/lib/auth-client";

const NAV_GROUPS = [
  {
    title: "Overview",
    items: [{ href: "/admin", label: "Dashboard", icon: "bi-speedometer2" }],
  },
  {
    title: "Bookings & Leads",
    items: [
      { href: "/admin/visa-requests", label: "VISA Requests", icon: "bi-file-earmark-person" },
      { href: "/admin/flight-bookings", label: "Flight Bookings", icon: "bi-airplane" },
      { href: "/admin/hotel-bookings", label: "Hotel Bookings", icon: "bi-building-check" },
      { href: "/admin/contacts", label: "Contact Messages", icon: "bi-envelope" },
    ],
  },
  {
    title: "Catalog & Deals",
    items: [
      { href: "/admin/visas", label: "VISA Packages", icon: "bi-passport" },
      { href: "/admin/flights", label: "Flight Deals", icon: "bi-airplane-engines" },
      { href: "/admin/hotels", label: "Hotel Listings", icon: "bi-building" },
      { href: "/admin/banners", label: "Hero Banners", icon: "bi-images" },
    ],
  },
  {
    title: "Promo Ads",
    items: [
      { href: "/admin/ads/company_ads", label: "Home Promo Ads", icon: "bi-megaphone" },
      { href: "/admin/ads/about_ads", label: "About Promo Ads", icon: "bi-info-square" },
      { href: "/admin/ads/visa_ads", label: "VISA Page Ads", icon: "bi-card-image" },
      { href: "/admin/ads/flight_ads", label: "Flight Page Ads", icon: "bi-badge-ad" },
    ],
  },
  {
    title: "Content & System",
    items: [
      { href: "/admin/blogs", label: "Blog Posts", icon: "bi-journal-richtext" },
      { href: "/admin/blog-categories", label: "Blog Categories", icon: "bi-tags" },
      { href: "/admin/settings", label: "Site Settings", icon: "bi-gear" },
      { href: "/admin/users", label: "Admin Users", icon: "bi-people" },
    ],
  },
];

export default function AdminShell({
  children,
  userEmail,
  userRole,
  siteName = "ExploVisa",
}: {
  children: React.ReactNode;
  userEmail?: string;
  userRole?: string;
  siteName?: string;
}) {
  const pathname = usePathname();
  const router = useRouter();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const handleLogout = async () => {
    await signOut();
    toast.success("Logged out successfully");
    router.push("/admin/login");
    router.refresh();
  };

  return (
    <div className="min-h-screen bg-[#faf9f6] flex">
      {/* Mobile Backdrop */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-30 bg-black/50 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Fixed Sidebar */}
      <aside
        className={`fixed inset-y-0 left-0 z-40 w-64 h-screen bg-[#1a1d20] text-white flex flex-col transition-transform duration-200 lg:translate-x-0 ${
          sidebarOpen ? "translate-x-0" : "-translate-x-full"
        }`}
      >
        <div className="h-14 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
          <Link href="/admin" className="flex items-center gap-2 text-white font-bold text-lg no-underline truncate">
            <i className="bi bi-airplane-engines text-[#ff6b35] shrink-0" />
            <span className="truncate">{siteName} Admin</span>
          </Link>
          <button
            type="button"
            onClick={() => setSidebarOpen(false)}
            className="lg:hidden text-gray-400 hover:text-white"
          >
            <i className="bi bi-x-lg" />
          </button>
        </div>

        <div className="flex-1 overflow-y-auto py-3 px-3 space-y-3.5">
          {NAV_GROUPS.map((group) => (
            <div key={group.title}>
              <div className="px-3 mb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                {group.title}
              </div>
              <ul className="space-y-0.5 list-none p-0 m-0">
                {group.items.map((item) => {
                  const active = pathname === item.href;
                  return (
                    <li key={item.href}>
                      <Link
                        href={item.href}
                        onClick={() => setSidebarOpen(false)}
                        className={`flex items-center gap-2.5 px-3 py-1.5 rounded-xl text-[13px] font-medium transition-colors no-underline ${
                          active
                            ? "bg-[#ff6b35] text-white"
                            : "text-gray-300 hover:bg-white/10 hover:text-white"
                        }`}
                      >
                        <i className={`bi ${item.icon}`} />
                        <span>{item.label}</span>
                      </Link>
                    </li>
                  );
                })}
              </ul>
            </div>
          ))}
        </div>

        <div className="p-3 border-t border-white/10 space-y-1.5 shrink-0">
          <Link
            href="/"
            target="_blank"
            className="flex items-center justify-center gap-2 w-full py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold no-underline"
          >
            <i className="bi bi-box-arrow-up-right" /> View Live Site
          </Link>
          <button
            type="button"
            onClick={handleLogout}
            className="flex items-center justify-center gap-2 w-full py-2 rounded-xl bg-red-500/20 hover:bg-red-500/30 text-red-300 text-xs font-semibold cursor-pointer"
          >
            <i className="bi bi-box-arrow-right" /> Sign Out
          </button>
        </div>
      </aside>

      {/* Main Content */}
      <div className="flex-1 flex flex-col min-w-0 lg:pl-64">
        <header className="h-16 bg-white border-b border-[#ebe9e4] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
          <div className="flex items-center gap-3">
            <button
              type="button"
              onClick={() => setSidebarOpen(true)}
              className="lg:hidden p-2 rounded-lg border border-[#ebe9e4] text-[#1a1d20]"
            >
              <i className="bi bi-list text-xl" />
            </button>
            <span className="text-sm font-semibold text-[#5d646a] hidden sm:inline">
              {siteName} Control Center
            </span>
          </div>

          <div className="flex items-center gap-3">
            <span className="px-2.5 py-1 rounded-full bg-[#eef5f3] text-[#1a1d20] text-xs font-semibold">
              {userRole || "Admin"}
            </span>
            <span className="text-xs sm:text-sm font-medium text-[#1a1d20] truncate max-w-[180px]">
              {userEmail || "admin@travelagency.com"}
            </span>
          </div>
        </header>

        <main className="flex-1 p-4 sm:p-6 lg:p-8">{children}</main>
      </div>
    </div>
  );
}
