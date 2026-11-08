# SILAGO — Web & API

Backend **Laravel 12** + **panel admin Blade** untuk aplikasi marketplace kampus **SILAGO**. Aplikasi mobile Flutter (`silago-mobile`) memakai REST API dari project ini.

## Gambaran Sistem

Repository ini menjadi pusat data dan aturan bisnis SILAGO. Aplikasi mobile mengirim request ke `/api/v1`; panel admin web memakai route `/admin` dan session Laravel. Controller menerima request, Form Request memvalidasi input, service menangani aturan bisnis lintas model, Eloquent membaca/menulis database, lalu API Resource membentuk JSON untuk klien.

```mermaid
flowchart LR
  Mobile[Flutter mobile] -->|Bearer token / JSON / multipart| Routes[API /api/v1]
  Admin[Browser admin] -->|Session web| Web[Route /admin]
  Routes --> Middleware[Sanctum + user.active]
  Web --> AdminAuth[Session authentication]
  Middleware --> Controllers[API controllers]
  AdminAuth --> AdminControllers[Admin controllers]
  Controllers --> Services[Domain services]
  AdminControllers --> Services
  Services --> Models[Eloquent models]
  Models --> DB[(MySQL lokal / PostgreSQL produksi)]
  Controllers --> Resources[API Resources]
  Resources --> Mobile
  Services --> Storage[Filesystem gambar]
  Services --> Notify[In-app notifications / FCM]
```

API membatasi fitur berdasarkan sesi dan peserta resource. Route API privat dikelompokkan di belakang `auth:sanctum` serta `user.active`; controller percakapan/deal juga memeriksa keterlibatan pengguna pada objek terkait. Panel admin memakai session web. Endpoint internal purge memakai secret konfigurasi dan dipanggil oleh scheduler/cron.

---

## Tech Stack

| Komponen | Teknologi / Versi |
|---|---|
| Bahasa | PHP **8.4+** (composer.json menulis `^8.2`, tetapi `composer.lock` menuntut `>= 8.4.1`) |
| Framework | **Laravel 12** (`laravel/framework ^12.0`) |
| Autentikasi API | **Laravel Sanctum 4** (Bearer token) + **Laravel Socialite** (Google OAuth) |
| Push notification | **kreait/laravel-firebase ^7.2** (FCM) |
| Manipulasi gambar | **intervention/image** (thumbnail chat, foto produk) |
| Panel admin | Blade + **Tailwind CSS** (CDN) + **Alpine.js 3** (CDN) + **Chart.js** (CDN) |
| Build tooling | **Vite 6** + **Tailwind CSS 4** (`resources/css/app.css`, `resources/js/app.js`) |
| Database dev | **MySQL 8** (Laragon, `DB_DATABASE=silago`) |
| Database produksi | **PostgreSQL** (Render — `render-start.sh` memaksa `DB_CONNECTION=pgsql`) |
| Web server produksi | Apache (`php:8.4-apache`) di Render |
| Testing | PHPUnit 11 + Laravel Pint |

> Catatan: kode mendukung **MySQL dan PostgreSQL**. Migrasi memiliki cabang khusus `pgsql` untuk perubahan kolom enum. SQLite hanya fallback bawaan `config/database.php` dan **tidak dipakai**.

---

## Database

### Lokal (Laragon)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=silago
DB_USERNAME=root
DB_PASSWORD=
```

### Produksi (Render)
`render-start.sh` otomatis mendeteksi `DATABASE_URL` dan mengeset `DB_CONNECTION=pgsql`, `DB_PORT=5432`.

### Tabel (migrasi)

| Tabel | Fungsi |
|---|---|
| `users` | Akun (role `user`/`admin`, status, `google_id`, `avatar`, `phone`, `show_phone`, `fcm_token`, suspend) |
| `password_reset_tokens` | Token reset password |
| `sessions` | Sesi admin web |
| `cache`, `cache_locks` | Cache driver database |
| `jobs`, `job_batches`, `failed_jobs` | Queue database |
| `personal_access_tokens` | Token Sanctum |
| `categories` | Kategori produk (`name`, `slug`, `icon`) |
| `products` | Barang (`condition`, `specification`, `completeness`, `sell_reason`, `price`, `status`, `verification_status`, `scan_result`, `scan_note`, `expires_at`, soft delete) |
| `product_images` | Foto produk (`image_path`, `sort_order`) |
| `favorites` | Produk favorit (unik per user+product) |
| `cod_points` | Titik COD (`name`, `address`, `lat`, `lng`, `is_active`) |
| `conversations` | Chat (`product_id`, `buyer_id`, `seller_id`, `type` = `chat`/`transaction`) |
| `messages` | Pesan (`type` = `text`/`offer`/`image`/`location`/`system`, `offer_price`, `offer_status`, `parent_offer_id`, `reply_to_id`, koordinat, gambar, `read_at`, soft delete) |
| `marketplace_deals` | Negosiasi & transaksi (`status` = `negotiating`/`agreed`/`completed`/`cancelled`, `agreed_price`, `current_offer_price`, flag persetujuan, token/code QR, data penyelesaian) |
| `reviews` | Ulasan pembeli (`rating`, `comment`, unik per deal+reviewer) |
| `reports` | Laporan pelanggaran (`reason`, `status` = `pending`/`resolved`/`dismissed`, `admin_note`, `reviewed_by`) |
| `notifications` | Notifikasi in-app (`type`, `reference_id`, `data`, `is_read`) |
| `admin_audit_logs` | Jejak aksi admin (`category`, `action`, `target`, `note`, `meta`) |
| `settings` | Key-value pengaturan (`app_name`, `max_photos`, `listing_active_days`, `banned_words*`, dll.) |
| `announcements` | Pengumuman (audience, jadwal kirim) |
| `conversation_presence` | Status online per percakapan (`last_seen_at`) |

### Nilai status penting
- `products.status`: termasuk `available`, `reserved`, `sold`, `inactive`, dan status arsip yang dipakai lifecycle job
- `products.verification_status`: `pending`, `verified`, `rejected`
- `messages.offer_status`: `pending`, `accepted`, `rejected`, `countered`, `withdrawn`
- `marketplace_deals.status`: `negotiating`, `agreed`, `completed`, `cancelled`
- `reports.status`: `pending`, `resolved`, `dismissed`

---

## Fitur

- **Autentikasi**: register/login email, Google OAuth (domain `@mhs.polines.ac.id`), verifikasi email/OTP, forgot/reset password, logout, token Sanctum.
- **Profil**: edit profil, foto, NIM, nomor WhatsApp opsional + kontrol visibilitas, ringkasan statistik, daftar ulasan.
- **Marketplace**: katalog + filter/pencarian, detail produk, tambah/edit/hapus produk, perpanjang (`renew`), ubah status, favorit, lapor produk.
- **Verifikasi & moderasi konten**: `ContentScanner` mencocokkan nama/deskripsi dengan daftar kata terlarang → `scan_result` = `safe`/`flagged` + `scan_note`.
- **Chat**: teks, gambar (thumbnail), lokasi, balas pesan (`reply_to_id`), hapus pesan (soft delete "untuk semua"), presence, mark read, unread count.
- **Negosiasi**: penawaran (`offer`), counter offer, terima/tolak/tarik, aturan satu offer pending per percakapan, deal otomatis saat diterima.
- **Transaksi**: QR completion dua arah, batalkan, nego ulang, ulasan, lapor transaksi.
- **Notifikasi**: in-app + push FCM (opsional), purge internal via secret token.
- **Panel admin**: dashboard, verifikasi barang, laporan, pengguna, stok barang, transaksi, kategori, titik COD, audit log, pengaturan.

## Alur dan Logika Bisnis

### Registrasi, autentikasi, dan sesi

- Registrasi memvalidasi atribut pengguna, menyimpan password dalam bentuk hash, lalu membuat kode verifikasi email yang berlaku terbatas.
- Login email/password dan Google menghasilkan token Sanctum untuk klien mobile. API juga memiliki endpoint verifikasi email/OTP dan reset password; tiap endpoint adalah langkah terpisah dan klien menggunakan alur yang dipanggil oleh versi aplikasinya.
- Request privat harus membawa token Bearer. Middleware `user.active` menolak akun suspended dan mencabut token yang sedang digunakan.
- Logout menghapus token Sanctum aktif dan melepas token FCM yang terdaftar pada akun.

### Produk dan moderasi

1. Pengguna membuat listing dengan kategori, harga, kondisi, deskripsi, dan foto. `StoreProductRequest` memvalidasi isi dan batas upload.
2. Backend menetapkan pemilik dari pengguna yang terautentikasi, menyimpan foto, dan menjalankan `ContentScanner` terhadap nama/deskripsi menggunakan daftar kata terlarang dari pengaturan.
3. Listing baru menunggu pemeriksaan admin. Admin dapat menyetujui atau menolak; hanya listing yang memenuhi status publikasi yang dapat ditawarkan.
4. Pemilik dapat mengubah, mengarsipkan, menghapus secara soft-delete, atau menandai barang terjual sesuai lifecycle deal. Produk dengan deal aktif dibatasi dari perubahan yang akan merusak transaksi.
5. Job terjadwal mengarsipkan listing yang melewati `expires_at`.

### Chat dan negosiasi

Percakapan menghubungkan satu listing dengan pembeli dan penjual. API memeriksa bahwa pengguna adalah salah satu peserta sebelum membaca atau mengubah pesan. Pesan mendukung teks, gambar, lokasi, balasan, dan penawaran; penghapusan pesan memakai soft delete agar placeholder riwayat tetap dapat ditampilkan.

Aturan penawaran utama berada di `OfferService`:

- Hanya satu penawaran `pending` pada percakapan pada satu waktu.
- Pembeli memulai ronde penawaran; pihak lain dapat membalas sebagai counter-offer.
- Penawaran dan perubahan status dijalankan dalam transaksi database dengan row lock untuk mencegah dua aksi bersamaan merusak state.
- Penawaran pertama membuka deal `negotiating`; percakapan lalu diklasifikasikan sebagai percakapan transaksi.

### Deal dan penyelesaian transaksi

Secara umum deal bergerak dari `negotiating` ke `agreed`, kemudian `completed` atau `cancelled`. Saat penawaran diterima, backend memperbarui deal dan menahan status produk. Pembatalan deal yang disetujui dapat mengembalikan produk ke katalog. Penyelesaian oleh pembeli memeriksa token QR/kode, status deal, kedaluwarsa, serta batas percobaan; setelah berhasil produk ditandai `sold`, data waktu/lokasi disimpan, dan kedua pihak menerima notifikasi. Operasi kritis memakai transaksi dan lock database.

Ulasan dikaitkan dengan deal yang selesai, sementara laporan dapat ditautkan ke produk, pengguna, atau transaksi. Panel admin memproses verifikasi, laporan, pengguna, listing, dan sengketa serta menyimpan jejak aksi administratif.

### Notifikasi dan pekerjaan terjadwal

Notifikasi in-app disimpan per pengguna dan dapat ditandai dibaca. Pengiriman push opsional memakai Firebase Cloud Messaging. Job/command Laravel membersihkan notifikasi lama, mengarsipkan listing kedaluwarsa, mengirim pengingat deal/ulasan, dan membersihkan percakapan biasa yang tidak aktif sesuai aturan purge. Percakapan yang sudah masuk alur transaksi dipertahankan untuk menjaga riwayat deal.

## File, Media, dan Data Pengguna

- Foto produk, profil, dan lampiran chat disimpan melalui filesystem Laravel; metadata/path yang diperlukan tetap terhubung ke model dan tabel terkait.
- Route `/storage/{path}` melayani file dari disk `public` tanpa sesi pengguna. Karena itu URL media yang diketahui dapat diakses langsung; desain ini cocok untuk media publik, tetapi jangan menganggap path gambar chat sebagai kontrol akses privat.
- Backend menyediakan pilihan visibilitas nomor telepon; `UserResource` hanya mengirim nomor kepada pemilik profil atau ketika pemilik mengaktifkan tampilkan nomor.
- Data akun, pesan, lokasi, laporan, transaksi, token perangkat, dan jejak admin disimpan pada database sesuai model masing-masing. `.env` menyimpan konfigurasi environment dan tidak boleh dimasukkan ke Git.

---

## Struktur Penting

```
app/
├── Http/Controllers/Api/V1/    # REST API mobile
├── Http/Controllers/Admin/     # Panel admin web
├── Http/Resources/             # API Resource (Product, Deal, Message, dll.)
├── Http/Requests/Api/          # Validasi request API
├── Models/                     # Eloquent model
└── Services/                   # OfferService, DealService, ContentScanner,
                                # ProductLifecycleService, NotificationService,
                                # OtpService, GoogleAuthService, SettingService,
                                # AuditLogService, ChatPurgeService
database/
├── migrations/                 # Skema + data migration
├── seeders/                    # CategorySeeder, SettingSeeder, AdminSeeder
└── factories/
resources/views/admin/          # Blade panel admin
routes/
├── api.php                     # /api/v1/*
└── web.php                     # /admin/*
```

### Peran Direktori

| Direktori | Peran |
|---|---|
| `routes/` | Pemetaan URL API dan web ke controller |
| `app/Http/Requests/` | Validasi bentuk dan batas input |
| `app/Http/Controllers/` | Orkestrasi request API dan panel admin |
| `app/Services/` | Aturan bisnis lintas model, transaksi, notifikasi, dan lifecycle |
| `app/Models/` | Relasi, casts, dan akses data Eloquent |
| `app/Http/Resources/` | Bentuk respons JSON yang dikonsumsi mobile |
| `database/migrations/` | Skema dan perubahan data lintas versi |
| `resources/views/admin/` | Template Blade untuk panel admin |
| `app/Console/Commands/` | Tugas housekeeping dan pengingat terjadwal |

---

## Setup Lokal

Prasyarat: **PHP 8.4+**, Composer, MySQL 8, Node.js 20+ (opsional, untuk build asset).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Isi `.env`:
```env
APP_NAME=SILAGO
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=silago
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=local
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URL=http://127.0.0.1:8000/auth/google/callback

FCM_ENABLED=false
FIREBASE_PROJECT_ID=
FIREBASE_CREDENTIALS=
CHAT_PURGE_SECRET=
```

Migrasi + seed + storage link:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

Jalankan:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
API: `http://localhost:8000/api/v1` · Admin: `http://localhost:8000/admin/login`

> Laragon: pastikan vhost memakai **PHP 8.4.x** (bukan 8.3), karena dependency Composer menuntut `>= 8.4.1`.

---

## API

Base URL: `/api/v1`
Header terautentikasi: `Authorization: Bearer <token>` + `Accept: application/json`.

### Publik
| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/app-config` | Konfigurasi aplikasi |
| POST | `/auth/register` | Daftar |
| POST | `/auth/verify-email` | Verifikasi email |
| POST | `/auth/resend-verification` | Kirim ulang verifikasi |
| POST | `/auth/login` | Login email/password |
| POST | `/auth/verify-otp` | Verifikasi OTP |
| POST | `/auth/resend-otp` | Kirim ulang OTP |
| POST | `/auth/login-google` | Login Google |
| POST | `/auth/forgot-password` | Lupa password |
| POST | `/auth/reset-password` | Reset password |
| GET | `/categories` | Kategori publik |
| POST | `/internal/chat/purge` | Cron purge chat (secret) |
| POST | `/internal/notifications/purge` | Cron purge notifikasi (secret) |

### Terautentikasi (Sanctum + user aktif)
| Grup | Endpoint |
|---|---|
| Auth | `POST /auth/logout` |
| Profil | `GET/PUT /me`, `POST /me/fcm-token`, `POST /me/test-push`, `GET /me/summary`, `GET /me/reviews`, `GET /me/products`, `GET /me/favorites` |
| Telepon | `PUT /me/phone`, `POST /me/phone/visibility`, `DELETE /me/phone` |
| Produk | `GET/POST /products`, `GET/PUT/DELETE /products/{product}`, `POST /products/{product}/renew`, `POST /products/{product}/status`, `POST /products/{product}/favorite`, `POST /products/{product}/report` |
| COD | `GET /cod-points` |
| Chat | `GET /conversations`, `POST /products/{product}/conversations`, `GET /conversations/unread-count`, `POST /conversations/read-all`, `POST /conversations/{c}/presence`, `GET /conversations/{c}`, `GET/POST /conversations/{c}/messages`, `DELETE /conversations/{c}/messages/{m}`, `POST /conversations/{c}/read`, `POST /conversations/{c}/offers` |
| Penawaran | `POST /offers/{offer}/accept`, `POST /offers/{offer}/reject`, `POST /offers/{offer}/cancel` |
| Transaksi | `GET /deals`, `GET /deals/{deal}`, `POST /deals/{deal}/qr`, `POST /deals/{deal}/complete`, `POST /deals/{deal}/cancel`, `POST /deals/{deal}/renegotiate`, `POST /deals/{deal}/review`, `POST /deals/{deal}/report` |
| Profil publik | `GET /users/{user}`, `GET /users/{user}/reviews`, `GET /users/{user}/products`, `POST /users/{user}/report` |
| Notifikasi | `GET /notifications`, `GET /notifications/unread-count`, `POST /notifications/{n}/read`, `POST /notifications/read-all` |

---

## Panel Admin

Route prefix `/admin`, login: `/admin/login`.

| Halaman | Fungsi |
|---|---|
| Dashboard | Statistik pengguna/barang/transaksi, laporan terbaru (10 + pagination), chart 7 hari |
| Verifikasi | Tinjau barang + **Moderasi Konten** (`safe`/`flagged`), setujui/tolak |
| Laporan | Tinjau & selesaikan/tolak laporan |
| Pengguna | Cari/filter, lihat profil, suspend/aktifkan |
| Barang | Daftar & detail barang (foto, info, riwayat) |
| Transaksi | Daftar, detail, dukungan sengketa |
| Kategori | CRUD kategori + produk per kategori |
| Titik COD | CRUD titik COD |
| Audit | Riwayat aksi admin (10 + pagination) |
| Pengaturan | Nama app, email dukungan, max foto, masa aktif listing, session timeout, kata terlarang |

> Mode maintenance sudah dihapus. Tidak ada middleware/toggle maintenance.

---

## Deployment (Render)

Repo menyertakan `Dockerfile` + `render-start.sh`:

- Build asset Vite pada stage `node:22-alpine`.
- Runtime `php:8.4-apache` + ekstensi `pdo_pgsql`, `pgsql`, `zip`, `gd`, `intl`, `bcmath`, `exif`, `opcache`.
- Batas upload: `upload_max_filesize=12M`, `post_max_size=16M`, `memory_limit=512M`.
- Start script: buat direktori storage, deteksi `DATABASE_URL` → PostgreSQL, generate `APP_KEY`, `storage:link`, migrate, cache config/route/view, jalankan Apache pada `$PORT`.

Env wajib di Render: `APP_KEY`, `DATABASE_URL`, `APP_URL`, kredensial Google, dan (opsional) Firebase service account.

---

## Testing

```bash
php artisan test
php artisan test --filter=OfferNegotiationTest
vendor/bin/pint
```

---

## Terkait

- Mobile: [`silago-mobile`](../silago-mobile) — Flutter, konsumen REST API ini.
