import { getDb } from "@/lib/mongodb";
import { auth } from "@/lib/auth";

let seededPromise: Promise<void> | null = null;

export async function ensureSeeded(): Promise<void> {
  if (!seededPromise) {
    seededPromise = runSeed().catch((err) => {
      seededPromise = null;
      console.error("Seed error:", err);
    });
  }
  return seededPromise;
}

async function runSeed() {
  const db = await getDb();

  // 1. Ensure default SuperAdmin exists in BetterAuth
  const existingAdmin = await db.collection("user").findOne({ email: "admin@travelagency.com" });
  if (!existingAdmin) {
    try {
      await auth.api.signUpEmail({
        body: {
          email: "admin@travelagency.com",
          password: "adminPassword123",
          name: "admin",
          role: "SuperAdmin",
          username: "admin",
          permissions: "all",
        },
      });
    } catch (e) {
      console.error("Admin seed signup skipped/error:", e);
    }
  }

  // 2. Settings
  const settingsCount = await db.collection("settings").countDocuments();
  if (settingsCount === 0) {
    const defaultSettings = [
      { setting_key: "site_name", setting_value: "ExploVisa" },
      { setting_key: "site_description", setting_value: "Premium VISA processing, flight reservations, and luxury hotel booking. Fast, reliable, and secure travel solutions." },
      { setting_key: "google_analytics", setting_value: "UA-XXXXX-Y" },
      { setting_key: "social_facebook", setting_value: "https://facebook.com/ExploVisa" },
      { setting_key: "social_twitter", setting_value: "https://twitter.com/ExploVisa" },
      { setting_key: "social_instagram", setting_value: "https://instagram.com/ExploVisa" },
      { setting_key: "social_linkedin", setting_value: "https://linkedin.com/company/ExploVisa" },
      { setting_key: "footer_text", setting_value: "© 2026 ExploVisa. All rights reserved. Your trusted gateway to global destinations." },
      { setting_key: "footer_about_text", setting_value: "My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations." },
      { setting_key: "contact_address", setting_value: "121 Elite Boulevard, Suite 500, Gulshan, Dhaka, Bangladesh" },
      { setting_key: "contact_phone", setting_value: "+880 1712 345678" },
      { setting_key: "contact_email", setting_value: "info@ExploVisa-travels.com" },
      { setting_key: "whatsapp_number", setting_value: "8801712345678" },
      { setting_key: "logo_url", setting_value: "" },
      { setting_key: "header_brand_mode", setting_value: "both" },
      { setting_key: "favicon_url", setting_value: "/assets/images/default-favicon.png" },
      { setting_key: "hotline_phone", setting_value: "" },
      { setting_key: "custom_phone_label", setting_value: "For US Visa" },
      { setting_key: "custom_phone_number", setting_value: "" },
    ];
    await db.collection("settings").insertMany(defaultSettings);
  }

  // 3. Banners
  if ((await db.collection("banners").countDocuments()) === 0) {
    await db.collection("banners").insertMany([
      {
        image_path: "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80",
        title: "Fly Seamlessly Worldwide",
        subtitle: "Hassle-Free VISA Processing & Premium Travel Booking",
        link_url: "/visa",
        order_index: 0,
        created_at: new Date(),
      },
      {
        image_path: "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=80",
        title: "Luxury Hotels at Best Rates",
        subtitle: "Curated accommodation matching premium tastes globally",
        link_url: "/hotel",
        order_index: 1,
        created_at: new Date(),
      },
      {
        image_path: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80",
        title: "Exclusive Flight Deals Available",
        subtitle: "Find the cheapest Business and Economy class routes instantly",
        link_url: "/flight",
        order_index: 2,
        created_at: new Date(),
      },
    ]);
  }

  // 4. Blog Categories & Blogs
  if ((await db.collection("blog_categories").countDocuments()) === 0) {
    const catRes = await db.collection("blog_categories").insertMany([
      { name: "Travel Guides", slug: "travel-guides", created_at: new Date() },
      { name: "VISA Tips", slug: "visa-tips", created_at: new Date() },
      { name: "Hotel Reviews", slug: "hotel-reviews", created_at: new Date() },
      { name: "Company News", slug: "company-news", created_at: new Date() },
    ]);
    const catIds = catRes.insertedIds;

    if ((await db.collection("blogs").countDocuments()) === 0) {
      await db.collection("blogs").insertMany([
        {
          title: "Ultimate UK VISA Guide: Avoid Common Rejections",
          slug: "ultimate-uk-visa-guide",
          content: "<p>Securing a UK Tourist VISA can be daunting due to strict regulations. The key to a successful UK VISA lies in transparency. Over 40% of rejections stem from insufficient proof of financial funds or vague employment declarations.</p><h4>1. Financial Statements</h4><p>Ensure your bank statement shows a steady accumulation of funds. Sudden, large deposits without matching explanations will trigger red flags.</p><h4>2. Strong Home Ties</h4><p>You must demonstrate that you have reasons to return, such as real estate assets, family dependencies, or a stable career in your home country.</p>",
          category_id: String(catIds[1]),
          category_name: "VISA Tips",
          featured_image: "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=900&q=80",
          meta_title: "How to Get a UK Tourist VISA Successfully",
          meta_description: "Learn the best tips and secrets to secure a UK tourist VISA. Learn what documents are critical and how to present your bank statement.",
          tags: "uk-visa,travel-tips,visa-guide",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Top 10 Boutique Hotels in Paris for 2026",
          slug: "top-10-boutique-hotels-paris",
          content: "<p>Paris is a city of dreams, but where you stay can make or break your European holiday. In this guide, we review the absolute best boutique hotels that combine standard Parisian charm with premium glassmorphism architecture and dynamic, personalized services.</p><p>From the heart of Le Marais to quiet corners in Montmartre, discover Paris like never before.</p>",
          category_id: String(catIds[2]),
          category_name: "Hotel Reviews",
          featured_image: "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=900&q=80",
          meta_title: "10 Best Boutique Hotels in Paris (2026)",
          meta_description: "Discover the finest, handpicked boutique hotels in Paris for your next vacation, featuring luxury amenities and great locations.",
          tags: "paris,hotel-review,france",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Essential Travel Checklist Before Your First International Flight",
          slug: "essential-travel-checklist-international-flight",
          content: "<p>Packing for your first trip overseas? Don't forget the essentials. In this blog post, we break down critical travel rules, baggage weight guidelines, and how to keep digital copies of your passport and visas secure on your mobile phone.</p><p>We also outline top gadgets every frequent flyer needs.</p>",
          category_id: String(catIds[0]),
          category_name: "Travel Guides",
          featured_image: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=80",
          meta_title: "Pre-Flight International Travel Checklist",
          meta_description: "A complete checklist for first-time international travelers, covering packing tips, document security, and airport procedures.",
          tags: "travel-checklist,flying,tips",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Exploring Tokyo: A First-Timer's Guide to Japan",
          slug: "exploring-tokyo-japan-guide",
          content: "<p>Tokyo is a seamless fusion of futuristic neon-lit skyscrapers and ancient Shinto shrines. For first-time travelers, navigating this massive metropolis can feel overwhelming yet incredibly thrilling.</p><h4>1. Navigating Public Transit</h4><p>Get a Suica or Pasmo card immediately. The subway system is vast, clean, and perfectly on time.</p><h4>2. Must-Visit Neighborhoods</h4><p>Experience Shibuya Crossing, shop in luxury Ginza, explore historic Asakusa, and dive into anime culture in Akihabara.</p>",
          category_id: String(catIds[0]),
          category_name: "Travel Guides",
          featured_image: "https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=900&q=80",
          meta_title: "Tokyo First-Time Travel Guide",
          meta_description: "Everything you need to know about visiting Tokyo for the first time, including public transit and top locations.",
          tags: "tokyo,japan,travel-guide",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "How to Prepare Your Financial Statement for Schengen Visa",
          slug: "schengen-visa-bank-statement-tips",
          content: "<p>Embassy officers scrutinize bank statements to ensure you have sufficient funds and a genuine intention to return home. Avoid these common financial declaration mistakes.</p><h4>1. Avoid Large Sudden Deposits</h4><p>Any large deposits must be backed by official documents (like property sale or salary bonuses). Unexplained funds trigger immediate rejection.</p><h4>2. Maintain Minimum Balance</h4><p>Ensure your account balance meets or exceeds the embassy's daily spending requirement for the duration of your stay plus flight and hotel bookings.</p>",
          category_id: String(catIds[1]),
          category_name: "VISA Tips",
          featured_image: "https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=900&q=80",
          meta_title: "Bank Statement Prep for Schengen Visa",
          meta_description: "Step-by-step tips on preparing your bank statements for Schengen visa applications to avoid rejection.",
          tags: "schengen,visa-tips,finance",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Top Luxury Resorts in Maldives for Couples",
          slug: "top-luxury-maldives-resorts",
          content: "<p>Maldives is synonymous with ultimate luxury and romance. From overwater villas with private slides to underwater dining experiences, we review the top 3 resorts for couples in 2026.</p><p>Discover the finest dining, private butler service, and beautiful marine reefs.</p>",
          category_id: String(catIds[2]),
          category_name: "Hotel Reviews",
          featured_image: "https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=900&q=80",
          meta_title: "Best Maldives Luxury Resorts 2026",
          meta_description: "A curated list of top honeymoon and romantic luxury resorts in the Maldives with private overwater villas.",
          tags: "maldives,resorts,luxury-stay",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "ExploVisa Expands Services to Canada & Australia",
          slug: "ExploVisa-expands-services-canada-australia",
          content: "<p>We are excited to announce the expansion of our visa documentation mapping and flight scheduling services for Canada and Australia. Clients can now submit online inquiries and expect response within 2 hours.</p><p>Our dedicated visa agents are ready to support your application files.</p>",
          category_id: String(catIds[3]),
          category_name: "Company News",
          featured_image: "https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=900&q=80",
          meta_title: "ExploVisa Service Expansion Announcement",
          meta_description: "Official news on ExploVisa expanding visa support services to Australia and Canada starting June 2026.",
          tags: "news,expansion,canada,australia",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Top 5 Hidden Gems to Visit in Italy this Summer",
          slug: "top-5-hidden-gems-italy",
          content: "<p>Italy is home to famous landmarks, but beyond Rome, Florence, and Venice lies a hidden paradise of quiet coastal villages, medieval hill towns, and pristine lakes.</p><p>Skip the massive crowds this summer and explore the authentic beauty of places like Matera, Umbria, and Elba Island.</p>",
          category_id: String(catIds[0]),
          category_name: "Travel Guides",
          featured_image: "https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=80",
          meta_title: "5 Off-the-Beaten-Path Places in Italy",
          meta_description: "Explore Italy's best hidden gems, away from massive crowds, including medieval towns and quiet beaches.",
          tags: "italy,travel-tips,hidden-gems",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
        {
          title: "Understanding Visa Free Entry & eVisa Policies for 2026",
          slug: "visa-free-and-evisa-policies-2026",
          content: "<p>Global travel requirements are evolving fast. In 2026, many major destinations are transitioning to digital eVisa and electronic authorization programs.</p><h4>1. European ETIAS System</h4><p>Understand the new electronic travel permission required for visa-free travelers entering Schengen countries.</p><h4>2. Sticker vs eVisa Systems</h4><p>Learn when you need an in-person embassy sticker and when a digital eVisa is sufficient.</p>",
          category_id: String(catIds[1]),
          category_name: "VISA Tips",
          featured_image: "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=900&q=80",
          meta_title: "eVisa and Travel Policy Changes 2026",
          meta_description: "A comprehensive breakdown of new digital visa policies, ETIAS travel authorization, and eVisa rules for 2026.",
          tags: "evisa,etias,travel-policy",
          status: "Published",
          created_at: new Date(),
          updated_at: new Date(),
        },
      ]);
    }
  }

  // 5. Visas (19 packages)
  if ((await db.collection("visas").countDocuments()) === 0) {
    await db.collection("visas").insertMany([
      { country_name: "United Kingdom", country_code: "GB", visa_type: "Tourist", price: 220, requirements: "UK Tourist visa requires demonstrating strong ties to your home country, financial sufficiency, and a clear itinerary. Valid for 6 months standard.", processing_time: "15 Working Days", documents: "Completed UK Visa Form, Passport valid for 6 months, 6 Months Bank Statement, Employment Verification Letter, Hotel Reservation & Flight Itinerary", fees: "Standard Processing Fee: £115, Agency Service Fee: $75", featured_image: "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Canada", country_code: "CA", visa_type: "Tourist", price: 250, requirements: "Temporary Resident Visa for Canada requires proof of ties to home country, financial assets, and travel history.", processing_time: "20 Working Days", documents: "Completed Application Form, Valid Passport, Digital Photo, Proof of Financial Funds, Letter of Explanation, Travel History Docs", fees: "Canada Embassy Fee: $100 CAD, Biometrics Fee: $85 CAD, Service Fee: $80 USD", featured_image: "https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Schengen (France)", country_code: "FR", visa_type: "Tourist", price: 180, requirements: "Schengen VISA for France allows free movement across 27 European countries for up to 90 days.", processing_time: "10-12 Working Days", documents: "Schengen Form, Passport with at least two blank pages, Travel Health Insurance (min €30,000 cover), Detailed Travel Schedule, Proof of Income", fees: "Schengen Visa Fee: €80, Agency Handling Fee: $90", featured_image: "https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Saudi Arabia", country_code: "SA", visa_type: "Umrah", price: 350, requirements: "Umrah VISA facilitates holy pilgrimage. Valid for 90 days from arrival.", processing_time: "5 Working Days", documents: "Valid Passport, Passport size photo with white background, Meningitis Vaccination Certificate, Confirmed Return Ticket", fees: "Umrah Package Visa Fee: $250, Service Fee: $100", featured_image: "https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Thailand", country_code: "TH", visa_type: "Tourist", price: 60, requirements: "Thailand tourist visa is ideal for leisure trips. Valid for single entry up to 60 days.", processing_time: "3-5 Working Days", documents: "Completed Application Form, Passport, 2 Recent Photos, 3 Months Bank Statement (min $700 equivalent), Flight ticket in and out of Thailand", fees: "Embassy Fee: $40, Agency Fee: $20", featured_image: "https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "United States", country_code: "US", visa_type: "Tourist (B1/B2)", price: 290, requirements: "US B1/B2 Visa for tourism and business. Requires DS-160 submission and in-person embassy interview.", processing_time: "15-30 Days (Interview wait times vary)", documents: "DS-160 Confirmation Page, Interview Appointment Letter, Valid Passport, Proof of Income, Property documents, Travel plans", fees: "MRV Fee: $185, Consultation & Support Fee: $105", featured_image: "https://images.unsplash.com/photo-1485738422979-f5c462d49f74?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Australia", country_code: "AU", visa_type: "Tourist", price: 210, requirements: "Australia Visitor Visa (Subclass 600) allows travel for tourism or business visitor purposes up to 3, 6, or 12 months.", processing_time: "15-20 Working Days", documents: "Completed Online Application, Current Valid Passport, Recent Passport Photo, Bank statement (6 months), Payslips / Employment Letter, Detailed itinerary.", fees: "Visa Fee: $190 AUD, Service Fee: $80 USD", featured_image: "https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Turkey", country_code: "TR", visa_type: "Tourist", price: 90, requirements: "Turkey eVisa or sticker visa depending on nationality. Enables tourism and short business visits up to 30 or 90 days.", processing_time: "5-7 Working Days", documents: "Passport valid for 6 months, Completed application form, Bank statement (last 3 months), Travel insurance, Return ticket, Hotel booking.", fees: "Visa Fee: $60 USD, Agency Service Fee: $30 USD", featured_image: "https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Malaysia", country_code: "MY", visa_type: "Tourist", price: 50, requirements: "Malaysia eVisa is valid for single entry tourism stays up to 30 days. Perfect for a quick Southeast Asian getaway.", processing_time: "3 Working Days", documents: "Valid Passport, Digital Photo (white background), Confirmed return flight ticket, Hotel booking reservation, Bank statement (min $1000 equivalent).", fees: "eVisa Processing Fee: $20, Service Fee: $30", featured_image: "https://images.unsplash.com/photo-1596422846543-75c6fc197f07?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Singapore", country_code: "SG", visa_type: "Tourist", price: 110, requirements: "Singapore tourist visa enables stay up to 30 days. Perfect for shopping and leisure.", processing_time: "4 Working Days", documents: "Valid Passport, 2 Recent Photos, Visa Application Form, Confirmed Hotel & Flight bookings, Bank Statement (last 3 months).", fees: "Embassy Fee: $30, Agency Fee: $80", featured_image: "https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "United Arab Emirates", country_code: "AE", visa_type: "Tourist", price: 150, requirements: "UAE tourist visa is valid for 30 or 60 days stay. Easy digital processing.", processing_time: "3 Working Days", documents: "Passport color copy (valid 6 months), Passport size photograph (white background), Confirmed return ticket.", fees: "Visa Processing Fee: $100, Agency Fee: $50", featured_image: "https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Japan", country_code: "JP", visa_type: "Tourist", price: 80, requirements: "Japan tourist visa for sightseeing, visiting friends/relatives. Single or double entry.", processing_time: "7 Working Days", documents: "Valid Passport, Visa Application Form, 1 Photo, Travel Itinerary, Bank Certificate, Tax return documents.", fees: "Visa Fee: $30, Service Fee: $50", featured_image: "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Indonesia", country_code: "ID", visa_type: "Tourist", price: 75, requirements: "Indonesia Visa on Arrival or tourist visa for visiting Bali and other beautiful spots.", processing_time: "5 Working Days", documents: "Valid Passport, 2 Photos, Return ticket, Proof of accommodation, Bank statement showing sufficient funds.", fees: "Visa Fee: $35, Processing Fee: $40", featured_image: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Maldives", country_code: "MV", visa_type: "Tourist", price: 120, requirements: "Maldives offers visa on arrival, but pre-arranged extensions and packages can be configured.", processing_time: "2 Working Days", documents: "Passport valid for 6 months, Confirmed voucher/accommodation, Return flight ticket, IMUGA traveler declaration.", fees: "Processing Fee: $50, Service Fee: $70", featured_image: "https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Switzerland", country_code: "CH", visa_type: "Tourist", price: 195, requirements: "Schengen VISA for Switzerland allows visiting the Swiss Alps and Europe. Requires biometric registration.", processing_time: "12 Working Days", documents: "Schengen Visa Form, Passport, 2 Passport Photos, Travel Insurance (€30,000 min), Employment Letter, Detailed Swiss Travel Plan.", fees: "Schengen Visa Fee: €80, Agency Fee: $100", featured_image: "https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Italy", country_code: "IT", visa_type: "Tourist", price: 190, requirements: "Schengen VISA for Italy. Explore Rome, Venice, and Florence.", processing_time: "15 Working Days", documents: "Completed Visa Application Form, Valid Passport, Travel Insurance, Return Flights, Hotel bookings, Bank Statement (6 months).", fees: "Visa Fee: €80, Processing Fee: $95", featured_image: "https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Egypt", country_code: "EG", visa_type: "Tourist", price: 95, requirements: "Egypt tourist visa to witness the Pyramids and Cruise the Nile.", processing_time: "6 Working Days", documents: "Valid Passport, 2 passport size photos, Completed form, Bank statement (last 3 months), Confirmed flight details.", fees: "Embassy Fee: $25, Service Fee: $70", featured_image: "https://images.unsplash.com/photo-1539768942893-daf53e448371?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Sri Lanka", country_code: "LK", visa_type: "Tourist", price: 65, requirements: "Sri Lanka ETA (Electronic Travel Authorization) for short tourist visits up to 30 days.", processing_time: "2 Working Days", documents: "Valid Passport, Digital Photo, Return flight itinerary, Proof of funds.", fees: "ETA Fee: $35, Service Fee: $30", featured_image: "https://images.unsplash.com/photo-1586613835341-78c143aef52c?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
      { country_name: "Germany", country_code: "DE", visa_type: "Tourist", price: 185, requirements: "Schengen VISA for Germany enables stays up to 90 days in the Schengen zone. Experience German castles and festivals.", processing_time: "10 Working Days", documents: "Valid Passport, 2 Recent Photos, Schengen Application Form, Confirmed Travel Insurance (€30,000 min), Bank Statement (last 3 months), Employment Letter.", fees: "Schengen Fee: €80, Agency Fee: $90", featured_image: "https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=800&q=80", status: "Active", created_at: new Date() },
    ]);
  }

  // 6. Hotels (27 hotels)
  if ((await db.collection("hotels").countDocuments()) === 0) {
    await db.collection("hotels").insertMany([
      { hotel_name: "The Ritz-Carlton Premium", location: "Singapore Central, Singapore", rating: 4.9, price: 299, featured_image: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Amangiri Wilderness Oasis", location: "Canyon Point, Utah, USA", rating: 4.8, price: 450, featured_image: "https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Le Bristol Palace Hotel", location: "Rue du Faubourg Saint-Honoré, Paris", rating: 5.0, price: 380, featured_image: "https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Marina Bay Sands Luxury", location: "Bayfront Avenue, Singapore", rating: 4.9, price: 350, featured_image: "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Burj Al Arab Jumeirah", location: "Jumeirah Beach Road, Dubai, UAE", rating: 4.9, price: 899, featured_image: "https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "The Plaza Fifth Avenue", location: "Fifth Avenue, New York, USA", rating: 4.8, price: 420, featured_image: "https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "One&Only Reethi Rah", location: "North Malé Atoll, Maldives", rating: 5.0, price: 750, featured_image: "https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Shangri-La Bosphorus", location: "Besiktas, Istanbul, Turkey", rating: 4.7, price: 260, featured_image: "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Mandarin Oriental Luxury", location: "Kuala Lumpur City Centre, Malaysia", rating: 4.8, price: 199, featured_image: "https://images.unsplash.com/photo-1560200353-ce0a76b1d438?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "The Savoy Historic Luxury", location: "Strand, London, United Kingdom", rating: 4.9, price: 450, featured_image: "https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Atlantis The Royal Resort", location: "Palm Jumeirah, Dubai, UAE", rating: 5.0, price: 650, featured_image: "https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Aman Kyoto Forest Sanctuary", location: "Kita-ku, Kyoto, Japan", rating: 4.9, price: 800, featured_image: "https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Four Seasons Sayan Resort", location: "Ubud, Bali, Indonesia", rating: 4.8, price: 520, featured_image: "https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Soneva Jani Water Retreat", location: "Noonu Atoll, Maldives", rating: 5.0, price: 1200, featured_image: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Badrutt's Palace Classic", location: "St. Moritz, Switzerland", rating: 4.9, price: 690, featured_image: "https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Belmond Hotel Caruso Palace", location: "Ravello, Amalfi Coast, Italy", rating: 4.9, price: 740, featured_image: "https://images.unsplash.com/photo-1498503182468-3b51cbb6cb24?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Marriott Mena House Pyramids", location: "Giza, Cairo, Egypt", rating: 4.8, price: 220, featured_image: "https://images.unsplash.com/photo-1584132967334-10e028bd69f7?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "The Kingsbury City Hotel", location: "Colombo Centre, Sri Lanka", rating: 4.7, price: 130, featured_image: "https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Marina Bay Sands SkyPark", location: "Bayfront Avenue, Singapore", rating: 4.9, price: 410, featured_image: "https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Burj Al Arab Royal Suite", location: "Jumeirah Beach Road, Dubai, UAE", rating: 5.0, price: 1499, featured_image: "https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Chateau de Versailles Hotel", location: "Versailles, Paris, France", rating: 4.9, price: 950, featured_image: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "The Plaza Royal Suite", location: "Fifth Avenue, New York, USA", rating: 4.8, price: 1250, featured_image: "https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Soneva Fushi Villa", location: "Baa Atoll, Maldives", rating: 5.0, price: 1600, featured_image: "https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Villa d'Este Palace", location: "Lake Como, Italy", rating: 4.9, price: 980, featured_image: "https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "The Oberoi Amarvilas Taj View", location: "Taj East Gate Road, Agra, India", rating: 4.9, price: 380, featured_image: "https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Sofitel Legend Old Cataract", location: "Aswan, Egypt", rating: 4.8, price: 310, featured_image: "https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
      { hotel_name: "Amanjiwo Resort", location: "Borobudur, Central Java, Indonesia", rating: 4.9, price: 620, featured_image: "https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80", status: "Active", created_at: new Date() },
    ]);
  }

  // 7. Flights (18 flights)
  if ((await db.collection("flights").countDocuments()) === 0) {
    await db.collection("flights").insertMany([
      { airline_name: "Emirates", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "DXB", destination_airport: "Dubai, UAE", stops: "Non-stop", price: 499, baggage_info: "1 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Qatar Airways", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "LHR", destination_airport: "London, UK", stops: "1 Stop", price: 850, baggage_info: "2 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Singapore Air", cabin_class: "Business class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "SIN", destination_airport: "Singapore", stops: "Non-stop", price: 1290, baggage_info: "Premium Lounge Access", status: "Active", created_at: new Date() },
      { airline_name: "Saudia", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "JED", destination_airport: "Jeddah, KSA", stops: "Non-stop", price: 550, baggage_info: "1 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Turkish Airlines", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "IST", destination_airport: "Istanbul, TR", stops: "1 Stop", price: 720, baggage_info: "2 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Malaysia Air", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "KUL", destination_airport: "Kuala Lumpur", stops: "Non-stop", price: 350, baggage_info: "1 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Air Canada", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "YYZ", destination_airport: "Toronto, CA", stops: "1 Stop", price: 1450, baggage_info: "2 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Qantas", cabin_class: "Business class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "SYD", destination_airport: "Sydney, AU", stops: "1 Stop", price: 2100, baggage_info: "Premium Lounge Access", status: "Active", created_at: new Date() },
      { airline_name: "US-Bangla Air", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "CCU", destination_airport: "Kolkata, IN", stops: "Non-stop", price: 150, baggage_info: "1 Baggage Allowed", status: "Active", created_at: new Date() },
      { airline_name: "Biman Bangladesh", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "KUL", destination_airport: "Kuala Lumpur, MY", stops: "Non-stop", price: 320, baggage_info: "30kg Luggage", status: "Active", created_at: new Date() },
      { airline_name: "Etihad Airways", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "JFK", destination_airport: "New York, US", stops: "1 Stop", price: 1100, baggage_info: "2 Pieces Bag", status: "Active", created_at: new Date() },
      { airline_name: "Japan Airlines", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "NRT", destination_airport: "Tokyo, JP", stops: "1 Stop", price: 780, baggage_info: "JAL Premium Services", status: "Active", created_at: new Date() },
      { airline_name: "Gulf Air", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "FCO", destination_airport: "Rome, IT", stops: "1 Stop", price: 720, baggage_info: "1 Stop Over allowed", status: "Active", created_at: new Date() },
      { airline_name: "Oman Air", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "MCT", destination_airport: "Muscat, OM", stops: "Non-stop", price: 390, baggage_info: "30kg Checked Luggage", status: "Active", created_at: new Date() },
      { airline_name: "SriLankan Air", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "MLE", destination_airport: "Malé, MV", stops: "1 Stop", price: 420, baggage_info: "Free Transit Hotel", status: "Active", created_at: new Date() },
      { airline_name: "Singapore Airlines", cabin_class: "Premium Economy", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "SYD", destination_airport: "Sydney, AU", stops: "1 Stop", price: 1450, baggage_info: "Award Winning Cabin", status: "Active", created_at: new Date() },
      { airline_name: "Thai Airways", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "BKK", destination_airport: "Bangkok, TH", stops: "Non-stop", price: 290, baggage_info: "35kg Baggage Allowance", status: "Active", created_at: new Date() },
      { airline_name: "FlyDubai", cabin_class: "Economy class", departure_code: "DAC", departure_airport: "Dhaka, BD", destination_code: "DXB", destination_airport: "Dubai, AE", stops: "Non-stop", price: 430, baggage_info: "Hot meals included", status: "Active", created_at: new Date() },
    ]);
  }

  // 8. Ads Collections (company_ads, about_ads, visa_ads, flight_ads)
  if ((await db.collection("company_ads").countDocuments()) === 0) {
    await db.collection("company_ads").insertMany([
      {
        media_path: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=1200&q=80",
        media_type: "image",
        title: "Exclusive Travel Campaigns",
        description: "Discover our handpicked seasonal campaigns and luxury tours tailored for corporate clients and families. We negotiate directly with premium airlines and hospitality partners to offer you unmatched comfort.",
        layout: "text_left",
        button_text: "Explore Packages",
        button_url: "/visa",
        order_index: 0,
        created_at: new Date(),
      },
      {
        media_path: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80",
        media_type: "image",
        title: "Fly Private Class",
        description: "Upgrade your travel experiences with our premium business and first class flight ticketing. Get access to executive lounges, expedited boarding, and priority checked baggage on all routes.",
        layout: "text_right",
        button_text: "Book Now",
        button_url: "/flight",
        order_index: 1,
        created_at: new Date(),
      },
    ]);
  }

  if ((await db.collection("about_ads").countDocuments()) === 0) {
    await db.collection("about_ads").insertMany([
      {
        media_path: "https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=1200&q=80",
        media_type: "image",
        title: "Your Trusted Gateway to the World",
        description: "My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations worldwide. We aim to make global travel seamless, secure, and stress-free.",
        layout: "text_right",
        button_text: "Learn More About Us",
        button_url: "/about",
        order_index: 0,
        created_at: new Date(),
      },
    ]);
  }

  if ((await db.collection("visa_ads").countDocuments()) === 0) {
    await db.collection("visa_ads").insertMany([
      {
        media_path: "https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=80",
        media_type: "image",
        title: "Global Visa Consultation",
        description: "Our expert immigration agents guide you through every step of the visa application process. We ensure high success rates for Schengen, UK, US, and Canadian visa profiles by systematically mapping required financial logs and itineraries.",
        layout: "text_right",
        button_text: "Talk with Visa Expert",
        button_url: "/contact",
        order_index: 0,
        created_at: new Date(),
      },
    ]);
  }

  if ((await db.collection("flight_ads").countDocuments()) === 0) {
    await db.collection("flight_ads").insertMany([
      {
        media_path: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80",
        media_type: "image",
        title: "Fly Comfortably Worldwide",
        description: "We map direct flight routes with premier airlines at exclusive negotiated group tariffs. Book Business Class and Economy tickets with flexible date options and immediate transit clearance.",
        layout: "text_left",
        button_text: "Inquire for Flight Route",
        button_url: "/flight",
        order_index: 0,
        created_at: new Date(),
      },
    ]);
  }
}
