import fs from "node:fs";
import path from "node:path";
import { MongoClient } from "mongodb";

// Load .env manually
const envPath = path.join(process.cwd(), ".env");
const envText = fs.readFileSync(envPath, "utf8");
for (const line of envText.split(/\r?\n/)) {
  const m = line.match(/^([^#=]+)=(.*)$/);
  if (m) process.env[m[1].trim()] = m[2].trim();
}

const uri = process.env.MONGODB_URI;
const dbName = process.env.MONGODB_DB_NAME || "travel-agency";
if (!uri) throw new Error("MONGODB_URI missing");

const COUNTRIES = [
  ["France", "FR"], ["Spain", "ES"], ["Portugal", "PT"], ["Greece", "GR"], ["Netherlands", "NL"],
  ["Belgium", "BE"], ["Austria", "AT"], ["Norway", "NO"], ["Sweden", "SE"], ["Denmark", "DK"],
  ["Finland", "FI"], ["Poland", "PL"], ["Czech Republic", "CZ"], ["Hungary", "HU"], ["Ireland", "IE"],
  ["New Zealand", "NZ"], ["South Korea", "KR"], ["Vietnam", "VN"], ["Cambodia", "KH"], ["Philippines", "PH"],
  ["India", "IN"], ["Nepal", "NP"], ["Bhutan", "BT"], ["Qatar", "QA"], ["Oman", "OM"],
  ["Kuwait", "KW"], ["Bahrain", "BH"], ["Jordan", "JO"], ["Morocco", "MA"], ["Kenya", "KE"],
  ["South Africa", "ZA"], ["Brazil", "BR"], ["Argentina", "AR"], ["Mexico", "MX"], ["Chile", "CL"],
  ["Peru", "PE"], ["Colombia", "CO"], ["Romania", "RO"], ["Croatia", "HR"], ["Iceland", "IS"],
  ["Malta", "MT"], ["Cyprus", "CY"], ["Luxembourg", "LU"], ["Georgia", "GE"], ["Azerbaijan", "AZ"],
  ["Uzbekistan", "UZ"], ["Kazakhstan", "KZ"], ["Mongolia", "MN"], ["Taiwan", "TW"], ["Hong Kong", "HK"],
];

const VISA_TYPES = ["Tourist", "Business", "Student", "Work", "Transit"];
const VISA_IMAGES = [
  "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=800&q=80",
];

const HOTEL_PREFIXES = ["Grand", "Royal", "Imperial", "Regency", "Palace", "Horizon", "Serenity", "Elysian", "Crown", "Emerald"];
const HOTEL_SUFFIXES = ["Resort & Spa", "Suites", "Boutique Hotel", "Plaza", "Collection", "Sanctuary", "Tower", "Residency"];
const CITIES = [
  "Paris, France", "London, UK", "Dubai, UAE", "Singapore", "Tokyo, Japan", "Istanbul, Turkey",
  "Bangkok, Thailand", "Kuala Lumpur, Malaysia", "Rome, Italy", "Zurich, Switzerland",
  "New York, USA", "Toronto, Canada", "Sydney, Australia", "Bali, Indonesia", "Malé, Maldives",
  "Doha, Qatar", "Barcelona, Spain", "Lisbon, Portugal", "Athens, Greece", "Seoul, South Korea",
];
const HOTEL_IMAGES = [
  "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80",
];

const AIRLINES = [
  "Emirates", "Qatar Airways", "Singapore Airlines", "Turkish Airlines", "Etihad Airways",
  "British Airways", "Lufthansa", "Air France", "KLM Royal Dutch", "Cathay Pacific",
  "ANA All Nippon", "Thai Airways", "Malaysia Airlines", "Saudia", "Gulf Air", "Oman Air",
];
const ROUTES = [
  ["DAC", "Dhaka, BD", "LHR", "London, UK"],
  ["DAC", "Dhaka, BD", "DXB", "Dubai, UAE"],
  ["DAC", "Dhaka, BD", "SIN", "Singapore"],
  ["DAC", "Dhaka, BD", "IST", "Istanbul, TR"],
  ["DAC", "Dhaka, BD", "JFK", "New York, US"],
  ["DAC", "Dhaka, BD", "YYZ", "Toronto, CA"],
  ["DAC", "Dhaka, BD", "CDG", "Paris, FR"],
  ["DAC", "Dhaka, BD", "FRA", "Frankfurt, DE"],
  ["DAC", "Dhaka, BD", "NRT", "Tokyo, JP"],
  ["DAC", "Dhaka, BD", "SYD", "Sydney, AU"],
  ["DAC", "Dhaka, BD", "BKK", "Bangkok, TH"],
  ["DAC", "Dhaka, BD", "KUL", "Kuala Lumpur, MY"],
  ["DAC", "Dhaka, BD", "DOH", "Doha, QA"],
  ["DAC", "Dhaka, BD", "JED", "Jeddah, SA"],
  ["DAC", "Dhaka, BD", "FCO", "Rome, IT"],
];
const CABINS = ["Economy class", "Premium Economy", "Business class", "First class"];

const BLOG_TOPICS = [
  "Complete Visa Checklist & Embassy Interview Tips",
  "Best Time to Book International Flights & Save",
  "Top Luxury Boutique Hotels & Resort Guide",
  "Travel Insurance & Schengen Requirements Explained",
  "Digital Nomad & Work Permit Policy Updates",
  "Airport Transit & Lounge Access Insider Guide",
  "Bank Statement Preparation for Tourist Visas",
  "Family Vacation Planning & Group Airfare Deals",
];
const BLOG_IMAGES = [
  "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=900&q=80",
  "https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=900&q=80",
];

async function main() {
  const client = new MongoClient(uri);
  await client.connect();
  const db = client.db(dbName);

  // 1. Visas -> reach at least 105
  const currentVisas = await db.collection("visas").countDocuments();
  const targetVisas = 105;
  if (currentVisas < targetVisas) {
    const docs = [];
    for (let i = currentVisas; i < targetVisas; i++) {
      const [country, code] = COUNTRIES[i % COUNTRIES.length];
      const vType = VISA_TYPES[Math.floor(i / COUNTRIES.length) % VISA_TYPES.length];
      const price = 55 + ((i * 17) % 320);
      docs.push({
        country_name: `${country}${i >= COUNTRIES.length ? ` (${vType})` : ""}`,
        country_code: code,
        visa_type: vType,
        price,
        requirements: `Comprehensive ${vType.toLowerCase()} visa assistance for ${country}, including embassy form preparation, itinerary mapping, and financial documentation review.`,
        processing_time: `${3 + (i % 15)} Working Days`,
        documents: "Valid Passport (6+ months), Recent Passport Photos, 6 Months Bank Statement, Employment/Business Letter, Flight & Hotel Itinerary",
        fees: `Embassy Fee + Agency Processing Fee: $${price} USD`,
        featured_image: VISA_IMAGES[i % VISA_IMAGES.length],
        status: "Active",
        created_at: new Date(Date.now() - i * 3600 * 1000),
      });
    }
    await db.collection("visas").insertMany(docs);
    console.log(`Inserted ${docs.length} visas (total: ${targetVisas})`);
  }

  // 2. Hotels -> reach at least 105
  const currentHotels = await db.collection("hotels").countDocuments();
  const targetHotels = 105;
  if (currentHotels < targetHotels) {
    const docs = [];
    for (let i = currentHotels; i < targetHotels; i++) {
      const prefix = HOTEL_PREFIXES[i % HOTEL_PREFIXES.length];
      const suffix = HOTEL_SUFFIXES[(i * 3) % HOTEL_SUFFIXES.length];
      const city = CITIES[(i * 7) % CITIES.length];
      const cityShort = city.split(",")[0];
      docs.push({
        hotel_name: `${prefix} ${cityShort} ${suffix} #${i + 1}`,
        location: city,
        rating: Number((4.5 + ((i % 6) * 0.1)).toFixed(1)),
        price: 120 + ((i * 23) % 950),
        featured_image: HOTEL_IMAGES[i % HOTEL_IMAGES.length],
        status: "Active",
        created_at: new Date(Date.now() - i * 3600 * 1000),
      });
    }
    await db.collection("hotels").insertMany(docs);
    console.log(`Inserted ${docs.length} hotels (total: ${targetHotels})`);
  }

  // 3. Flights -> reach at least 105
  const currentFlights = await db.collection("flights").countDocuments();
  const targetFlights = 105;
  if (currentFlights < targetFlights) {
    const docs = [];
    for (let i = currentFlights; i < targetFlights; i++) {
      const airline = AIRLINES[i % AIRLINES.length];
      const [dCode, dCity, aCode, aCity] = ROUTES[(i * 5) % ROUTES.length];
      const cabin = CABINS[i % CABINS.length];
      const isBiz = cabin.includes("Business") || cabin.includes("First");
      docs.push({
        airline_name: airline,
        cabin_class: cabin,
        departure_code: dCode,
        departure_airport: dCity,
        destination_code: aCode,
        destination_airport: aCity,
        stops: i % 3 === 0 ? "Non-stop" : "1 Stop",
        price: (isBiz ? 1150 : 280) + ((i * 29) % 800),
        baggage_info: isBiz ? "40kg + Lounge Access" : "30kg Checked Baggage",
        status: "Active",
        created_at: new Date(Date.now() - i * 3600 * 1000),
      });
    }
    await db.collection("flights").insertMany(docs);
    console.log(`Inserted ${docs.length} flights (total: ${targetFlights})`);
  }

  // 4. Blogs -> reach at least 205
  const categories = await db.collection("blog_categories").find({}).toArray();
  const currentBlogs = await db.collection("blogs").countDocuments();
  const targetBlogs = 205;
  if (currentBlogs < targetBlogs && categories.length > 0) {
    const docs = [];
    for (let i = currentBlogs; i < targetBlogs; i++) {
      const cat = categories[i % categories.length];
      const [country] = COUNTRIES[i % COUNTRIES.length];
      const topic = BLOG_TOPICS[i % BLOG_TOPICS.length];
      const title = `${country} ${topic} (2026 Guide #${i + 1})`;
      const slug = `${country.toLowerCase().replace(/[^a-z0-9]+/g, "-")}-${topic
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, "-")}-${i + 1}`;
      docs.push({
        title,
        slug,
        content: `<p>Planning your trip to <strong>${country}</strong>? This comprehensive 2026 guide covers everything you need to know about ${topic.toLowerCase()}.</p><h4>Key Preparation Steps</h4><p>Ensure your passport has at least 6 months validity, prepare clear financial statements, and lock in flexible flight and hotel itineraries.</p><h4>How AeroVisa Helps</h4><p>Our dedicated visa specialists review every document before submission to maximize approval speed and accuracy.</p>`,
        category_id: String(cat._id),
        category_name: String(cat.name),
        featured_image: BLOG_IMAGES[i % BLOG_IMAGES.length],
        meta_title: title,
        meta_description: `Read our 2026 guide on ${country} ${topic.toLowerCase()} with expert travel and visa tips.`,
        tags: `${country.toLowerCase()},travel-2026,visa-guide`,
        status: "Published",
        created_at: new Date(Date.now() - i * 3600 * 1000),
        updated_at: new Date(),
      });
    }
    await db.collection("blogs").insertMany(docs);
    console.log(`Inserted ${docs.length} blogs (total: ${targetBlogs})`);
  }

  const [v, h, f, b] = await Promise.all([
    db.collection("visas").countDocuments(),
    db.collection("hotels").countDocuments(),
    db.collection("flights").countDocuments(),
    db.collection("blogs").countDocuments(),
  ]);
  console.log(`FINAL COUNTS -> Visas: ${v}, Hotels: ${h}, Flights: ${f}, Blogs: ${b}`);
  await client.close();
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
