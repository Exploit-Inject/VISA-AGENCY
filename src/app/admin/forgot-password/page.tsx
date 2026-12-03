"use client";

import React, { useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import toast from "react-hot-toast";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";

export default function ForgotPasswordPage() {
  const router = useRouter();
  const [email, setEmail] = useState("admin@travelagency.com");
  const [recoveryKey, setRecoveryKey] = useState("");
  const [newPassword, setNewPassword] = useState("");
  const [loading, setLoading] = useState(false);

  const handleRecover = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await fetch("/api/auth/recover", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          email,
          recovery_key: recoveryKey,
          new_password: newPassword,
        }),
      });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message);
        router.push("/admin/login");
      } else {
        toast.error(data.message || "Recovery failed");
      }
    } catch {
      toast.error("Network error resetting password.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-[#faf9f6] flex items-center justify-center p-4">
      <div className="w-full max-w-md bg-white border border-[#ebe9e4] rounded-3xl p-8 shadow-lg">
        <div className="text-center mb-6">
          <div className="w-14 h-14 rounded-2xl bg-[#ff6b35]/10 text-[#ff6b35] flex items-center justify-center text-2xl mx-auto mb-3">
            <i className="bi bi-key-fill" />
          </div>
          <h1 className="text-2xl font-bold text-[#1a1d20]">Admin Password Recovery</h1>
          <p className="text-sm text-[#5d646a] mt-1">
            Use your Master Recovery Key to reset your admin password
          </p>
        </div>

        <form onSubmit={handleRecover} className="space-y-4">
          <div>
            <Label htmlFor="email">Admin Email</Label>
            <Input
              id="email"
              type="email"
              required
              value={email}
              onChange={(e) => setEmail(e.target.value)}
            />
          </div>
          <div>
            <Label htmlFor="recoveryKey">Master Recovery Key</Label>
            <Input
              id="recoveryKey"
              type="text"
              required
              value={recoveryKey}
              onChange={(e) => setRecoveryKey(e.target.value)}
              placeholder="AERO_SECURE_RECOVERY_2026"
            />
          </div>
          <div>
            <Label htmlFor="newPassword">New Password (min 6 chars)</Label>
            <Input
              id="newPassword"
              type="password"
              required
              minLength={6}
              value={newPassword}
              onChange={(e) => setNewPassword(e.target.value)}
            />
          </div>
          <Button type="submit" disabled={loading} className="w-full h-11">
            {loading ? "Resetting..." : "Reset Password"}
          </Button>
        </form>

        <div className="mt-6 text-center text-xs">
          <Link href="/admin/login" className="text-[#ff6b35] hover:underline">
            ← Back to Login
          </Link>
        </div>
      </div>
    </div>
  );
}
