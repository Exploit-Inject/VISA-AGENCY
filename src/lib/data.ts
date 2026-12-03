import { ObjectId } from "mongodb";
import { getDb } from "@/lib/mongodb";
import { ensureSeeded } from "@/lib/seed";

export type SettingsMap = Record<string, string>;

export interface BannerDoc {
  _id: string;
  image_path: string;
  title: string;
  subtitle: string;
  link_url: string;
  order_index: number;
}

export interface VisaDoc {
  _id: string;
  country_name: string;
  country_code: string;
  visa_type: string;
  price: number;
  requirements: string;
  processing_time: string;
  documents: string;
  fees: string;
  featured_image: string;
  status: string;
  gallery?: string[];
}

export interface HotelDoc {
  _id: string;
  hotel_name: string;
  location: string;
  rating: number;
  price: number;
  featured_image: string;
  status: string;
}

export interface FlightDoc {
  _id: string;
  airline_name: string;
  cabin_class: string;
  departure_code: string;
  departure_airport: string;
  destination_code: string;
  destination_airport: string;
  stops: string;
  price: number;
  baggage_info: string;
  status: string;
}

export interface BlogCategoryDoc {
  _id: string;
  name: string;
  slug: string;
}

export interface BlogDoc {
  _id: string;
  title: string;
  slug: string;
  content: string;
  category_id: string | null;
  category_name?: string;
  featured_image: string;
  meta_title?: string;
  meta_description?: string;
  tags?: string;
  status: string;
  created_at: string;
}

export interface PromoAdDoc {
  _id: string;
  media_path: string;
  media_type: "image" | "video";
  title: string;
  description: string;
  layout: "text_left" | "text_right" | "full_width";
  button_text: string;
  button_url: string;
  order_index: number;
}

function serialize<T extends { _id: unknown }>(doc: T): T & { _id: string } {
  return {
    ...doc,
    _id: String(doc._id),
  };
}

export async function getSettingsMap(): Promise<SettingsMap> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("settings").find({}).toArray();
  const map: SettingsMap = {};
  for (const r of rows) {
    map[String(r.setting_key)] = String(r.setting_value ?? "");
  }
  return map;
}

export async function getBanners(): Promise<BannerDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("banners").find({}).sort({ order_index: 1 }).toArray();
  return rows.map((r) => serialize(r)) as unknown as BannerDoc[];
}

export async function getActiveVisas(options?: { excludeSaudi?: boolean; limit?: number }): Promise<VisaDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const filter: Record<string, unknown> = { status: "Active" };
  if (options?.excludeSaudi) {
    filter.country_name = { $ne: "Saudi Arabia" };
  }
  const cursor = db.collection("visas").find(filter).sort({ price: 1 });
  if (options?.limit) cursor.limit(options.limit);
  const rows = await cursor.toArray();
  return rows.map((r) => serialize(r)) as unknown as VisaDoc[];
}

export async function getVisaById(id: string): Promise<VisaDoc | null> {
  await ensureSeeded();
  if (!ObjectId.isValid(id)) return null;
  const db = await getDb();
  const doc = await db.collection("visas").findOne({ _id: new ObjectId(id), status: "Active" });
  if (!doc) return null;
  const galleryDocs = await db.collection("visa_gallery").find({ visa_id: id }).toArray();
  return {
    ...(serialize(doc) as unknown as VisaDoc),
    gallery: galleryDocs.map((g) => String(g.image_path)),
  };
}

export async function getActiveHotels(limit = 27): Promise<HotelDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("hotels").find({ status: "Active" }).sort({ _id: -1 }).limit(limit).toArray();
  return rows.map((r) => serialize(r)) as unknown as HotelDoc[];
}

export async function getActiveFlights(limit = 18): Promise<FlightDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("flights").find({ status: "Active" }).sort({ _id: -1 }).limit(limit).toArray();
  return rows.map((r) => serialize(r)) as unknown as FlightDoc[];
}

export async function getPublishedBlogs(limit?: number): Promise<BlogDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const cursor = db.collection("blogs").find({ status: "Published" }).sort({ created_at: -1 });
  if (limit) cursor.limit(limit);
  const rows = await cursor.toArray();
  return rows.map((r) => ({
    ...serialize(r),
    created_at: r.created_at ? new Date(r.created_at).toISOString() : new Date().toISOString(),
  })) as unknown as BlogDoc[];
}

export async function getBlogBySlug(slug: string): Promise<BlogDoc | null> {
  await ensureSeeded();
  const db = await getDb();
  const doc = await db.collection("blogs").findOne({ slug, status: "Published" });
  if (!doc) return null;
  return {
    ...serialize(doc),
    created_at: doc.created_at ? new Date(doc.created_at).toISOString() : new Date().toISOString(),
  } as unknown as BlogDoc;
}

export async function getBlogCategories(): Promise<BlogCategoryDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection("blog_categories").find({}).sort({ name: 1 }).toArray();
  return rows.map((r) => serialize(r)) as unknown as BlogCategoryDoc[];
}

export async function getPromoAds(collectionName: "company_ads" | "about_ads" | "visa_ads" | "flight_ads"): Promise<PromoAdDoc[]> {
  await ensureSeeded();
  const db = await getDb();
  const rows = await db.collection(collectionName).find({}).sort({ order_index: 1 }).toArray();
  return rows.map((r) => serialize(r)) as unknown as PromoAdDoc[];
}
