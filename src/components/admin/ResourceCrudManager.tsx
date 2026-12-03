"use client";

import React, { useEffect, useState } from "react";
import toast from "react-hot-toast";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Label } from "@/components/ui/label";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { resolveAssetPath } from "@/lib/utils";

export interface FieldDef {
  name: string;
  label: string;
  type: "text" | "number" | "textarea" | "select" | "image";
  options?: string[];
  uploadFolder?: string;
  required?: boolean;
}

export default function ResourceCrudManager({
  title,
  subtitle,
  endpoint,
  fields,
  displayColumns,
}: {
  title: string;
  subtitle: string;
  endpoint: string;
  fields: FieldDef[];
  displayColumns: { key: string; label: string }[];
}) {
  const [items, setItems] = useState<Record<string, unknown>[]>([]);
  const [loading, setLoading] = useState(true);
  const [editingId, setEditingId] = useState<string | null>(null);
  const [showForm, setShowForm] = useState(false);
  const [form, setForm] = useState<Record<string, string>>({});
  const [saving, setSaving] = useState(false);

  const load = async () => {
    setLoading(true);
    try {
      const res = await fetch(endpoint);
      if (res.ok) setItems(await res.json());
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    load();
  }, [endpoint]);

  const openCreate = () => {
    const empty: Record<string, string> = {};
    for (const f of fields) {
      empty[f.name] = f.options?.[0] ?? "";
    }
    setForm(empty);
    setEditingId(null);
    setShowForm(true);
  };

  const openEdit = (item: Record<string, unknown>) => {
    const filled: Record<string, string> = {};
    for (const f of fields) {
      filled[f.name] = String(item[f.name] ?? "");
    }
    setForm(filled);
    setEditingId(String(item._id));
    setShowForm(true);
  };

  const handleUpload = async (fieldName: string, folder: string, file: File) => {
    const fd = new FormData();
    fd.append("file", file);
    fd.append("folder", folder);
    const toastId = toast.loading("Uploading file...");
    try {
      const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
      const data = await res.json();
      if (res.ok && data.url) {
        setForm((prev) => ({ ...prev, [fieldName]: data.url }));
        toast.success("Uploaded!", { id: toastId });
      } else {
        toast.error(data.error || "Upload failed", { id: toastId });
      }
    } catch {
      toast.error("Upload failed", { id: toastId });
    }
  };

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    try {
      const url = editingId ? `${endpoint}/${editingId}` : endpoint;
      const method = editingId ? "PATCH" : "POST";
      const res = await fetch(url, {
        method,
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(form),
      });
      if (res.ok) {
        toast.success(editingId ? "Updated successfully" : "Created successfully");
        setShowForm(false);
        await load();
      } else {
        const d = await res.json();
        toast.error(d.error || "Save failed");
      }
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (id: string) => {
    if (!confirm("Delete this item?")) return;
    const res = await fetch(`${endpoint}/${id}`, { method: "DELETE" });
    if (res.ok) {
      toast.success("Deleted");
      setItems((prev) => prev.filter((x) => x._id !== id));
    } else {
      toast.error("Delete failed");
    }
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-[#1a1d20]">{title}</h1>
          <p className="text-sm text-[#5d646a]">{subtitle}</p>
        </div>
        <Button onClick={openCreate}>
          <i className="bi bi-plus-lg mr-1" /> Add New
        </Button>
      </div>

      {showForm && (
        <Card>
          <CardHeader className="flex flex-row items-center justify-between">
            <CardTitle>{editingId ? "Edit Item" : "Create New Item"}</CardTitle>
            <Button variant="ghost" size="sm" onClick={() => setShowForm(false)}>
              Cancel
            </Button>
          </CardHeader>
          <CardContent>
            <form onSubmit={handleSave} className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {fields.map((f) => (
                <div
                  key={f.name}
                  className={f.type === "textarea" ? "md:col-span-2" : ""}
                >
                  <Label>{f.label}</Label>
                  {f.type === "textarea" ? (
                    <Textarea
                      required={f.required}
                      rows={4}
                      value={form[f.name] || ""}
                      onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                    />
                  ) : f.type === "select" ? (
                    <select
                      value={form[f.name] || ""}
                      onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                      className="flex h-11 w-full rounded-lg border border-[#ebe9e4] bg-[#faf9f6] px-3 text-sm"
                    >
                      {(f.options || []).map((opt) => (
                        <option key={opt} value={opt}>
                          {opt}
                        </option>
                      ))}
                    </select>
                  ) : f.type === "image" ? (
                    <div className="space-y-2">
                      <Input
                        type="text"
                        placeholder="Image/Video URL or upload below"
                        value={form[f.name] || ""}
                        onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                      />
                      <input
                        type="file"
                        accept="image/*,video/mp4"
                        className="text-xs"
                        onChange={(e) => {
                          const file = e.target.files?.[0];
                          if (file) handleUpload(f.name, f.uploadFolder || "settings", file);
                        }}
                      />
                    </div>
                  ) : (
                    <Input
                      type={f.type}
                      required={f.required}
                      value={form[f.name] || ""}
                      onChange={(e) => setForm({ ...form, [f.name]: e.target.value })}
                    />
                  )}
                </div>
              ))}
              <div className="md:col-span-2 flex justify-end gap-3 pt-2">
                <Button type="button" variant="outline" onClick={() => setShowForm(false)}>
                  Cancel
                </Button>
                <Button type="submit" disabled={saving}>
                  {saving ? "Saving..." : "Save Changes"}
                </Button>
              </div>
            </form>
          </CardContent>
        </Card>
      )}

      <Card>
        <CardContent className="p-0 overflow-x-auto">
          {loading ? (
            <div className="p-8 text-sm text-[#5d646a]">Loading...</div>
          ) : items.length === 0 ? (
            <div className="p-8 text-center text-sm text-[#5d646a]">No items yet.</div>
          ) : (
            <table className="w-full text-sm text-left">
              <thead>
                <tr className="border-b border-[#ebe9e4] bg-[#faf9f6] text-xs uppercase text-[#5d646a]">
                  {displayColumns.map((col) => (
                    <th key={col.key} className="py-3.5 px-4">
                      {col.label}
                    </th>
                  ))}
                  <th className="py-3.5 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                {items.map((item) => {
                  const id = String(item._id);
                  return (
                    <tr key={id} className="border-b border-[#ebe9e4]/70 hover:bg-[#faf9f6]/50">
                      {displayColumns.map((col) => {
                        const val = String(item[col.key] ?? "");
                        const isImg =
                          col.key.includes("image") || col.key.includes("media_path");
                        return (
                          <td key={col.key} className="py-3 px-4 max-w-xs truncate">
                            {isImg && val ? (
                              <img
                                src={resolveAssetPath(val)}
                                alt=""
                                className="h-10 w-14 object-cover rounded-lg border border-[#ebe9e4]"
                              />
                            ) : (
                              val
                            )}
                          </td>
                        );
                      })}
                      <td className="py-3 px-4 text-right whitespace-nowrap space-x-2">
                        <Button variant="outline" size="sm" onClick={() => openEdit(item)}>
                          <i className="bi bi-pencil" />
                        </Button>
                        <Button
                          variant="destructive"
                          size="sm"
                          onClick={() => handleDelete(id)}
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
