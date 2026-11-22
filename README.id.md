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

- **Estetika Presisi:** Palet warna gelap zinc (`#09090b`), bola cahaya ambient dinamis (*glow orbs*) multi-layer, scrollbar kustom ramping, serta bar indikator membaca (*scroll-progress*).
- **Animasi Persisten:** Efek visual dan transisi dirancang untuk mem-bypass pembatasan `prefers-reduced-motion` OS, memastikan elemen cahaya dan *scroll reveal* tetap aktif secara visual di semua perangkat.
- **Sistem Pengiriman Kontak Fail-Safe:** Setiap pesan kontak masuk dipastikan **tersimpan di database terlebih dahulu sebagai cadangan permanen**, kemudian dikirimkan ke email pemilik via SMTP atau PHP `mail()` / Sendmail hosting cPanel tanpa risiko kehilangan pesan atau kendala *timeout*.
- **Manajemen Konten 100% Dinamis:** Ditenagai penuh oleh Filament PHP v5. Seluruh proyek, keahlian (*skills*), garis waktu karier, foto profil, teks lokasi, kredensial email, serta ikon media sosial dapat dikelola secara instan dari panel admin.
- **Studi Kasus Teknis Lengkap:** Showcase proyek dilengkapi format studi kasus mendalam berbasis Markdown (konteks masalah, pendekatan solusi arsitektur, dan metrik hasil), tautan repositori, demo langsung, serta galeri visual.
- **Offset-Aware Smooth Scrolling:** Menggunakan engine navigasi JavaScript terpadu dengan `overflow-x: clip` untuk mengeliminasi *glitch* scroll pada Chrome Desktop dan memastikan navigasi mulus dengan kompensasi tinggi sticky header.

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
| **Asset Pipeline** | Vite | `^7.0` | Bundler ESM ultra-cepat menghasilkan bundle produksi teroptimasi (~12.8 KB CSS gzip) |
| **Mail Engine** | Symfony Mailer | Runtime | Transport dual-mode yang mendukung SMTP dan PHP `mail()` / Sendmail |

---

## Fitur Utama

### 1. Profil & Identitas Hero
- Avatar profil beresolusi tinggi dengan interaksi hover dinamis (transisi warna ke hitam putih).
- Judul utama dan teks lokasi di bawah nama dapat diubah sewaktu-waktu via panel admin (`site_tagline`, `site_location`).
- Badge metrik kuantitatif dinamis (*Production Experience*, *Projects Completed*, *Performance Mindset*).

### 2. Showcase Proyek Bento-Grid & Studi Kasus
- Tampilan Bento-grid dengan thumbnail visual responsif dan *fallback* otomatis (`public/images/contoh.png`).
- Halaman studi kasus teknis (`/projects/{slug}`) yang merender dokumentasi Markdown, daftar teknologi, tautan repositori, serta live demo.

### 3. Riwayat Karier & Matriks Keahlian
- Garis waktu pekerjaan (*career history*) lengkap dengan peran, nama instansi/perusahaan, rentang waktu, dan deskripsi kontribusi.
- Matriks keahlian terstruktur: *Core Languages*, *Frameworks & Frontend*, *Database & Infrastructure*, dan *Architecture & Tools*.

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
│   └── Services/                 # Logika bisnis & konfigurasi runtime mail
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

- **PHP 8.2 atau lebih baru** (ekstensi yang wajib aktif: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`)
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

3. **Pasang dependensi JavaScript & kompilasi aset:**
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

7. **Hubungkan Symlink Penyimpanan Publik:**
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Server Lokal:**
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
> Segera perbarui email dan password admin Anda setelah login pertama kali atau saat dipublikasikan ke server produksi.

---

## Pengujian Otomatis (Automated Testing)

Easy-Portfolio dilengkapi rangkaian tes otomatis yang memverifikasi halaman publik, otorisasi panel admin, pengiriman formulir kontak, dan pemanggilan dispatcher email:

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

   PASS  Tests\Feature\ExampleTest
  ✓ the homepage returns a successful response
  ✓ the project case study page returns successful response
  ✓ contact form submission creates inquiry

  Tests:    9 passed (18 assertions)
  Duration: 1.42s
```

---

## Panduan Penerbitan (Deployment ke Server / Hosting)

Ketika mengunggah aplikasi ke VPS, cPanel, atau layanan Cloud PaaS:

1. **Sesuaikan Variabel Environment Produksi (`.env`):**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.com
   ```
2. **Kompilasi Aset Produksi:**
   ```bash
   npm run build
   ```
3. **Optimalkan Cache Bawaan Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. **Pastikan Symlink Storage Terpasang:**
   ```bash
   php artisan storage:link
   ```

---

## Lisensi

Proyek ini dilisensikan di bawah **GNU Affero General Public License v3.0 (AGPLv3)**.

Silakan periksa file [LICENSE](https://github.com/anggixz/Easy-Portfolio/blob/main/LICENSE) pada repositori untuk rincian hak dan ketentuan lisensi selengkapnya.
