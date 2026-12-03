import { headers } from "next/headers";
import { auth } from "@/lib/auth";

export async function getAdminSession() {
  const hdrs = await headers();
  const session = await auth.api.getSession({
    headers: hdrs,
  });
  return session;
}

export async function requireAdminSession() {
  const session = await getAdminSession();
  if (!session || !session.user) {
    return null;
  }
  return session;
}
