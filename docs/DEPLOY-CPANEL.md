# Deployment Guide — Shared Hosting / cPanel

Panduan menggelar AnimeStream di cPanel tanpa SSH/VPS.

## 0. Prasyarat
- PHP 8.2 atau lebih tinggi (atur di MultiPHP Manager).
- MySQL 5.7+ / MariaDB 10.3+.
- Ekstensi PHP yang diaktifkan: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`, `gd`.
- `allow_url_fopen=On` (opsional, untuk Jikan import).
- Disk minimal 500MB.

## 1. Upload Project

1. Compress folder project (kecuali `node_modules`, `vendor` opsional jika sudah upload composer di server).
2. Login ke cPanel → **File Manager**.
3. Upload `animestream.zip` ke home directory (mis. `/home/cpaneluser/`).
4. Klik kanan → **Extract** menjadi folder `animestream/`. Folder ini **harus berada di luar** `public_html`.

## 2. Map Public Folder

Pilih salah satu metode:

### A. Symbolic Link (terminal cPanel, lebih bersih)
```
ln -s /home/cpaneluser/animestream/public /home/cpaneluser/public_html
```

### B. Pindahkan Isi Folder `public/`
1. Pindah semua file & folder dari `animestream/public/` ke `public_html/`.
2. Edit `public_html/index.php`:
   ```php
   // dari:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   
   // menjadi:
   require __DIR__.'/../animestream/vendor/autoload.php';
   $app = require_once __DIR__.'/../animestream/bootstrap/app.php';
   ```

## 3. Install Composer Dependencies

### Opsi A — sudah punya `vendor/` (di-upload bareng ZIP)
Tidak perlu apa-apa.

### Opsi B — install via "Terminal" cPanel
```
cd ~/animestream
composer install --no-dev --optimize-autoloader
```

### Opsi C — via SSH (jika tersedia)
Sama dengan B.

> Jika hosting tidak punya Composer, upload manual folder `vendor/` dari lokal.

## 4. Buat Database

1. cPanel → **MySQL Databases** → buat database baru `cpaneluser_anime`.
2. Buat user MySQL → assign user ke database dengan **ALL PRIVILEGES**.
3. cPanel → **phpMyAdmin** → pilih database → **Import** → upload `database/anime-stream.sql`.

> Jika tidak mau import SQL, jalankan `php artisan migrate --seed` lewat Terminal cPanel.

## 5. Konfigurasi `.env`

```
cd ~/animestream
cp .env.example .env
```

Edit `.env`:
- `APP_URL=https://yourdomain.com`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai cPanel.
- Mail SMTP (opsional).
- Payment gateway keys (opsional, isi yang dipakai saja).

## 6. Generate Key & Optimize

Via Terminal cPanel:
```
cd ~/animestream
php artisan key:generate
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> Jika tidak ada Terminal, gunakan **"Setup Script"** trick:
> Buat file `~/animestream/public/_setup.php` berisi:
> ```php
> <?php require __DIR__.'/../vendor/autoload.php';
> $app = require __DIR__.'/../bootstrap/app.php';
> $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
> $kernel->call('key:generate'); echo "key ok<br>";
> $kernel->call('storage:link'); echo "storage ok<br>";
> $kernel->call('config:cache'); echo "config ok<br>";
> $kernel->call('migrate', ['--force' => true]); echo "migrate ok<br>";
> $kernel->call('db:seed', ['--force' => true]); echo "seed ok<br>";
> ```
> Akses `https://yourdomain.com/_setup.php` sekali, lalu **HAPUS** file tsb.

## 7. Permission

```
chmod -R 775 storage bootstrap/cache
```

## 8. Cronjob

Lihat **CRONJOB.md** untuk scheduler & Jikan scraping.

## 9. Setup Storage Public

Pastikan `storage/app/public` ter-link ke `public/storage` (sudah di-handle `php artisan storage:link`).
Untuk hosting yang tidak support symlink, copy manual folder `storage/app/public/*` ke `public_html/storage/`.

## 10. Selesai

Buka `https://yourdomain.com`. Login admin via `https://yourdomain.com/admin` dengan kredensial seed default — **segera ubah password** di profil admin.

---

## Troubleshooting

**500 Internal Server Error**
- Cek `~/animestream/storage/logs/laravel.log`.
- Pastikan PHP version 8.2+.
- Pastikan permission `storage/` & `bootstrap/cache/` 775.

**Mixed-content (gambar tidak muncul)**
- Set `APP_URL` ke `https://...` (bukan http).
- `php artisan config:clear`.

**Tidak bisa login / CSRF**
- Hapus folder `storage/framework/sessions/*` lalu refresh.

**Upload image gagal**
- Cek `upload_max_filesize` & `post_max_size` di MultiPHP INI Editor.

**Webhook payment tidak terpanggil**
- Pastikan webhook URL di dashboard gateway = `https://yourdomain.com/payment/webhook/{midtrans|stripe|paypal|xendit}` (POST).
