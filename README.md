# KomikKita

Web pembaca komik (manga, manhwa, manhua) dengan langganan **Pro bebas iklan**. Pembayaran memakai
**Virtual Account** dan **QRIS** lewat Xendit, dan status Pro aktif otomatis setelah _webhook_ pembayaran diterima.

Proyek praktikum Rekayasa Perangkat Lunak, Teknik Informatika, Universitas PGRI Delta Sidoarjo.
Dikembangkan dengan metode Waterfall.

## Fitur

| Untuk         | Fitur                                                                                                         |
| ------------- | ------------------------------------------------------------------------------------------------------------- |
| Pembaca       | Katalog dan pencarian komik, filter tipe, tab Rekomendasi dan Rank (harian, mingguan, all time), halaman baca |
| Pengguna Free | Registrasi, membaca dengan iklan simulasi                                                                     |
| Pengguna Pro  | Membaca tanpa iklan, status dan riwayat langganan di profil                                                   |
| Pembayaran    | 4 paket (Harian, Mingguan, Bulanan, Tahunan), checkout VA bank atau QRIS, status diperbarui otomatis          |
| Administrator | Dasbor, kelola komik dan chapter, kelola paket, pantau transaksi dengan filter status                         |
| Sistem        | Webhook terverifikasi token, anti-kirim-ganda (idempoten), kedaluwarsa langganan otomatis lewat scheduler     |

## Teknologi

Laravel 13 (PHP 8.3+), PostgreSQL, Blade, Bootstrap 5, Xendit (mode sandbox).

## Paket langganan

| Paket    | Harga      | Durasi   |
| -------- | ---------- | -------- |
| Harian   | Rp 1.200   | 1 hari   |
| Mingguan | Rp 8.000   | 7 hari   |
| Bulanan  | Rp 36.000  | 30 hari  |
| Tahunan  | Rp 360.000 | 365 hari |

---

## Cara memasang (dari nol)

### Prasyarat

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_pgsql` dan `pgsql` aktif
- Composer
- PostgreSQL
- Git

Memakai Laragon? Jalankan **Start All**, lalu aktifkan ekstensi lewat menu PHP → Extensions.

### Langkah 1: Ambil kode

```bash
git clone https://github.com/Loven93/Komikkita.git
cd Komikkita
```

### Langkah 2: Pasang dependensi

```bash
composer install
```

### Langkah 3: Siapkan file `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows (CMD) pakai `copy .env.example .env`.

### Langkah 4: Buat database

Buat database kosong bernama `komikkita` lewat pgAdmin, atau:

```bash
createdb -U postgres komikkita
```

### Langkah 5: Isi konfigurasi `.env`

Buka `.env`, lalu atur bagian berikut:

```dotenv
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=komikkita
DB_USERNAME=postgres
DB_PASSWORD=isi_password_postgres_kamu

# 'fake' = simulator pembayaran lokal (untuk demo), 'xendit' = API Xendit sandbox
PAYMENT_DRIVER=fake
PAYMENT_TTL_MINUTES=60
KOMIKKITA_PUBLIC_URL=http://127.0.0.1:8000
XENDIT_SECRET_KEY=
XENDIT_CALLBACK_TOKEN=rahasia123
```

Nama database di `DB_DATABASE` harus sama persis dengan yang kamu buat (PostgreSQL membedakan huruf besar dan kecil bila dibuat dengan tanda kutip).

### Langkah 6: Bangun database dan data contoh

```bash
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat 4 paket, 6 komik contoh, dan satu akun administrator.

### Langkah 7: Jalankan aplikasi

Buka **dua terminal**.

Terminal 1, server web:

```bash
php artisan serve
```

Terminal 2, penjadwal (menurunkan Pro yang sudah habis dan menandai transaksi kedaluwarsa):

```bash
php artisan schedule:work
```

Buka http://127.0.0.1:8000.

---

## Akun bawaan

| Peran         | Email                  | Kata sandi |
| ------------- | ---------------------- | ---------- |
| Administrator | `admin@komikkita.test` | `password` |

Ganti kata sandi ini sebelum aplikasi diperlihatkan ke orang lain.
Pendaftaran lewat halaman Daftar selalu menghasilkan akun Free. Untuk menjadikan akun lain admin:

```bash
php artisan tinker
```

```php
\App\Models\User::where('email','emailkamu@contoh.com')->update(['is_admin'=>true]);
```

---

## Cara mencoba alur utama (mode demo)

Dengan `PAYMENT_DRIVER=fake`, seluruh alur bisa dicoba tanpa Xendit.

1. Daftar akun baru (Free), buka satu komik, lalu baca chapter. **Iklan tampil.**
2. Buka **Premium**, pilih satu paket, lalu klik "Buat tagihan" tanpa memilih metode. Muncul pesan wajib pilih metode.
3. Pilih **Virtual Account** (pilih bank) atau **QRIS**. Halaman instruksi menampilkan nomor VA atau kode QR.
4. Klik **Simulasikan pembayaran (mode demo)**. Halaman berubah menjadi "Pembayaran berhasil", akun menjadi **PRO**.
5. Baca chapter lagi. **Iklan hilang.** Cek menu Profil untuk masa berlaku dan riwayat.
6. Masuk sebagai admin, lalu coba dasbor, kelola komik, kelola paket, dan daftar transaksi.
7. Uji kedaluwarsa: ubah `end_date` langganan ke masa lalu di pgAdmin, lalu jalankan `php artisan komikkita:expire`. Role kembali Free.

## Menguji keamanan webhook

Pastikan `XENDIT_CALLBACK_TOKEN=rahasia123` di `.env`, lalu `php artisan config:clear`.
Ganti `KK-...` dengan order_id transaksi pending (lihat di Profil).

```bash
# Token valid -> {"status":"activated"}
curl -X POST http://127.0.0.1:8000/webhook/xendit \
  -H "x-callback-token: rahasia123" -H "webhook-id: w1" -H "Content-Type: application/json" \
  -d '{"payment_id":"p1","external_id":"KK-...","amount":8000}'
```

| Uji             | Cara                      | Hasil yang benar                                                  |
| --------------- | ------------------------- | ----------------------------------------------------------------- |
| Token valid     | perintah di atas          | `activated`, akun menjadi Pro                                     |
| Kirim ulang     | ulangi perintah yang sama | `duplicate`, masa berlaku tidak bertambah                         |
| Token palsu     | ganti token jadi `salah`  | HTTP 401, tercatat di `webhook_logs` dengan `token_valid = false` |
| Nominal berbeda | ganti `"amount":1`        | `amount_mismatch`, transaksi tetap pending                        |

---

## Memakai Xendit sandbox (opsional)

1. Daftar di Xendit dan ambil **Secret Key** mode Test. Atur **Callback Token** di Dashboard.
2. Jalankan tunnel agar Xendit bisa menjangkau komputermu, misalnya `ngrok http 8000`.
3. Isi `KOMIKKITA_PUBLIC_URL` dengan URL publik dari tunnel.
4. Di Dashboard Xendit, arahkan callback VA dan QRIS ke `https://URL-PUBLIK/webhook/xendit`.
5. Ubah `.env`:
    ```dotenv
    PAYMENT_DRIVER=xendit
    XENDIT_SECRET_KEY=xnd_development_...
    XENDIT_CALLBACK_TOKEN=token_yang_sama_dengan_di_dashboard
    ```
6. Jalankan `php artisan config:clear`.

Catatan: `app/Services/Gateways/XenditGateway.php` memakai endpoint per-kanal (Fixed VA dan QR Codes).
Xendit menyebutnya jalur _legacy_ dan mengarahkan integrasi baru ke Payments API v3.
Cocokkan nama field dan bentuk payload webhook dengan akun sandbox kamu.

---

## Masalah umum

| Gejala                                         | Penyebab dan solusi                                                                                                                              |
| ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `could not find driver`                        | Ekstensi `pdo_pgsql` belum aktif di `php.ini`. Aktifkan lalu restart server.                                                                     |
| `password authentication failed`               | `DB_PASSWORD` di `.env` salah.                                                                                                                   |
| `database "..." does not exist`                | Nama di `DB_DATABASE` tidak sama persis dengan database yang dibuat.                                                                             |
| Gambar sampul atau halaman tidak muncul        | Jalankan `php artisan storage:link`.                                                                                                             |
| Webhook ditolak `419`                          | Baris `$middleware->validateCsrfTokens(except: ['webhook/*']);` belum ada di `bootstrap/app.php`.                                                |
| Jam di layar selisih 7 jam                     | `APP_TIMEZONE=Asia/Jakarta` belum ada di `.env`. Jalankan `php artisan config:clear`.                                                            |
| Pro tidak turun setelah masa habis             | `php artisan schedule:work` belum berjalan. Benefit iklan tetap berhenti tepat di `end_date`, tetapi kolom role baru turun saat scheduler jalan. |
| Setelah `migrate:fresh` tidak bisa login admin | `migrate:fresh` menghapus semua data. Jalankan `php artisan db:seed`.                                                                            |
| Perubahan `.env` tidak terbaca                 | Jalankan `php artisan config:clear`.                                                                                                             |

## Struktur penting

```
app/Services/PaymentService.php        membuat transaksi dan kode bayar
app/Services/SubscriptionService.php   aktivasi Pro, perpanjangan, kedaluwarsa
app/Services/WebhookProcessor.php      membaca dan memproses isi webhook
app/Services/Gateways/                 FakeGateway (demo) dan XenditGateway
app/Http/Controllers/WebhookController.php   verifikasi token dan pencatatan log
app/Console/Commands/ExpireCommand.php       perintah komikkita:expire
database/migrations/                   struktur tabel (PostgreSQL)
resources/views/                       tampilan Blade
routes/web.php                         seluruh rute
config/komikkita.php                   pengaturan pembayaran
```

## Pengujian

```bash
php tests/run_logic.php      # uji logika perpanjangan dan parsing webhook (PHP murni)
php artisan test             # uji bawaan Laravel
```

## Di luar cakupan

Pengembalian dana (_refund_), reset kata sandi, dan verifikasi email belum tersedia pada versi praktikum ini.
