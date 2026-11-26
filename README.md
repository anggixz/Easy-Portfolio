<div align="center">

# Easy-Portfolio

**An Engineering-Grade, High-Performance Developer Portfolio & Content Management System**

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Filament PHP v5](https://img.shields.io/badge/Filament_PHP-v5-F59E0B?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL_v3-10B981?style=for-the-badge)](https://github.com/anggixz/Easy-Portfolio/blob/main/LICENSE)

[English](README.md) &bull; [Bahasa Indonesia](README.id.md)

</div>

---

## Overview

**Easy-Portfolio** is a production-ready, database-backed personal portfolio and content management platform built specifically for Software Engineers, Systems Architects, and Technical Leaders.

Engineered with **Laravel 12**, **Tailwind CSS v4**, and **Filament PHP v5**, Easy-Portfolio pairs high-craft dark aesthetics with uncompromising backend engineering: GPU-accelerated ambient glows, interactive bento-grid case studies, dynamic SVG-backed social networks, runtime-configurable SMTP/Sendmail dispatch, and an immutable database-backed inquiry pipeline.

---

## Interface Preview

<div align="center">
  <img src="docs/preview.png" alt="Easy-Portfolio Interface Preview" width="100%" style="border-radius: 12px; border: 1px solid #27272a;" />
</div>

---

## Architectural Highlights

- **Aesthetic Precision:** Pure dark zinc palette (`#09090b`), runtime-configurable accent color (`accent_color` via Color Picker), fluid multi-layered ambient glowing orbs, accent-matched thin scrollbar, and live scroll-progress reading bar.
- **Persistent Motion Engine:** Guaranteed animation execution that bypasses OS `prefers-reduced-motion` suppression so all ambient lights and scroll reveals remain visually dynamic.
- **Dual-Delivery Contact System:** Inquiries are guaranteed to persist in the database first, then conditionally dispatched via dynamic SMTP or hosting native `mail()` / Sendmail without ever dropping user messages or crashing on network timeouts.
- **Dynamic Content Administration:** 100% database-driven portfolio powered by Filament PHP v5. Manage projects, skills (with searchable Lucide Icon Selector), career history, profile photo, location, navbar branding (`navbar_title`, `navbar_icon`), accent color, contact credentials, and icon-backed social channels in real time.
- **Comprehensive Case Studies:** Deep technical case studies rendered from Markdown (context, architectural approaches, quantitative outcomes), repository links, live demos, and responsive visual galleries.
- **Mobile-First Navigation & Smooth Scrolling:** Responsive mobile navigation drawer, floating Back-to-Top button, and custom JavaScript smooth-scroll engine combined with `overflow-x: clip` for seamless sticky-header compensation.

---

## System Architecture

```mermaid
flowchart TD
    classDef clientStyle fill:#18181b,stroke:#27272a,stroke-width:1px,color:#f4f4f5;
    classDef appStyle fill:#141416,stroke:#10b981,stroke-width:1px,color:#f4f4f5;
    classDef storageStyle fill:#18181b,stroke:#06b6d4,stroke-width:1px,color:#f4f4f5;

    subgraph Client["Presentation Tier (Client Browser)"]
        UI["Tailwind CSS v4 Theme"]
        Motion["Ambient Glows & Scroll Observers"]
        Scroll["Offset-Aware Smooth Anchor Engine"]
    end
    class Client clientStyle;

    subgraph App["Application Tier (Laravel 12 Engine)"]
        Router["HTTP Router & Middleware"]
        Ctrl["PortfolioController"]
        MailSvc["MailConfigService (Dynamic Transports)"]
        CMS["Filament PHP v5 Admin Panel (/admin)"]
    end
    class App appStyle;

    subgraph Storage["Data & Delivery Tier"]
        DB[("MySQL Database")]
        Disk["Storage Disk (/storage)"]
        MailServer["SMTP / Sendmail Server"]
    end
    class Storage storageStyle;

    Client --> Router
    Router --> Ctrl
    Router --> CMS
    Ctrl --> DB
    Ctrl --> MailSvc
    MailSvc --> MailServer
    CMS --> DB
    CMS --> Disk
```

---

## Contact Transmission Sequence

```mermaid
sequenceDiagram
    autonumber
    actor Visitor as Portfolio Visitor
    participant App as PortfolioController
    participant DB as MySQL Database
    participant Svc as MailConfigService
    participant Mail as Mail Transport
    actor Owner as Portfolio Owner

    Visitor->>App: Submit contact form with payload
    App->>App: Validate payload and check honeypot
    App->>DB: Store inquiry record as permanent backup
    DB-->>App: Acknowledge record creation
    App->>Svc: Invoke sendInquiry with record
    Note over Svc: Resolve runtime driver (SMTP / Sendmail)
    Svc->>Mail: Dispatch NewContactInquiry Mailable
    alt Delivery Successful
        Mail-->>Owner: Deliver alert with direct visitor Reply-To
    else Delivery Failed
        Mail-->>Svc: Catch exception and log error internally
    end
    App-->>Visitor: Return success confirmation to UI
```

---

## Technology Matrix

| Layer | Technology | Version | Purpose |
| :--- | :--- | :--- | :--- |
| **Backend Core** | PHP | `^8.2` | Core runtime with strict types, modern attributes, and match expressions |
| **Framework** | Laravel | `^12.0` | Application skeleton, routing, dependency injection, and Eloquent ORM |
| **Admin Panel (CMS)** | Filament PHP | `^5.0` | Comprehensive resource management, data tables, and modal forms |
| **Styling** | Tailwind CSS | `^4.0` | Native `@theme` engine, Vite integration, zero runtime overhead |
| **Iconography** | Blade Lucide Icons | Latest | Server-rendered SVG icons with safe fallback mechanisms |
| **Database** | MySQL / MariaDB | `^8.0` | Relational storage with composite indexing and foreign key constraints |
| **Asset Pipeline** | Vite | `^7.0` | High-speed ESM bundler producing optimized production bundles (~9.37 KB CSS gzip) |
| **Mail Engine** | Symfony Mailer | Runtime | Dual-mode dynamic transport supporting SMTP and PHP `mail()` / Sendmail |

---

## Core Capabilities

### 1. Dynamic Identity, Branding & Theme
- Full-bleed profile avatar with hover zoom and a 1-second grayscale-to-color pulse transition.
- Live editable site title (`site_name`), navbar brand (`navbar_title`, `navbar_icon`), hero headline (`site_tagline`), location subtitle (`site_location`), and theme accent color (`accent_color` Color Picker) managed via the Admin Panel.
- Real-time quantitative metric badges (Production Experience, Projects Completed, Performance Mindset).

### 2. Bento-Grid Project Showcases & Technical Case Studies
- Showcase grid with responsive visual thumbnails and graceful placeholder fallbacks (`public/images/contoh.png`).
- Dedicated case study route (`/projects/{slug}`) rendering full Markdown documentation, mapped skills, repository links, and live demo targets.

### 3. Career Timeline & Categorized Skills
- Chronological work history displaying roles, companies, dates, and detailed contribution summaries.
- Categorized skill matrices spanning Core Languages, Frameworks, Database & Infrastructure, and Architecture & Tools, with a searchable Lucide Icon Selector and dynamic SVG icon rendering.

### 4. Icon-Driven Social Media Hub
- Add, update, reorder, or toggle social media platforms (GitHub, LinkedIn, Instagram, X/Twitter, YouTube, Discord, Telegram, etc.) via Filament.
- Dynamic Lucide SVG icon resolution with runtime error suppression and fallback icons.

### 5. Configurable Dual-Mode Email Notification
- Inquiries always saved to `inquiries` table as an immutable backup.
- Configurable directly from **Settings** in Admin Panel:
  - **Driver:** Choose between `smtp` (Gmail, Google Workspace, Brevo, Mailgun, cPanel SMTP) and `sendmail` (Native cPanel hosting without third-party credentials).
  - **Security:** Support for TLS (Port 587), SSL (Port 465), or unencrypted configurations.
  - **Routing:** Configurable recipient inbox with automated `Reply-To` headers targeting the visitor's email.

### 6. Admin Profile & Account Security
- Full-featured profile manager (`/admin/profile`) accessible via the sidebar navigation and top-tier user menu.
- Secure self-service updates for Administrator Name, Login Email, and Password with confirmation validation and current password verification.

---

## Repository Structure

```text
Easy-Portfolio/
├── app/
│   ├── Filament/Resources/       # Filament CMS Resources (Projects, Inquiries, Settings, etc.)
│   ├── Http/Controllers/         # Public Portfolio Controllers
│   ├── Mail/                     # Contact Mailable Classes
│   ├── Models/                   # Eloquent Models (Project, Setting, SocialLink, Inquiry)
│   ├── Providers/                # App & Filament Panel Providers
│   ├── Services/                 # Business logic & runtime mail configuration
│   └── Support/                  # Reusable helpers (LucideIconHelper)
├── database/
│   ├── migrations/               # Database schema definitions
│   └── seeders/                  # Production & sample data seeders
├── docs/
│   └── preview.png               # Readme preview screenshot
├── public/
│   ├── favicon.ico               # Multi-resolution desktop favicon
│   ├── favicon-*.png             # High-DPI browser & mobile icons
│   └── images/                   # Assets & placeholder storage (contoh.png)
├── resources/
│   ├── css/app.css               # Tailwind CSS v4 source & custom animations
│   ├── js/app.js                 # Smooth scroll delegation & reveal observers
│   └── views/                    # Blade Templates (portfolio, layouts, emails)
├── routes/                       # Web & console routes
└── tests/Feature/                # PHPUnit automated feature test suite
```

---

## Getting Started

### Prerequisites

- **PHP 8.2 or higher** with the following required extensions enabled:
  - `ext-intl` *(Required by Filament PHP v5)*
  - `ext-fileinfo` *(Required by Flysystem & image uploads)*
  - `ext-pdo_mysql` *(Database connectivity)*
  - `ext-gd` *(Image processing & optimization)*
  - `ext-mbstring`, `ext-openssl`, `ext-bcmath`, `ext-curl`, `ext-zip`
- **Composer 2.x**
- **Node.js (v20+ or v24+) & NPM**
- **MySQL 8.0+ or MariaDB 10.4+**

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/anggixz/Easy-Portfolio.git
   cd Easy-Portfolio
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies & build assets:**
   ```bash
   npm install
   npm run build
   ```

4. **Environment setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database:**
   Update `.env` with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portofolio_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations and seed default data:**
   ```bash
   php artisan migrate --seed
   ```

7. **Publish Filament Admin Assets:**
   ```bash
   php artisan filament:assets
   ```

8. **Link public storage:**
   ```bash
   php artisan storage:link
   ```

9. **Start development servers:**
   ```bash
   # Terminal 1: Laravel Web Server
   php artisan serve

   # Terminal 2: Vite Watcher (during frontend development)
   npm run dev
   ```

Navigate to `http://localhost:8000` in your browser.

---

## Admin Panel Access

Manage your entire portfolio directly through the Filament CMS:

```text
URL:      http://localhost:8000/admin
Email:    admin@portfolio.local
Password: password123
```

> [!IMPORTANT]
> Immediately update your admin credentials upon first login or deployment via the **Admin Profile** page.

---

## Automated Testing

Easy-Portfolio includes a comprehensive 28-test suite covering public pages, admin authorization, edit form validations across all resources, dynamic theming/icons, OWASP security protections, and fail-safe contact inquiries:

```bash
php artisan test
```

```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AdminPanelTest
  ✓ guest is redirected to admin login
  ✓ admin can access dashboard
  ✓ admin can access projects resource
  ✓ admin can access social links resource
  ✓ social links render on portfolio homepage
  ✓ admin can access profile page
  ✓ admin can update name email and password

   PASS  Tests\Feature\CheckEditFormsTest
  ✓ check settings edit form
  ✓ check skills and categories edit form
  ✓ check categories edit form
  ✓ check social links edit form
  ✓ check project edit form
  ✓ check experience edit form
  ✓ check image fileupload handling

   PASS  Tests\Feature\ExampleTest
  ✓ the homepage returns a successful response
  ✓ the project case study page returns successful response
  ✓ contact form submission creates inquiry
  ✓ footer bio renders dynamically from settings
  ✓ skills render configured lucide icons with fallback
  ✓ site name renders purely without extra suffix or truncation
  ✓ accent color setting applies custom css variables
  ✓ navbar title renders independently from site name
  ✓ navbar icon renders from settings

   PASS  Tests\Feature\SecurityAuditTest
  ✓ security headers are present
  ✓ markdown strips unsafe javascript links and scripts
  ✓ contact form sanitizes crlf characters
  ✓ contact form rate limiting enforced

  Tests:    28 passed (129 assertions)
  Duration: 3.86s
```

---

## Production Deployment Guidelines

Below is the complete deployment guide for **cPanel (Developer/Shared Hosting)** and **Linux VPS**.

### 1. cPanel Hosting Deployment (Recommended Standard)

#### A. Document Root Security Setup
Ensure your folder architecture isolates root files like `.env` and source code from public access:
1. Log in to cPanel > navigate to **Domains**.
2. Click **Manage** on your domain or subdomain (e.g. `porto.anggixz.my.id`).
3. Set **Document Root** directly pointing to the `public` folder:
   ```text
   porto.anggixz.my.id/public
   ```

#### B. Handling `DISEVAL` Restrictions (Fatal error: Use of eval is forbidden)
Many shared/developer hosting providers disable `eval()` in CLI PHP for server hardening, causing `composer install` or `composer update` to fail with a `DISEVAL` error.

**Recommended Solution:**
1. On your local machine, compile production assets and install production dependencies:
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```
2. Compress (ZIP) the `vendor/` and `public/build/` directories.
3. Upload and extract the zip file directly into the project root directory in cPanel (e.g. `~/porto.anggixz.my.id/`).

#### C. Final Commands in cPanel Terminal
In your cPanel Terminal, navigate to your project directory:
```bash
cd ~/porto.anggixz.my.id

# 1. Production .env setup
cp .env.example .env
nano .env
# Set APP_ENV=production, APP_DEBUG=false, APP_URL=https://porto.anggixz.my.id, and MySQL database credentials

# 2. Generate application key
php artisan key:generate

# 3. Run database migrations and initial seeders
php artisan migrate --seed --force

# 4. PUBLISH FILAMENT ASSETS (Crucial for admin CSS/JS styling)
php artisan filament:assets

# 5. Link storage directory
php artisan storage:link

# 6. Optimize production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### D. Email Configuration in cPanel
After logging in to `https://yourdomain.com/admin`, open the **Settings** menu:
* **Driver `sendmail` (cPanel Default):** Recommended for zero-config email sending using cPanel's native mail server.
* **Driver `smtp`:** Enter your cPanel SMTP details (`mail.yourdomain.com` port `465` SSL / `587` TLS) along with your domain email credentials.

---

### 2. VPS Deployment (Ubuntu / Debian / Nginx)

1. **Configure Nginx Document Root to the public directory:**
   ```nginx
   server {
       server_name yourdomain.com;
       root /var/www/easy-portfolio/public;
       index index.php index.html;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
       }
   }
   ```
2. **Execute production setup:**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan filament:assets
   php artisan storage:link
   php artisan optimize
   ```

---

## License

This project is licensed under the **GNU Affero General Public License v3.0 (AGPLv3)**.

See the [LICENSE](https://github.com/anggixz/Easy-Portfolio/blob/main/LICENSE) file in the repository for complete licensing details and terms.
