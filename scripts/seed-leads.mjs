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

const NAMES = [
  "Tariqul Islam", "Nusrat Jahan", "Mahmudul Hasan", "Farhana Akter", "Rafiqul Islam",
  "Sadia Rahman", "Tanvir Ahmed", "Mehedi Hasan", "Jannatul Ferdous", "Imran Hossain",
  "Nabila Chowdhury", "Kamrul Hasan", "Sumaiya Kabir", "Ariful Islam", "Tasnim Tabassum",
  "Ashikur Rahman", "Fariha Islam", "Sajidul Haque", "Mim Akter", "Nayeem Ahmed",
];

const CITIES = [
  "Dhaka (DAC)", "London (LHR)", "Dubai (DXB)", "Singapore (SIN)", "Istanbul (IST)",
  "Toronto (YYZ)", "New York (JFK)", "Paris (CDG)", "Bangkok (BKK)", "Kuala Lumpur (KUL)",
];

const HOTELS = [
  "Marina Bay Sands, Singapore", "Burj Al Arab, Dubai", "Le Bristol, Paris",
  "The Savoy, London", "One&Only Reethi Rah, Maldives", "The Plaza, New York",
  "Aman Kyoto, Japan", "Shangri-La Bosphorus, Istanbul",
];

const SUBJECTS = [
  "UK Tourist Visa Requirements", "Schengen Family Visa Inquiry", "Corporate Group Flight Quote",
  "Umrah Package Details", "Canada Visit Visa Timeline", "Urgent Hotel Voucher Request",
  "Australia Subclass 600 Checklist", "Malaysia eVisa Processing Time",
];

function randomPastDate(monthsBackMax = 5) {
  const now = new Date();
  const monthsAgo = Math.floor(Math.random() * (monthsBackMax + 1));
  const day = 1 + Math.floor(Math.random() * 26);
  return new Date(now.getFullYear(), now.getMonth() - monthsAgo, day, 10 + (day % 10), 15, 0);
}

async function main() {
  const client = new MongoClient(uri);
  await client.connect();
  const db = client.db(dbName);

  const visas = await db.collection("visas").find({}).limit(20).toArray();

  // 1. VISA Requests (target 35)
  const curVR = await db.collection("visa_requests").countDocuments();
  if (curVR < 35 && visas.length > 0) {
    const statuses = ["Pending", "Contacted", "Approved", "Rejected"];
    const docs = [];
    for (let i = curVR; i < 35; i++) {
      const name = NAMES[i % NAMES.length];
      const visa = visas[i % visas.length];
      const created = randomPastDate(5);
      const travel = new Date(created.getTime() + (20 + (i % 40)) * 86400000);
      docs.push({
        visa_id: String(visa._id),
        country_name: String(visa.country_name),
        full_name: name,
        phone: `+88017${String(10000000 + i * 13791).slice(0, 8)}`,
        email: `${name.toLowerCase().replace(/\s+/g, ".")}${i}@example.com`,
        passport_number: `B${String(4102900 + i * 731)}`,
        travel_date: travel.toISOString().slice(0, 10),
        passport_file: "",
        message: `Requesting ${visa.visa_type} visa processing for ${visa.country_name}.`,
        status: statuses[i % statuses.length],
        created_at: created,
      });
    }
    await db.collection("visa_requests").insertMany(docs);
    console.log(`Inserted ${docs.length} visa_requests`);
  }

  // 2. Flight Requests (target 30)
  const curFR = await db.collection("flight_requests").countDocuments();
  if (curFR < 30) {
    const statuses = ["Pending", "Contacted", "Confirmed", "Cancelled"];
    const cabins = ["Economy", "Premium Economy", "Business", "First"];
    const docs = [];
    for (let i = curFR; i < 30; i++) {
      const name = NAMES[(i + 3) % NAMES.length];
      const created = randomPastDate(5);
      const depDate = new Date(created.getTime() + (14 + (i % 30)) * 86400000);
      const retDate = new Date(depDate.getTime() + 10 * 86400000);
      docs.push({
        departure_from: "Dhaka (DAC)",
        arrival_to: CITIES[1 + (i % (CITIES.length - 1))],
        departure_date: depDate.toISOString().slice(0, 10),
        return_date: i % 2 === 0 ? retDate.toISOString().slice(0, 10) : null,
        passengers: 1 + (i % 4),
        cabin_class: cabins[i % cabins.length],
        full_name: name,
        phone: `+88018${String(20000000 + i * 14923).slice(0, 8)}`,
        email: `${name.toLowerCase().replace(/\s+/g, ".")}${i}@example.com`,
        status: statuses[i % statuses.length],
        created_at: created,
      });
    }
    await db.collection("flight_requests").insertMany(docs);
    console.log(`Inserted ${docs.length} flight_requests`);
  }

  // 3. Hotel Requests (target 25)
  const curHR = await db.collection("hotel_requests").countDocuments();
  if (curHR < 25) {
    const statuses = ["Pending", "Contacted", "Confirmed", "Cancelled"];
    const docs = [];
    for (let i = curHR; i < 25; i++) {
      const name = NAMES[(i + 7) % NAMES.length];
      const created = randomPastDate(5);
      const checkIn = new Date(created.getTime() + (10 + (i % 25)) * 86400000);
      const checkOut = new Date(checkIn.getTime() + (3 + (i % 5)) * 86400000);
      docs.push({
        destination: HOTELS[i % HOTELS.length],
        check_in: checkIn.toISOString().slice(0, 10),
        check_out: checkOut.toISOString().slice(0, 10),
        guests: 1 + (i % 3),
        rooms: 1 + (i % 2),
        full_name: name,
        phone: `+88019${String(30000000 + i * 17291).slice(0, 8)}`,
        email: `${name.toLowerCase().replace(/\s+/g, ".")}${i}@example.com`,
        status: statuses[i % statuses.length],
        created_at: created,
      });
    }
    await db.collection("hotel_requests").insertMany(docs);
    console.log(`Inserted ${docs.length} hotel_requests`);
  }

  // 4. Contact Inquiries (target 20)
  const curC = await db.collection("contacts").countDocuments();
  if (curC < 20) {
    const statuses = ["New", "Read", "Replied"];
    const docs = [];
    for (let i = curC; i < 20; i++) {
      const name = NAMES[(i + 11) % NAMES.length];
      const subject = SUBJECTS[i % SUBJECTS.length];
      docs.push({
        name,
        phone: `+88016${String(40000000 + i * 19381).slice(0, 8)}`,
        email: `${name.toLowerCase().replace(/\s+/g, ".")}${i}@example.com`,
        subject,
        message: `Hello team, I would like more details regarding "${subject}". Please reach out on WhatsApp or email.`,
        status: statuses[i % statuses.length],
        created_at: randomPastDate(5),
      });
    }
    await db.collection("contacts").insertMany(docs);
    console.log(`Inserted ${docs.length} contacts`);
  }

  const [vr, fr, hr, c] = await Promise.all([
    db.collection("visa_requests").countDocuments(),
    db.collection("flight_requests").countDocuments(),
    db.collection("hotel_requests").countDocuments(),
    db.collection("contacts").countDocuments(),
  ]);
  console.log(`FINAL LEAD COUNTS -> VISA Requests: ${vr}, Flights: ${fr}, Hotels: ${hr}, Contacts: ${c}`);
  await client.close();
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
