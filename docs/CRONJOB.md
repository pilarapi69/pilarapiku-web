# Cronjob Setup (cPanel)

AnimeStream menggunakan Laravel Scheduler untuk Jikan auto-import dan cleanup transaksi. Cukup pasang **1 cron** yang memanggil `schedule:run` setiap menit.

## 1. Cara Termudah — Laravel Scheduler

cPanel → **Cron Jobs** → **Add New Cron Job**

| Common Settings | Value           |
|-----------------|-----------------|
| Common          | `Once Per Minute (* * * * *)` |
| Command         | `cd /home/cpaneluser/animestream && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1` |

> Ganti `cpaneluser` dengan username cPanel kamu. Path PHP bisa berbeda — cek di **PHP Version Selector** atau `which php`.

Yang akan dijalankan otomatis (lihat `routes/console.php`):
- `jikan:import-season` — setiap hari 03:00.
- `jikan:update-ongoing` — setiap 6 jam.
- `app:cleanup-transactions` — setiap hari (hapus transaksi pending > 24 jam).

---

## 2. Manual Cron (alternatif)

Jika hosting tidak izinkan symlink `schedule:run`:

| Schedule           | Command                                                                                       |
|--------------------|-----------------------------------------------------------------------------------------------|
| `0 3 * * *`        | `cd /home/cpaneluser/animestream && php artisan jikan:import-season >> storage/logs/cron.log 2>&1` |
| `0 */6 * * *`      | `cd /home/cpaneluser/animestream && php artisan jikan:update-ongoing >> storage/logs/cron.log 2>&1` |
| `0 0 * * *`        | `cd /home/cpaneluser/animestream && php artisan app:cleanup-transactions >> storage/logs/cron.log 2>&1` |

---

## 3. Tips

- Set MAILTO=`` (kosong) di cPanel agar tidak spam email tiap menit.
- Jika `jikan:import-season` terlalu lama, ganti dengan `jikan:import-top --pages=1`.
- Pastikan file `storage/logs/cron.log` writable.

## 4. Manual Trigger via Browser (tanpa cron)

Bila hosting tidak support cron, panggil endpoint pseudo-cron berikut tiap kunjungan admin:
```
GET /admin → controller akan otomatis trigger Jikan refresh jika cache > 6 jam.
```
(Atau gunakan service eksternal seperti cron-job.org untuk hit URL admin scheduler.)

## 5. Verifikasi

```
cd ~/animestream
php artisan schedule:list
```

Output diharapkan:
```
0 3 * * *      php artisan jikan:import-season   Next Due: Tomorrow at 03:00
0 */6 * * *    php artisan jikan:update-ongoing  ...
0 0 * * *      php artisan app:cleanup-transactions ...
```
