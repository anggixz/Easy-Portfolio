<div align="center">

# Easy-Portfolio

**Platform Web Portofolio & Content Management System Berkinerja Tinggi untuk Software Engineer**

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Filament PHP v5](https://img.shields.io/badge/Filament_PHP-v5-F59E0B?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL_v3-10B981?style=for-the-badge)](https://github.com/anggixz/Easy-Portfolio/blob/main/LICENSE)

[English](README.md) &bull; [Bahasa Indonesia](README.id.md)

</div>

---

## Ringkasan Proyek

**Easy-Portfolio** adalah platform web portofolio personal dan sistem manajemen konten (CMS) siap produksi (*production-ready*) yang dirancang khusus untuk Full Stack Software Engineer, System Architect, dan Pengembang Perangkat Lunak.

Dibangun menggunakan fondasi **Laravel 12**, **Tailwind CSS v4**, dan **Filament PHP v5**, Easy-Portfolio memadukan estetika *dark mode* presisi tinggi dengan arsitektur backend yang kokoh: pencahayaan *ambient glow* berakselerasi GPU, studi kasus proyek interaktif berbasis Bento-grid, jaringan media sosial dinamis berbasis SVG, pengiriman email SMTP/Sendmail yang dapat dikonfigurasi saat runtime, serta pencadangan database mutlak untuk seluruh pesan masuk.

---

## Pratinjau Antarmuka

<div align="center">
  <img src="docs/preview.png" alt="Pratinjau Antarmuka Easy-Portfolio" width="100%" style="border-radius: 12px; border: 1px solid #27272a;" />
</div>

---

## Keunggulan & Arsitektur Utama

- **Estetika Presisi:** Palet warna gelap zinc (`#09090b`), warna aksen dinamis (`accent_color` via Color Picker), bola cahaya ambient dinamis (*glow orbs*) multi-layer, scrollbar kustom yang mengikuti warna aksen, serta bar indikator membaca (*scroll-progress*).
- **Animasi Persisten:** Efek visual dan transisi dirancang untuk mem-bypass pembatasan `prefers-reduced-motion` OS, memastikan elemen cahaya dan *scroll reveal* tetap aktif secara visual di semua perangkat.
- **Sistem Pengiriman Kontak Fail-Safe:** Setiap pesan kontak masuk dipastikan **tersimpan di database terlebih dahulu sebagai cadangan permanen**, kemudian dikirimkan ke email pemilik via SMTP atau PHP `mail()` / Sendmail hosting cPanel tanpa risiko kehilangan pesan atau kendala *timeout*.
- **Manajemen Konten 100% Dinamis:** Ditenagai penuh oleh Filament PHP v5. Seluruh proyek, keahlian (*skills* dengan *Lucide Icon Selector*), garis waktu karier, foto profil, teks lokasi, branding navbar (`navbar_title`, `navbar_icon`), warna aksen, kredensial email, serta ikon media sosial dapat dikelola secara instan dari panel admin.
- **Studi Kasus Teknis Lengkap:** Showcase proyek dilengkapi format studi kasus mendalam berbasis Markdown (konteks masalah, pendekatan solusi arsitektur, dan metrik hasil), tautan repositori, demo langsung, serta galeri visual.
- **Navigasi Mobile & Smooth Scrolling:** Dilengkapi menu drawer mobile responsif, tombol *Back to Top* mengambang di kanan bawah, serta engine scroll JavaScript dengan `overflow-x: clip` untuk navigasi mulus dengan kompensasi tinggi sticky header.

---

## Diagram Arsitektur Sistem

```mermaid
flowchart TD
    classDef clientStyle fill:#18181b,stroke:#27272a,stroke-width:1px,color:#f4f4f5;
    classDef appStyle fill:#141416,stroke:#10b981,stroke-width:1px,color:#f4f4f5;
    classDef storageStyle fill:#18181b,stroke:#06b6d4,stroke-width:1px,color:#f4f4f5;

    subgraph Client["Lapisan Klien (Browser)"]
        UI["Tailwind CSS v4 Theme"]
        Motion["Ambient Glows & Scroll Observers"]
        Scroll["Offset-Aware Smooth Anchor Engine"]
    end
    class Client clientStyle;

    subgraph App["Lapisan Aplikasi (Laravel 12 Engine)"]
        Router["HTTP Router & Middleware"]
        Ctrl["PortfolioController"]
        MailSvc["MailConfigService (Transport Dinamis)"]
        CMS["Filament PHP v5 Admin Panel (/admin)"]
    end
    class App appStyle;

    subgraph Storage["Lapisan Data & Pengiriman"]
        DB[("Database MySQL")]
        Disk["Penyimpanan Publik (/storage)"]
        MailServer["Server SMTP / Sendmail Hosting"]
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

## Alur Transmisi Kontak (Contact Pipeline)

```mermaid
sequenceDiagram
    autonumber
    actor Pengunjung as Pengunjung Portofolio
    participant App as PortfolioController
    participant DB as Database MySQL
    participant Svc as MailConfigService
    participant Mail as Transport Email
    actor Pemilik as Pemilik Portofolio

    Pengunjung->>App: Mengirim formulir kontak dengan data pesan
    App->>App: Validasi input dan verifikasi honeypot anti-spam
    App->>DB: Simpan data pesan sebagai cadangan permanen
    DB-->>App: Konfirmasi data berhasil tersimpan
    App->>Svc: Jalankan sendInquiry dengan data pesan
    Note over Svc: Baca konfigurasi runtime (SMTP / Sendmail)
    Svc->>Mail: Kirim Mailable NewContactInquiry
    alt Pengiriman Email Berhasil
        Mail-->>Pemilik: Notifikasi masuk dengan header Reply-To pengunjung
    else Pengiriman Gagal
        Mail-->>Svc: Tangkap exception dan catat ke file log
    end
    App-->>Pengunjung: Kembalikan pesan sukses ke antarmuka web
```

---

## Matriks Teknologi

| Lapisan | Teknologi | Versi | Tujuan Penggunaan |
| :--- | :--- | :--- | :--- |
| **Backend Core** | PHP | `^8.2` | Runtime inti dengan *strict typing*, atribut modern, dan optimasi performa |
| **Framework** | Laravel | `^12.0` | Kerangka kerja aplikasi, routing, *dependency injection*, dan Eloquent ORM |
| **Panel Admin (CMS)** | Filament PHP | `^5.0` | Pengelolaan data terpadu, skema formulir, tabel dinamis, dan modal aksi |
| **Styling** | Tailwind CSS | `^4.0` | Engine `@theme` modern, integrasi Vite, zero runtime overhead |
| **Ikonografi** | Blade Lucide Icons | Terbaru | Perenderan ikon SVG di server dengan mekanisme *fallback* aman |
| **Database** | MySQL / MariaDB | `^8.0` | Penyimpanan relasional dengan indeks komposit dan constraint kunci asing |
| **Asset Pipeline** | Vite | `^7.0` | Bundler ESM ultra-cepat menghasilkan bundle produksi teroptimasi (~9.37 KB CSS gzip) |
| **Mail Engine** | Symfony Mailer | Runtime | Transport dual-mode yang mendukung SMTP dan PHP `mail()` / Sendmail |

---

## Fitur Utama

### 1. Profil, Identitas Hero & Tema
- Avatar profil *full-bleed* hingga border dengan efek *zoom* halus dan animasi hitam-putih 1 detik yang kembali berwarna saat di-hover.
- Judul situs (`site_name`), branding navbar (`navbar_title`, `navbar_icon`), nama/tagline hero (`site_tagline`), teks lokasi (`site_location`), serta warna aksen tema (`accent_color` via Color Picker) dapat diubah sewaktu-waktu via panel admin.
- Badge metrik kuantitatif dinamis (*Production Experience*, *Projects Completed*, *Performance Mindset*).

### 2. Showcase Proyek Bento-Grid & Studi Kasus
- Tampilan Bento-grid dengan thumbnail visual responsif dan *fallback* otomatis (`public/images/contoh.png`).
- Halaman studi kasus teknis (`/projects/{slug}`) yang merender dokumentasi Markdown, daftar teknologi, tautan repositori, serta live demo.

### 3. Riwayat Karier & Matriks Keahlian
- Garis waktu pekerjaan (*career history*) lengkap dengan peran, nama instansi/perusahaan, rentang waktu, dan deskripsi kontribusi.
- Matriks keahlian terstruktur: *Core Languages*, *Frameworks & Frontend*, *Database & Infrastructure*, dan *Architecture & Tools*, lengkap dengan *Lucide Icon Selector* yang dapat dicari dan dirender dinamis di halaman portofolio.

### 4. Hub Media Sosial Ber-Ikon Dinamis
- Tambah, sunting, urutkan, atau aktifkan/nonaktifkan media sosial (GitHub, LinkedIn, Instagram, X/Twitter, YouTube, Discord, Telegram, dll.) melalui Filament.
- Pilihan ikon Lucide SVG terintegrasi dengan penanganan kesalahan otomatis saat runtime.

### 5. Sistem Notifikasi Email Dual-Mode
- Seluruh pesan kontak selalu tersimpan di tabel `inquiries`.
- Dapat dikonfigurasi langsung dari menu **Settings** di panel admin:
  - **Driver:** Opsi `smtp` (Gmail, Google Workspace, Brevo, Mailgun, cPanel SMTP) atau `sendmail` (Bawaan cPanel hosting tanpa kredensial pihak ketiga).
  - **Keamanan:** Mendukung TLS (Port 587), SSL (Port 465), atau tanpa enkripsi.
  - **Penerima:** Pengaturan kotak masuk tujuan dengan header otomatis `Reply-To` yang mengarah langsung ke email pengunjung.

### 6. Manajemen Profil & Keamanan Akun Admin
- Panel profil mandiri (`/admin/profile`) yang dapat diakses langsung dari navigasi sidebar maupun menu profil pengguna.
- Pembaruan aman untuk Nama Administrator, Email Login, dan Password dengan konfirmasi kata sandi baru serta verifikasi kata sandi lama.

---

## Struktur Direktori

```text
Easy-Portfolio/
├── app/
│   ├── Filament/Resources/       # Resource CMS Filament (Projects, Inquiries, Settings, dll.)
│   ├── Http/Controllers/         # Controller Publik Portofolio
│   ├── Mail/                     # Kelas Mailable Notifikasi Kontak
│   ├── Models/                   # Model Eloquent (Project, Setting, SocialLink, Inquiry)
│   ├── Providers/                # Provider Aplikasi & Panel Filament
│   ├── Services/                 # Logika bisnis & konfigurasi runtime mail
│   └── Support/                  # Helper utilitas (LucideIconHelper)
├── database/
│   ├── migrations/               # Definisi skema migrasi tabel database
│   └── seeders/                  # Data bawaan & contoh awal
├── docs/
│   └── preview.png               # Gambar pratinjau README
├── public/
│   ├── favicon.ico               # Favicon desktop multi-resolusi
│   ├── favicon-*.png             # Ikon browser dan mobile resolusi tinggi
│   └── images/                   # Aset gambar & placeholder (contoh.png)
├── resources/
│   ├── css/app.css               # Sumber Tailwind CSS v4 & animasi kustom
│   ├── js/app.js                 # Handler smooth scroll & reveal observer
│   └── views/                    # Template Blade (portfolio, layouts, emails)
├── routes/                       # Rute web dan konsol
└── tests/Feature/                # Pengujian otomatis berbasis PHPUnit
```

---

## Panduan Instalasi & Menjalankan Proyek

### Prasyarat

- **PHP 8.2 atau lebih baru** dengan ekstensi wajib berikut aktif:
  - `ext-intl` *(Wajib untuk engine Filament PHP v5)*
  - `ext-fileinfo` *(Wajib untuk Flysystem & upload gambar)*
  - `ext-pdo_mysql` *(Konektivitas database)*
  - `ext-gd` *(Manipulasi & optimasi gambar)*
  - `ext-mbstring`, `ext-openssl`, `ext-bcmath`, `ext-curl`, `ext-zip`
- **Composer 2.x**
- **Node.js (v20+ atau v24+) & NPM**
- **Database MySQL 8.0+ atau MariaDB 10.4+**

### Langkah Pemasangan

1. **Clone repositori:**
   ```bash
   git clone https://github.com/anggixz/Easy-Portfolio.git
   cd Easy-Portfolio
   ```

2. **Pasang dependensi PHP:**
   ```bash
   composer install
   ```

3. **Pasang dependensi JavaScript & kompilasi aset frontend:**
   ```bash
   npm install
   npm run build
   ```

4. **Konfigurasi Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi Database:**
   Buka file `.env` dan masukkan kredensial database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portofolio_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migrasi & Data Awal:**
   ```bash
   php artisan migrate --seed
   ```

7. **Terbitkan Aset Statis Filament Admin:**
   ```bash
   php artisan filament:assets
   ```

8. **Hubungkan Symlink Penyimpanan Publik:**
   ```bash
   php artisan storage:link
   ```

9. **Jalankan Server Lokal:**
   ```bash
   # Terminal 1: Server Aplikasi Laravel
   php artisan serve

   # Terminal 2: Vite Watcher (saat pengembangan frontend)
   npm run dev
   ```

Buka browser dan kunjungi `http://localhost:8000`.

---

## Akses Panel Admin

Kelola seluruh konten portofolio Anda secara visual melalui Filament CMS:

```text
URL:      http://localhost:8000/admin
Email:    admin@portfolio.local
Password: password123
```

> [!IMPORTANT]
> Segera perbarui email dan password admin Anda setelah login pertama kali melalui menu **Admin Profile** di panel admin.

---

## Pengujian Otomatis (Automated Testing)

Easy-Portfolio dilengkapi rangkaian 28 pengujian otomatis (*unit & feature tests*) yang memverifikasi stabilitas halaman publik, otorisasi panel admin, form editing seluruh resource, tema/ikon dinamis, sanitasi keamanan OWASP, dan penanganan kontak fail-safe:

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

## Panduan Penerbitan Produksi (Deployment)

Berikut adalah panduan lengkap untuk menerbitkan Easy-Portfolio ke **cPanel (Developer/Shared Hosting)** maupun **VPS Linux**.

### 1. Deployment di Hosting cPanel (Rekomendasi Standar)

#### A. Konfigurasi Document Root Domain
Pastikan struktur folder Anda aman agar file `.env` dan source code tidak terekspos ke publik:
1. Masuk ke cPanel > menu **Domains**.
2. Klik **Manage** pada domain/subdomain Anda (contoh: `porto.anggixz.my.id`).
3. Set **Document Root** langsung mengarah ke folder `public`:
   ```text
   porto.anggixz.my.id/public
   ```

#### B. Penanganan Restriksi Hosting `DISEVAL` (Fatal error: Use of eval is forbidden)
Banyak penyedia hosting shared/developer mematikan fungsi `eval()` di CLI PHP demi keamanan server, yang menyebabkan perintah `composer install` atau `composer update` gagal dengan pesan `Fatal error: DISEVAL`.

**Solusi Praktis & Bersih:**
1. Di komputer lokal, jalankan kompilasi aset dan dependensi:
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```
2. Compress (ZIP) folder `vendor/` dan folder `public/build/` dari lokal.
3. Upload dan ekstrak file zip tersebut langsung ke dalam direktori root project di cPanel (misal `~/porto.anggixz.my.id/`).

#### C. Eksekusi Perintah Akhir di Terminal cPanel
Masuk ke folder proyek di Terminal cPanel:
```bash
cd ~/porto.anggixz.my.id

# 1. Konfigurasi .env produksi
cp .env.example .env
nano .env
# Set APP_ENV=production, APP_DEBUG=false, APP_URL=https://porto.anggixz.my.id, dan kredensial database MySQL

# 2. Generate application key
php artisan key:generate

# 3. Jalankan migrasi dan seeder awal
php artisan migrate --seed --force

# 4. TERBITKAN ASET FILAMENT (Wajib agar CSS/JS /admin tidak 404)
php artisan filament:assets

# 5. Pasang symlink storage
php artisan storage:link

# 6. Optimalkan cache performa produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### D. Pengaturan Email di cPanel
Setelah login ke `https://domainanda.com/admin`, buka menu **Settings**:
* **Driver `sendmail` (Bawaan cPanel):** Sangat disarankan jika tidak ingin repot setup SMTP; email formulir kontak akan langsung dikirim menggunakan mail server internal hosting.
* **Driver `smtp`:** Masukkan host SMTP hosting cPanel Anda (`mail.domainanda.com` port `465` SSL / `587` TLS) beserta akun email dan password email domain Anda.

---

### 2. Deployment di VPS (Ubuntu / Debian / Nginx)

1. **Arahkan Nginx root ke direktori public:**
   ```nginx
   server {
       server_name domainanda.com;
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
2. **Jalankan setup produksi:**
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

## Lisensi

Proyek ini dilisensikan di bawah **GNU Affero General Public License v3.0 (AGPLv3)**.

Silakan periksa file [LICENSE](https://github.com/anggixz/Easy-Portfolio/blob/main/LICENSE) pada repositori untuk rincian hak dan ketentuan lisensi selengkapnya.
