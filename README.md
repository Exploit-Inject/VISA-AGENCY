<div align="center">

# ✈️ AeroVisa & Travels — Full-Stack Travel Agency & VISA Management Platform

**A production-ready, database-driven Travel Agency, VISA Consultancy, and Booking Management System built with Vanilla PHP (PDO), MySQL, Tailwind CSS, and Bootstrap 5.**

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)](https://www.chartjs.org/)

[View Repository](https://github.com/Exploit-Inject/VISA-AGENCY) • [Report Bug](https://github.com/Exploit-Inject/VISA-AGENCY/issues) • [Developer Profile](https://github.com/CodeWithTanim)

</div>

---

## 📌 Project Overview

**AeroVisa & Travels** is an end-to-end commercial web platform engineered for travel agencies and immigration consultancies. It bridges a responsive, high-conversion customer storefront with a full-featured **SaaS-style Admin Control Panel**—automating VISA applications (with passport document uploads), flight & hotel reservation inquiries, promotional ad campaigns, content marketing (blog), and instant **WhatsApp lead-routing**.

Designed without heavy framework overhead, the codebase demonstrates clean separation of concerns, secure **PDO** database abstraction, **AJAX** form pipelines, **CSRF/XSS** hardening, dynamic **SEO** generation, and a plug-and-play web installer (`install.php`).

---

## 🛠️ Tech Stack

| Layer | Technologies & Tools |
| :--- | :--- |
| **Backend** | Pure PHP 7.4+, PDO (Prepared Statements), cURL, OpenSSL |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ (`utf8mb4_unicode_ci`) |
| **Frontend UI** | HTML5, CSS3 (Custom Variables & Animations), Tailwind CSS, Bootstrap 5.3, Bootstrap Icons |
| **JavaScript & Data Viz** | Vanilla ES6+ JavaScript, Fetch / AJAX APIs, Chart.js, TinyMCE Rich Text Editor |
| **Typography & Assets** | Google Fonts (`Outfit`, `Archivo Black`), Responsive Media Handling (Image & MP4 Video) |
| **Server & SEO** | Apache `.htaccess` (Clean URL Rewriting), Dynamic `sitemap.php`, `robots.php`, Open Graph Meta Tags |
| **Security** | Bcrypt Password Hashing, CSRF Tokens, XSS Sanitization, MIME/Extension Upload Validation, `.htaccess` Execution Block |

---

## ✨ Complete Feature Set

### 🌐 Customer-Facing Web Application
* **High-Conversion Homepage (`index.php`):**
  * Sticky glassmorphism navigation bar (`includes/header.php`) with dynamic brand logo & responsive mobile drawer.
  * Dynamic Hero Banner Slider managed from the Admin Panel.
  * Integrated multi-tab quick search widget (**VISA**, **Flights**, **Hotels**).
  * Popular VISA destinations grid, curated flight/hotel deals, client testimonials carousel, and interactive FAQ accordions.
* **VISA Directory & Live Filtering (`visa.php`):**
  * Real-time client-side filtering by keyword search, visa category/type, and starting price.
* **VISA Package Details & Application Pipeline (`visa-details.php`):**
  * Displays country-specific processing times, embassy document checklists, and fee breakdowns.
  * Secure AJAX-powered application form (`ajax/submit-visa.php`) supporting **passport scan uploads** (PDF/JPG/PNG).
* **Flight & Hotel Inquiry Portals (`flight.php`, `hotel.php`):**
  * Dedicated inquiry forms for flight routes (origin, destination, cabin class, travel dates, passenger counts) and hotel stays (destination, check-in/out, rooms, guests) routed via `ajax/submit-flight.php` and `ajax/submit-hotel.php`.
* **Dynamic Promotional Ads Engine (`includes/promo_section.php`):**
  * Reusable responsive partial rendering image or autoplay MP4 video promotions across Home, About, VISA, and Flight pages in `text_left`, `text_right`, or `full_width` overlay layouts.
* **Content Marketing Blog (`blog.php`, `blog-details.php`):**
  * Full-text search, category filtering sidebar, recent posts feed, rich-text article rendering, and social share links.
* **Agency Profile & Support (`about.php`, `contact.php`, `faq.php`, `privacy.php`, `terms.php`):**
  * Agency impact metrics, interactive Google Maps embed, AJAX contact desk (`ajax/submit-contact.php`), and floating WhatsApp quick-chat widget (`includes/footer.php`).
* **Technical SEO (`sitemap.php`, `robots.php`, `.htaccess`):**
  * Clean extensionless URLs (e.g., `/visa`, `/flight`, `/contact`), dynamic XML sitemap generation, and configurable Open Graph / Google Analytics integration.

---

### ⚙️ SaaS-Style Admin Control Panel (`/admin`)
* **Executive Analytics Dashboard (`admin/index.php`):**
  * Real-time KPI counters for VISA applications, flight inquiries, and hotel bookings, paired with interactive monthly submission trend charts (**Chart.js**).
* **Secure Auth & Account Recovery (`admin/login.php`, `admin/forgot-password.php`):**
  * Session-hardened login with bcrypt verification and Master Recovery Key password reset flow.
* **VISA Request Management (`admin/visa-requests.php`):**
  * End-to-end application lifecycle tracking (`Pending` → `Contacted` → `Approved` → `Rejected`), direct passport file inspection/download, and **one-click CSV export**.
* **Flight & Hotel Booking Managers (`admin/flight-bookings.php`, `admin/hotel-bookings.php`):**
  * Centralized inquiry queues with status updates and client contact workflows.
* **Inventory & Catalog CRUD (`admin/visas.php`, `admin/flights.php`, `admin/hotels.php`):**
  * Full Create, Read, Update, Delete controls for country visa packages, flight deals, and hotel listings.
* **Multi-Zone Ad Campaign Managers (`admin/company-ads.php`, `admin/about-company-ads.php`, `admin/visa-ads.php`, `admin/flight-ads.php`):**
  * Upload images or MP4 videos, customize CTA buttons, toggle layouts, and control display order per page.
* **Editorial & Banner CMS (`admin/blogs.php`, `admin/blog-categories.php`, `admin/banners.php`):**
  * **TinyMCE** WYSIWYG editor, automatic URL slug generation, cover image uploads, and hero slider ordering.
* **Global Settings & RBAC (`admin/settings.php`, `admin/users.php`, `admin/contacts.php`):**
  * Manage site title, meta SEO, logos, favicons, WhatsApp dispatch numbers, contact inbox, and role-based admin permissions (`SuperAdmin` vs `Editor`).

---

## 🔒 Security & Architecture Highlights

| Security Control | Implementation |
| :--- | :--- |
| **SQL Injection Defense** | 100% PDO prepared statements with parameterized bindings across all queries. |
| **XSS Mitigation** | Centralized output escaping via `clean()` in `includes/functions.php`. |
| **CSRF Protection** | Per-session cryptographic tokens generated and validated on form and AJAX endpoints. |
| **Upload Hardening** | Strict extension (`PDF`, `JPG`, `PNG`), MIME-type, and file-size checks with randomized hash filenames. |
| **Execution Prevention** | `uploads/.htaccess` blocks execution of PHP, Perl, CGI, Python, ASP, and Shell scripts inside upload directories. |
| **License & Install Guard** | `install.php` wizard with `config/installed.lock` and central RSA-signed verification via `config/LicenseVerifier.php`. |

---

## 📂 Project Structure

```text
visa_agency/
├── .htaccess                     # Clean URL rewriting & routing rules
├── index.php                     # Homepage (Hero, Search Tabs, Deals, Promo, FAQ)
├── visa.php                      # Filterable VISA directory
├── visa-details.php              # VISA details & passport upload application
├── flight.php                    # Flight reservation inquiry & flight ads
├── hotel.php                     # Hotel reservation inquiry
├── blog.php / blog-details.php   # Blog listing & single article view
├── about.php / contact.php       # Company profile & AJAX contact desk
├── faq.php / privacy.php / terms.php
├── sitemap.php / robots.php      # Dynamic SEO sitemap & robots handler
├── install.php                   # Plug-and-play web installer
├── database.sql / fix.sql        # Schema & incremental seed data
├── config/
│   ├── db.php                    # PDO connection & license verification hook
│   ├── config.php                # App constants, settings loader, CSRF setup
│   └── LicenseVerifier.php       # Signed license verification client
├── includes/
│   ├── header.php                # Tailwind + Bootstrap head, SEO tags, sticky navbar
│   ├── footer.php                # Footer, floating WhatsApp widget, scripts
│   ├── promo_section.php         # Reusable responsive image/video promo partial
│   └── functions.php             # Sanitization, auth guards, helper utilities
├── ajax/                         # JSON AJAX endpoints (visa, flight, hotel, contact)
├── assets/                       # Custom CSS (style.css, admin.css) & JS (main.js, admin.js)
├── uploads/                      # Protected media storage (with .htaccess execution block)
└── admin/                        # Full SaaS-style Admin Panel (Dashboard, CRUD, CSV, RBAC)
```

---

## 🚀 Quick Start & Installation

### Prerequisites
* **Apache** with `mod_rewrite` enabled (XAMPP, Laragon, WampServer, or cPanel/hPanel)
* **PHP 7.4+** (`pdo_mysql`, `curl`, `openssl`, `gd` extensions)
* **MySQL 5.7+** or **MariaDB 10.3+**

### Setup Steps
1. **Clone the repository:**
   ```bash
   git clone https://github.com/Exploit-Inject/VISA-AGENCY.git
   ```
2. **Database Setup:**
   * Create a MySQL database (e.g., `visa_db`) with `utf8mb4_unicode_ci` collation.
   * Either run the web installer at `http://localhost/VISA-AGENCY/install.php` (remove `config/installed.lock` if present) **or** import `database.sql` manually and update `config/db.php`.
3. **Launch:**
   * Open `http://localhost/VISA-AGENCY/` in your browser.
   * Access the Admin Panel at `/admin/login`.

---

## 🗝️ Default Admin Credentials

| Field | Value |
| :--- | :--- |
| **Admin URL** | `/admin/login` |
| **Username** | `admin` |
| **Password** | `adminPassword123` |
| **Recovery Key** | `AERO_SECURE_RECOVERY_2026` |

> **Note:** Change default credentials immediately after first login and delete `install.php` and `fix_admin.php` before deploying to production.

---

## 👨‍💻 Author & Maintainer

**MD SAMIUR RAHMAN TANIM**  
Full-Stack Web Developer  
- GitHub: [@CodeWithTanim](https://github.com/CodeWithTanim)
- Project Repository: [Exploit-Inject/VISA-AGENCY](https://github.com/Exploit-Inject/VISA-AGENCY)
