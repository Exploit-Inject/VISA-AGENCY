import fs from "node:fs";
import path from "node:path";
import { MongoClient } from "mongodb";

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
  ["United Kingdom", "GB"], ["Canada", "CA"], ["France", "FR"], ["Germany", "DE"], ["Italy", "IT"],
  ["Spain", "ES"], ["Switzerland", "CH"], ["Netherlands", "NL"], ["Austria", "AT"], ["Belgium", "BE"],
  ["Portugal", "PT"], ["Greece", "GR"], ["Sweden", "SE"], ["Norway", "NO"], ["Denmark", "DK"],
  ["Finland", "FI"], ["Ireland", "IE"], ["Poland", "PL"], ["Czech Republic", "CZ"], ["Hungary", "HU"],
  ["United States", "US"], ["Australia", "AU"], ["New Zealand", "NZ"], ["Japan", "JP"], ["South Korea", "KR"],
  ["Singapore", "SG"], ["Malaysia", "MY"], ["Thailand", "TH"], ["Indonesia", "ID"], ["Vietnam", "VN"],
  ["Philippines", "PH"], ["Cambodia", "KH"], ["Sri Lanka", "LK"], ["Maldives", "MV"], ["India", "IN"],
  ["Nepal", "NP"], ["Bhutan", "BT"], ["United Arab Emirates", "AE"], ["Saudi Arabia", "SA"], ["Qatar", "QA"],
  ["Oman", "OM"], ["Kuwait", "KW"], ["Bahrain", "BH"], ["Turkey", "TR"], ["Egypt", "EG"],
  ["Jordan", "JO"], ["Morocco", "MA"], ["South Africa", "ZA"], ["Kenya", "KE"], ["Brazil", "BR"],
  ["Argentina", "AR"], ["Mexico", "MX"], ["Chile", "CL"], ["Colombia", "CO"], ["Peru", "PE"],
  ["Georgia", "GE"], ["Azerbaijan", "AZ"], ["Uzbekistan", "UZ"], ["Croatia", "HR"], ["Romania", "RO"],
  ["Iceland", "IS"], ["Malta", "MT"], ["Cyprus", "CY"], ["Luxembourg", "LU"], ["Taiwan", "TW"],
  ["Hong Kong", "HK"], ["China", "CN"], ["Kazakhstan", "KZ"], ["Mauritius", "MU"], ["Seychelles", "SC"],
];

const VISA_TYPES = [
  "Tourist", "Business", "Student", "Work Permit", "Medical", "Family Visit",
  "Transit", "Conference", "Umrah", "Investor", "Digital Nomad", "Cultural Exchange",
];

const VISA_TIERS = [
  "Single Entry (30 Days)", "Single Entry (60 Days)", "Multiple Entry (90 Days)",
  "Multiple Entry (6 Months)", "Multiple Entry (1 Year)", "Express E-Visa",
  "Priority Embassy Filing", "Standard Sticker Visa",
];

const VISA_IMAGES = [
  "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=800&q=80",
  "https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=800&q=80",
];

const HOTEL_BRANDS = [
  "Four Seasons", "Ritz-Carlton", "Mandarin Oriental", "St. Regis", "Park Hyatt", "Waldorf Astoria",
  "Fairmont", "InterContinental", "Shangri-La", "JW Marriott", "Sofitel Legend", "Banyan Tree",
  "Aman", "Rosewood", "Belmond", "Kempinski", "Radisson Blu", "Hilton", "Conrad", "W Hotel",
  "Le Meridien", "Mövenpick", "Anantara", "Six Senses", "One&Only", "Edition",
];

const HOTEL_DISTRICTS = [
  "Marina Bay", "Downtown", "Old Town", "Waterfront", "Royal Quarter", "Financial District",
  "Beachfront", "City Center", "Garden District", "Harbour View", "Lagoon", "Heritage Mile",
  "Palm Crescent", "Riverside", "Diplomatic Enclave", "Skyline",
];

const HOTEL_CITIES = [
  "Singapore", "Dubai, UAE", "Paris, France", "London, UK", "Tokyo, Japan", "Istanbul, Turkey",
  "Bangkok, Thailand", "Kuala Lumpur, Malaysia", "Rome, Italy", "Zurich, Switzerland",
  "New York, USA", "Toronto, Canada", "Sydney, Australia", "Bali, Indonesia", "Malé, Maldives",
  "Doha, Qatar", "Barcelona, Spain", "Lisbon, Portugal", "Athens, Greece", "Seoul, South Korea",
  "Cairo, Egypt", "Colombo, Sri Lanka", "Vienna, Austria", "Prague, Czech Republic", "Amsterdam, Netherlands",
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
  "https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=600&q=80",
  "https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=600&q=80",
];

const AIRLINES = [
  "Emirates", "Qatar Airways", "Singapore Airlines", "Turkish Airlines", "Etihad Airways",
  "British Airways", "Lufthansa", "Air France", "KLM Royal Dutch", "Cathay Pacific",
  "ANA All Nippon", "Thai Airways", "Malaysia Airlines", "Saudia", "Gulf Air",
  "Oman Air", "Japan Airlines", "Swiss International", "Qantas", "Air Canada",
  "Biman Bangladesh", "US-Bangla Airlines", "SriLankan Airlines", "FlyDubai",
];

const AIRPORTS = [
  ["DAC", "Dhaka, BD"], ["CGP", "Chattogram, BD"], ["ZYL", "Sylhet, BD"],
  ["DXB", "Dubai, UAE"], ["AUH", "Abu Dhabi, UAE"], ["DOH", "Doha, QA"],
  ["JED", "Jeddah, SA"], ["RUH", "Riyadh, SA"], ["MCT", "Muscat, OM"],
  ["SIN", "Singapore"], ["KUL", "Kuala Lumpur, MY"], ["BKK", "Bangkok, TH"],
  ["LHR", "London, UK"], ["CDG", "Paris, FR"], ["FRA", "Frankfurt, DE"],
  ["FCO", "Rome, IT"], ["IST", "Istanbul, TR"], ["ZRH", "Zurich, CH"],
  ["JFK", "New York, US"], ["YYZ", "Toronto, CA"], ["SYD", "Sydney, AU"],
  ["NRT", "Tokyo, JP"], ["ICN", "Seoul, KR"], ["MLE", "Malé, MV"],
  ["CAI", "Cairo, EG"], ["CMB", "Colombo, LK"], ["DEL", "New Delhi, IN"],
];

const CABINS = ["Economy class", "Premium Economy", "Business class", "First class"];

const BLOG_ANGLES = [
  "Complete Document Checklist", "Embassy Interview Preparation", "Bank Statement & Financial Proof Guide",
  "Flight & Hotel Itinerary Rules", "Best Time to Apply & Processing Speed", "Common Rejection Reasons to Avoid",
  "Luxury Boutique Stays & Neighborhoods", "Hidden Gems & Local Transit Tips", "Travel Insurance Requirements",
  "Business & Corporate Travel Etiquette", "Family & Group Vacation Planning", "eVisa vs Sticker Visa Comparison",
  "Airport Lounge & Transit Stopover Guide", "Budgeting & Currency Exchange Tips",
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

const FIRST_NAMES = [
  "Tariqul", "Nusrat", "Mahmudul", "Farhana", "Rafiqul", "Sadia", "Tanvir", "Mehedi",
  "Jannatul", "Imran", "Nabila", "Kamrul", "Sumaiya", "Ariful", "Tasnim", "Ashikur",
  "Fariha", "Sajidul", "Mim", "Nayeem", "Shakib", "Raisa", "Zayed", "Maliha",
  "Rezaul", "Anika", "Fahim", "Samira", "Nafis", "Tanjina",
];
const LAST_NAMES = [
  "Islam", "Jahan", "Hasan", "Akter", "Rahman", "Ahmed", "Ferdous", "Hossain",
  "Chowdhury", "Kabir", "Tabassum", "Haque", "Karim", "Sultana", "Mahmud", "Siddiqui",
  "Bhuiyan", "Talukder", "Alam", "Miah",
];

function pastDate(i, spanDays = 175) {
  const now = Date.now();
  return new Date(now - ((i * 7919) % spanDays) * 86400000 - (i % 86400) * 1000);
}

async function insertInBatches(col, docs) {
  for (let i = 0; i < docs.length; i += 1000) {
    await col.insertMany(docs.slice(i, i + 1000), { ordered: false });
  }
}

async function main() {
  const client = new MongoClient(uri);
  await client.connect();
  const db = client.db(dbName);

  // Reset only the 8 data collections so there are ZERO "#1 / Branch 1 / Ed. 1" duplicates
  const cols = [
    "visas", "hotels", "flights", "blogs",
    "visa_requests", "flight_requests", "hotel_requests", "contacts",
  ];
  for (const c of cols) {
    await db.collection(c).deleteMany({});
  }

  // 1. 4,935 diverse Visas (47 * 105)
  const visaDocs = [];
  let vIdx = 0;
  for (const [country, code] of COUNTRIES) {
    for (const vType of VISA_TYPES) {
      for (const tier of VISA_TIERS) {
        if (visaDocs.length >= 4935) break;
        const price = 50 + ((vIdx * 19) % 420);
        visaDocs.push({
          country_name: `${country} — ${tier}`,
          country_code: code,
          visa_type: vType,
          price,
          requirements: `${country} ${vType} (${tier}) requires valid passport, financial solvency proof, and verified travel itinerary.`,
          processing_time: `${2 + (vIdx % 18)} Working Days`,
          documents: "Valid Passport (6+ months), Biometric Photo, Bank Statement, Employment/Trade License, Return Ticket & Hotel Booking",
          fees: `Embassy + Service Fee: $${price} USD`,
          featured_image: VISA_IMAGES[vIdx % VISA_IMAGES.length],
          status: "Active",
          created_at: pastDate(vIdx),
        });
        vIdx++;
      }
      if (visaDocs.length >= 4935) break;
    }
    if (visaDocs.length >= 4935) break;
  }
  await insertInBatches(db.collection("visas"), visaDocs);
  console.log(`Visas seeded: ${visaDocs.length}`);

  // 2. 4,935 diverse Hotels (47 * 105)
  const hotelDocs = [];
  let hIdx = 0;
  for (const city of HOTEL_CITIES) {
    for (const brand of HOTEL_BRANDS) {
      for (const district of HOTEL_DISTRICTS) {
        if (hotelDocs.length >= 4935) break;
        const cityShort = city.split(",")[0];
        hotelDocs.push({
          hotel_name: `${brand} ${cityShort} ${district}`,
          location: `${district}, ${city}`,
          rating: Number((4.4 + ((hIdx % 7) * 0.1)).toFixed(1)),
          price: 110 + ((hIdx * 31) % 1350),
          featured_image: HOTEL_IMAGES[hIdx % HOTEL_IMAGES.length],
          status: "Active",
          created_at: pastDate(hIdx),
        });
        hIdx++;
      }
      if (hotelDocs.length >= 4935) break;
    }
    if (hotelDocs.length >= 4935) break;
  }
  await insertInBatches(db.collection("hotels"), hotelDocs);
  console.log(`Hotels seeded: ${hotelDocs.length}`);

  // 3. 4,935 diverse Flights (47 * 105)
  const flightDocs = [];
  let fIdx = 0;
  for (const airline of AIRLINES) {
    for (let a = 0; a < AIRPORTS.length; a++) {
      for (let b = 0; b < AIRPORTS.length; b++) {
        if (a === b) continue;
        if (flightDocs.length >= 4935) break;
        const [dCode, dCity] = AIRPORTS[a];
        const [aCode, aCity] = AIRPORTS[b];
        const cabin = CABINS[fIdx % CABINS.length];
        const isBiz = cabin.includes("Business") || cabin.includes("First");
        flightDocs.push({
          airline_name: airline,
          cabin_class: cabin,
          departure_code: dCode,
          departure_airport: dCity,
          destination_code: aCode,
          destination_airport: aCity,
          stops: fIdx % 3 === 0 ? "Non-stop" : fIdx % 3 === 1 ? "1 Stop" : "2 Stops",
          price: (isBiz ? 1100 : 240) + ((fIdx * 37) % 1100),
          baggage_info: isBiz ? "40kg + Executive Lounge" : `${25 + (fIdx % 3) * 5}kg Checked Baggage`,
          status: "Active",
          created_at: pastDate(fIdx),
        });
        fIdx++;
      }
      if (flightDocs.length >= 4935) break;
    }
    if (flightDocs.length >= 4935) break;
  }
  await insertInBatches(db.collection("flights"), flightDocs);
  console.log(`Flights seeded: ${flightDocs.length}`);

  // 4. 9,635 diverse Blogs (47 * 205)
  const categories = await db.collection("blog_categories").find({}).toArray();
  const blogDocs = [];
  let bIdx = 0;
  for (const [country] of COUNTRIES) {
    for (const vType of VISA_TYPES) {
      for (const angle of BLOG_ANGLES) {
        if (blogDocs.length >= 9635) break;
        const cat = categories[bIdx % categories.length];
        const title = `${country} ${vType} Travel: ${angle}`;
        const slug = `${country}-${vType}-${angle}-${bIdx}`
          .toLowerCase()
          .replace(/[^a-z0-9]+/g, "-")
          .replace(/^-|-$/g, "");
        blogDocs.push({
          title,
          slug,
          content: `<p>Planning a trip to <strong>${country}</strong>? This detailed ${vType.toLowerCase()} guide explores <em>${angle.toLowerCase()}</em> for international travelers in 2026.</p><h4>Essential Preparation</h4><p>Keep your passport valid for at least 6 months, organize bank statements, and verify embassy timelines before booking non-refundable tickets.</p>`,
          category_id: cat ? String(cat._id) : null,
          category_name: cat ? String(cat.name) : "Travel Guides",
          featured_image: BLOG_IMAGES[bIdx % BLOG_IMAGES.length],
          meta_title: title,
          meta_description: `Expert 2026 travel insights on ${country} ${vType.toLowerCase()} — ${angle.toLowerCase()}.`,
          tags: `${country.toLowerCase()},${vType.toLowerCase()},2026`,
          status: "Published",
          created_at: pastDate(bIdx),
          updated_at: new Date(),
        });
        bIdx++;
      }
      if (blogDocs.length >= 9635) break;
    }
    if (blogDocs.length >= 9635) break;
  }
  await insertInBatches(db.collection("blogs"), blogDocs);
  console.log(`Blogs seeded: ${blogDocs.length}`);

  // 5. Diverse Leads & Requests (47x: 1,645 visa_requests, 1,410 flight_requests, 1,175 hotel_requests, 940 contacts)
  const vrDocs = [];
  const vrStatuses = ["Pending", "Contacted", "Approved", "Rejected"];
  for (let i = 0; i < 1645; i++) {
    const fn = FIRST_NAMES[i % FIRST_NAMES.length];
    const ln = LAST_NAMES[(i * 3) % LAST_NAMES.length];
    const visa = visaDocs[(i * 11) % visaDocs.length];
    const created = pastDate(i, 170);
    vrDocs.push({
      visa_id: null,
      country_name: visa.country_name,
      full_name: `${fn} ${ln}`,
      phone: `+88017${String(10000000 + ((i * 7919) % 89999999)).padStart(8, "0")}`,
      email: `${fn.toLowerCase()}.${ln.toLowerCase()}${i}@mail.com`,
      passport_number: `P${String(2100000 + i * 31)}`,
      travel_date: new Date(created.getTime() + (15 + (i % 45)) * 86400000).toISOString().slice(0, 10),
      passport_file: "",
      message: `Inquiry regarding ${visa.country_name} (${visa.visa_type}).`,
      status: vrStatuses[i % vrStatuses.length],
      created_at: created,
    });
  }
  await insertInBatches(db.collection("visa_requests"), vrDocs);

  const frDocs = [];
  const frStatuses = ["Pending", "Contacted", "Confirmed", "Cancelled"];
  for (let i = 0; i < 1410; i++) {
    const fn = FIRST_NAMES[(i + 5) % FIRST_NAMES.length];
    const ln = LAST_NAMES[(i * 7) % LAST_NAMES.length];
    const [, depCity] = AIRPORTS[i % 3];
    const [, arrCity] = AIRPORTS[3 + (i % (AIRPORTS.length - 3))];
    const created = pastDate(i, 170);
    frDocs.push({
      departure_from: depCity,
      arrival_to: arrCity,
      departure_date: new Date(created.getTime() + (10 + (i % 35)) * 86400000).toISOString().slice(0, 10),
      return_date: i % 2 === 0 ? new Date(created.getTime() + (22 + (i % 35)) * 86400000).toISOString().slice(0, 10) : null,
      passengers: 1 + (i % 4),
      cabin_class: CABINS[i % CABINS.length],
      full_name: `${fn} ${ln}`,
      phone: `+88018${String(10000000 + ((i * 6553) % 89999999)).padStart(8, "0")}`,
      email: `${fn.toLowerCase()}.${ln.toLowerCase()}${i}@mail.com`,
      status: frStatuses[i % frStatuses.length],
      created_at: created,
    });
  }
  await insertInBatches(db.collection("flight_requests"), frDocs);

  const hrDocs = [];
  for (let i = 0; i < 1175; i++) {
    const fn = FIRST_NAMES[(i + 9) % FIRST_NAMES.length];
    const ln = LAST_NAMES[(i * 5) % LAST_NAMES.length];
    const hotel = hotelDocs[(i * 13) % hotelDocs.length];
    const created = pastDate(i, 170);
    hrDocs.push({
      destination: hotel.hotel_name,
      check_in: new Date(created.getTime() + (12 + (i % 25)) * 86400000).toISOString().slice(0, 10),
      check_out: new Date(created.getTime() + (16 + (i % 25)) * 86400000).toISOString().slice(0, 10),
      guests: 1 + (i % 4),
      rooms: 1 + (i % 2),
      full_name: `${fn} ${ln}`,
      phone: `+88019${String(10000000 + ((i * 5381) % 89999999)).padStart(8, "0")}`,
      email: `${fn.toLowerCase()}.${ln.toLowerCase()}${i}@mail.com`,
      status: frStatuses[i % frStatuses.length],
      created_at: created,
    });
  }
  await insertInBatches(db.collection("hotel_requests"), hrDocs);

  const cDocs = [];
  const cStatuses = ["New", "Read", "Replied"];
  for (let i = 0; i < 940; i++) {
    const fn = FIRST_NAMES[(i + 13) % FIRST_NAMES.length];
    const ln = LAST_NAMES[(i * 11) % LAST_NAMES.length];
    const [country] = COUNTRIES[i % COUNTRIES.length];
    const angle = BLOG_ANGLES[i % BLOG_ANGLES.length];
    cDocs.push({
      name: `${fn} ${ln}`,
      phone: `+88016${String(10000000 + ((i * 4219) % 89999999)).padStart(8, "0")}`,
      email: `${fn.toLowerCase()}.${ln.toLowerCase()}${i}@mail.com`,
      subject: `${country} — ${angle}`,
      message: `Hello, I need consultation for ${country} regarding ${angle.toLowerCase()}.`,
      status: cStatuses[i % cStatuses.length],
      created_at: pastDate(i, 170),
    });
  }
  await insertInBatches(db.collection("contacts"), cDocs);

  console.log(`FINAL COUNTS -> Visas: ${visaDocs.length}, Hotels: ${hotelDocs.length}, Flights: ${flightDocs.length}, Blogs: ${blogDocs.length}, VISA Req: ${vrDocs.length}, Flight Req: ${frDocs.length}, Hotel Req: ${hrDocs.length}, Contacts: ${cDocs.length}`);
  await client.close();
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
