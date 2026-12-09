# ROUTE-MAP — MPS Indonesia (Laravel)

Dokumen ini adalah peta alur aplikasi **MPS Indonesia** (platform donasi, keanggotaan, dan kegiatan kemanusiaan Islam). Tujuannya memudahkan **maintenance**: dari satu tempat, kamu bisa tahu setiap URL mengarah ke controller, view, dan model mana.

> Aturan emas: **jangan pernah memanggil route pakai URL hardcode di view/controller**.
> Selalu pakai nama route, contoh `route('frontend.campaigns.show', $campaign->slug)`,
> supaya kalau URL berubah, view tidak perlu diubah.

---

## 1. Ringkasan 3 Lapisan Aplikasi

| Lapisan | URL | Siapa | Ditangani oleh |
|---|---|---|---|
| **Frontend (Publik)** | seluruh halaman tanpa login | Semua pengunjung | Controller biasa (`app/Http/Controllers`) |
| **Member Area** | `/dashboard`, `/profile` | User yang sudah login (role `user` / `member`) | Controller biasa + middleware `auth` |
| **Admin Panel** | `/gba-mpsi` | Hanya admin (role `admin`) | **Filament** (CRUD otomatis) |

Catatan penting:
- **CRUD admin** (campaign, berita, galeri, banner, kategori, keanggotaan, struktur, user, donasi) **TIDAK** ditulis manual di controller — semuanya lewat **Filament** di `app/Filament/Resources`.
- Satu-satunya halaman admin berbasis **Blade biasa** adalah `/backend/beranda` (halaman menu admin non-Filament).
- Halaman **validasi donasi** admin juga lewat Filament: `/gba-mpsi/validasi-donasi`.

---

## 2. Struktur Folder Inti

```
app/
├── Http/
│   ├── Controllers/          -> Controller FLAT (FRONTEND + MEMBER + AUTH, Blade biasa)
│   │                          ● LoginController, RegisterController, CustomerController
│   │                          ● PasswordResetLink/NewPassword/Password/ConfirmPassword
│   │                          ● EmailVerification*, VerifyEmail
│   │                          ● Beranda, Berita, Donasi, Galeri, Program, dll
│   ├── Middleware/           -> IsAdmin, RedirectIfAdmin
│   └── (tanpa folder Requests) -> validasi ditulis inline di controller
├── Filament/
│   ├── Resources/            -> CRUD admin otomatis (campaign, post, dll)
│   ├── Pages/                -> Halaman admin custom (ValidasiDonasi, FinancialReport)
│   └── Widgets/              -> Grafik & statistik dashboard admin
├── Models/                   -> Eloquent model (Campaign, Donation, Post, dll)
├── Jobs/                     -> Job antrian (SendTelegramNotification)
├── Mail/                     -> Kelas email (notifikasi donasi, dll)
└── Traits/                   -> Trait reusable (HandlesFiles: auto-WebP + hapus file)

resources/
└── views/
    ├── auth/                 -> View login & reset password (auth/*)
    ├── frontend/             -> View publik & member, dikelompokkan per fitur
    │   ├── layouts/          -> layout+partials (navbar, footer)
    │   ├── index.blade.php   -> beranda publik
    │   ├── program/, berita/, donasi/, galeri/
    │   ├── tentang/, sambutan/, struktur/, legalitas/, kontak/
    │   ├── bidang/
    │   ├── keanggotaan/
    │   ├── dashboard/
    │   └── profile/
    ├── backend/              -> View khusus halaman admin Blade (/backend/beranda)
    ├── components/           -> Komponen Blade reusable
    └── filament/             -> View kustom Filament
```

---

## 3. Alur Login — Admin vs Pengguna

Ini bagian yang paling penting untuk dipahami ketika bingung "login kok masuk sini / ke sana".

### Diagram
```
Pengunjung (Guest)
   │
   ├──> /login  (form email+password)  → AuthenticatedSessionController@store
   │         │
   │         ├── role = "admin"  ──────────────> /gba-mpsi  (Filament admin panel)
   │         └── role = "user"/"member" ───────> /dashboard (member area)
   │
   ├──> /auth/google  (login Google) → GoogleController@handleGoogleCallback
   │         └── (selalu role user) ───────────> /dashboard (member area)
   │
   └──> /register  (buat akun baru) → RegisteredUserController@store
             └── role = "user" ─────────────────> /dashboard
```

### Penjelasan detail

**1) Login lewat form `/login`** — `LoginController@store` (file: `app/Http/Controllers/LoginController.php`):
- Setelah kredensial valid, sistem mengecek kolom `role` di tabel `users`.
- **role = `admin`** → diarahkan ke **Filament admin panel** (`redirect()->intended(route('filament.admin.pages.dashboard'))`), URL `/gba-mpsi`.
- **role = `user` atau `member`** → diarahkan ke **member dashboard** `/dashboard`.

**2) Login lewat Google `/auth/google`** — `CustomerController@handleGoogleCallback` (file: `app/Http/Controllers/CustomerController.php`):
- Google login **selalu** mengarahkan ke `/dashboard` (member area), tidak peduli role.
- Catatan: untuk admin, tetap pakai form login biasa (email + password).

**3) Register `/register`** — `RegisterController@store`:
- Akun baru default **role = `user`** → langsung ke `/dashboard`.

**4) Logout `/logout` (POST)** — `LoginController@destroy`:
- Hapus sesi, kembali ke halaman beranda `/`.

---

## 4. Tabel Route Lengkap

### 4.1 Frontend — Halaman Publik

| Method | URL | Route name | Controller@Method | View | Model |
|---|---|---|---|---|---|
| GET | `/` | `home` | BerandaController@index | `frontend/index` | Banner, Campaign, Category, Post, CampaignDisbursement |
| GET | `/program` | `frontend.campaigns.index` | ProgramController@index | `frontend/program/index` | Campaign, Category |
| GET | `/program/{slug}` | `frontend.campaigns.show` | ProgramController@show | `frontend/program/detail` | Campaign |
| GET | `/galeri` | `frontend.galleries.index` | GaleriController@index | `frontend/galeri/index` | Gallery |
| GET | `/berita` | `frontend.posts.index` | BeritaController@index | `frontend/berita/index` | Post |
| GET | `/berita/{slug}` | `frontend.posts.show` | BeritaController@show | `frontend/berita/detail` | Post |
| GET | `/tentang-kami` | `frontend.about` | TentangController@index | `frontend/tentang/index` | — (statis) |
| GET | `/bidang` | `frontend.fields.index` | BidangController@index | `frontend/bidang/index` | BidangGallery (program kerja statis) |
| GET | `/bidang/{bidang}` | `frontend.fields.show` | BidangController@show | `frontend/bidang/galeri` | BidangGallery |
| GET | `/struktur-organisasi` | `frontend.structure` | StrukturOrganisasiController@index | `frontend/struktur/index` | StrukturOrganisasi |
| GET | `/legalitas` | `frontend.legality` | LegalitasController@index | `frontend/legalitas/index` | — (statis) |
| GET | `/kontak` | `frontend.contact` | KontakController@index | `frontend/kontak/index` | — (statis) |
| GET | `/sitemap.xml` | `sitemap` | SitemapController (invoke) | — (XML) | Campaign, Post, BidangGallery |

### 4.2 Donasi (Publik)

| Method | URL | Route name | Controller@Method | View | Model |
|---|---|---|---|---|---|
| GET | `/program/{slug}/donasi` | `frontend.donations.create` | DonasiController@create | `frontend/donasi/create` | Campaign |
| POST | `/program/{slug}/donasi` | `frontend.donations.store` | DonasiController@store | — (redirect sukses) | Donation |
| GET | `/donasi/sukses/{orderId}` | `frontend.donations.success` | DonasiController@success | `frontend/donasi/sukses` | Donation |

> Alur donasi: form → upload bukti transfer → status `pending` → notifikasi email + Telegram → halaman sukses. Validasi bukti dilakukan admin di Filament `/gba-mpsi/validasi-donasi`.

### 4.3 Keanggotaan (Publik)

| Method | URL | Route name | Controller@Method | View | Model |
|---|---|---|---|---|---|
| GET | `/keanggotaan/daftar` | `frontend.memberships.create` | KeanggotaanController@create | `frontend/keanggotaan/daftar` | Membership |
| POST | `/keanggotaan/daftar` | `frontend.memberships.store` | KeanggotaanController@store | — (redirect) | Membership |

### 4.4 Member Area (harus login)

| Method | URL | Route name | Middleware | Controller@Method | View | Model |
|---|---|---|---|---|---|---|
| GET | `/dashboard` | `dashboard` | auth, verified, redirect.admin | DashboardController@index | `frontend/dashboard/index` | User (login) |
| GET | `/profile` | `profile.edit` | auth, redirect.admin | ProfileController@edit | `frontend/profile/edit` | User (login) |
| PATCH | `/profile` | `profile.update` | auth, redirect.admin | ProfileController@update | — | User (login) |
| DELETE | `/profile` | `profile.destroy` | auth, redirect.admin | ProfileController@destroy | — (logout) | User (login) |

### 4.5 Backend — Admin Blade (non-Filament)

| Method | URL | Route name | Middleware | Controller@Method | View |
|---|---|---|---|---|---|
| GET | `/backend/beranda` | `backend.beranda` | auth, verified, is.admin | BerandaController@beranda | `backend/beranda/index` |

### 4.6 Auth (routes/auth.php)

| Method | URL | Route name | Controller@Method | View |
|---|---|---|---|---|
| GET | `/register` | `register` | RegisterController@create | `auth/register` |
| POST | `/register` | *(generated)* | RegisterController@store | — |
| GET | `/login` | `login` | LoginController@create | `auth/login` |
| POST | `/login` | *(generated)* | LoginController@store | — |
| POST | `/logout` | `logout` | LoginController@destroy | — |
| GET | `/forgot-password` | `password.request` | PasswordResetLinkController@create | `auth/forgot-password` |
| POST | `/forgot-password` | `password.email` | PasswordResetLinkController@store | — |
| GET | `/reset-password/{token}` | `password.reset` | NewPasswordController@create | `auth/reset-password` |
| POST | `/reset-password` | `password.store` | NewPasswordController@store | — |
| PUT | `/password` | `password.update` | PasswordController@update | — |
| GET | `/auth/google` | `auth.google` | CustomerController@redirectToGoogle | — |
| GET | `/auth/google/callback` | *(generated)* | CustomerController@handleGoogleCallback | — |
| GET | `/verify-email` | `verification.notice` | EmailVerificationPromptController | `auth/verify-email` |
| GET | `/verify-email/{id}/{hash}` | `verification.verify` | VerifyEmailController | — |
| POST | `/email/verification-notification` | `verification.send` | EmailVerificationNotificationController@store | — |
| GET | `/confirm-password` | `password.confirm` | ConfirmPasswordController@show | `auth/confirm-password` |
| POST | `/confirm-password` | *(generated)* | ConfirmPasswordController@store | — |

### 4.7 Admin Panel — Filament (auto-discover, URL `/gba-mpsi`)

Filament otomatis membuat route untuk setiap resource. Semua route memakai prefiks `filament.admin.*`.

| URL | Route name | Fungsi |
|---|---|---|
| `/gba-mpsi` | `filament.admin.pages.dashboard` | Dashboard admin |
| `/gba-mpsi/validasi-donasi` | `filament.admin.pages.validasi-donasi` | Validasi bukti donasi |
| `/gba-mpsi/financial-report` | `filament.admin.pages.financial-report` | Laporan keuangan |
| `/gba-mpsi/campaigns` | `filament.admin.resources.campaigns.*` | CRUD kampanye donasi |
| `/gba-mpsi/posts` | `filament.admin.resources.posts.*` | CRUD berita/artikel |
| `/gba-mpsi/galleries` | `filament.admin.resources.galleries.*` | CRUD galeri |
| `/gba-mpsi/banners` | `filament.admin.resources.banners.*` | CRUD banner beranda |
| `/gba-mpsi/categories` | `filament.admin.resources.categories.*` | CRUD kategori |
| `/gba-mpsi/memberships` | `filament.admin.resources.memberships.*` | CRUD + persetujuan keanggotaan |
| `/gba-mpsi/struktur-organisasies/struktur-organisasis` | `filament.admin.resources.struktur-organisasies.*` | CRUD struktur organisasi |
| `/gba-mpsi/users` | `filament.admin.resources.users.*` | CRUD user |
| `/gba-mpsi/donations` | `filament.admin.resources.donations.*` | CRUD donasi |
| `/gba-mpsi/login` | `filament.admin.auth.login` | Login admin Filament |

---

## 5. Pemetaan Controller ↔ Model (frontend)

> Controller frontend memakai istilah Indonesia yang user-friendly, sedangkan model memakai istilah Inggris.
> Ini tabel penyesuaiannya agar tidak bingung.

| Controller | Model | Keterangan |
|---|---|---|
| ProgramController | `Campaign` | URL `/program` = kampanye donasi |
| BeritaController | `Post` | URL `/berita` = artikel/post |
| DonasiController | `Donation` + `Campaign` | Donasi masuk ke campaign |
| GaleriController | `Gallery` | — |
| KeanggotaanController | `Membership` | Pendaftaran relawan/anggota |
| DashboardController | `User` (login) | Member area |
| ProfileController | `User` (login) | — |
| StrukturOrganisasiController | `StrukturOrganisasi` | — |
| BerandaController | *(multi-model)* | Homepage |
| BidangController | `BidangGallery` | Halaman bidang + galeri dokumentasi (URL `/bidang`) |
| TentangController / LegalitasController / KontakController | *(tidak pakai model)* | Halaman statis |
| SitemapController | `Campaign` + `Post` + `BidangGallery` | Output XML SEO |

---

## 6. Alur Penting Lain

### Alur Donasi Manual
1. User buka program `/program/{slug}` → klik **Donasi Sekarang**.
2. Isi form `/program/{slug}/donasi` + upload bukti transfer.
3. `DonasiController@store` simpan donasi status **pending**.
4. Notifikasi dikirim ke admin via **email** dan **Telegram** (job `SendTelegramNotification`).
5. Admin validasi di Filament `/gba-mpsi/validasi-donasi`.
6. Saat divalidasi → status jadi **paid** → `current_amount` campaign bertambah.

### Alur Keanggotaan
1. User isi form `/keanggotaan/daftar`.
2. Simpan status **pending** + notifikasi email admin.
3. Admin setujui/tolak di Filament `memberships`.
4. Jika disetujui → role user jadi **member**.

### Naming Routes
- **Frontend publik**: `frontend.*` (contoh `frontend.campaigns.show`)
- **Member**: `dashboard`, `profile.*`
- **Backend admin**: `backend.beranda`
- **Auth**: `login`, `register`, `password.*`, `verification.*`
- **Filament**: `filament.admin.*`

---

## 7. Perintah Berguna untuk Maintenance

```bash
# Lihat semua route & nama
php artisan route:list

# Cek route tertentu (contoh cari 'program')
php artisan route:list --path=program

# Rebuild cache setelah ubah route/config/view
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Bersihkan cache
php artisan optimize:clear
```

---

## 8. Catatan Lisensi/Konvensi

- View dikelompokkan per fitur di `resources/views/frontend/` (mis. `frontend/program`, `frontend/berita`, `frontend/donasi`), `auth/`, dan `backend/`.
- View khusus admin Blade di bawah `resources/views/backend/`.
- Controller frontend ditugaskan oleh route name `frontend.*`.
- Semua perubahan **struktur** (folder/penamaan) diusahakan tidak mengubah route name & URL agar aman untuk maintenance.
