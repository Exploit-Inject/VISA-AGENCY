# 🚀 Client Hosting & Deployment Guide — ExploVisa (Next.js + MongoDB)

This guide explains how to deploy **ExploVisa** for a client on a **VPS**, **cPanel (Node.js)**, or **Vercel**, along with per-client **MongoDB** database isolation.

---

## 1. Database Setup (MongoDB Atlas)

Because standard shared cPanel only provides MySQL/MariaDB (not MongoDB), each client gets their own **MongoDB Atlas** database:

1. Log in to [MongoDB Atlas](https://www.mongodb.com/atlas) and create either:
   - A **new free M0 Cluster** under the client's account, **or**
   - A **dedicated database name** (e.g., `client_company_name`) with its own database user on your cluster.
2. Whitelist your hosting server's IP (or `0.0.0.0/0` if using dynamic/serverless IPs) under **Network Access**.
3. Copy the connection string into the client's `.env`:
   ```env
   MONGODB_DB_NAME=client_company_name
   MONGODB_URI=mongodb+srv://<user>:<password>@<cluster>.mongodb.net/?retryWrites=true&w=majority
   BETTER_AUTH_SECRET=<generate-32-char-random-secret>
   BETTER_AUTH_URL=https://clientdomain.com
   ```
4. **Automatic Seeding:** No manual `.sql` import is required. On first page load, `src/lib/seed.ts` automatically creates default settings, hero banners, promo ads, initial catalog items, and the SuperAdmin account.

> Generate a secure `BETTER_AUTH_SECRET` with:
> ```bash
> openssl rand -base64 32
> ```

---

## 2. Hosting Options

### Option A: VPS with PM2 + Nginx *(Recommended — Supports Persistent File Uploads)*
All uploaded passport scans, logos, favicons, and promo media are stored in `public/uploads/`. A VPS keeps these files persistent across restarts and lets you host multiple client sites on one server.

1. **Point DNS:** In the client's domain registrar or cPanel **Zone Editor**, point the `A` record (`@` and `www`) to your VPS IP.
2. **Upload & Build on VPS:**
   ```bash
   git clone https://github.com/Exploit-Inject/VISA-AGENCY.git client-site
   cd client-site
   # Create .env with client's MongoDB & domain settings
   npm install
   npm run build
   ```
3. **Start with PM2:**
   ```bash
   pm2 start npm --name "client-explovisa" -- start -- -p 3001
   pm2 save
   ```
4. **Nginx Reverse Proxy + Free SSL:**
   ```nginx
   server {
       listen 80;
       server_name clientdomain.com www.clientdomain.com;

       client_max_body_size 20M;

       location / {
           proxy_pass http://127.0.0.1:3001;
           proxy_http_version 1.1;
           proxy_set_header Upgrade $http_upgrade;
           proxy_set_header Connection 'upgrade';
           proxy_set_header Host $host;
           proxy_cache_bypass $http_upgrade;
       }
   }
   ```
   Enable SSL with Certbot:
   ```bash
   sudo certbot --nginx -d clientdomain.com -d www.clientdomain.com
   ```

---

### Option B: Client's cPanel ("Setup Node.js App")
Use this if the client insists on hosting directly inside their own cPanel (requires **Node.js 20+** support in cPanel).

1. **Build Locally First** *(shared cPanel plans often lack enough RAM for `next build`)*:
   ```bash
   npm install
   npm run build
   ```
2. **Upload Files to cPanel** (via File Manager or SFTP into e.g. `/home/username/explovisa`):
   - `.next/`
   - `public/`
   - `src/`
   - `package.json` & `package-lock.json`
   - `next.config.ts` & `tsconfig.json`
3. **Create a `server.js` entry file** in the app root (for Phusion Passenger):
   ```js
   const { createServer } = require("http");
   const next = require("next");

   const app = next({ dev: false });
   const handle = app.getRequestHandler();
   const port = process.env.PORT || 3000;

   app.prepare().then(() => {
     createServer((req, res) => handle(req, res)).listen(port, () => {
       console.log(`Ready on port ${port}`);
     });
   });
   ```
4. **Configure in cPanel → Setup Node.js App:**
   - **Node.js Version:** `20.x` (or latest `20+`)
   - **Application Mode:** `Production`
   - **Application Root:** `explovisa`
   - **Application URL:** `clientdomain.com`
   - **Application Startup File:** `server.js`
   - **Environment Variables:** Add `MONGODB_URI`, `MONGODB_DB_NAME`, `BETTER_AUTH_SECRET`, and `BETTER_AUTH_URL=https://clientdomain.com`.
5. Click **Run NPM Install** (or run `npm install --omit=dev` in cPanel Terminal) and **Restart** the application.

---

### Option C: Vercel + Client Domain DNS *(Zero Server Management)*
1. Import the repository into [Vercel](https://vercel.com/).
2. Add `MONGODB_URI`, `MONGODB_DB_NAME`, `BETTER_AUTH_SECRET`, and `BETTER_AUTH_URL` in **Project Settings → Environment Variables**.
3. Add the client's domain in **Settings → Domains** and update the `A` / `CNAME` records in the client's cPanel **Zone Editor**.
4. **Important Note on File Uploads:** Vercel's filesystem is ephemeral, so files saved to `public/uploads/` will not persist across deployments. For Vercel production, update `/api/admin/upload` and `/api/submissions/visa` to store files in **Cloudinary**, **AWS S3**, or **Vercel Blob**.

---

## 3. Client Handover Checklist

After deployment is live:
1. Open `https://clientdomain.com` once to trigger automatic database seeding.
2. Log in at `https://clientdomain.com/admin/login` using the default credentials:
   - **Email:** `admin@travelagency.com`
   - **Password:** `adminPassword123`
3. **Immediately change the default password** via `/admin/users` or `/admin/forgot-password` (Master Recovery Key: `AERO_SECURE_RECOVERY_2026`).
4. Go to `/admin/settings` and configure:
   - Client's **Website Name**, **Logo**, **Favicon**, and **Header Brand Display** (`Both` / `Logo Only` / `Site Name Text Only`)
   - Client's **WhatsApp Number**, **Contact Phone**, **Email**, **Office Address**, and **Social Links**
5. Optionally run `scripts/seed-bulk.mjs` if the client wants pre-populated catalog data.
