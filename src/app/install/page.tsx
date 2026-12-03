"use client";

import React, { useEffect, useState } from "react";
import Link from "next/link";
import toast from "react-hot-toast";

interface EnvCheck {
  label: string;
  passed: boolean;
  detail: string;
}

export default function InstallPage() {
  const [step, setStep] = useState<1 | 2 | 3>(1);
  const [installed, setInstalled] = useState<boolean | null>(null);
  const [checks, setChecks] = useState<EnvCheck[]>([]);
  const [hasServerMongoUri, setHasServerMongoUri] = useState(false);
  const [testingDb, setTestingDb] = useState(false);
  const [installing, setInstalling] = useState(false);

  const [form, setForm] = useState({
    mongodb_uri: "",
    db_name: "travel-agency",
    app_url: "http://localhost:3000",
    license_key: "",
    site_name: "ExploVisa",
    admin_username: "admin",
    admin_email: "admin@explovisa.com",
    admin_password: "",
  });

  useEffect(() => {
    fetch("/api/install")
      .then((r) => r.json())
      .then((d) => {
        setInstalled(Boolean(d.installed));
        setHasServerMongoUri(Boolean(d.hasServerMongoUri));
        setChecks(Array.isArray(d.checks) ? d.checks : []);
        setForm((prev) => ({
          ...prev,
          db_name: d.defaultDbName || prev.db_name,
          app_url:
            typeof window !== "undefined"
              ? window.location.origin
              : d.defaultAppUrl || prev.app_url,
        }));
      })
      .catch(() => setInstalled(false));
  }, []);

  const allChecksPassed = checks.length > 0 && checks.every((c) => c.passed);

  const handleTestDb = async () => {
    setTestingDb(true);
    try {
      const res = await fetch("/api/install", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "test_db",
          mongodb_uri: form.mongodb_uri,
          db_name: form.db_name,
        }),
      });
      const data = await res.json();
      if (data.success) toast.success(data.message);
      else toast.error(data.message);
    } catch {
      toast.error("Failed to test database connection.");
    } finally {
      setTestingDb(false);
    }
  };

  const handleInstall = async (e: React.FormEvent) => {
    e.preventDefault();
    setInstalling(true);
    try {
      const res = await fetch("/api/install", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "install", ...form }),
      });
      const data = await res.json();
      if (data.success) {
        toast.success("Installation completed successfully!");
        setStep(3);
      } else {
        toast.error(data.message || "Installation failed.");
      }
    } catch {
      toast.error("Network error during installation.");
    } finally {
      setInstalling(false);
    }
  };

  if (installed === null) {
    return (
      <div
        className="min-h-screen flex items-center justify-center p-6"
        style={{ background: "linear-gradient(135deg, #fff7ed 0%, #eef5f3 100%)" }}
      >
        <div className="text-sm font-semibold text-[#5d646a]">
          Checking environment &amp; installation status...
        </div>
      </div>
    );
  }

  if (installed && step !== 3) {
    return (
      <div
        className="min-h-screen flex items-center justify-center p-6"
        style={{ background: "linear-gradient(135deg, #fff7ed 0%, #eef5f3 100%)" }}
      >
        <div className="max-w-md w-full bg-white border border-[#ebe9e4] rounded-3xl p-8 text-center shadow-xl">
          <div className="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4">
            <i className="bi bi-check-circle-fill" />
          </div>
          <h1 className="text-2xl font-bold text-[#1a1d20] mb-2">Already Installed</h1>
          <p className="text-sm text-[#5d646a] mb-6">
            The installer is locked by <code>installed.lock</code> for security.
          </p>
          <div className="flex flex-col sm:flex-row gap-3 justify-center">
            <Link href="/" className="btn-primary-custom px-6 py-2.5 text-sm">
              Go to Website
            </Link>
            <Link href="/admin/login" className="btn-secondary-custom px-6 py-2.5 text-sm">
              Admin Login
            </Link>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div
      className="min-h-screen flex items-center justify-center py-10 px-4"
      style={{ background: "linear-gradient(135deg, #fff7ed 0%, #eef5f3 100%)" }}
    >
      <div className="w-full max-w-[1040px] rounded-3xl shadow-2xl bg-white/95 backdrop-blur-md overflow-hidden border border-white/80 grid grid-cols-1 lg:grid-cols-12">
        {/* Left Sidebar Pane (Matching Cleaning-service split wizard) */}
        <div
          className="lg:col-span-4 text-white p-8 sm:p-10 flex flex-col justify-between"
          style={{
            background: "linear-gradient(145deg, #1a1d20 0%, #2b3035 55%, #ff6b35 160%)",
          }}
        >
          <div>
            <div className="w-14 h-14 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center text-2xl mb-5">
              <i className="bi bi-airplane-engines text-[#ff6b35]" />
            </div>
            <h1 className="text-2xl font-bold text-white mb-2">ExploVisa</h1>
            <p className="text-xs sm:text-sm text-white/75 leading-relaxed">
              Professional Setup Wizard for your Next.js, MongoDB &amp; BetterAuth Travel Platform.
            </p>

            <ul className="mt-8 space-y-5 list-none p-0">
              <li className="flex items-start gap-3.5">
                <div className="w-9 h-9 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
                  <i className="bi bi-database-check text-[#ff6b35]" />
                </div>
                <div>
                  <h6 className="text-sm font-bold text-white m-0">MongoDB Atlas Ready</h6>
                  <p className="text-xs text-white/70 m-0 mt-0.5">
                    Instant connection check &amp; automatic database seeding.
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-3.5">
                <div className="w-9 h-9 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
                  <i className="bi bi-shield-lock text-[#ff6b35]" />
                </div>
                <div>
                  <h6 className="text-sm font-bold text-white m-0">RSA-2048 Licensing</h6>
                  <p className="text-xs text-white/70 m-0 mt-0.5">
                    Cryptographically verified activation bound to your domain.
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-3.5">
                <div className="w-9 h-9 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
                  <i className="bi bi-speedometer2 text-[#ff6b35]" />
                </div>
                <div>
                  <h6 className="text-sm font-bold text-white m-0">Zero-Config Launch</h6>
                  <p className="text-xs text-white/70 m-0 mt-0.5">
                    Configures .env, BetterAuth SuperAdmin, and security lock.
                  </p>
                </div>
              </li>
            </ul>
          </div>

          <div className="pt-6 border-t border-white/10 text-xs text-white/60">
            &copy; 2026 ExploVisa Platform Installer
          </div>
        </div>

        {/* Right Content Pane */}
        <div className="lg:col-span-8 p-6 sm:p-10">
          {/* 3-Step Indicators */}
          <div className="flex items-center justify-between bg-[#f8fafc] border border-[#e2e8f0] rounded-2xl px-4 py-3 mb-8">
            {[
              { num: 1, label: "System Check" },
              { num: 2, label: "Configuration" },
              { num: 3, label: "Finish" },
            ].map((s, idx) => {
              const isCompleted = step > s.num;
              const isActive = step === s.num;
              return (
                <React.Fragment key={s.num}>
                  <div
                    className={`flex items-center gap-2 text-xs sm:text-sm font-semibold ${
                      isCompleted
                        ? "text-emerald-600"
                        : isActive
                        ? "text-[#ff6b35]"
                        : "text-[#64748b]"
                    }`}
                  >
                    <span
                      className={`w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white ${
                        isCompleted
                          ? "bg-emerald-600"
                          : isActive
                          ? "bg-[#ff6b35]"
                          : "bg-slate-300"
                      }`}
                    >
                      {isCompleted ? <i className="bi bi-check-lg" /> : s.num}
                    </span>
                    <span className="hidden sm:inline">{s.label}</span>
                  </div>
                  {idx < 2 && <div className="h-[2px] flex-1 mx-3 bg-[#e2e8f0]" />}
                </React.Fragment>
              );
            })}
          </div>

          {/* Step 1: System Check */}
          {step === 1 && (
            <div className="space-y-6">
              <div>
                <h2 className="text-xl font-bold text-[#1a1d20] mb-1">
                  Server Environment Check
                </h2>
                <p className="text-sm text-[#5d646a]">
                  Verifying Node.js runtime, cryptographic support, and folder permissions.
                </p>
              </div>

              <div className="space-y-3">
                {checks.map((c, idx) => (
                  <div
                    key={idx}
                    className="flex items-center justify-between p-4 rounded-xl border border-[#ebe9e4] bg-[#faf9f6]"
                  >
                    <div className="flex items-center gap-3">
                      <i
                        className={`bi ${
                          c.passed
                            ? "bi-check-circle-fill text-emerald-600"
                            : "bi-x-circle-fill text-red-600"
                        } text-lg`}
                      />
                      <span className="text-sm font-semibold text-[#1a1d20]">{c.label}</span>
                    </div>
                    <span
                      className={`text-xs font-semibold px-2.5 py-1 rounded-full ${
                        c.passed
                          ? "bg-emerald-100 text-emerald-700"
                          : "bg-red-100 text-red-700"
                      }`}
                    >
                      {c.detail}
                    </span>
                  </div>
                ))}
              </div>

              <div className="flex justify-end pt-2">
                <button
                  type="button"
                  disabled={!allChecksPassed}
                  onClick={() => setStep(2)}
                  className="btn-primary-custom px-7 py-3 text-sm disabled:opacity-50"
                >
                  Continue to Configuration <i className="bi bi-arrow-right ml-2" />
                </button>
              </div>
            </div>
          )}

          {/* Step 2: Configuration */}
          {step === 2 && (
            <form onSubmit={handleInstall} className="space-y-5">
              <div>
                <h2 className="text-xl font-bold text-[#1a1d20] mb-1">
                  Database, License &amp; Admin Setup
                </h2>
                <p className="text-sm text-[#5d646a]">
                  Provide your MongoDB Atlas URI, License Key, and initial SuperAdmin credentials.
                </p>
              </div>

              <div className="p-4 rounded-2xl border border-[#ebe9e4] bg-[#faf9f6] space-y-3">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-bold uppercase tracking-wider text-[#1a1d20]">
                    MongoDB Connection
                  </span>
                  <button
                    type="button"
                    onClick={handleTestDb}
                    disabled={testingDb}
                    className="text-xs font-semibold text-[#ff6b35] hover:underline cursor-pointer"
                  >
                    {testingDb ? "Testing..." : "Test Connection"}
                  </button>
                </div>
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    MongoDB URI {hasServerMongoUri ? "(Optional — Server Env Configured)" : "*"}
                  </label>
                  <input
                    type="text"
                    required={!hasServerMongoUri}
                    className="form-control-custom bg-white font-mono text-xs"
                    placeholder={
                      hasServerMongoUri
                        ? "Using server MONGODB_URI (or paste a new one to override)"
                        : "mongodb+srv://user:pass@cluster.mongodb.net/..."
                    }
                    value={form.mongodb_uri}
                    onChange={(e) => setForm({ ...form, mongodb_uri: e.target.value })}
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                      Database Name *
                    </label>
                    <input
                      type="text"
                      required
                      className="form-control-custom bg-white"
                      value={form.db_name}
                      onChange={(e) => setForm({ ...form, db_name: e.target.value })}
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                      Application URL *
                    </label>
                    <input
                      type="url"
                      required
                      className="form-control-custom bg-white"
                      value={form.app_url}
                      onChange={(e) => setForm({ ...form, app_url: e.target.value })}
                    />
                  </div>
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    License Key *
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom font-mono"
                    placeholder="XXXX-XXXX-XXXX-XXXX"
                    value={form.license_key}
                    onChange={(e) => setForm({ ...form, license_key: e.target.value })}
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    Website Name *
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    value={form.site_name}
                    onChange={(e) => setForm({ ...form, site_name: e.target.value })}
                  />
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    Admin Username *
                  </label>
                  <input
                    type="text"
                    required
                    className="form-control-custom"
                    value={form.admin_username}
                    onChange={(e) => setForm({ ...form, admin_username: e.target.value })}
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    Admin Email *
                  </label>
                  <input
                    type="email"
                    required
                    className="form-control-custom"
                    value={form.admin_email}
                    onChange={(e) => setForm({ ...form, admin_email: e.target.value })}
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-[#5d646a] mb-1">
                    Admin Password *
                  </label>
                  <input
                    type="password"
                    required
                    minLength={6}
                    className="form-control-custom"
                    value={form.admin_password}
                    onChange={(e) => setForm({ ...form, admin_password: e.target.value })}
                  />
                </div>
              </div>

              <div className="flex items-center justify-between pt-2">
                <button
                  type="button"
                  onClick={() => setStep(1)}
                  className="btn-secondary-custom px-5 py-2.5 text-sm"
                >
                  <i className="bi bi-arrow-left mr-1" /> Back
                </button>
                <button
                  type="submit"
                  disabled={installing}
                  className="btn-primary-custom px-7 py-3 text-sm"
                >
                  {installing ? "Installing..." : "Install & Activate"}
                  <i className="bi bi-rocket-takeoff ml-2" />
                </button>
              </div>
            </form>
          )}

          {/* Step 3: Finish */}
          {step === 3 && (
            <div className="text-center py-6 space-y-6">
              <div className="w-20 h-20 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-4xl mx-auto">
                <i className="bi bi-check-circle-fill" />
              </div>
              <div>
                <h2 className="text-2xl font-bold text-[#1a1d20] mb-2">
                  Installation Complete!
                </h2>
                <p className="text-sm text-[#5d646a] max-w-md mx-auto">
                  Your database is seeded, license is activated, and <code>installed.lock</code>{" "}
                  has been created.
                </p>
              </div>

              <div className="bg-[#faf9f6] border border-[#ebe9e4] rounded-2xl p-5 text-left max-w-md mx-auto text-sm space-y-2">
                <div>
                  <strong>Website:</strong> {form.site_name}
                </div>
                <div>
                  <strong>Admin Email:</strong> {form.admin_email}
                </div>
                <div>
                  <strong>Admin URL:</strong> /admin/login
                </div>
              </div>

              <div className="flex flex-col sm:flex-row gap-3 justify-center">
                <Link href="/" className="btn-primary-custom px-7 py-3 text-sm">
                  Visit Website
                </Link>
                <Link href="/admin/login" className="btn-secondary-custom px-7 py-3 text-sm">
                  Open Admin Panel
                </Link>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
