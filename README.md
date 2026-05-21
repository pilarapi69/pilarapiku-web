# AnimeStream — Laravel 11 Anime & Donghua Streaming Platform

Website streaming anime & donghua fullstack berbasis **Laravel 11** yang dapat di-deploy langsung di **shared hosting cPanel** tanpa VPS, Docker, Redis, atau Node.js server.

> Tinggal upload → import database → atur `.env` → langsung jalan.

---

## ✨ Fitur Utama

### Public
- Hero slider, trending, ongoing, completed, donghua, top views, recommendation, jadwal rilis.
- Real-time search (AJAX), filter by genre/studio/year/type/status/source/sort.
- Halaman detail anime: synopsis, banner, trailer, episode list, related, share social, bookmark, rating, komentar (nested), view counter.
- Player Video.js + HLS.js: MP4, M3U8, embed/iframe, multi-server, multi-quality, subtitle support, fullscreen, resume playback, auto-next & autoplay (localStorage).
- Auth: register, login, forgot password, reset password, profile + avatar upload.
- Watch history, bookmark list, notifikasi.
- Premium/VIP membership: plan bulanan/3 bulan/tahunan, coupon code, episode premium-only, ads-free.

### Admin Panel
- Dashboard: stats user/anime/episode/view/transaksi/revenue + chart signup 14 hari.
- Anime manager: CRUD + upload poster/banner + bulk import dari Jikan API.
- Episode manager: CRUD + batch create + multi server + subtitle + download mirror.
- User manager: ban, role (user/moderator/admin), set premium manual.
- Genre / Studio / Slider / Ads / Plan / Coupon / Transaction / Comment moderation manager.
- Settings: site identity, logo/favicon, theme color, maintenance mode, SMTP, social, footer, **backup DB** (download .sql).
- SEO: meta title/description/keywords per anime, sitemap.xml otomatis, robots.txt otomatis, OpenGraph, JSON-LD schema (`VideoObject`, `WebSite`).

### Scraping
- `php artisan jikan:import-top` — import top anime
- `php artisan jikan:import-season` — import current season
- `php artisan jikan:update-ongoing` — refresh metadata ongoing
- Bisa dijalankan via cronjob cPanel (lihat `docs/CRONJOB.md`).

### Payment
- **Midtrans Snap**, **Stripe**, **PayPal**, **Xendit** — semuanya opsional, aktif otomatis jika key terisi di `.env`.
- Webhook endpoint: `POST /payment/webhook/{gateway}`.

### Performance & Security
- Cache file-based (cocok shared hosting, tanpa Redis).
- CSRF, XSS escape, validated input, rate-limited komentar (`throttle:6,1`), admin middleware.
- Lazy-loading gambar, infinite scroll friendly, mobile-first.
- Database indexes pada kolom-kolom panas (slug, anime_id, status, dll).

### PWA
- `manifest.webmanifest` + `sw.js` (service worker), install to home screen, offline shell sederhana.

---

## 🚀 Quick Start (Lokal)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

**Default kredensial seed**

| Role  | Email               | Password    |
|-------|---------------------|-------------|
| Admin | admin@example.com   | admin12345  |
| User  | user@example.com    | user12345   |

---

## 🌐 Deploy ke Shared Hosting (cPanel)

Lihat panduan lengkap di **[docs/DEPLOY-CPANEL.md](docs/DEPLOY-CPANEL.md)**.

Ringkas:
1. Upload project ke `~/animestream` (di luar `public_html`).
2. Pindahkan isi folder `public/` ke `public_html/` (atau buat symlink).
3. Edit `public_html/index.php` agar `__DIR__.'/../animestream/...'`.
4. Buat database MySQL via cPanel → import `database/anime-stream.sql`.
5. Edit `.env` (DB, APP_URL, mail, payment).
6. Jalankan via "Terminal" cPanel (atau via cron sekali): `php artisan key:generate`, `php artisan storage:link`, `php artisan config:cache`, `php artisan route:cache`.
7. Tambahkan cronjob (lihat **[docs/CRONJOB.md](docs/CRONJOB.md)**).

---

## 🗂️ Struktur Project

```
app/
  Console/Commands/         # Jikan import + cleanup
  Http/Controllers/         # Public + Admin
  Http/Middleware/          # Admin, Premium, ShareSettings
  Models/                   # Anime, Episode, User, Plan, Transaction, ...
  Services/Jikan/           # JikanService (rate-limited HTTP client)
  Services/Payment/         # Midtrans, Stripe, PayPal, Xendit gateways
database/
  migrations/
  seeders/
  anime-stream.sql          # Dump siap import
resources/views/
  layouts/                  # app, admin
  partials/                 # navbar, footer
  components/               # anime-card, anime-grid, anime-row, section
  home, anime, episode,
  auth, profile, premium,
  admin/
docs/
  DEPLOY-CPANEL.md
  CRONJOB.md
public/
  manifest.webmanifest
  sw.js
  css/app.css
  icons/, images/
routes/
  web.php
  api.php
  console.php
```

---

## ⚙️ Catatan Penting Shared Hosting
- Pastikan PHP 8.2+ (cek di MultiPHP Manager cPanel).
- Ekstensi PHP yang dibutuhkan: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`, `gd`.
- `storage/` dan `bootstrap/cache/` harus writable (`chmod -R 775`).
- Tidak butuh Node.js / npm — frontend pakai TailwindCSS via CDN + Alpine.js.
- Tidak butuh Redis — cache & session memakai driver `file`.

---

## 📞 Lisensi
Source code di-release untuk keperluan pribadi/komersial Zenitsu. Tidak ada warranty.
