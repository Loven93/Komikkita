# KomikKita — Panduan Pemasangan Langkah demi Langkah

Paket ini adalah **overlay**: berisi hanya file milik KomikKita (migrasi, model, service, controller, view, rute).
Kamu menempelkannya ke proyek Laravel 13 baru. Kode sudah lolos `php -l` dan logika inti lulus 11 uji PHP murni,
tetapi **belum pernah dijalankan di dalam Laravel** (lingkungan pembuatnya tidak bisa mengunduh Composer package).
Jalankan langkah 7 untuk memastikan semuanya benar di komputermu.

## Langkah 1 — Siapkan lingkungan (Laragon)
1. Pastikan PHP >= 8.3, Composer, dan PostgreSQL aktif (Laragon > Start All).
2. Aktifkan ekstensi `pdo_pgsql` dan `pgsql` di php.ini (Laragon: Menu > PHP > Extensions).
3. Buat database kosong bernama `komikkita` (pgAdmin atau `createdb komikkita`).

## Langkah 2 — Buat proyek Laravel
```
composer create-project laravel/laravel komikkita
cd komikkita
```

## Langkah 3 — Tempel file paket ini
Salin isi folder paket (app, config, database, resources, routes, tests) ke dalam proyek, **timpa jika ditanya**
(yang tertimpa hanya `routes/web.php` dan `database/seeders/DatabaseSeeder.php`).

## Langkah 4 — Atur konfigurasi
1. Buka `bootstrap_snippets/env_tambahan.txt`, salin isinya ke `.env` (ganti password PostgreSQL).
2. Buka `bootstrap_snippets/bootstrap_app.txt`, tambahkan satu baris ke `bootstrap/app.php`
   di dalam `->withMiddleware(...)`. Ini membebaskan `/webhook/*` dari CSRF.
3. Buka `bootstrap_snippets/routes_console.txt`, tempel ke bagian bawah `routes/console.php`
   (menjadwalkan `komikkita:expire` tiap menit).

## Langkah 5 — Bangun database
```
php artisan migrate
php artisan db:seed
php artisan storage:link
```
Seeder membuat 4 paket (Rp 1.200 / 8.000 / 36.000 / 360.000), tiga komik contoh, dan admin
`admin@komikkita.test` / `password`.

## Langkah 6 — Jalankan
```
php artisan serve
php artisan schedule:work      # terminal kedua: menjalankan kedaluwarsa otomatis
```
Buka http://127.0.0.1:8000.

## Langkah 7 — Uji alur utama (mode demo, tanpa Xendit)
Dengan `PAYMENT_DRIVER=fake`:
1. Daftar akun baru (role Free). Buka komik, baca chapter: **iklan tampil** (KF-02).
2. Menu Paket Pro > Pilih > coba "Buat tagihan" tanpa memilih metode: muncul pesan wajib (KF-04).
3. Pilih VA (BCA) atau QRIS > halaman instruksi tampil nomor VA / kode QR (KF-05).
4. Klik "Simulasikan pembayaran": status berubah jadi berhasil, badge menjadi PRO, iklan hilang (KF-06, KF-07).
5. Profil menampilkan masa berlaku dan riwayat (KF-08).
6. Masuk sebagai admin: dasbor, kelola komik/chapter/paket, daftar transaksi dengan filter status (KF-10).
7. Uji kedaluwarsa (KF-09): ubah `end_date` langganan jadi masa lalu lewat pgAdmin lalu `php artisan komikkita:expire`.
   Role kembali Free dan transaksi pending yang lewat `expired_at` menjadi `expire`.

## Langkah 8 — Uji keamanan webhook (Black Box Testing, Tabel 2.1)
Isi `XENDIT_CALLBACK_TOKEN=rahasia123` di `.env`, lalu (ganti KK-... dengan order_id dari halaman profil):
```
# Token valid -> {"status":"activated"}
curl -X POST http://127.0.0.1:8000/webhook/xendit -H "x-callback-token: rahasia123" -H "webhook-id: w1" \
  -H "Content-Type: application/json" -d '{"payment_id":"p1","external_id":"KK-...","amount":8000}'

# Kirim ulang (idempotensi) -> {"status":"duplicate"}, masa berlaku TIDAK bertambah
# (ulangi perintah yang sama persis)

# Token palsu -> HTTP 401, tercatat di webhook_logs dengan token_valid = false
curl -i -X POST http://127.0.0.1:8000/webhook/xendit -H "x-callback-token: salah" \
  -H "Content-Type: application/json" -d '{"payment_id":"p2","external_id":"KK-...","amount":8000}'
```
Uji juga nominal berbeda (`"amount":1`): hasilnya `amount_mismatch`, transaksi tetap pending.

## Langkah 9 — Beralih ke Xendit sandbox (opsional, setelah demo jalan)
1. Daftar akun Xendit, ambil Secret Key mode Test dan atur Callback Token di Dashboard.
2. Jalankan tunnel (mis. `ngrok http 8000`), isi `KOMIKKITA_PUBLIC_URL` dengan URL publiknya.
3. Di Dashboard > Webhooks, arahkan callback VA dan QRIS ke `https://URL-PUBLIK/webhook/xendit`.
4. Ubah `.env`: `PAYMENT_DRIVER=xendit`, isi `XENDIT_SECRET_KEY` dan `XENDIT_CALLBACK_TOKEN`, lalu `php artisan config:clear`.
5. **Penting:** `XenditGateway` memakai endpoint per-kanal (Fixed VA dan QR Codes). Dokumentasi Xendit menyebutnya
   jalur *legacy* dan mengarahkan integrasi baru ke Payments API v3 (`POST /v3/payment_requests`).
   Cocokkan nama field dan bentuk payload webhook dengan akunmu; hanya `XenditGateway.php` dan
   `WebhookProcessor::isPaidEvent/orderIdFrom` yang mungkin perlu disesuaikan.

## Peta file terhadap laporan (Bab 3)
| Bab 3 | File |
|---|---|
| Tabel 3.6–3.13 (kamus data) | `database/migrations/*`, `app/Models/*` |
| `PaymentService`, `SubscriptionService` (Gambar 3.1) | `app/Services/*` |
| `WebhookController` + `webhook_logs` | `app/Http/Controllers/WebhookController.php` |
| Aturan bisnis 1–5 (3.3.8) | `SubscriptionPeriod`, `SubscriptionService::activate/expireDue` |
| Scheduler | `app/Console/Commands/ExpireCommand.php` |
| Tabel 3.14 (14 layar) | `resources/views/*` |

## Uji otomatis
`php tests/run_logic.php` (PHP murni) atau `php artisan test` (membutuhkan PHPUnit bawaan Laravel).

## Tambahan v2 — desain katalog baru
Setelah menimpa file, jalankan `php artisan migrate` (migrasi 000007: kolom `comics.rating` dan tabel `comic_views`).
Untuk memuat ulang data contoh yang sudah ada: `php artisan migrate:fresh --seed`.
Tab Rank memakai jumlah pembukaan chapter (`comic_views`) dalam 1 hari, 7 hari, atau seluruh waktu.
