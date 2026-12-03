"use client";

import React, { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import toast from "react-hot-toast";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Label } from "@/components/ui/label";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { resolveAssetPath } from "@/lib/utils";

const SETTING_FIELDS = [
  { key: "site_name", label: "Website Name" },
  { key: "site_description", label: "SEO Meta Description", type: "textarea" },
  { key: "contact_phone", label: "Contact Phone" },
  { key: "hotline_phone", label: "Hotline Display" },
  { key: "whatsapp_number", label: "WhatsApp Number (digits only, e.g. 88017...)" },
  { key: "custom_phone_label", label: "Custom Support Label" },
  { key: "custom_phone_number", label: "Custom Support Number" },
  { key: "contact_email", label: "Contact Email" },
  { key: "contact_address", label: "Office Address" },
  { key: "logo_url", label: "Logo URL", type: "upload" },
  {
    key: "header_brand_mode",
    label: "Header Brand Display",
    type: "select",
    options: [
      { value: "both", label: "Both (Logo + Site Name)" },
      { value: "logo_only", label: "Logo Only" },
      { value: "text_only", label: "Site Name Text Only" },
    ],
  },
  { key: "favicon_url", label: "Favicon URL", type: "upload" },
  { key: "social_facebook", label: "Facebook URL" },
  { key: "social_twitter", label: "Twitter / X URL" },
  { key: "social_instagram", label: "Instagram URL" },
  { key: "social_linkedin", label: "LinkedIn URL" },
  { key: "google_analytics", label: "Google Analytics ID" },
  { key: "footer_about_text", label: "Footer About Text", type: "textarea" },
  { key: "footer_text", label: "Footer Copyright Text" },
];

export default function SettingsManager() {
  const router = useRouter();
  const [settings, setSettings] = useState<Record<string, string>>({});
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    fetch("/api/admin/settings")
      .then((r) => r.json())
      .then((d) => setSettings(d))
      .catch(console.error);
  }, []);

  const handleUpload = async (key: string, file: File) => {
    const fd = new FormData();
    fd.append("file", file);
    fd.append("folder", "settings");
    const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
    const data = await res.json();
    if (res.ok && data.url) {
      setSettings((prev) => ({ ...prev, [key]: data.url }));
      toast.success("Uploaded");
    } else {
      toast.error("Upload failed");
    }
  };

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    try {
      const res = await fetch("/api/admin/settings", {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(settings),
      });
      if (res.ok) {
        toast.success("Settings saved!");
        router.refresh();
      } else {
        toast.error("Failed to save settings");
      }
    } finally {
      setSaving(false);
    }
  };

  return (
    <div className="space-y-6">
      <div>
        <h1 className="text-2xl font-bold text-[#1a1d20]">Website Settings</h1>
        <p className="text-sm text-[#5d646a]">
          Configure branding, WhatsApp hotline, social links, SEO, and footer text.
        </p>
      </div>

      <Card>
        <CardHeader>
          <CardTitle>General Configuration</CardTitle>
        </CardHeader>
        <CardContent>
          <form onSubmit={handleSave} className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {SETTING_FIELDS.map((f) => (
              <div key={f.key} className={f.type === "textarea" ? "md:col-span-2" : ""}>
                <Label>{f.label}</Label>
                {f.type === "textarea" ? (
                  <Textarea
                    rows={3}
                    value={settings[f.key] || ""}
                    onChange={(e) => setSettings({ ...settings, [f.key]: e.target.value })}
                  />
                ) : f.type === "select" ? (
                  <select
                    value={settings[f.key] || f.options?.[0]?.value || ""}
                    onChange={(e) => setSettings({ ...settings, [f.key]: e.target.value })}
                    className="flex h-11 w-full rounded-lg border border-[#ebe9e4] bg-[#faf9f6] px-3 text-sm"
                  >
                    {(f.options || []).map((opt) => (
                      <option key={opt.value} value={opt.value}>
                        {opt.label}
                      </option>
                    ))}
                  </select>
                ) : f.type === "upload" ? (
                  <div className="space-y-2">
                    <div className="flex items-center gap-3">
                      <Input
                        value={settings[f.key] || ""}
                        placeholder={
                          f.key === "favicon_url"
                            ? "/assets/images/default-favicon.png"
                            : "Upload or paste image URL"
                        }
                        onChange={(e) => setSettings({ ...settings, [f.key]: e.target.value })}
                      />
                      {(settings[f.key] || f.key === "favicon_url") && (
                        <img
                          src={
                            resolveAssetPath(settings[f.key]) ||
                            "/assets/images/default-favicon.png"
                          }
                          alt={f.label}
                          className="h-10 w-auto max-w-[100px] object-contain rounded-lg border border-[#ebe9e4] bg-white p-1 shrink-0"
                        />
                      )}
                    </div>
                    <div className="flex items-center gap-3">
                      <input
                        type="file"
                        accept="image/*"
                        className="text-xs"
                        onChange={(e) => {
                          const file = e.target.files?.[0];
                          if (file) handleUpload(f.key, file);
                        }}
                      />
                      {f.key === "favicon_url" && (
                        <button
                          type="button"
                          onClick={() =>
                            setSettings({
                              ...settings,
                              favicon_url: "/assets/images/default-favicon.png",
                            })
                          }
                          className="text-xs text-[#ff6b35] hover:underline cursor-pointer"
                        >
                          Use Default Favicon
                        </button>
                      )}
                    </div>
                  </div>
                ) : (
                  <Input
                    value={settings[f.key] || ""}
                    onChange={(e) => setSettings({ ...settings, [f.key]: e.target.value })}
                  />
                )}
              </div>
            ))}
            <div className="md:col-span-2 flex justify-end pt-4">
              <Button type="submit" disabled={saving}>
                {saving ? "Saving..." : "Save All Settings"}
              </Button>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  );
}
