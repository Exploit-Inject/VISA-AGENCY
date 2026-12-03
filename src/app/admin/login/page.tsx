"use client";

import React, { useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import toast from "react-hot-toast";
import { authClient, signIn } from "@/lib/auth-client";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";

export default function AdminLoginPage() {
  const router = useRouter();
  const [email, setEmail] = useState("admin@travelagency.com");
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    try {
      const { error } = await signIn.email({
        email,
        password,
      });

      if (error) {
        toast.error(error.message || "Invalid email or password");
        return;
      }

      // Fetch BetterAuth JWT token for API verification
      const jwtRes = await authClient.token();
      if (jwtRes?.data?.token) {
        sessionStorage.setItem("ExploVisa_jwt", jwtRes.data.token);
      }

      toast.success("Welcome back to ExploVisa Admin!");
      router.push("/admin");
      router.refresh();
    } catch {
      toast.error("Login failed. Please try again.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-[#faf9f6] flex items-center justify-center p-4">
      <div className="w-full max-w-md bg-white border border-[#ebe9e4] rounded-3xl p-8 shadow-lg">
        <div className="text-center mb-8">
          <div className="w-14 h-14 rounded-2xl bg-[#ff6b35]/10 text-[#ff6b35] flex items-center justify-center text-2xl mx-auto mb-3">
            <i className="bi bi-airplane-engines" />
          </div>
          <h1 className="text-2xl font-bold text-[#1a1d20]">Admin Panel Login</h1>
          <p className="text-sm text-[#5d646a] mt-1">
            Sign in with BetterAuth + JWT security
          </p>
        </div>

        <form onSubmit={handleLogin} className="space-y-4">
          <div>
            <Label htmlFor="email">Admin Email</Label>
            <Input
              id="email"
              type="email"
              required
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="admin@travelagency.com"
            />
          </div>
          <div>
            <Label htmlFor="password">Password</Label>
            <Input
              id="password"
              type="password"
              required
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              placeholder="Enter your password"
            />
          </div>

          <Button type="submit" disabled={loading} className="w-full h-11 text-base">
            {loading ? "Signing in..." : "Sign In"}
          </Button>
        </form>

        <div className="mt-6 flex items-center justify-between text-xs text-[#5d646a]">
          <Link href="/admin/forgot-password" className="text-[#ff6b35] hover:underline">
            Forgot Password?
          </Link>
          <Link href="/" className="hover:underline">
            ← Back to Website
          </Link>
        </div>
      </div>
    </div>
  );
}
