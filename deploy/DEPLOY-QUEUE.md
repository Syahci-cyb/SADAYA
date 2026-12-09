# Queue Worker - Notifikasi Telegram Donasi

Notifikasi donasi ke bot Telegram dikirim lewat **Laravel job antrian**
(`SendTelegramNotification`, dipicu di `DonasiController.php:106`).

## Kenapa di hosting tidak muncul notif?

- Di `.env` lokal pakai `QUEUE_CONNECTION=sync` → job langsung dieksekusi.
- Di hosting (kebanyakan) `QUEUE_CONNECTION=database` → job masuk tabel `jobs` dan
  **hanya diproses jika ada queue worker yang berjalan**. Tanpa worker, notif menumpuk & tak pernah terkirim.

## Solusi untuk SKALA BESAR & SIMPLE

### Opsi A — Supervisor (VPS / Cloud, paling direkomendasikan)
Worker jalan 24/7, multi-proses, auto-restart.

1. Set di `.env` hosting: `QUEUE_CONNECTION=database`
2. Salin `deploy/supervisor/mpsi-worker.conf` → `/etc/supervisor/conf.d/`
3. Jalankan:
   ```
   sudo supervisorctl reread
   sudo supervisorctl update
   sudo supervisorctl status
   ```
4. Naikkan `numprocs` sesuai kemampuan CPU untuk skala besar.

### Opsi B — Cron tiap menit (shared hosting / cPanel, tanpa Supervisor)
Buat **Cron Job** tiap 1 menit:
```
* * * * * php /home/USERNAME/public_html/artisan queue:work --once --sleep=3 --tries=3 --timeout=60 >> /dev/null 2>&1
```
(Contoh siap pakai di `deploy/cron/queue-worker.cron`)

## Cek dulu di hosting
```bash
# Pastikan token & chat ID ada
grep -E "TELEGRAM_BOT_TOKEN|TELEGRAM_CHAT_ID|QUEUE_CONNECTION" .env

# Tabel jobs ada (jalankan sekali)
php artisan migrate

# Setelah ubah .env
php artisan config:clear

# Cek apakah job tertumpuk (tanda worker mati)
mysql -e "SELECT COUNT(*) FROM jobs;" donasi_mps
```
