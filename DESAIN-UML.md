# DESAIN-UML — MPS Indonesia

Dokumen ini adalah **spesifikasi induk** untuk membuat diagram sistem **MPS Indonesia** (Masyarakat Peduli Sesama Indonesia). Isinya diturunkan langsung dari kode aktual di repositori ini: route, controller, model, migration, Filament resource, job, mail, dan notification.

> **Catatan penting:** `AGENTS.md` di root menjelaskan proyek **NATech Store** yang berbeda. Dokumen ini **tidak** memakai konvensi NATech Store, tetapi mengikuti kode MPS Indonesia yang ada di folder ini.

---

## 0. Cara Pakai Dokumen

Dokumen ini dipakai bertahap:

1. Baca **Bagian 1** untuk memahami aktor, role, dan batas sistem.
2. Baca **Bagian 2** untuk melihat katalog seluruh use case.
3. Baca **Bagian 3** untuk alur langkah demi langkah setiap aksi.
4. Gunakan **Bagian 4–7** untuk membuat diagram UML, ERD, DFD, dan LRS.
5. Gunakan **Bagian 8** untuk mencocokkan use case dengan route, controller, model, dan tabel.
6. Gunakan **Bagian 9** sebagai panduan urutan pembuatan diagram dan jebakan teknis.

### 0.1 Konvensi

| Konvensi | Keterangan |
|---|---|
| `UC-*` | Use case / aksi |
| `ACT-*` | Activity diagram |
| `SEQ-*` | Sequence diagram |
| `ST-*` | State machine diagram |
| `DFD-*` | Data Flow Diagram |
| `ER-*` | Entity Relationship Diagram |
| `LR-*` | Logical Record Structure |
| `CL-*` | Class diagram |
| `P*` | Proses pada DFD |
| `D*` | Data store pada DFD |
| Aktor | Guest, User, Member, Admin, System |
| Status | Nilai enum yang tersimpan di database |
| `backend` | Area admin Blade non-Filament (`/backend/beranda`) |
| Filament | Panel admin utama di `/gba-mpsi` |

**Aturan penulisan alur:** setiap langkah bernomor adalah satu aksi pengguna atau satu respons sistem. Cabang keputusan ditulis sebagai **Alternate/Exception**, bukan diselipkan di tengah langkah utama.

### 0.2 Batas Sistem

**Termasuk dalam sistem:**

- Autentikasi email/password, Google OAuth, reset password, verifikasi email.
- Halaman publik: beranda, program, berita, galeri, bidang, struktur, legalitas, kontak, sitemap.
- Donasi manual: form, upload bukti transfer, validasi/tolak admin, notifikasi email dan Telegram.
- Keanggotaan: pendaftaran guest/login, persetujuan admin, perubahan role.
- Komentar berita: tulis, balas, hapus komentar sendiri, moderasi admin.
- Panel admin Filament: seluruh CRUD, validasi donasi, laporan keuangan PDF/Excel.
- Member area: dashboard, profil, ubah password, hapus akun.
- Proses pendukung: cache beranda/sitemap, konversi gambar WebP, queue email/Telegram.

**Tidak termasuk / dormant:**

- **Midtrans** tidak dipakai pada alur aktif. Paket masih terpasang dan kolom `snap_token`/`transaction_id` masih ada, tetapi tidak diisi oleh alur donasi saat ini. Keduanya dicatat sebagai field legacy di lampiran, bukan bagian diagram utama.
- Integrasi pembayaran otomatis, webhook, refund, dan rekonsiliasi payment gateway.
- Fitur di luar route yang terdaftar di `routes/web.php` dan `routes/auth.php`.

---

## 1. Ringkasan Sistem

MPS Indonesia adalah aplikasi web berbasis **Laravel 12 + Filament 5** untuk:

1. Menampilkan profil organisasi dan kegiatan publik.
2. Menggalang donasi manual per program.
3. Membuka pendaftaran anggota/relawan.
4. Mengelola konten publikasi (berita, galeri, banner, bidang, struktur).
5. Menyediakan laporan keuangan bagi admin.

### 1.1 Aktor

| Aktor | Deskripsi | Cara masuk |
|---|---|---|
| **Guest** | Pengunjung yang belum login | Tanpa login |
| **User** | Akun terdaftar dengan role `user` (donatur/pengguna biasa) | `/login`, `/register`, Google |
| **Member** | User yang pendaftaran keanggotaannya disetujui; role `member` | Login seperti user |
| **Admin** | Pengelola sistem; role `admin` | `/login` lalu diarahkan ke `/gba-mpsi`, atau `/gba-mpsi/login` |
| **System** | Proses internal: queue, cache, notifikasi, generate sitemap, konversi gambar | Tidak punya login |

### 1.2 Role dan Matriks Akses

| Area / Aksi | Guest | User | Member | Admin |
|---|---:|---:|---:|---:|
| Halaman publik | Ya | Ya | Ya | Ya |
| Register / login / reset password | Ya | Tidak | Tidak | Tidak |
| Donasi manual | Ya | Ya | Ya | Ya |
| Pendaftaran anggota | Ya | Ya | Ya (ditolak jika sudah punya membership) | Ya |
| Komentar berita | Tidak | Ya (email terverifikasi) | Ya (email terverifikasi) | Ya (email terverifikasi) |
| Hapus komentar sendiri | Tidak | Ya | Ya | Ya |
| Dashboard member `/dashboard` | Tidak | Ya | Ya | Tidak (diarahkan ke Filament) |
| Profil `/profile` | Tidak | Ya | Ya | Tidak (diarahkan ke Filament) |
| Backend Blade `/backend/beranda` | Tidak | Tidak | Tidak | Ya |
| Panel Filament `/gba-mpsi` | Tidak | Tidak | Tidak | Ya |
| Validasi donasi / laporan keuangan | Tidak | Tidak | Tidak | Ya |

**Middleware yang terlibat:**

| Middleware | File | Fungsi |
|---|---|---|
| `auth` | Laravel Breeze | Wajib login |
| `verified` | Laravel Breeze | Wajib verifikasi email |
| `guest` | Laravel Breeze | Hanya untuk belum login |
| `is.admin` | `app/Http/Middleware/IsAdmin.php` | Hanya role `admin`; selain itu redirect `/dashboard` |
| `redirect.admin` | `app/Http/Middleware/RedirectIfAdmin.php` | Admin diarahkan ke `filament.admin.pages.dashboard` |
| `canAccessPanel` | `app/Models/User.php` | Filament hanya mengizinkan role `admin` |
| `throttle:*` | Laravel | Batas percobaan login/komentar/donasi/pendaftaran |

### 1.3 Dua Jalur Login

Sistem memiliki **dua pintu login**:

| Jalur | URL | Penanganan | Hasil |
|---|---|---|---|
| Login utama | `GET/POST /login` | `LoginController@create/store` | Admin → `/gba-mpsi`; user/member → `/dashboard` |
| Login Google | `GET /auth/google` dan callback | `CustomerController` | Selalu → `/dashboard`; akun baru role `user` |
| Login panel admin | `GET /gba-mpsi/login` | Filament `->login()` | Hanya role `admin` yang lolos `canAccessPanel` |

**Konsekuensi untuk diagram:**

- Jangan menggambar satu login yang selalu menuju dashboard. Harus ada **decision role**.
- Login Google tidak memakai decision role; hasilnya selalu member area.
- Login Filament adalah use case terpisah dari login utama.

### 1.4 Peta Modul

| Modul | Aktor utama | Sumber kode |
|---|---|---|
| Autentikasi & Akun | Guest, User, Admin | `routes/auth.php`, `LoginController`, `RegisterController`, `CustomerController`, controller Breeze |
| Konten Publik | Guest, User, Member | `BerandaController`, `ProgramController`, `BeritaController`, `GaleriController`, `BidangController`, `StrukturOrganisasiController`, `SitemapController` |
| Donasi | Guest, User, Member, Admin | `DonasiController`, `Donation`, `ValidasiDonasi`, `SendTelegramNotification`, `NewDonationNotificationMail` |
| Keanggotaan | Guest, User, Member, Admin | `KeanggotaanController`, `Membership`, `MembershipResource`, `NewMembershipMail` |
| Komentar | User, Member, Admin | `BeritaController`, `Comment`, `NewCommentNotification`, `CommentResource` |
| Member Area | User, Member | `DashboardController`, `ProfileController` |
| Admin Filament | Admin | `app/Filament/Resources/*`, `app/Filament/Pages/*`, `AdminPanelProvider` |
| Laporan Keuangan | Admin | `FinancialReport`, `FinancialExport`, `reports/financial-pdf.blade.php` |

---

## 2. Katalog Use Case

Katalog ini adalah daftar lengkap **52 aksi** yang didokumentasikan. Diagram dibuat per modul, bukan per aksi; setiap aksi menunjuk ke diagram modulnya.

### 2.1 Autentikasi dan Akun (12)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-A01 | Registrasi akun | Guest | `GET/POST /register` | ACT-01, SEQ-01 |
| UC-A02 | Login email/password + redirect role | Guest | `GET/POST /login` | ACT-01, SEQ-01 |
| UC-A03 | Login Google | Guest | `GET /auth/google`, callback | ACT-01, SEQ-01 |
| UC-A04 | Logout | User, Member, Admin | `POST /logout` | ACT-01 |
| UC-A05 | Lupa password | Guest | `GET/POST /forgot-password` | ACT-01, SEQ-01 |
| UC-A06 | Reset password dengan token | Guest | `GET/POST /reset-password` | ACT-01, SEQ-01 |
| UC-A07 | Verifikasi email | User, Member | `GET /verify-email`, `/verify-email/{id}/{hash}` | ACT-01 |
| UC-A08 | Kirim ulang verifikasi email | User, Member | `POST /email/verification-notification` | ACT-01 |
| UC-A09 | Konfirmasi password | User, Member, Admin | `GET/POST /confirm-password` | ACT-01 |
| UC-A10 | Ubah password | User, Member, Admin | `PUT /password` | ACT-01 |
| UC-A11 | Edit profil | User, Member | `GET/PATCH /profile` | ACT-01 |
| UC-A12 | Hapus akun | User, Member | `DELETE /profile` | ACT-01 |

### 2.2 Konten Publik (10)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-P01 | Lihat beranda | Guest, User, Member | `GET /` | ACT-04 |
| UC-P02 | Lihat dan filter daftar program | Guest, User, Member | `GET /program?category=...` | ACT-04 |
| UC-P03 | Lihat detail program | Guest, User, Member | `GET /program/{slug}` | ACT-04 |
| UC-P04 | Lihat galeri | Guest, User, Member | `GET /galeri` | ACT-04 |
| UC-P05 | Lihat daftar berita | Guest, User, Member | `GET /berita` | ACT-04 |
| UC-P06 | Lihat detail berita | Guest, User, Member | `GET /berita/{slug}` | ACT-04 |
| UC-P07 | Lihat halaman statis | Guest, User, Member | `/tentang-kami`, `/sambutan-ketua`, `/legalitas`, `/kontak` | ACT-04 |
| UC-P08 | Lihat struktur organisasi | Guest, User, Member | `GET /struktur-organisasi` | ACT-04 |
| UC-P09 | Lihat bidang dan galeri bidang | Guest, User, Member | `GET /bidang`, `/bidang/{bidang}` | ACT-04 |
| UC-P10 | Akses sitemap XML | System, Guest | `GET /sitemap.xml` | ACT-04 |

### 2.3 Komentar (2)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-C01 | Tulis komentar atau balasan | User, Member | `POST /berita/{slug}/komentar` | ACT-04, SEQ-04 |
| UC-C02 | Hapus komentar sendiri | User, Member | `DELETE /komentar/{comment}` | ACT-04, SEQ-04 |

### 2.4 Donasi (5)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-D01 | Buka form donasi | Guest, User, Member | `GET /program/{slug}/donasi` | ACT-02, SEQ-02 |
| UC-D02 | Kirim donasi manual | Guest, User, Member | `POST /program/{slug}/donasi` | ACT-02, SEQ-02 |
| UC-D03 | Lihat halaman sukses donasi | Guest, User, Member | `GET /donasi/sukses/{orderId}` | ACT-02, SEQ-02 |
| UC-D04 | Validasi donasi | Admin | `/gba-mpsi/validasi-donasi` | ACT-02, SEQ-02, ST-01 |
| UC-D05 | Tolak donasi | Admin | `/gba-mpsi/validasi-donasi` | ACT-02, SEQ-02, ST-01 |

### 2.5 Keanggotaan (5)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-M01 | Buka form pendaftaran anggota | Guest, User, Member | `GET /keanggotaan/daftar` | ACT-03, SEQ-03 |
| UC-M02 | Kirim pendaftaran anggota | Guest, User, Member | `POST /keanggotaan/daftar` | ACT-03, SEQ-03 |
| UC-M03 | Lihat daftar dan filter status anggota | Admin | `/gba-mpsi/memberships` | ACT-03, SEQ-03 |
| UC-M04 | Ubah status anggota | Admin | `/gba-mpsi/memberships/{record}/edit` | ACT-03, SEQ-03, ST-02 |
| UC-M05 | Hapus data anggota | Admin | `/gba-mpsi/memberships/{record}/edit` | ACT-03, SEQ-03, ST-02 |

### 2.6 Member Area (1)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-U01 | Lihat dashboard member | User, Member | `GET /dashboard` | ACT-01 |

### 2.7 Admin dan Filament (17)

| ID | Use case | Aktor | Route utama | Diagram |
|---|---|---|---|---|
| UC-G01 | Lihat dashboard admin | Admin | `/gba-mpsi` | ACT-04, SEQ-05 |
| UC-G02 | Kelola campaign | Admin | `/gba-mpsi/campaigns` | ACT-04, SEQ-05 |
| UC-G03 | Kelola kategori | Admin | `/gba-mpsi/categories` | ACT-04, SEQ-05 |
| UC-G04 | Kelola berita | Admin | `/gba-mpsi/posts` | ACT-04, SEQ-05 |
| UC-G05 | Moderasi komentar | Admin | `/gba-mpsi/comments` | ACT-04, SEQ-05 |
| UC-G06 | Kelola galeri | Admin | `/gba-mpsi/galleries` | ACT-04, SEQ-05 |
| UC-G07 | Kelola banner | Admin | `/gba-mpsi/banners` | ACT-04, SEQ-05 |
| UC-G08 | Kelola galeri bidang | Admin | `/gba-mpsi/bidang-galleries` | ACT-04, SEQ-05 |
| UC-G09 | Kelola struktur organisasi | Admin | `/gba-mpsi/struktur-organisasies/struktur-organisasis` | ACT-04, SEQ-05 |
| UC-G10 | Kelola user | Admin | `/gba-mpsi/users` | ACT-04, SEQ-05 |
| UC-G11 | Kelola riwayat donasi | Admin | `/gba-mpsi/donations` | ACT-02, SEQ-02, SEQ-05 |
| UC-G12 | Kelola update campaign | Admin | `/gba-mpsi/campaigns/{record}/edit` | ACT-04, SEQ-05 |
| UC-G13 | Kelola pencairan dana | Admin | `/gba-mpsi/campaigns/{record}/edit` | ACT-04, SEQ-05 |
| UC-G14 | Lihat laporan keuangan | Admin | `/gba-mpsi/financial-report` | ACT-04, SEQ-05 |
| UC-G15 | Akses backend beranda | Admin | `/backend/beranda` | ACT-04 |
| UC-G16 | Kelola profil admin | Admin | `/gba-mpsi/profile` | ACT-01, SEQ-05 |
| UC-G17 | Logout admin | Admin | `POST /logout` atau Filament logout | ACT-01 |

---

---

## 3. Spesifikasi Use Case

Format setiap use case: metadata, alur utama bernomor, alternate/exception, dan diagram rujukan. Diagram rujukan dibuat pada Bagian 4.

### 3.1 Autentikasi dan Akun

#### UC-A01 — Registrasi Akun

| Atribut | Nilai |
|---|---|
| Aktor | Guest |
| Trigger | Guest membuka `/register` lalu mengirim form |
| Precondition | Belum login; middleware `guest` |
| Route | `GET /register`, `POST /register` (`throttle:5,1`) |
| Controller | `RegisterController@create/store` |
| Model/Tabel | `User`, `users`, `sessions` |
| Postcondition | Akun baru dibuat dengan role default `user`; user langsung login; email verification dikirim |

**Alur utama:**

1. Guest membuka `GET /register`.
2. Sistem menampilkan form nama, email, password, dan konfirmasi password.
3. Guest mengirim `POST /register`.
4. Sistem memvalidasi `name` wajib, `email` valid dan unik, `password` sesuai aturan default dan `confirmed`.
5. Sistem membuat `User` baru; role mengikuti default database (`user`).
6. Sistem memicu event `Registered` sehingga notifikasi verifikasi email dikirim.
7. Sistem memanggil `Auth::login($user)`.
8. Sistem mengarahkan ke `/dashboard`.

**Alternate/Exception:**

- Validasi gagal → kembali ke form dengan error dan input lama.
- Email sudah terdaftar → error `unique`.
- Terlalu banyak percobaan → HTTP 429 dari `throttle:5,1`.
- Pengiriman email verifikasi gagal → akun tetap dibuat; user dapat memakai UC-A08.

**Diagram:** ACT-01, SEQ-01.

#### UC-A02 — Login Email/Password + Redirect Role

| Atribut | Nilai |
|---|---|
| Aktor | Guest |
| Trigger | Guest membuka `/login` lalu mengirim kredensial |
| Precondition | Belum login; middleware `guest` |
| Route | `GET /login`, `POST /login` (`throttle:5,1`) |
| Controller | `LoginController@create/store` |
| Model/Tabel | `User`, `users`, `sessions` |
| Postcondition | Session dibuat; redirect bergantung pada `users.role` |

**Alur utama:**

1. Guest membuka `GET /login`.
2. Sistem menampilkan form email dan password.
3. Guest mengirim `POST /login`.
4. Sistem memvalidasi email dan password.
5. Sistem mengecek rate limit: maksimal 5 percobaan per kombinasi email + IP.
6. Sistem memanggil `Auth::attempt()` dengan opsi `remember`.
7. Jika berhasil, sistem menghapus rate limit dan meregenerasi session.
8. Sistem membaca `role` user:
   - `admin` → redirect ke `filament.admin.pages.dashboard` (`/gba-mpsi`).
   - `user` atau `member` → redirect ke `/dashboard` atau URL `intended`.
9. Halaman tujuan dimuat.

**Alternate/Exception:**

- Kredensial salah → `ValidationException` pada field email; rate limit bertambah.
- Terlalu banyak percobaan → event `Lockout`; pesan berisi sisa waktu tunggu.
- Admin membuka halaman member → middleware `redirect.admin` mengarahkan ke Filament.
- User/member membuka `/backend/beranda` → middleware `is.admin` mengarahkan ke `/dashboard`.

**Diagram:** ACT-01, SEQ-01.

#### UC-A03 — Login Google

| Atribut | Nilai |
|---|---|
| Aktor | Guest |
| Trigger | Guest menekan tombol login Google |
| Precondition | Konfigurasi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` valid |
| Route | `GET /auth/google`, `GET /auth/google/callback` |
| Controller | `CustomerController@redirectToGoogle/handleGoogleCallback` |
| Model/Tabel | `User`, `users`, `sessions` |
| Postcondition | User login; akun baru dibuat dengan role `user` dan email sudah terverifikasi |

**Alur utama:**

1. Guest membuka `GET /auth/google`.
2. Sistem mengarahkan browser ke halaman consent Google via Socialite.
3. Google mengembalikan callback ke `/auth/google/callback`.
4. Sistem mengambil data Google user.
5. Sistem mencari `users.google_id`.
6. Jika tidak ditemukan, sistem mencari `users.email`.
7. Jika email ditemukan:
   - Jika `google_id` sudah terisi dengan ID Google lain → kembali ke login dengan error.
   - Jika belum, sistem mengisi `google_id`, `email_verified_at` bila kosong, dan `avatar_url` bila kosong.
8. Jika email tidak ditemukan, sistem membuat `User` baru: nama, email, `google_id`, `avatar_url`, password acak, role `user`, `email_verified_at = now()`.
9. Sistem memanggil `Auth::login($user)`.
10. Sistem redirect ke `/dashboard` dengan pesan sukses.

**Alternate/Exception:**

- Proses Socialite gagal → redirect ke `/login` dengan pesan error.
- Email sudah tertaut ke akun Google lain → redirect login dengan error.
- Login Google tidak pernah mengarahkan admin ke panel Filament; hasil selalu `/dashboard`.

**Diagram:** ACT-01, SEQ-01.

#### UC-A04 — Logout

| Atribut | Nilai |
|---|---|
| Aktor | User, Member, Admin |
| Trigger | Menekan tombol logout |
| Precondition | Sudah login |
| Route | `POST /logout`; Filament memiliki aksi logout panel |
| Controller | `LoginController@destroy` |
| Model/Tabel | `sessions` |
| Postcondition | Session dihapus; user kembali ke halaman publik |

**Alur utama:**

1. Aktor mengirim `POST /logout` (atau aksi logout Filament).
2. Sistem memanggil `Auth::guard('web')->logout()`.
3. Sistem menginvalidasi session.
4. Sistem meregenerasi CSRF token.
5. Sistem redirect ke `/`.

**Alternate/Exception:**

- Request tanpa CSRF valid → HTTP 419.
- Logout dari Filament → Filament menangani redirect ke halaman login panel.

**Diagram:** ACT-01.

#### UC-A05 — Lupa Password

| Atribut | Nilai |
|---|---|
| Aktor | Guest |
| Trigger | Membuka `/forgot-password` |
| Precondition | Belum login |
| Route | `GET/POST /forgot-password` (`throttle:3,1`) |
| Controller | `PasswordResetLinkController@create/store` |
| Model/Tabel | `users`, `password_reset_tokens` |
| Postcondition | Link reset dikirim bila email terdaftar |

**Alur utama:**

1. Guest membuka form lupa password.
2. Guest mengirim email.
3. Sistem memvalidasi email.
4. Sistem meminta pengiriman link reset.
5. Sistem selalu menampilkan status netral agar tidak membocorkan keberadaan email.
6. Email berisi link menuju `GET /reset-password/{token}`.

**Alternate/Exception:**

- Email tidak terdaftar → pesan tetap netral.
- Terlalu banyak permintaan → HTTP 429.
- Pengiriman email gagal → pesan error dari framework.

**Diagram:** ACT-01, SEQ-01.

#### UC-A06 — Reset Password dengan Token

| Atribut | Nilai |
|---|---|
| Aktor | Guest |
| Trigger | Membuka link reset dari email |
| Precondition | Memiliki token valid |
| Route | `GET/POST /reset-password` |
| Controller | `NewPasswordController@create/store` |
| Model/Tabel | `users`, `password_reset_tokens` |
| Postcondition | Password berubah; token dihapus; user diarahkan ke login |

**Alur utama:**

1. Guest membuka link `GET /reset-password/{token}`.
2. Sistem menampilkan form email, password baru, dan konfirmasi.
3. Guest mengirim `POST /reset-password`.
4. Sistem memvalidasi token, email, dan aturan password.
5. Sistem mereset password user.
6. Sistem menghapus token reset.
7. Sistem redirect ke `/login` dengan status sukses.

**Alternate/Exception:**

- Token tidak valid/kedaluwarsa → error pada form.
- Email tidak cocok dengan token → error.
- Password tidak memenuhi aturan → error validasi.

**Diagram:** ACT-01, SEQ-01.

#### UC-A07 — Verifikasi Email

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Membuka link verifikasi dari email |
| Precondition | Sudah login; email belum terverifikasi |
| Route | `GET /verify-email`, `GET /verify-email/{id}/{hash}` |
| Controller | `EmailVerificationPromptController`, `VerifyEmailController` |
| Model/Tabel | `users` |
| Postcondition | `email_verified_at` terisi; akses ke area `verified` terbuka |

**Alur utama:**

1. User membuka `/verify-email`.
2. Sistem menampilkan halaman pemberitahuan verifikasi.
3. User membuka link bertanda tangan `verify-email/{id}/{hash}`.
4. Sistem memvalidasi signature dan throttle `6,1`.
5. Sistem menandai email terverifikasi.
6. Sistem redirect ke `/dashboard?verified=1`.

**Alternate/Exception:**

- Signature tidak valid/kedaluwarsa → HTTP 403.
- Email sudah terverifikasi → redirect ke dashboard dengan status.
- User belum login saat membuka link → middleware `auth` mengarahkan ke login.

**Diagram:** ACT-01.

#### UC-A08 — Kirim Ulang Verifikasi Email

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Menekan tombol kirim ulang |
| Precondition | Sudah login; email belum terverifikasi |
| Route | `POST /email/verification-notification` (`throttle:6,1`) |
| Controller | `EmailVerificationNotificationController@store` |
| Model/Tabel | `users` |
| Postcondition | Email verifikasi baru dikirim |

**Alur utama:**

1. User mengirim permintaan kirim ulang.
2. Sistem mengecek status verifikasi.
3. Jika belum verifikasi, sistem mengirim notifikasi verifikasi.
4. Sistem kembali ke halaman sebelumnya dengan status `verification-link-sent`.

**Alternate/Exception:**

- Sudah verifikasi → redirect dashboard.
- Terlalu sering → HTTP 429.

**Diagram:** ACT-01.

#### UC-A09 — Konfirmasi Password

| Atribut | Nilai |
|---|---|
| Aktor | User, Member, Admin |
| Trigger | Mengakses area yang membutuhkan konfirmasi password |
| Precondition | Sudah login |
| Route | `GET/POST /confirm-password` |
| Controller | `ConfirmPasswordController@show/store` |
| Model/Tabel | `users`, `sessions` |
| Postcondition | Konfirmasi tersimpan di session untuk periode tertentu |

**Alur utama:**

1. Aktor membuka halaman konfirmasi.
2. Sistem menampilkan form password.
3. Aktor mengirim password.
4. Sistem memvalidasi password saat ini.
5. Sistem menyimpan waktu konfirmasi di session.
6. Sistem redirect ke URL `intended`.

**Alternate/Exception:**

- Password salah → error validasi.
- Terlalu banyak percobaan → throttle.

**Diagram:** ACT-01.

#### UC-A10 — Ubah Password

| Atribut | Nilai |
|---|---|
| Aktor | User, Member, Admin |
| Trigger | Mengirim form ubah password |
| Precondition | Sudah login |
| Route | `PUT /password` |
| Controller | `PasswordController@update` |
| Model/Tabel | `users` |
| Postcondition | Password baru tersimpan sebagai hash |

**Alur utama:**

1. Aktor mengisi password lama, password baru, dan konfirmasi.
2. Sistem memvalidasi `current_password` dan aturan password.
3. Sistem menyimpan password baru (cast `hashed`).
4. Sistem redirect kembali dengan status sukses.

**Alternate/Exception:**

- Password lama salah → error.
- Konfirmasi tidak cocok → error.
- Password lemah → error aturan default.

**Diagram:** ACT-01.

#### UC-A11 — Edit Profil

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Membuka `/profile` |
| Precondition | Sudah login; bukan admin (admin diarahkan ke Filament) |
| Route | `GET/PATCH /profile` |
| Controller | `ProfileController@edit/update` |
| Model/Tabel | `User`, `users` |
| Postcondition | Nama/email diperbarui; email berubah memicu verifikasi ulang |

**Alur utama:**

1. Aktor membuka `/profile`.
2. Sistem menampilkan form nama dan email.
3. Aktor mengirim perubahan.
4. Sistem memvalidasi nama dan email unik (mengabaikan ID sendiri).
5. Sistem mengisi model user.
6. Jika email berubah, sistem mengosongkan `email_verified_at`.
7. Sistem menyimpan.
8. Sistem redirect ke `/profile` dengan status `profile-updated`.

**Alternate/Exception:**

- Email sudah dipakai akun lain → error unik.
- Admin mengakses `/profile` → middleware `redirect.admin` mengarahkan ke Filament.
- Setelah email berubah, user harus verifikasi ulang untuk area `verified`.

**Diagram:** ACT-01.

#### UC-A12 — Hapus Akun

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Mengirim form hapus akun |
| Precondition | Sudah login; konfirmasi password |
| Route | `DELETE /profile` |
| Controller | `ProfileController@destroy` |
| Model/Tabel | `users`, `memberships`, `donations`, `comments` |
| Postcondition | Akun dihapus; session berakhir |

**Alur utama:**

1. Aktor membuka form hapus akun.
2. Aktor memasukkan password.
3. Sistem memvalidasi `current_password` dengan error bag `userDeletion`.
4. Sistem logout.
5. Sistem menghapus user.
6. Sistem menginvalidasi session dan meregenerasi token.
7. Sistem redirect ke `/`.

**Alternate/Exception:**

- Password salah → error, akun tidak dihapus.
- Relasi ikut terpengaruh: `memberships` cascade, `comments` cascade, `donations.user_id` menjadi null, `donations.verified_by` menjadi null.

**Diagram:** ACT-01.

### 3.2 Konten Publik

#### UC-P01 — Lihat Beranda

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/` |
| Precondition | Tidak ada |
| Route | `GET /` (`home`) |
| Controller | `BerandaController@index` |
| Model/Tabel | `Banner`, `Category`, `Campaign`, `CampaignDisbursement`, `Post` |
| Postcondition | Halaman beranda tampil; data di-cache 300 detik |

**Alur utama:**

1. Pengunjung membuka `/`.
2. Sistem mencoba mengambil cache `homepage` (TTL 300 detik).
3. Jika cache kosong, sistem mengambil:
   - banner aktif,
   - semua kategori,
   - 6 campaign aktif terbaru,
   - 4 pencairan dana berstatus `approved` terbaru,
   - 3 berita terbit terbaru beserta jumlah komentar.
4. Sistem menyimpan hasil ke cache.
5. Sistem menampilkan view `frontend/index`.

**Alternate/Exception:**

- Cache rusak/kosong → data diambil ulang dari database.
- Tidak ada data → section terkait tampil kosong.

**Diagram:** ACT-04.

#### UC-P02 — Lihat dan Filter Daftar Program

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/program` atau memilih kategori |
| Precondition | Tidak ada |
| Route | `GET /program` |
| Controller | `ProgramController@index` |
| Model/Tabel | `Campaign`, `Category` |
| Postcondition | Daftar campaign aktif tampil, terpaginasi 9 per halaman |

**Alur utama:**

1. Pengunjung membuka `/program`.
2. Sistem mengambil campaign `is_active = true` beserta kategori, urut terbaru.
3. Jika query `category` diisi, sistem memfilter berdasarkan slug kategori.
4. Sistem mem-paginate 9 item dan mempertahankan query string.
5. Sistem mengambil semua kategori untuk filter.
6. Sistem menampilkan view `frontend/program/index`.

**Alternate/Exception:**

- Kategori tidak ditemukan → daftar kosong, bukan error.
- Halaman melebihi jumlah data → daftar kosong.

**Diagram:** ACT-04.

#### UC-P03 — Lihat Detail Program

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/program/{slug}` |
| Precondition | Campaign aktif |
| Route | `GET /program/{slug}` |
| Controller | `ProgramController@show` |
| Model/Tabel | `Campaign`, `Category`, `CampaignUpdate`, `CampaignDisbursement`, `Donation`, `User` |
| Postcondition | Detail campaign, progres, update, pencairan, dan donasi terbaru tampil |

**Alur utama:**

1. Pengunjung membuka detail campaign.
2. Sistem mencari campaign aktif berdasarkan slug.
3. Jika tidak ditemukan → HTTP 404.
4. Sistem memuat kategori, 10 update terbaru, 10 pencairan `approved` terbaru, 5 donasi `paid` terbaru, dan jumlah donasi `paid`.
5. Sistem menghitung:
   - persentase progres = `current_amount / target_amount * 100`, dibatasi maksimal 100%;
   - total platform fee dari pencairan `approved`;
   - total dana dicairkan;
   - sisa saldo = `current_amount - totalPlatformFee - totalDisbursed`.
6. Sistem menampilkan view `frontend/program/detail`.

**Alternate/Exception:**

- Slug tidak ada atau campaign tidak aktif → 404.
- `target_amount` null/0 → progres ditampilkan 100% oleh kode saat ini.
- Donasi belum ada → daftar kosong.

**Diagram:** ACT-04.

#### UC-P04 — Lihat Galeri

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/galeri` |
| Precondition | Tidak ada |
| Route | `GET /galeri` |
| Controller | `GaleriController@index` |
| Model/Tabel | `Gallery` |
| Postcondition | Galeri terbaru tampil, 15 per halaman |

**Alur utama:**

1. Pengunjung membuka `/galeri`.
2. Sistem mengambil gallery terbaru.
3. Sistem mem-paginate 15 item.
4. Sistem menampilkan view `frontend/galeri/index`.

**Alternate/Exception:** Tidak ada data → state kosong.

**Diagram:** ACT-04.

#### UC-P05 — Lihat Daftar Berita

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/berita` |
| Precondition | Tidak ada |
| Route | `GET /berita` |
| Controller | `BeritaController@index` |
| Model/Tabel | `Post`, `Comment` |
| Postcondition | Berita terbit tampil, 9 per halaman, dengan jumlah komentar |

**Alur utama:**

1. Pengunjung membuka `/berita`.
2. Sistem mengambil post `is_published = true` beserta jumlah komentar.
3. Sistem mengurutkan berdasarkan `published_at` terbaru.
4. Sistem mem-paginate 9 item.
5. Sistem menampilkan view `frontend/berita/index`.

**Alternate/Exception:** Tidak ada berita terbit → state kosong.

**Diagram:** ACT-04.

#### UC-P06 — Lihat Detail Berita

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/berita/{slug}` |
| Precondition | Post terbit |
| Route | `GET /berita/{slug}` |
| Controller | `BeritaController@show` |
| Model/Tabel | `Post`, `Comment`, `User` |
| Postcondition | Detail berita tampil; `view_count` bertambah sekali per session |

**Alur utama:**

1. Pengunjung membuka detail berita.
2. Sistem mencari post terbit berdasarkan slug; jika tidak ada → 404.
3. Sistem memuat komentar beserta user dan balasan.
4. Sistem mengecek session `viewed_post_{id}`.
5. Jika belum ada, sistem menambah `view_count` dan menandai session.
6. Sistem mengambil 4 berita terbit lain terbaru.
7. Sistem menampilkan view `frontend/berita/detail`.

**Alternate/Exception:**

- Post tidak terbit/tidak ada → 404.
- Session sudah menandai → `view_count` tidak bertambah lagi.

**Diagram:** ACT-04.

#### UC-P07 — Lihat Halaman Statis

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka menu tentang, sambutan, legalitas, atau kontak |
| Precondition | Tidak ada |
| Route | `/tentang-kami`, `/sambutan-ketua`, `/legalitas`, `/kontak` |
| Controller | `TentangController`, `SambutanController`, `LegalitasController`, `KontakController` |
| Model/Tabel | `Post` (khusus sambutan) |
| Postcondition | Halaman statis tampil |

**Alur utama:**

1. Pengunjung memilih salah satu halaman.
2. Sistem menampilkan view sesuai halaman.
3. Khusus sambutan, sistem juga mengambil 3 berita terbit terbaru.

**Alternate/Exception:** Tidak ada data berita → section berita kosong.

**Diagram:** ACT-04.

#### UC-P08 — Lihat Struktur Organisasi

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/struktur-organisasi` |
| Precondition | Tidak ada |
| Route | `GET /struktur-organisasi` |
| Controller | `StrukturOrganisasiController@index` |
| Model/Tabel | `StrukturOrganisasi` |
| Postcondition | Pohon organisasi tampil |

**Alur utama:**

1. Pengunjung membuka halaman struktur.
2. Sistem mengambil data `is_active = true` diurutkan `urutan`.
3. Sistem membangun tree berdasarkan `parent_id`.
4. Sistem menampilkan view `frontend/struktur/index`.

**Alternate/Exception:** Data kosong → tampilan kosong.

**Diagram:** ACT-04.

#### UC-P09 — Lihat Bidang dan Galeri Bidang

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/bidang` atau `/bidang/{bidang}` |
| Precondition | Tidak ada |
| Route | `GET /bidang`, `GET /bidang/{bidang}` |
| Controller | `BidangController@index/show` |
| Model/Tabel | `BidangGallery` |
| Postcondition | Daftar bidang/program kerja dan galeri dokumentasi tampil |

**Alur utama:**

1. Pengunjung membuka `/bidang`.
2. Sistem mengambil daftar bidang dan program kerja dari `BidangGallery::bidangPrograms()`.
3. Sistem mengambil galeri aktif yang dikelompokkan per bidang.
4. Jika pengunjung membuka detail bidang, sistem mencari data bidang; jika tidak ada → 404.
5. Sistem mengambil galeri aktif bidang tersebut, paginate 9.
6. Sistem menampilkan view `frontend/bidang/index` atau `frontend/bidang/galeri`.

**Alternate/Exception:**

- ID bidang tidak dikenal → 404.
- Tidak ada galeri → state kosong.

**Diagram:** ACT-04.

#### UC-P10 — Akses Sitemap XML

| Atribut | Nilai |
|---|---|
| Aktor | System, Guest |
| Trigger | Mesin pencari membuka `/sitemap.xml` |
| Precondition | Tidak ada |
| Route | `GET /sitemap.xml` |
| Controller | `SitemapController` (`__invoke`) |
| Model/Tabel | `Post`, `Campaign`, `BidangGallery` |
| Postcondition | XML sitemap dikembalikan; cache 3600 detik |

**Alur utama:**

1. Sistem menerima request `/sitemap.xml`.
2. Sistem mencoba cache `sitemap` (TTL 3600 detik).
3. Jika kosong, sistem menyusun URL statis, bidang, post terbit, dan campaign aktif.
4. Sistem menyimpan XML ke cache.
5. Sistem mengembalikan response `application/xml` dengan `Cache-Control: public, max-age=3600`.

**Alternate/Exception:** Tidak ada post/campaign → sitemap tetap berisi halaman statis.

**Diagram:** ACT-04.

### 3.3 Komentar

#### UC-C01 — Tulis Komentar atau Balasan

| Atribut | Nilai |
|---|---|
| Aktor | User, Member (email terverifikasi) |
| Trigger | Menekan tombol kirim komentar |
| Precondition | Login, email terverifikasi, post terbit |
| Route | `POST /berita/{slug}/komentar` (`auth`, `throttle:10,1`) |
| Controller | `BeritaController@storeComment` |
| Model/Tabel | `Comment`, `Post`, `User` |
| Postcondition | Komentar/balasan tersimpan; admin mendapat notifikasi email |

**Alur utama:**

1. User membuka detail berita.
2. User menulis komentar atau membalas komentar.
3. Browser mengirim POST.
4. Middleware memastikan login dan throttle 10 request/menit.
5. Sistem mengecek `hasVerifiedEmail()`; jika belum → JSON 403.
6. Sistem mencari post terbit; jika tidak ada → 404.
7. Sistem memvalidasi `body` wajib maksimal 1000 karakter dan `parent_id` opsional integer.
8. Jika `parent_id` diisi, sistem memastikan komentar induk milik post tersebut; jika tidak → 404.
9. Sistem membuat `Comment` dengan `user_id`, `parent_id`, dan `body`.
10. Sistem mengirim `NewCommentNotification` ke semua user role `admin` selain penulis.
11. Sistem merender partial `_comment` menjadi HTML.
12. Sistem mengembalikan JSON `{success, message, comment_html, comment_count}`.

**Alternate/Exception:**

- Belum login → 401 dari middleware.
- Email belum terverifikasi → JSON 403.
- Body kosong/lebih dari 1000 karakter → 422.
- Parent tidak valid → 404.
- Terlalu sering → 429.

**Diagram:** ACT-04, SEQ-04.

#### UC-C02 — Hapus Komentar Sendiri

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Menekan tombol hapus pada komentar sendiri |
| Precondition | Login; komentar milik sendiri |
| Route | `DELETE /komentar/{comment}` (`auth`) |
| Controller | `BeritaController@destroyComment` |
| Model/Tabel | `Comment` |
| Postcondition | Komentar dihapus; balasan ikut terhapus karena FK cascade |

**Alur utama:**

1. User menekan hapus.
2. Browser mengirim DELETE.
3. Middleware memastikan login.
4. Sistem membandingkan `comment.user_id` dengan user login.
5. Jika bukan pemilik → 403.
6. Sistem menghapus komentar.
7. Sistem mengembalikan JSON `{success, message}`.

**Alternate/Exception:**

- Bukan pemilik → 403.
- Komentar tidak ditemukan → 404.
- Komentar induk dihapus → balasan ikut terhapus (cascade).

**Diagram:** ACT-04, SEQ-04.

### 3.4 Donasi

#### UC-D01 — Buka Form Donasi

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Menekan tombol donasi pada detail program |
| Precondition | Campaign aktif |
| Route | `GET /program/{slug}/donasi` |
| Controller | `DonasiController@create` |
| Model/Tabel | `Campaign`, `Category`, `Donation` |
| Postcondition | Form donasi tampil |

**Alur utama:**

1. Pengunjung membuka form donasi.
2. Sistem mencari campaign aktif berdasarkan slug; jika tidak ada → 404.
3. Sistem memuat kategori dan jumlah donasi `paid`.
4. Sistem menampilkan view `frontend/donasi/create`.

**Alternate/Exception:** Campaign tidak aktif/tidak ada → 404.

**Diagram:** ACT-02, SEQ-02.

#### UC-D02 — Kirim Donasi Manual

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Mengirim form donasi + bukti transfer |
| Precondition | Campaign aktif; file bukti berupa gambar maksimal 5 MB |
| Route | `POST /program/{slug}/donasi` (`throttle:5,1`) |
| Controller | `DonasiController@store` |
| Model/Tabel | `Donation`, `Campaign`, `Category`, `User` |
| Postcondition | Donasi tersimpan status `pending`; email admin dikirim; job Telegram dikirim |

**Alur utama:**

1. Pengunjung mengisi nominal, metode pembayaran, pesan/doa, dan data donatur.
2. Guest wajib mengisi nama dan nomor telepon; email opsional.
3. User login wajib mengisi nomor telepon; nama diambil dari akun bila kosong.
4. Pengunjung mengunggah bukti transfer (gambar maksimal 5 MB).
5. Sistem mencari campaign aktif; jika tidak ada → 404.
6. Sistem memvalidasi:
   - `amount` 10.000–100.000.000,
   - `payment_method` salah satu dari `btn_syariah`, `jateng_syariah`, `bri`, `bsi`, `qris`,
   - `bukti_transfer` wajib gambar maksimal 5 MB,
   - `message` maksimal 500 karakter.
7. Sistem membuat `order_id` berformat `DNT-{uuid}`.
8. Sistem menyimpan file bukti ke disk `uploads` folder `bukti_transfer`.
9. Sistem membuat `Donation` dengan status `pending`, `platform_fee = 0`, relasi campaign/kategori/user, serta data donatur.
10. Sistem mengirim `NewDonationNotificationMail` ke `mpsi260325@gmail.com`; kegagalan email hanya dicatat di log.
11. Sistem dispatch job `SendTelegramNotification` berisi ringkasan donasi dan tombol validasi.
12. Sistem redirect ke `/donasi/sukses/{orderId}`.

**Alternate/Exception:**

- Validasi gagal → kembali ke form dengan error.
- Upload gagal → error validasi/IO.
- Email gagal → donasi tetap tersimpan; error dicatat.
- Telegram gagal → job memiliki 3 percobaan dan timeout 15 detik.
- Tidak ada integrasi Midtrans; pembayaran tidak otomatis.

**Diagram:** ACT-02, SEQ-02.

#### UC-D03 — Lihat Halaman Sukses Donasi

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Redirect setelah donasi atau membuka URL sukses |
| Precondition | `order_id` valid |
| Route | `GET /donasi/sukses/{orderId}` |
| Controller | `DonasiController@success` |
| Model/Tabel | `Donation`, `Campaign` |
| Postcondition | Ringkasan donasi tampil |

**Alur utama:**

1. Pengunjung membuka halaman sukses.
2. Sistem mencari donasi berdasarkan `order_id`.
3. Jika tidak ada → 404.
4. Jika user login dan donasi milik user lain → 403.
5. Sistem menampilkan view `frontend/donasi/sukses`.

**Alternate/Exception:**

- `order_id` tidak ada → 404.
- Donasi milik akun lain → 403.

**Diagram:** ACT-02, SEQ-02.

#### UC-D04 — Validasi Donasi

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Menekan tombol Validasi pada halaman validasi donasi |
| Precondition | Login admin; donasi status `pending` |
| Route | `/gba-mpsi/validasi-donasi` |
| Controller/Page | `App\Filament\Pages\ValidasiDonasi` |
| Model/Tabel | `Donation`, `Campaign`, `User` |
| Postcondition | Donasi `paid`; `current_amount` campaign bertambah; notifikasi Telegram terkirim |

**Alur utama:**

1. Admin membuka halaman validasi.
2. Sistem menampilkan donasi `pending` terbaru, polling 30 detik.
3. Admin memeriksa bukti transfer dan data donatur.
4. Admin menekan Validasi dan mengonfirmasi modal.
5. Sistem memperbarui donasi: `payment_status = paid`, `paid_at = now()`, `verified_at = now()`, `verified_by = admin id`.
6. Model `Donation` mendeteksi perubahan status dan menambahkan `amount` ke `campaigns.current_amount`.
7. Sistem dispatch Telegram “DONASI TERVERIFIKASI”.
8. Sistem menampilkan notifikasi sukses.

**Alternate/Exception:**

- Campaign tidak ditemukan → model tidak menambah `current_amount`.
- Status sudah `paid` → tidak ada penambahan ganda.
- Telegram gagal → job retry.

**Diagram:** ACT-02, SEQ-02, ST-01.

#### UC-D05 — Tolak Donasi

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Menekan tombol Tolak |
| Precondition | Login admin; donasi `pending` |
| Route | `/gba-mpsi/validasi-donasi` |
| Controller/Page | `App\Filament\Pages\ValidasiDonasi` |
| Model/Tabel | `Donation`, `Campaign` |
| Postcondition | Donasi `failed`; `current_amount` tidak bertambah |

**Alur utama:**

1. Admin membuka halaman validasi.
2. Admin memilih donasi dan menekan Tolak.
3. Admin mengonfirmasi modal.
4. Sistem memperbarui `payment_status = failed`, `verified_at = now()`, `verified_by = admin id`.
5. Model `Donation` hanya mengurangi `current_amount` jika status sebelumnya `paid`.
6. Sistem dispatch Telegram “DONASI DITOLAK”.
7. Sistem menampilkan notifikasi warning.

**Alternate/Exception:**

- Donasi sebelumnya `paid` lalu ditolak → `current_amount` dikurangi.
- Donasi `pending` ditolak → tidak ada perubahan `current_amount`.

**Diagram:** ACT-02, SEQ-02, ST-01.

### 3.5 Keanggotaan

#### UC-M01 — Buka Form Pendaftaran Anggota

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Membuka `/keanggotaan/daftar` |
| Precondition | Tidak ada; user/member dicek apakah sudah punya membership |
| Route | `GET /keanggotaan/daftar` |
| Controller | `KeanggotaanController@create` |
| Model/Tabel | `Membership` |
| Postcondition | Form pendaftaran tampil atau redirect dashboard |

**Alur utama:**

1. Pengunjung membuka form.
2. Jika user login sudah memiliki membership → redirect `/dashboard` dengan status.
3. Jika belum/guest → tampilkan form panjang (8 bagian + foto + pernyataan + tanda tangan).

**Alternate/Exception:**

- User sudah mendaftar → redirect dashboard.
- Guest tetap boleh mendaftar tanpa akun.

**Diagram:** ACT-03, SEQ-03.

#### UC-M02 — Kirim Pendaftaran Anggota

| Atribut | Nilai |
|---|---|
| Aktor | Guest, User, Member |
| Trigger | Mengirim form pendaftaran |
| Precondition | Belum punya membership (untuk user login) |
| Route | `POST /keanggotaan/daftar` (`throttle:5,1`) |
| Controller | `KeanggotaanController@store` |
| Model/Tabel | `Membership`, `User` |
| Postcondition | Membership status `pending`; email admin dikirim |

**Alur utama:**

1. Pengunjung mengisi 8 bagian form: data pribadi, alamat/keluarga, pendidikan/organisasi/pekerjaan, usaha/UMKM, kesehatan/kontak darurat, keanggotaan/komitmen, foto, pernyataan.
2. Pengunjung mengunggah foto (gambar maksimal 5 MB).
3. Pengunjung mencentang 8 pernyataan, mengisi tanggal, dan tanda tangan.
4. Sistem mengecek user login: jika sudah punya membership → redirect dashboard.
5. Sistem memvalidasi seluruh field wajib, `statement_accepted` minimal 8 item, `photo` gambar.
6. Sistem menyusun `name` dari `first_name` + `last_name`.
7. Sistem menyimpan foto ke disk `uploads` folder `membership_photos`.
8. Sistem membuat `Membership` dengan `user_id` (null untuk guest), status `pending`.
9. Model `Membership` menyimpan `name` otomatis.
10. Sistem mengirim `NewMembershipMail` ke admin; kegagalan dicatat di log.
11. User login → redirect dashboard dengan pesan sukses.
12. Guest → redirect home dengan pesan sukses.

**Alternate/Exception:**

- Validasi gagal → kembali ke form dengan error.
- User sudah punya membership → redirect dashboard.
- Email admin gagal → data tetap tersimpan.
- Guest tidak punya `user_id`; admin dapat menautkan user saat edit.

**Diagram:** ACT-03, SEQ-03.

#### UC-M03 — Lihat Daftar dan Filter Status Anggota

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Pendaftaran Anggota |
| Precondition | Login admin |
| Route | `/gba-mpsi/memberships` |
| Controller/Resource | `MembershipResource`, `ListMemberships` |
| Model/Tabel | `Membership`, `User` |
| Postcondition | Daftar anggota tampil dengan tab status |

**Alur utama:**

1. Admin membuka daftar.
2. Sistem menampilkan tab: Semua, Pending, Approved, Rejected.
3. Tabel menampilkan nama (dari user atau membership), WhatsApp/No HP, gender, status, tanggal daftar.
4. Admin dapat membuka edit atau menghapus.
5. Admin dapat menghapus massal.

**Alternate/Exception:**

- Guest membership tanpa user → nama/phone diambil dari kolom membership.
- Nomor HP tidak valid → link WhatsApp tidak dibuat.

**Diagram:** ACT-03, SEQ-03.

#### UC-M04 — Ubah Status Anggota

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Mengubah status pada form edit membership |
| Precondition | Login admin |
| Route | `/gba-mpsi/memberships/{record}/edit` |
| Controller/Resource | `EditMembership`, `MembershipForm` |
| Model/Tabel | `Membership`, `User` |
| Postcondition | Status berubah; role user menyesuaikan |

**Alur utama:**

1. Admin membuka edit membership.
2. Admin memilih status `pending`, `approved`, atau `rejected`.
3. Admin menyimpan.
4. Model `Membership` menyimpan perubahan.
5. Hook `saved` mengecek relasi user:
   - `approved` → `users.role = member`.
   - `rejected` atau `pending` → jika role `member`, dikembalikan ke `user`.
6. Perubahan tampil di daftar.

**Alternate/Exception:**

- Membership guest tanpa user → tidak ada perubahan role.
- User sudah role `admin` → hook hanya mengubah jika role `member`; role admin tidak diturunkan.
- Status tidak valid → validasi form.

**Diagram:** ACT-03, SEQ-03, ST-02.

#### UC-M05 — Hapus Data Anggota

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Menekan hapus pada membership |
| Precondition | Login admin |
| Route | `/gba-mpsi/memberships/{record}/edit` |
| Controller/Resource | `EditMembership`, `DeleteAction` |
| Model/Tabel | `Membership`, `User` |
| Postcondition | Membership dihapus; role member dikembalikan ke user bila perlu |

**Alur utama:**

1. Admin menekan hapus.
2. Admin mengonfirmasi.
3. Sistem menghapus membership.
4. Hook `deleted` mengecek user; jika role `member` → ubah ke `user`.
5. Daftar diperbarui.

**Alternate/Exception:**

- Membership guest → tidak ada user yang diubah.
- Bulk delete → hook berjalan per record.

**Diagram:** ACT-03, SEQ-03, ST-02.

### 3.6 Member Area

#### UC-U01 — Lihat Dashboard Member

| Atribut | Nilai |
|---|---|
| Aktor | User, Member |
| Trigger | Membuka `/dashboard` |
| Precondition | Login, email terverifikasi, bukan admin |
| Route | `GET /dashboard` (`auth`, `verified`, `redirect.admin`) |
| Controller | `DashboardController@index` |
| Model/Tabel | `User`, `Donation`, `Membership`, `Campaign` |
| Postcondition | Ringkasan donasi dan status keanggotaan tampil |

**Alur utama:**

1. User membuka `/dashboard`.
2. Middleware memastikan login, email terverifikasi, dan bukan admin.
3. Sistem menghitung total donasi `paid` dan jumlah transaksi `paid`.
4. Sistem mengambil 5 donasi terbaru beserta campaign.
5. Sistem mengambil membership user (jika ada).
6. Sistem menampilkan view `frontend/dashboard/index`.

**Alternate/Exception:**

- Email belum terverifikasi → halaman verification notice.
- Admin → redirect Filament.
- Belum punya donasi → total 0 dan daftar kosong.

**Diagram:** ACT-01.

### 3.7 Admin dan Filament

#### UC-G01 — Lihat Dashboard Admin

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Login atau membuka `/gba-mpsi` |
| Precondition | Role `admin`; lolos `canAccessPanel` |
| Route | `/gba-mpsi` |
| Controller/Page | Filament Dashboard + widget |
| Model/Tabel | `Donation`, `Category`, `Campaign` |
| Postcondition | Dashboard admin tampil |

**Alur utama:**

1. Admin login melalui `/login` atau `/gba-mpsi/login`.
2. Filament memanggil `canAccessPanel`; hanya role `admin` yang lolos.
3. Sistem menampilkan dashboard dengan widget yang ditemukan otomatis:
   - statistik donasi (`DonationStatsOverview`),
   - tren donasi (`DonationTrendChart`),
   - donasi per kategori (`DonationsByCategoryChart`),
   - statistik laporan keuangan (`FinancialReportStats`),
   - widget akun dan info Filament.

**Alternate/Exception:**

- Role user/member → tidak bisa mengakses panel.
- Session habis → redirect login Filament.

**Diagram:** ACT-04, SEQ-05.

#### UC-G02 — Kelola Campaign

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Program (Campaign) |
| Precondition | Login admin |
| Route | `/gba-mpsi/campaigns` |
| Controller/Resource | `CampaignResource`, `CampaignForm`, `CampaignsTable` |
| Model/Tabel | `Campaign`, `Category` |
| Postcondition | Campaign dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar campaign.
2. Admin menekan Create.
3. Admin mengisi kategori, judul, slug otomatis, batas waktu, status aktif, target dana, gambar, dan deskripsi.
4. Sistem memvalidasi field wajib dan slug unik.
5. Sistem menyimpan campaign.
6. Admin dapat mengedit, menghapus, atau menghapus massal.
7. Pada halaman edit, admin dapat mengelola update campaign, pencairan dana, dan riwayat donasi.

**Alternate/Exception:**

- Kategori belum ada → harus dibuat lewat UC-G03.
- Slug duplikat → validasi unik.
- Menghapus campaign → update dan pencairan cascade; donasi tetap ada dengan `campaign_id = null`.

**Diagram:** ACT-04, SEQ-05.

#### UC-G03 — Kelola Kategori

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Kategori |
| Precondition | Login admin |
| Route | `/gba-mpsi/categories` |
| Controller/Resource | `CategoryResource`, `CategoryForm` |
| Model/Tabel | `Category`, `Campaign`, `Donation` |
| Postcondition | Kategori dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar kategori.
2. Admin membuat kategori: nama, slug otomatis, tipe `campaign`/`zakat`, deskripsi, gambar.
3. Sistem menyimpan.
4. Admin dapat mengedit atau menghapus.
5. Menghapus kategori akan cascade ke campaign; donasi memakai `category_id = null`.

**Alternate/Exception:**

- Slug duplikat → error unik.
- Kategori masih dipakai campaign → campaign ikut terhapus karena cascade.

**Diagram:** ACT-04, SEQ-05.

#### UC-G04 — Kelola Berita

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Berita |
| Precondition | Login admin |
| Route | `/gba-mpsi/posts` |
| Controller/Resource | `PostResource`, `PostForm`, `PostsTable` |
| Model/Tabel | `Post`, `Comment` |
| Postcondition | Berita dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar berita.
2. Admin membuat berita: judul, slug otomatis, status publikasi, tanggal publikasi, gambar, konten, meta description, meta keywords.
3. Sistem memvalidasi slug unik dan konten wajib.
4. Sistem menyimpan.
5. Admin dapat mengedit, menghapus, menghapus massal, dan melihat komentar.
6. Berita hanya tampil publik jika `is_published = true`.

**Alternate/Exception:**

- Slug duplikat → error.
- Berita belum terbit → tidak muncul di halaman publik.
- Menghapus berita → komentar cascade.

**Diagram:** ACT-04, SEQ-05.

#### UC-G05 — Moderasi Komentar

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Komentar |
| Precondition | Login admin |
| Route | `/gba-mpsi/comments` |
| Controller/Resource | `CommentResource`, `CommentsTable` |
| Model/Tabel | `Comment`, `Post`, `User` |
| Postcondition | Komentar diedit/dihapus |

**Alur utama:**

1. Admin membuka daftar komentar.
2. Sistem menampilkan penulis, berita, isi, tipe (komentar/balasan), dan tanggal.
3. Admin dapat mengedit isi komentar.
4. Admin dapat menghapus komentar atau menghapus massal.
5. Admin juga dapat menghapus komentar dari relation manager pada berita.

**Alternate/Exception:**

- Menghapus komentar induk → balasan cascade.
- User penulis dihapus → komentar cascade.

**Diagram:** ACT-04, SEQ-05.

#### UC-G06 — Kelola Galeri

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Galeri |
| Precondition | Login admin |
| Route | `/gba-mpsi/galleries` |
| Controller/Resource | `GalleryResource`, `GalleryForm` |
| Model/Tabel | `Gallery` |
| Postcondition | Galeri dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar galeri.
2. Admin mengisi judul (opsional), deskripsi, dan gambar wajib.
3. Sistem menyimpan; trait `HandlesFiles` mengonversi gambar ke WebP.
4. Admin dapat mengedit dan menghapus.

**Alternate/Exception:**

- Gambar bukan format valid → validasi upload.
- Gambar lama diganti → file lama dihapus.

**Diagram:** ACT-04, SEQ-05.

#### UC-G07 — Kelola Banner

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Banner |
| Precondition | Login admin |
| Route | `/gba-mpsi/banners` |
| Controller/Resource | `BannerResource`, `BannerForm` |
| Model/Tabel | `Banner` |
| Postcondition | Banner dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar banner.
2. Admin mengunggah gambar (1200×550) dan memilih status aktif.
3. Sistem menyimpan.
4. Admin dapat mengedit dan menghapus.
5. Banner aktif tampil di slider beranda.

**Alternate/Exception:**

- Gambar wajib; tanpa gambar → validasi gagal.
- Banner nonaktif tidak tampil di beranda.

**Diagram:** ACT-04, SEQ-05.

#### UC-G08 — Kelola Galeri Bidang

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Galeri Bidang |
| Precondition | Login admin |
| Route | `/gba-mpsi/bidang-galleries` |
| Controller/Resource | `BidangGalleryResource`, `BidangGalleryForm` |
| Model/Tabel | `BidangGallery` |
| Postcondition | Galeri bidang dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar galeri bidang.
2. Admin memilih bidang dari opsi tetap, mengisi judul/deskripsi, mengunggah gambar, memilih aktif.
3. Sistem menyimpan.
4. Admin dapat mengedit dan menghapus.
5. Galeri aktif tampil di halaman bidang sesuai kunci bidang.

**Alternate/Exception:**

- Bidang tidak valid → validasi select.
- Galeri nonaktif tidak tampil.

**Diagram:** ACT-04, SEQ-05.

#### UC-G09 — Kelola Struktur Organisasi

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Struktur Organisasi |
| Precondition | Login admin |
| Route | `/gba-mpsi/struktur-organisasies/struktur-organisasis` |
| Controller/Resource | `StrukturOrganisasiResource`, form |
| Model/Tabel | `StrukturOrganisasi` |
| Postcondition | Nama/foto jabatan diperbarui |

**Alur utama:**

1. Admin membuka daftar struktur.
2. Sistem menampilkan jabatan, nama, induk, dan urutan.
3. Admin hanya dapat mengedit nama pejabat dan foto.
4. Jabatan, induk, dan urutan tidak dapat diubah dari panel.
5. Admin tidak dapat membuat atau menghapus jabatan dari panel.
6. Data awal berasal dari `StrukturOrganisasiSeeder`.

**Alternate/Exception:**

- Mencoba create → tombol tidak tersedia (`canCreate = false`).
- Parent tidak valid → data seed yang menentukan.

**Diagram:** ACT-04, SEQ-05.

#### UC-G10 — Kelola User

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu User |
| Precondition | Login admin |
| Route | `/gba-mpsi/users` |
| Controller/Resource | `UserResource`, `UserForm` |
| Model/Tabel | `User`, `Membership`, `Donation`, `Comment` |
| Postcondition | User dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka daftar user.
2. Admin dapat membuat user: nama, email, nomor WhatsApp, role `admin`/`user`, password.
3. Saat edit, role tersedia `admin`/`member`/`user`.
4. Password opsional saat edit; jika diisi, di-hash.
5. Admin dapat menghapus user atau menghapus massal.

**Alternate/Exception:**

- Email duplikat → validasi unik.
- Password kosong saat create → validasi wajib.
- Menghapus user → membership/komentar cascade; donasi user menjadi null; verified_by menjadi null.

**Diagram:** ACT-04, SEQ-05.

#### UC-G11 — Kelola Riwayat Donasi

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Riwayat Donasi |
| Precondition | Login admin |
| Route | `/gba-mpsi/donations` |
| Controller/Resource | `DonationResource`, `DonationForm`, `DonationsTable` |
| Model/Tabel | `Donation`, `Campaign`, `Category`, `User` |
| Postcondition | Donasi dilihat/diedit/dihapus/ditambah manual |

**Alur utama:**

1. Admin membuka riwayat donasi.
2. Sistem menampilkan donatur, telepon, campaign, nominal, metode, bukti, status, tanggal.
3. Admin dapat memfilter status.
4. Admin membuka edit; sebagian besar field hanya-baca, kecuali `payment_status`.
5. Admin dapat membuat donasi manual melalui aksi Create.
6. Admin dapat menghapus donasi atau menghapus massal.
7. Perubahan status memicu hook `Donation` untuk menyesuaikan `current_amount`.

**Alternate/Exception:**

- Mengubah status dari non-paid ke paid → `current_amount` bertambah.
- Mengubah status dari paid ke non-paid → `current_amount` berkurang.
- Menghapus donasi paid → `current_amount` berkurang.
- Campaign null → hook tidak mengubah apa pun.

**Diagram:** ACT-02, SEQ-02, SEQ-05.

#### UC-G12 — Kelola Update Campaign

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka edit campaign lalu tab Kabar Terbaru |
| Precondition | Login admin |
| Route | `/gba-mpsi/campaigns/{record}/edit` |
| Controller/Resource | `CampaignUpdatesRelationManager` |
| Model/Tabel | `CampaignUpdate`, `Campaign` |
| Postcondition | Update campaign dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka edit campaign.
2. Admin membuka relation manager “Kabar Terbaru”.
3. Admin membuat update: judul, isi rich text, gambar opsional.
4. Sistem menyimpan dan mengonversi gambar ke WebP bila perlu.
5. Admin dapat mengedit atau menghapus update.
6. Update terbaru tampil di detail campaign publik (maksimal 10).

**Alternate/Exception:**

- Gambar opsional; tanpa gambar tetap valid.
- Campaign dihapus → update cascade.

**Diagram:** ACT-04, SEQ-05.

#### UC-G13 — Kelola Pencairan Dana

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka edit campaign lalu tab Laporan Pencairan Dana |
| Precondition | Login admin |
| Route | `/gba-mpsi/campaigns/{record}/edit` |
| Controller/Resource | `CampaignDisbursementsRelationManager` |
| Model/Tabel | `CampaignDisbursement`, `Campaign` |
| Postcondition | Pencairan dibuat/diubah/dihapus |

**Alur utama:**

1. Admin membuka edit campaign.
2. Admin membuka relation manager pencairan.
3. Admin mengisi nominal, platform fee, tanggal, penerima, status, deskripsi, bukti opsional.
4. Sistem menyimpan.
5. Admin dapat mengedit atau menghapus.
6. Hanya pencairan `approved` yang dihitung di laporan keuangan dan ringkasan campaign.

**Alternate/Exception:**

- Bukti transfer opsional.
- Status `pending` tidak dihitung sebagai pengeluaran.
- Campaign dihapus → pencairan cascade.

**Diagram:** ACT-04, SEQ-05.

#### UC-G14 — Lihat Laporan Keuangan

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka menu Laporan Keuangan |
| Precondition | Login admin |
| Route | `/gba-mpsi/financial-report` |
| Controller/Page | `App\Filament\Pages\FinancialReport` |
| Model/Tabel | `Donation`, `CampaignDisbursement`, `Category` |
| Postcondition | Ringkasan dan export PDF/Excel tersedia |

**Alur utama:**

1. Admin membuka laporan.
2. Form terisi default: awal bulan sampai hari ini, kategori kosong.
3. Admin dapat mengubah rentang tanggal dan kategori.
4. Sistem menghitung:
   - total donasi `paid` pada rentang/kategori,
   - total pencairan `approved` pada rentang,
   - saldo bersih,
   - jumlah donasi `paid`.
5. Admin dapat mengunduh PDF atau Excel.
6. PDF memuat ringkasan, daftar donasi, dan pencairan.
7. Excel memuat baris pemasukan dan pengeluaran.

**Alternate/Exception:**

- Tidak ada data → laporan nol.
- Filter kategori hanya memengaruhi donasi; pencairan difilter berdasarkan tanggal.
- Export gagal → error dari DomPDF/Excel.

**Diagram:** ACT-04, SEQ-05.

#### UC-G15 — Akses Backend Beranda

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka `/backend/beranda` |
| Precondition | Login, email terverifikasi, role admin |
| Route | `GET /backend/beranda` (`auth`, `verified`, `is.admin`) |
| Controller | `BerandaController@beranda` |
| Model/Tabel | Tidak ada |
| Postcondition | Halaman menu admin Blade tampil |

**Alur utama:**

1. Admin membuka `/backend/beranda`.
2. Middleware memastikan login, verifikasi, dan role admin.
3. Sistem menampilkan view `backend/beranda/index`.

**Alternate/Exception:**

- Bukan admin → redirect `/dashboard`.
- Belum verifikasi → halaman verifikasi.

**Diagram:** ACT-04.

#### UC-G16 — Kelola Profil Admin

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Membuka profil di panel Filament |
| Precondition | Login admin |
| Route | `/gba-mpsi/profile` |
| Controller/Page | Filament profile page |
| Model/Tabel | `User` |
| Postcondition | Profil admin diperbarui |

**Alur utama:**

1. Admin membuka profil.
2. Admin mengubah data yang disediakan Filament.
3. Sistem menyimpan.
4. Perubahan berlaku pada akun admin.

**Alternate/Exception:**

- Email duplikat → validasi.
- Session habis → login ulang.

**Diagram:** ACT-01, SEQ-05.

#### UC-G17 — Logout Admin

| Atribut | Nilai |
|---|---|
| Aktor | Admin |
| Trigger | Menekan logout di panel atau `/logout` |
| Precondition | Login admin |
| Route | Aksi logout Filament; `POST /logout` |
| Controller/Page | Filament logout; `LoginController@destroy` |
| Model/Tabel | `sessions` |
| Postcondition | Session admin berakhir |

**Alur utama:**

1. Admin menekan logout.
2. Sistem mengakhiri session.
3. Sistem mengarahkan ke halaman login panel atau beranda, tergantung jalur logout.

**Alternate/Exception:** CSRF tidak valid → HTTP 419.

**Diagram:** ACT-01.

## 4. Kumpulan Diagram

Bagian ini memuat 20 diagram yang menjadi acuan utama. Diagram dibuat **per modul** agar tidak pecah menjadi puluhan gambar kecil; rincian setiap aksi tetap mengacu ke Bagian 2 dan Bagian 3.

### 4.1 Daftar Diagram

| ID | Jenis | Fokus | Use case terkait |
|---|---|---|---|
| UC-01 | Use case | Aktor dan modul use case | Semua |
| CL-01 | Class | Model domain dan relasi | Semua |
| ER-01 | Entity Relationship | Entitas dan kardinalitas | Semua |
| LR-01 | Logical Record Structure | Tabel, PK, FK, dan relasi fisik | Semua |
| DFD-00 | Context diagram | Batas sistem dan entitas eksternal | Semua |
| DFD-01 | DFD level 0 | Proses utama dan data store | Semua |
| DFD-02 | DFD level 1 | Donasi manual dan validasi | UC-D01..D05 |
| DFD-03 | DFD level 1 | Pendaftaran dan persetujuan anggota | UC-M01..M05 |
| DFD-04 | DFD level 1 | Admin, konten, dan laporan | UC-G01..G17 |
| ACT-01 | Activity | Autentikasi dan akun | UC-A01..A12, UC-U01 |
| ACT-02 | Activity | Donasi dan validasi | UC-D01..D05 |
| ACT-03 | Activity | Keanggotaan | UC-M01..M05 |
| ACT-04 | Activity | Konten publik, komentar, admin, laporan | UC-P01..P10, UC-C01..C02, UC-G01..G17 |
| SEQ-01 | Sequence | Registrasi, login, Google, reset password | UC-A01..A06 |
| SEQ-02 | Sequence | Submit donasi dan keputusan admin | UC-D01..D05 |
| SEQ-03 | Sequence | Submit anggota dan persetujuan admin | UC-M01..M05 |
| SEQ-04 | Sequence | Komentar dan hapus komentar | UC-C01..C02 |
| SEQ-05 | Sequence | CRUD Filament dan laporan keuangan | UC-G01..G17 |
| ST-01 | State machine | Status donasi | UC-D02, UC-D04, UC-D05, UC-G11 |
| ST-02 | State machine | Status keanggotaan | UC-M02, UC-M04, UC-M05 |

### 4.2 UC-01 — Use Case Diagram

Diagram ini menampilkan aktor dan **modul use case**. Semua 52 aksi rinci ada pada katalog Bagian 2; masing-masing tetap terhubung ke modul di bawah ini.

```mermaid
flowchart LR
    G(["Guest"])
    U(["User"])
    M(["Member"])
    A(["Admin"])
    S(["System"])

    UC1(["Autentikasi dan Akun<br/>12 use case"])
    UC2(["Konten Publik<br/>10 use case"])
    UC3(["Donasi Manual<br/>5 use case"])
    UC4(["Keanggotaan<br/>5 use case"])
    UC5(["Komentar Berita<br/>2 use case"])
    UC6(["Member Area<br/>1 use case"])
    UC7(["Admin Filament<br/>17 use case"])
    UC8(["Layanan Sistem<br/>email, Telegram, cache, WebP, sitemap"])

    G --> UC1
    G --> UC2
    G --> UC3
    G --> UC4

    U --> UC1
    U --> UC2
    U --> UC3
    U --> UC4
    U --> UC5
    U --> UC6

    M --> UC1
    M --> UC2
    M --> UC3
    M --> UC5
    M --> UC6

    A --> UC1
    A --> UC2
    A --> UC3
    A --> UC4
    A --> UC5
    A --> UC7

    S --> UC7
    S --> UC8
```

Catatan:
- Guest tidak dapat menulis komentar, menghapus komentar, atau membuka dashboard.
- Member adalah User dengan `users.role = member`; hak aksesnya sama dengan User.
- Admin memakai panel Filament dan tetap dapat membuka halaman publik.
- System bukan aktor manusia; ia menjalankan queue, cache, konversi WebP, dan sitemap.

### 4.3 CL-01 — Class Diagram

```mermaid
classDiagram
    direction LR

    class User {
        +bigint id
        +string name
        +string email
        +string password
        +string google_id
        +string avatar_url
        +string phone_number
        +string role
        +timestamp email_verified_at
        +membership()
        +donations()
        +comments()
        +canAccessPanel()
    }

    class Membership {
        +bigint id
        +bigint user_id
        +string name
        +string email
        +string phone
        +date dob
        +string gender
        +string address
        +string status
        +json social_media
        +json organizational_history
        +json skills
        +json mpsi_membership_type
        +json monthly_donation_amount
        +string photo
        +boolean statement_accepted
        +string signature
        +user()
    }

    class Donation {
        +bigint id
        +string order_id
        +bigint user_id
        +bigint campaign_id
        +bigint category_id
        +string donor_name
        +string donor_email
        +string donor_phone
        +decimal amount
        +decimal platform_fee
        +string payment_method
        +string payment_status
        +boolean is_anonymous
        +string bukti_transfer
        +timestamp paid_at
        +timestamp verified_at
        +bigint verified_by
        +user()
        +campaign()
        +category()
        +verifiedBy()
        +paymentMethodLabel()
    }

    class Campaign {
        +bigint id
        +bigint category_id
        +string title
        +string slug
        +text description
        +string image
        +decimal target_amount
        +decimal current_amount
        +date end_date
        +boolean is_active
        +category()
        +campaignUpdates()
        +campaignDisbursements()
        +donations()
    }

    class Category {
        +bigint id
        +string name
        +string slug
        +string type
        +string image
        +text description
        +campaigns()
        +donations()
    }

    class CampaignUpdate {
        +bigint id
        +bigint campaign_id
        +string title
        +text content
        +string image
        +campaign()
    }

    class CampaignDisbursement {
        +bigint id
        +bigint campaign_id
        +decimal amount
        +decimal platform_fee
        +date disbursement_date
        +string recipient_name
        +text description
        +string proof_of_transfer
        +string status
        +campaign()
    }

    class Post {
        +bigint id
        +string title
        +string slug
        +text content
        +string image
        +boolean is_published
        +datetime published_at
        +int view_count
        +comments()
        +excerpt()
    }

    class Comment {
        +bigint id
        +bigint post_id
        +bigint user_id
        +bigint parent_id
        +text body
        +post()
        +user()
        +parent()
        +replies()
    }

    class Gallery {
        +bigint id
        +string title
        +text description
        +string image
    }

    class Banner {
        +bigint id
        +string image
        +boolean is_active
    }

    class BidangGallery {
        +bigint id
        +string bidang
        +string image
        +string title
        +string description
        +boolean is_active
        +bidangOptions()
        +bidangPrograms()
        +findBidang()
        +groupedGalleries()
    }

    class StrukturOrganisasi {
        +bigint id
        +string jabatan
        +string nama
        +string foto_url
        +bigint parent_id
        +int urutan
        +boolean is_active
        +parent()
        +children()
        +scopeRoot()
    }

    User "1" --> "0..1" Membership : mengajukan
    User "1" --> "0..*" Donation : membuat
    User "1" --> "0..*" Donation : memverifikasi
    User "1" --> "0..*" Comment : menulis
    Category "1" --> "0..*" Campaign : mengelompokkan
    Category "1" --> "0..*" Donation : mengklasifikasikan
    Campaign "1" --> "0..*" Donation : menerima
    Campaign "1" --> "0..*" CampaignUpdate : memiliki kabar
    Campaign "1" --> "0..*" CampaignDisbursement : menyalurkan
    Post "1" --> "0..*" Comment : memiliki
    Comment "0..1" --> "0..*" Comment : membalas
    StrukturOrganisasi "0..1" --> "0..*" StrukturOrganisasi : parent
```

Catatan implementasi:
- `HandlesFiles` adalah trait yang dipakai `Campaign`, `CampaignUpdate`, `CampaignDisbursement`, `Category`, `Donation`, `Membership`, `Post`, `Gallery`, `Banner`, `BidangGallery`, dan `StrukturOrganisasi`. Trait ini mengonversi gambar JPG/JPEG/PNG/GIF ke WebP dan menghapus file lama.
- `Donation` memiliki hook `updating` dan `deleting` yang mengubah `campaigns.current_amount`.
- `Membership` memiliki hook `saving`, `saved`, dan `deleted` yang menyusun nama serta menyinkronkan `users.role`.
- Controller dan service tidak dimasukkan sebagai kelas domain agar diagram tetap terbaca. Pemetaannya ada di Bagian 8.
- `Donation.order_id`, `snap_token`, dan `transaction_id` adalah field legacy Midtrans; alur aktif tidak mengisinya kecuali `order_id` yang dipakai sebagai nomor donasi internal.

### 4.4 ER-01 — Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o| MEMBERSHIPS : "mengajukan"
    USERS ||--o{ DONATIONS : "membuat"
    USERS ||--o{ DONATIONS : "memverifikasi"
    USERS ||--o{ COMMENTS : "menulis"
    CATEGORIES ||--o{ CAMPAIGNS : "mengelompokkan"
    CATEGORIES ||--o{ DONATIONS : "mengklasifikasikan"
    CAMPAIGNS ||--o{ CAMPAIGN_UPDATES : "memiliki"
    CAMPAIGNS ||--o{ CAMPAIGN_DISBURSEMENTS : "menyalurkan"
    CAMPAIGNS ||--o{ DONATIONS : "menerima"
    POSTS ||--o{ COMMENTS : "memiliki"
    COMMENTS ||--o{ COMMENTS : "membalas"
    STRUKTUR_ORGANISASI ||--o{ STRUKTUR_ORGANISASI : "bawahan"

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string google_id UK
        string avatar_url
        string phone_number
        enum role
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        enum type
        string image
        text description
        timestamp created_at
        timestamp updated_at
    }

    CAMPAIGNS {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        text description
        string image
        decimal target_amount
        decimal current_amount
        date end_date
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    CAMPAIGN_UPDATES {
        bigint id PK
        bigint campaign_id FK
        string title
        text content
        string image
        timestamp created_at
        timestamp updated_at
    }

    CAMPAIGN_DISBURSEMENTS {
        bigint id PK
        bigint campaign_id FK
        decimal amount
        decimal platform_fee
        date disbursement_date
        string recipient_name
        text description
        string proof_of_transfer
        enum status
        timestamp created_at
        timestamp updated_at
    }

    MEMBERSHIPS {
        bigint id PK
        bigint user_id FK
        string name
        string email
        string phone
        date dob
        enum gender
        text address
        string field_of_interest
        text motivation
        enum status
        string photo
        boolean statement_accepted
        date statement_date
        text signature
        timestamp created_at
        timestamp updated_at
    }

    DONATIONS {
        bigint id PK
        string order_id UK
        bigint user_id FK
        bigint campaign_id FK
        bigint category_id FK
        string donor_name
        string donor_email
        string donor_phone
        decimal amount
        decimal platform_fee
        string payment_method
        enum payment_status
        boolean is_anonymous
        text message
        string bukti_transfer
        string snap_token
        string transaction_id
        timestamp paid_at
        timestamp verified_at
        bigint verified_by FK
        timestamp created_at
        timestamp updated_at
    }

    POSTS {
        bigint id PK
        string title
        string slug UK
        text content
        int view_count
        string image
        string meta_description
        string meta_keywords
        boolean is_published
        datetime published_at
        timestamp created_at
        timestamp updated_at
    }

    COMMENTS {
        bigint id PK
        bigint post_id FK
        bigint user_id FK
        bigint parent_id FK
        text body
        timestamp created_at
        timestamp updated_at
    }

    GALLERIES {
        bigint id PK
        string title
        text description
        string image
        timestamp created_at
        timestamp updated_at
    }

    BANNERS {
        bigint id PK
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    BIDANG_GALLERIES {
        bigint id PK
        string bidang
        string image
        string title
        string description
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    STRUKTUR_ORGANISASI {
        bigint id PK
        string jabatan
        string nama
        string foto_url
        bigint parent_id FK
        int urutan
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
```

Catatan:
- `memberships` memiliki puluhan kolom tambahan (data pribadi, pendidikan, keluarga, alamat, keahlian, usaha, kesehatan, komitmen). Kolom lengkap ada pada Bagian 7.
- `galleries`, `banners`, dan `bidang_galleries` tidak memiliki relasi foreign key ke tabel lain.
- Tabel framework (`password_reset_tokens`, `sessions`, `cache`, `jobs`, `job_batches`, `failed_jobs`) tidak digambar sebagai entitas domain; daftarnya ada pada Lampiran 9.3.

### 4.5 LR-01 — Logical Record Structure

Diagram LR-01 menekankan **tabel fisik, primary key, foreign key, dan arah relasi**. Kolom lengkap beserta tipe dan constraint ada pada Bagian 7.

```mermaid
classDiagram
    direction LR

    class users {
        +bigint id PK
        +string name
        +string email UK
        +string password
        +string google_id UK
        +string avatar_url
        +string phone_number
        +enum role
        +timestamp email_verified_at
    }

    class memberships {
        +bigint id PK
        +bigint user_id FK
        +string name
        +string email
        +string phone
        +enum status
        +string photo
        +boolean statement_accepted
    }

    class donations {
        +bigint id PK
        +string order_id UK
        +bigint user_id FK
        +bigint campaign_id FK
        +bigint category_id FK
        +decimal amount
        +decimal platform_fee
        +enum payment_status
        +string bukti_transfer
        +bigint verified_by FK
    }

    class campaigns {
        +bigint id PK
        +bigint category_id FK
        +string title
        +string slug UK
        +decimal target_amount
        +decimal current_amount
        +boolean is_active
    }

    class categories {
        +bigint id PK
        +string name
        +string slug UK
        +enum type
    }

    class campaign_updates {
        +bigint id PK
        +bigint campaign_id FK
        +string title
        +text content
        +string image
    }

    class campaign_disbursements {
        +bigint id PK
        +bigint campaign_id FK
        +decimal amount
        +decimal platform_fee
        +enum status
    }

    class posts {
        +bigint id PK
        +string title
        +string slug UK
        +text content
        +int view_count
        +boolean is_published
    }

    class comments {
        +bigint id PK
        +bigint post_id FK
        +bigint user_id FK
        +bigint parent_id FK
        +text body
    }

    class galleries {
        +bigint id PK
        +string title
        +string image
    }

    class banners {
        +bigint id PK
        +string image
        +boolean is_active
    }

    class bidang_galleries {
        +bigint id PK
        +string bidang
        +string image
        +boolean is_active
    }

    class struktur_organisasi {
        +bigint id PK
        +string jabatan
        +bigint parent_id FK
        +int urutan
        +boolean is_active
    }

    users "1" --> "0..1" memberships : user_id
    users "1" --> "0..*" donations : user_id
    users "1" --> "0..*" donations : verified_by
    users "1" --> "0..*" comments : user_id
    categories "1" --> "0..*" campaigns : category_id
    categories "1" --> "0..*" donations : category_id
    campaigns "1" --> "0..*" donations : campaign_id
    campaigns "1" --> "0..*" campaign_updates : campaign_id
    campaigns "1" --> "0..*" campaign_disbursements : campaign_id
    posts "1" --> "0..*" comments : post_id
    comments "0..1" --> "0..*" comments : parent_id
    struktur_organisasi "0..1" --> "0..*" struktur_organisasi : parent_id
```

### 4.6 DFD-00 — Context Diagram

```mermaid
flowchart LR
    G["Guest"]
    U["User / Member"]
    A["Admin"]
    O["Google OAuth"]
    M["SMTP / Email"]
    T["Telegram API"]
    P0(("0<br/>Sistem MPS Indonesia"))

    G -->|"registrasi, login, donasi, pendaftaran anggota, komentar"| P0
    P0 -->|"halaman publik, bukti sukses, status"| G
    U -->|"login, profil, donasi, komentar, dashboard"| P0
    P0 -->|"dashboard, profil, konten, notifikasi"| U
    A -->|"login admin, CRUD, validasi, laporan"| P0
    P0 -->|"tabel admin, ringkasan, PDF/Excel"| A
    P0 -->|"redirect dan callback"| O
    O -->|"profil Google"| P0
    P0 -->|"email notifikasi"| M
    P0 -->|"pesan dan tombol validasi"| T
```

### 4.7 DFD-01 — DFD Level 0

```mermaid
flowchart LR
    G["Guest"]
    U["User / Member"]
    A["Admin"]
    M["SMTP"]
    T["Telegram API"]
    O["Google OAuth"]

    P1(("P1<br/>Autentikasi dan Akun"))
    P2(("P2<br/>Konten Publik"))
    P3(("P3<br/>Donasi"))
    P4(("P4<br/>Keanggotaan"))
    P5(("P5<br/>Komentar"))
    P6(("P6<br/>Admin Filament"))
    P7(("P7<br/>Laporan dan Notifikasi"))

    D1[("D1<br/>users")]
    D2[("D2<br/>categories, campaigns, campaign_updates")]
    D3[("D3<br/>donations")]
    D4[("D4<br/>memberships")]
    D5[("D5<br/>posts")]
    D6[("D6<br/>comments")]
    D7[("D7<br/>galleries, banners, bidang_galleries, struktur_organisasi")]
    D8[("D8<br/>campaign_disbursements")]

    G -->|"kredensial"| P1
    U -->|"kredensial"| P1
    A -->|"kredensial panel"| P1
    P1 <-->|"baca/tulis akun dan role"| D1
    P1 <-->|"OAuth"| O

    G -->|"permintaan halaman"| P2
    U -->|"permintaan halaman"| P2
    P2 -->|"konten publik"| G
    P2 -->|"konten publik"| U
    P2 <-->|"baca konten"| D2
    P2 <-->|"baca berita"| D5
    P2 <-->|"baca komentar"| D6
    P2 <-->|"baca konten statis"| D7

    G -->|"data donasi"| P3
    U -->|"data donasi"| P3
    P3 <-->|"baca program, tulis nominal"| D2
    P3 <-->|"tulis/baca donasi"| D3
    P3 -->|"notifikasi"| P7

    G -->|"form anggota"| P4
    U -->|"form anggota"| P4
    P4 <-->|"tulis pendaftaran"| D4
    P4 <-->|"tautkan akun"| D1
    P4 -->|"notifikasi"| P7

    U -->|"komentar"| P5
    P5 <-->|"baca berita"| D5
    P5 <-->|"tulis komentar"| D6
    P5 -->|"notifikasi"| P7

    A -->|"CRUD dan validasi"| P6
    P6 -->|"tabel dan form"| A
    P6 <-->|"kelola konten"| D2
    P6 <-->|"kelola berita"| D5
    P6 <-->|"moderasi komentar"| D6
    P6 <-->|"kelola konten statis"| D7
    P6 <-->|"validasi donasi"| D3
    P6 <-->|"kelola pencairan"| D8
    P6 <-->|"kelola anggota"| D4
    P6 -->|"permintaan laporan"| P7

    P7 <-->|"baca donasi"| D3
    P7 <-->|"baca pencairan"| D8
    P7 -->|"email"| M
    P7 -->|"pesan"| T
```

### 4.8 DFD-02 — Donasi Manual

```mermaid
flowchart TB
    G["Guest / User"]
    A["Admin"]
    M["SMTP"]
    T["Telegram API"]
    Q["Queue"]

    P31(("P3.1<br/>Buat donasi"))
    P32(("P3.2<br/>Kirim notifikasi"))
    P33(("P3.3<br/>Validasi donasi"))
    P34(("P3.4<br/>Sinkron campaign"))
    P35(("P3.5<br/>Tolak donasi"))

    D2[("D2<br/>campaigns")]
    D3[("D3<br/>donations")]
    F1[("F1<br/>bukti_transfer")]

    G -->|"nominal, metode, data donatur, bukti"| P31
    D2 -->|"program aktif"| P31
    P31 -->|"simpan file"| F1
    P31 -->|"donation pending"| D3
    P31 -->|"email admin"| M
    P31 -->|"dispatch job"| Q
    Q --> P32
    P32 -->|"pesan baru"| T

    A -->|"buka daftar pending"| P33
    P33 -->|"baca"| D3
    P33 -->|"status paid"| D3
    P33 -->|"paid_at, verified_at, verified_by"| D3
    P33 -->|"status paid"| P34
    P34 -->|"current_amount bertambah"| D2
    P33 -->|"job tervalidasi"| Q

    A -->|"tolak"| P35
    P35 -->|"status failed"| D3
    P35 -->|"verified_at, verified_by"| D3
    P35 -->|"job ditolak"| Q
```

Catatan:
- `P3.1` menyimpan `payment_status = pending`; `P3.3` mengubahnya menjadi `paid`; `P3.5` menjadi `failed`.
- `P3.4` adalah efek hook `Donation::updating`, bukan proses HTTP terpisah.
- Bukti transfer wajib ada pada alur publik; admin dapat mengubah status melalui form donasi.
- File bukti disimpan di disk `uploads`, direktori `bukti_transfer`.

### 4.9 DFD-03 — Keanggotaan

```mermaid
flowchart TB
    G["Guest"]
    U["User / Member"]
    A["Admin"]
    M["SMTP"]

    P41(("P4.1<br/>Form pendaftaran"))
    P42(("P4.2<br/>Simpan pendaftaran"))
    P43(("P4.3<br/>Ubah status"))
    P44(("P4.4<br/>Sinkron role user"))

    D1[("D1<br/>users")]
    D4[("D4<br/>memberships")]
    F2[("F2<br/>membership_photos")]

    G --> P41
    U --> P41
    P41 -->|"cek membership"| D4
    P41 -->|"form 8 bagian"| G
    P41 -->|"form 8 bagian"| U

    G -->|"data anggota, foto, pernyataan"| P42
    U -->|"data anggota, foto, pernyataan"| P42
    P42 -->|"validasi inline"| P42
    P42 -->|"simpan foto"| F2
    P42 -->|"membership pending"| D4
    P42 -->|"user_id bila login"| D1
    P42 -->|"email admin"| M

    A -->|"buka edit"| P43
    P43 -->|"baca data"| D4
    P43 -->|"approved / rejected / pending"| D4
    P43 -->|"status approved"| P44
    P43 -->|"status rejected/pending"| P44
    P44 -->|"role member"| D1
    P44 -->|"role user"| D1
```

Catatan:
- Guest boleh mendaftar tanpa akun; `memberships.user_id` bernilai `NULL`.
- User/Member yang sudah punya `membership` ditolak dan diarahkan ke dashboard.
- `P4.4` adalah efek hook `Membership::saved` dan `Membership::deleted`.
- Menghapus membership milik user dengan role `member` mengembalikan role menjadi `user`.

### 4.10 DFD-04 — Admin, Konten, dan Laporan

```mermaid
flowchart LR
    A["Admin"]
    M["SMTP"]
    T["Telegram API"]
    PDF["PDF / Excel"]

    P61(("P6.1<br/>Autentikasi panel"))
    P62(("P6.2<br/>CRUD konten dan data"))
    P63(("P6.3<br/>Proses gambar"))
    P64(("P6.4<br/>Agregasi laporan"))
    P65(("P6.5<br/>Export laporan"))

    D1[("D1<br/>users")]
    D2[("D2<br/>campaigns dan kategori")]
    D3[("D3<br/>donations")]
    D4[("D4<br/>memberships")]
    D5[("D5<br/>posts")]
    D6[("D6<br/>comments")]
    D7[("D7<br/>konten statis")]
    D8[("D8<br/>disbursements")]
    F3[("F3<br/>file gambar")]

    A -->|"login"| P61
    P61 <-->|"cek role admin"| D1
    P61 -->|"akses panel"| A

    A -->|"create/edit/delete"| P62
    P62 -->|"tabel dan validasi"| A
    P62 <-->|"campaign, kategori, update"| D2
    P62 <-->|"donasi"| D3
    P62 <-->|"anggota"| D4
    P62 <-->|"berita"| D5
    P62 <-->|"komentar"| D6
    P62 <-->|"galeri, banner, bidang, struktur"| D7
    P62 <-->|"pencairan"| D8
    P62 -->|"upload gambar"| P63
    P63 -->|"konversi WebP / hapus file lama"| F3

    A -->|"filter tanggal dan kategori"| P64
    P64 <-->|"donasi paid"| D3
    P64 <-->|"pencairan approved"| D8
    P64 -->|"ringkasan"| A
    A -->|"unduh"| P65
    P65 -->|"data laporan"| PDF
    P65 -->|"file"| A

    P62 -->|"validasi donasi"| M
    P62 -->|"notifikasi admin"| T
```

Catatan:
- CRUD Filament mencakup campaign, kategori, berita, komentar, galeri, banner, bidang gallery, struktur organisasi, pengguna, riwayat donasi, update campaign, dan pencairan.
- Cache `homepage` (300 detik) dan `sitemap` (3600 detik) tidak diinvalidasi eksplisit oleh CRUD; perubahan konten dapat terlihat setelah TTL habis.
- Export laporan tidak menyimpan file permanen; respons langsung diunduh.

### 4.11 ACT-01 — Autentikasi dan Akun

```mermaid
flowchart TD
    S([Mulai]) --> J{"Jenis aksi"}

    J -- Registrasi --> R1["Buka /register"]
    R1 --> R2["Isi nama, email, password, konfirmasi"]
    R2 --> R3["POST /register"]
    R3 --> R4["Validasi inline dan email unik"]
    R4 --> R5{"Valid?"}
    R5 -- Tidak --> R6["Tampilkan error"] --> R2
    R5 -- Ya --> R7["User::create role user"]
    R7 --> R8["event Registered + Auth::login"]
    R8 --> R9["Redirect /dashboard"]
    R9 --> R10["Middleware verified menampilkan notice verifikasi"]
    R10 --> E([Selesai])

    J -- Login --> L1["Buka /login"]
    L1 --> L2["Isi email dan password"]
    L2 --> L3["POST /login"]
    L3 --> L4["Validasi input dan RateLimiter 5 percobaan per menit"]
    L4 --> L5{"Kredensial valid?"}
    L5 -- Tidak --> L6["RateLimiter hit dan error"] --> L2
    L5 -- Ya --> L7["Session regenerate"]
    L7 --> L8{"Role admin?"}
    L8 -- Ya --> L9["Redirect /gba-mpsi"]
    L8 -- Tidak --> L10["Redirect /dashboard"]
    L9 --> E
    L10 --> E

    J -- "Login Google" --> O1["GET /auth/google"]
    O1 --> O2["Redirect ke Google OAuth"]
    O2 --> O3["Callback /auth/google/callback"]
    O3 --> O4["Socialite mengambil profil Google"]
    O4 --> O5{"google_id atau email sudah ada?"}
    O5 -- "Akun ditemukan" --> O6["Tautkan google_id; isi avatar dan verifikasi bila kosong"]
    O5 -- "Akun baru" --> O7["Buat user role user; email dianggap terverifikasi"]
    O6 --> O8["Auth::login"]
    O7 --> O8
    O8 --> O9["Redirect /dashboard"]
    O9 --> E

    J -- "Lupa password" --> P1["GET /forgot-password"]
    P1 --> P2["Masukkan email"]
    P2 --> P3["POST /forgot-password, throttle 3 per menit"]
    P3 --> P4["Kirim tautan reset ke email"]
    P4 --> P5["Buka /reset-password/{token}"]
    P5 --> P6["Isi email, password baru, konfirmasi"]
    P6 --> P7["POST /reset-password"]
    P7 --> P8{"Token dan email valid?"}
    P8 -- Tidak --> P9["Tampilkan error"] --> P5
    P8 -- Ya --> P10["Update password user"]
    P10 --> P11["Redirect login"]
    P11 --> E

    J -- "Aksi akun" --> A1["Verifikasi email / kirim ulang verifikasi / konfirmasi password / ubah password / edit profil / hapus akun"]
    A1 --> A2["Middleware auth dan aturan masing-masing aksi"]
    A2 --> A3{"Berhasil?"}
    A3 -- Ya --> E
    A3 -- Tidak --> A4["Tampilkan validasi atau error"] --> A1

    J -- Logout --> X1["POST /logout"]
    X1 --> X2["Auth::logout; invalidate session; regenerate token"]
    X2 --> X3["Redirect /"]
    X3 --> E
```

Catatan:
- Registrasi tidak langsung membuka dashboard penuh karena route `/dashboard` memakai middleware `verified`.
- Login Google selalu menuju `/dashboard`; jika akun adalah admin, middleware `redirect.admin` kemudian mengarahkan ke panel Filament.
- Aksi akun yang membutuhkan verifikasi atau konfirmasi password tetap mengikuti middleware Breeze.
- Admin dapat mengubah profil panel melalui Filament; alur itu ada pada ACT-04.

### 4.12 ACT-02 — Donasi dan Validasi

```mermaid
flowchart TD
    S([Mulai]) --> A["Guest/User membuka detail program"]
    A --> B["Klik tombol donasi"]
    B --> C["DonasiController@create mencari campaign aktif"]
    C --> D{"Campaign ditemukan?"}
    D -- Tidak --> D1["HTTP 404"] --> E([Selesai])
    D -- Ya --> F["Tampilkan form donasi"]
    F --> G["Isi nominal, metode, data donatur, pesan, bukti transfer"]
    G --> H["POST /program/{slug}/donasi, throttle 5 per menit"]
    H --> I["Validasi inline"]
    I --> J{"Valid?"}
    J -- Tidak --> J1["Tampilkan error validasi"] --> F
    J -- Ya --> K["Generate order_id DNT-UUID"]
    K --> L["Simpan bukti ke disk uploads/bukti_transfer"]
    L --> M["Donation::create dengan status pending"]
    M --> N["Kirim email NewDonationNotificationMail ke admin"]
    N --> N1{"Email berhasil?"}
    N1 -- Tidak --> N2["Log error; alur lanjut"]
    N1 -- Ya --> O["Dispatch SendTelegramNotification"]
    N2 --> O
    O --> P["Redirect /donasi/sukses/{orderId}"]
    P --> Q["Donatur melihat status pending"]
    Q --> R["Admin membuka Validasi Donasi"]
    R --> S1{"Keputusan admin"}
    S1 -- Valid --> T["Update paid, paid_at, verified_at, verified_by"]
    T --> T1["Hook Donation::updating menambah current_amount campaign"]
    T1 --> T2["Dispatch Telegram tervalidasi"]
    T2 --> E
    S1 -- Tolak --> U["Update failed, verified_at, verified_by"]
    U --> U1["Dispatch Telegram ditolak"]
    U1 --> E
```

Catatan:
- Validasi minimal nominal adalah Rp 10.000 dan maksimal Rp 100.000.000.
- Bukti transfer wajib berupa gambar maksimal 5 MB.
- Guest wajib mengisi nama dan telepon; email opsional. User login memakai nama dan email akun bila field guest tidak ada.
- Campaign yang tidak aktif menghasilkan 404.
- Status `paid` dapat dikoreksi kembali melalui edit donasi; hook yang sama akan menyesuaikan `current_amount`.

### 4.13 ACT-03 — Keanggotaan

```mermaid
flowchart TD
    S([Mulai]) --> A["Buka /keanggotaan/daftar"]
    A --> B{"Sudah punya membership?"}
    B -- Ya --> B1["Redirect /dashboard"] --> E([Selesai])
    B -- Tidak --> C["Tampilkan form 8 bagian"]
    C --> D["Isi data pribadi, alamat, pendidikan, usaha, kesehatan, komitmen, foto, tanda tangan"]
    D --> F["POST /keanggotaan/daftar, throttle 5 per menit"]
    F --> G["Validasi inline; 8 pernyataan wajib dicentang"]
    G --> H{"Valid?"}
    H -- Tidak --> H1["Tampilkan error"] --> C
    H -- Ya --> I["Simpan foto ke disk uploads/membership_photos"]
    I --> J["Membership::create dengan status pending"]
    J --> K["Hook saving menyusun name dari first_name dan last_name"]
    K --> L["Kirim email NewMembershipMail ke admin"]
    L --> M{"Pendaftar login?"}
    M -- Ya --> M1["user_id diisi; redirect /dashboard"] --> N
    M -- Tidak --> M2["user_id NULL; redirect /"] --> N
    N --> O["Admin membuka MembershipResource"]
    O --> P["Edit data dan ubah status"]
    P --> Q{"Status baru"}
    Q -- approved --> Q1["Hook saved: users.role = member"] --> R([Selesai])
    Q -- "rejected atau pending" --> Q2["Hook saved: jika role member, ubah ke user"] --> R
    O --> S1["Hapus membership"]
    S1 --> S2["Hook deleted: jika role member, ubah ke user"] --> R
```

Catatan:
- Guest boleh mendaftar; data akun tidak dibuat otomatis oleh alur ini.
- Pendaftaran ganda dicegah melalui relasi `User::membership()`.
- Perubahan status anggota hanya dapat dilakukan admin melalui Filament.
- Menghapus data anggota tidak menghapus akun user; hanya melepas status member.

### 4.14 ACT-04 — Konten Publik, Komentar, Admin, dan Laporan

```mermaid
flowchart TD
    S([Mulai]) --> C{"Konteks"}

    C -- Publik --> P1["Buka beranda, program, berita, galeri, bidang, struktur, legalitas, kontak, atau sitemap"]
    P1 --> P2{"Jenis halaman"}
    P2 -- Beranda --> P3["Cache::remember homepage 300 detik"]
    P3 --> P4["Ambil banner aktif, kategori, campaign aktif, pencairan approved, post published"]
    P4 --> E1([Selesai])

    P2 -- Program --> P5["Filter kategori, pagination 9"]
    P5 --> E1

    P2 -- Detail program --> P6["Ambil campaign aktif, update terbaru, pencairan approved, donasi paid"]
    P6 --> P7["Hitung progress, platform fee, total disalurkan, sisa saldo"]
    P7 --> E1

    P2 -- Berita --> P8["Daftar post published, pagination 9"]
    P8 --> E1

    P2 -- Detail berita --> P9["Ambil post published + komentar dan balasan"]
    P9 --> P10["Increment view_count sekali per session"]
    P10 --> P11["Ambil 4 berita terbaru"]
    P11 --> E1

    P2 -- "Galeri / bidang / struktur / statis" --> P12["Baca data aktif dan render view"]
    P12 --> E1

    P2 -- Sitemap --> P13["Cache::remember sitemap 3600 detik"]
    P13 --> P14["Gabungkan halaman statis, bidang, post, campaign"]
    P14 --> E1

    C -- Komentar --> K1["Buka detail berita"]
    K1 --> K2{"Aksi"}
    K2 -- Tulis --> K3["Wajib login dan email terverifikasi"]
    K3 --> K4{"Terverifikasi?"}
    K4 -- Tidak --> K5["JSON 403 dan minta verifikasi"] --> E2([Selesai])
    K4 -- Ya --> K6["Validasi body maksimal 1000 dan parent_id opsional"]
    K6 --> K7["Comment::create dengan user_id"]
    K7 --> K8["Kirim NewCommentNotification ke admin lain melalui queue"]
    K8 --> K9["Render partial komentar dan balas JSON success"]
    K9 --> E2

    K2 -- Hapus --> K10["Cek user_id komentar"]
    K10 --> K11{"Pemilik komentar?"}
    K11 -- Tidak --> K12["HTTP 403"] --> E2
    K11 -- Ya --> K13["Hapus komentar; balasan cascade"]
    K13 --> K14["JSON success"] --> E2

    C -- Admin --> A1["Login Filament; canAccessPanel hanya role admin"]
    A1 --> A2["Pilih resource atau page"]
    A2 --> A3["List, filter, search, dan buka form"]
    A3 --> A4{"Aksi admin"}
    A4 -- "Create / edit" --> A5["Validasi form dan upload gambar"]
    A5 --> A6["HandlesFiles mengonversi ke WebP"]
    A6 --> A7["Simpan ke database"]
    A7 --> E3([Selesai])

    A4 -- Delete --> A8["Hapus record dan file terkait"]
    A8 --> E3

    A4 -- "Validasi donasi" --> A9["Buka donasi pending; validasi atau tolak"]
    A9 --> E3

    A4 -- "Laporan keuangan" --> A10["Filter tanggal dan kategori"]
    A10 --> A11["Hitung donasi paid dan pencairan approved"]
    A11 --> A12{"Export?"}
    A12 -- PDF --> A13["DomPDF stream download"] --> E3
    A12 -- Excel --> A14["FinancialExport download"] --> E3
    A12 -- Tidak --> A15["Tampilkan ringkasan di halaman"] --> E3
```

Catatan:
- Daftar resource admin: campaign, kategori, berita, komentar, galeri, banner, bidang gallery, struktur organisasi, pengguna, riwayat donasi, update campaign, dan pencairan.
- `A4` mengikuti pola Filament resource; create dan edit biasanya kembali ke halaman index setelah simpan.
- Perubahan status donasi melalui edit donasi juga memicu hook `current_amount`; validasi cepat memakai halaman Validasi Donasi.
- Cache beranda dan sitemap berbasis TTL, bukan invalidasi langsung.

### 4.15 SEQ-01 — Registrasi, Login, Google, dan Reset Password

```mermaid
sequenceDiagram
    autonumber
    actor G as Guest
    participant B as Browser
    participant RC as RegisterController
    participant LC as LoginController
    participant PR as PasswordResetLinkController
    participant NP as NewPasswordController
    participant CC as CustomerController
    participant AU as Auth
    participant DB as Database
    participant SS as Session
    participant FP as Filament Panel
    participant MA as SMTP

    alt Registrasi
        G->>B: isi form /register
        B->>RC: POST /register
        RC->>RC: validasi nama, email unik, password
        RC->>DB: User::create role user
        RC->>AU: login user
        RC->>B: redirect /dashboard
        B->>B: middleware verified menampilkan notice verifikasi
    else Login email/password
        G->>B: isi email dan password
        B->>LC: POST /login
        LC->>LC: validasi dan cek RateLimiter 5/menit
        LC->>DB: Auth::attempt
        alt kredensial salah
            LC-->>B: error validasi dan RateLimiter hit
        else kredensial benar
            LC->>SS: regenerate session
            Note over LC,B: role admin -> /gba-mpsi, role user/member -> /dashboard
            LC-->>B: redirect sesuai role
            opt admin
                B->>FP: buka panel Filament
            end
        end
    else Login Google
        G->>B: klik login Google
        B->>CC: GET /auth/google
        CC->>CC: Socialite redirect ke Google
        CC-->>B: callback /auth/google/callback
        B->>CC: kirim code OAuth
        CC->>CC: Socialite user()
        CC->>DB: cari google_id atau email
        alt akun baru
            CC->>DB: create user role user, email verified
        else akun sudah ada
            CC->>DB: tautkan google_id dan avatar bila kosong
        end
        CC->>AU: login
        CC-->>B: redirect /dashboard
    else Lupa dan reset password
        G->>B: isi email di /forgot-password
        B->>PR: POST /forgot-password
        PR->>PR: throttle 3/menit dan validasi email
        PR->>MA: kirim tautan reset
        G->>B: buka /reset-password/{token}
        B->>NP: isi email, password baru, konfirmasi
        NP->>DB: validasi token dan update password
        NP-->>B: redirect login
    end
```

Catatan:
- Login Filament di `/gba-mpsi/login` tidak digambar terpisah; pengecekan akhirnya memakai `canAccessPanel` yang hanya meloloskan `role = admin`.
- Logout, verifikasi email, konfirmasi password, ubah password, edit profil, dan hapus akun mengikuti ACT-01.
- Login Google tidak memakai throttle khusus selain middleware `guest`.

### 4.16 SEQ-02 — Submit Donasi dan Validasi Admin

```mermaid
sequenceDiagram
    autonumber
    actor G as Guest/User
    actor A as Admin
    participant DC as DonasiController
    participant VD as ValidasiDonasi
    participant C as Campaign
    participant D as Donation
    participant FS as Storage uploads
    participant MA as SMTP
    participant Q as Queue
    participant TS as TelegramService

    G->>DC: GET /program/{slug}/donasi
    DC->>C: cari slug dan is_active
    C-->>DC: data campaign
    DC-->>G: form donasi

    G->>DC: POST data donasi + bukti transfer
    DC->>DC: validasi input dan throttle 5/menit
    DC->>DC: generate order_id DNT-UUID
    DC->>FS: storeAs bukti_transfer
    DC->>D: create status pending
    D-->>DC: donation tersimpan
    DC->>MA: send NewDonationNotificationMail
    alt email gagal
        DC->>DC: Log::error dan lanjut
    end
    DC->>Q: dispatch SendTelegramNotification
    DC-->>G: redirect /donasi/sukses/{orderId}
    G->>DC: GET halaman sukses
    DC->>D: cari order_id + campaign
    DC-->>G: tampilkan status pending

    A->>VD: buka Validasi Donasi
    VD->>D: query payment_status pending
    D-->>VD: daftar donasi
    alt Validasi
        A->>VD: klik Validasi
        VD->>D: update paid, paid_at, verified_at, verified_by
        D->>C: increment current_amount
        VD->>Q: dispatch Telegram tervalidasi
        Q->>TS: sendMessage
        VD-->>A: notifikasi sukses
    else Tolak
        A->>VD: klik Tolak
        VD->>D: update failed, verified_at, verified_by
        VD->>Q: dispatch Telegram ditolak
        Q->>TS: sendMessage
        VD-->>A: notifikasi ditolak
    end
```

Catatan:
- `Donation::updating` hanya menyesuaikan campaign jika status berubah dan `campaign_id` tidak null.
- `paid_at` diisi saat validasi; `verified_at` dan `verified_by` diisi pada validasi maupun penolakan.
- Tabel menunggu validasi melakukan polling setiap 30 detik.
- Jika email admin gagal, donasi tetap tersimpan dan pengguna tetap diarahkan ke halaman sukses.

### 4.17 SEQ-03 — Pendaftaran Anggota dan Persetujuan Admin

```mermaid
sequenceDiagram
    autonumber
    actor G as Guest/User
    actor A as Admin
    participant KC as KeanggotaanController
    participant M as Membership
    participant U as User
    participant FS as Storage uploads
    participant MA as SMTP
    participant F as MembershipResource

    G->>KC: GET /keanggotaan/daftar
    alt sudah punya membership
        KC-->>G: redirect /dashboard
    else belum
        KC-->>G: form pendaftaran 8 bagian
    end

    G->>KC: POST /keanggotaan/daftar
    KC->>KC: validasi inline dan cek membership ganda
    KC->>FS: simpan foto membership
    KC->>M: create status pending dan user_id bila login
    M->>M: hook saving menyusun name
    M-->>KC: membership tersimpan
    KC->>MA: send NewMembershipMail
    alt pendaftar login
        KC-->>G: redirect /dashboard
    else guest
        KC-->>G: redirect /
    end

    A->>F: buka daftar pendaftaran
    F->>M: query data anggota
    F-->>A: tabel anggota
    A->>F: edit status anggota
    F->>M: update status
    alt status approved
        M->>U: update role = member
    else status rejected atau pending
        M->>U: jika role member, update role = user
    end
    F-->>A: redirect index dan notifikasi

    opt hapus anggota
        A->>F: delete record
        F->>M: delete
        M->>U: jika role member, update role = user
    end
```

Catatan:
- `Membership::saving` menyusun `name` dari `first_name` dan `last_name`.
- `Membership::saved` menyinkronkan role setiap kali status disimpan.
- `Membership::deleted` mengembalikan role member menjadi user.
- Email admin dikirim dengan `Mail::send` di dalam `try/catch`; kegagalan email tidak membatalkan pendaftaran.

### 4.18 SEQ-04 — Komentar dan Hapus Komentar

```mermaid
sequenceDiagram
    autonumber
    actor U as User/Member
    participant B as Browser
    participant BC as BeritaController
    participant P as Post
    participant C as Comment
    participant DB as Database
    participant N as NewCommentNotification
    participant Q as Queue

    U->>BC: GET /berita/{slug}
    BC->>P: cari post published
    BC->>P: increment view_count sekali per session
    BC->>C: eager load komentar dan balasan
    BC-->>U: halaman detail berita

    U->>BC: POST /berita/{slug}/komentar
    BC->>U: cek email terverifikasi
    alt belum terverifikasi
        BC-->>U: JSON 403
    else terverifikasi
        BC->>BC: validasi body max 1000 dan parent_id
        BC->>P: pastikan parent milik post yang sama
        BC->>C: create komentar
        C-->>BC: komentar + user
        BC->>DB: ambil admin selain penulis
        BC->>N: notify admin
        N->>Q: queue email
        BC->>BC: render partial komentar
        BC-->>B: JSON success, comment_html, comment_count
    end

    opt hapus komentar sendiri
        U->>BC: DELETE /komentar/{comment}
        BC->>C: cek user_id
        alt bukan pemilik
            BC-->>U: HTTP 403
        else pemilik
            BC->>C: delete
            C->>C: balasan cascade
            BC-->>U: JSON success
        end
    end
```

Catatan:
- Komentar hanya dapat dibuat oleh user terautentikasi dan terverifikasi.
- `parent_id` harus komentar dari post yang sama; jika tidak, 404.
- Notifikasi admin memakai queue dan hanya dikirim ke admin lain, bukan penulis komentar.
- Hapus komentar memakai route model binding dan pengecekan kepemilikan.

### 4.19 SEQ-05 — CRUD Filament dan Laporan Keuangan

```mermaid
sequenceDiagram
    autonumber
    actor A as Admin
    participant F as Filament Resource/Page
    participant M as Model
    participant H as HandlesFiles
    participant FS as Storage uploads
    participant DB as Database
    participant FR as FinancialReport
    participant X as PDF/Excel Export

    alt CRUD resource
        A->>F: buka list/create/edit
        F->>DB: query data dan relasi
        DB-->>F: records
        F-->>A: tabel atau form
        A->>F: submit create/edit/delete
        F->>F: validasi form
        F->>M: create/update/delete
        M->>H: event saving/updating/deleting
        H->>FS: konversi WebP atau hapus file lama
        M->>DB: simpan perubahan
        M-->>F: record
        F-->>A: redirect index dan notifikasi
    else Laporan keuangan
        A->>FR: buka /gba-mpsi/financial-report
        FR->>FR: isi default awal bulan sampai hari ini
        A->>FR: ubah tanggal dan kategori
        FR->>DB: sum donations paid
        FR->>DB: sum disbursements approved
        DB-->>FR: total dan jumlah donasi
        FR-->>A: ringkasan
        A->>FR: pilih Export PDF atau Excel
        FR->>X: kirim data laporan
        X-->>A: stream download file
    end
```

Catatan:
- CRUD Filament memakai redirect kembali ke index setelah create/edit.
- Filter kategori hanya memengaruhi donasi; pencairan difilter berdasarkan `disbursement_date`.
- PDF memuat ringkasan, daftar donasi, dan pencairan; Excel memuat baris pemasukan dan pengeluaran.
- `HandlesFiles` berjalan pada event model, bukan pada controller.

### 4.20 ST-01 — Status Donasi

```mermaid
stateDiagram-v2
    [*] --> Pending : donasi dibuat
    Pending --> Paid : admin validasi
    Pending --> Failed : admin tolak
    Paid --> Failed : koreksi admin
    Failed --> Paid : koreksi admin
    Pending --> [*] : admin hapus
    Paid --> [*] : admin hapus
    Failed --> [*] : admin hapus

    note right of Paid
        Hook Donation::updating menambah
        campaigns.current_amount sebesar amount.
        Menghapus donasi paid mengurangi amount.
    end note

    note right of Failed
        Status failed tidak menambah current_amount.
        Perubahan paid -> failed mengurangi current_amount.
    end note
```

Catatan:
- Status tersimpan sebagai enum `pending`, `paid`, `failed`.
- `paid` bukan state final karena admin dapat mengubah status melalui form edit donasi.
- Perubahan status dari non-paid ke paid menambah `current_amount`; sebaliknya mengurangi.
- Jika `campaign_id` null atau campaign sudah tidak ada, hook tidak mengubah nominal campaign.
- `paid_at` diisi saat validasi; `verified_at` dan `verified_by` dapat diisi pada validasi maupun penolakan.

### 4.21 ST-02 — Status Keanggotaan

```mermaid
stateDiagram-v2
    [*] --> Pending : pendaftaran dikirim
    Pending --> Approved : admin setujui
    Pending --> Rejected : admin tolak
    Approved --> Rejected : admin cabut
    Approved --> Pending : admin tinjau ulang
    Rejected --> Pending : admin buka ulang
    Pending --> [*] : admin hapus
    Approved --> [*] : admin hapus
    Rejected --> [*] : admin hapus

    note right of Approved
        Hook Membership::saved mengubah
        users.role menjadi member.
    end note

    note right of Rejected
        Jika user masih member,
        role dikembalikan menjadi user.
    end note
```

Catatan:
- Status tersimpan sebagai enum `pending`, `approved`, `rejected`.
- Semua transisi dilakukan admin melalui edit membership.
- Menghapus membership tidak menghapus akun user.
- `Membership::deleted` mengembalikan role member menjadi user.

## 5. Entity Relationship Diagram (ERD)

ER-01 pada Bagian 4.4 adalah ERD konseptual. Bagian ini menjelaskan aturan kardinalitas dan perilaku foreign key yang harus dipertahankan saat menggambar ulang ERD.

### 5.1 Aturan Kardinalitas

| Entitas kiri | Entitas kanan | Kardinalitas | FK | Opsional | On delete |
|---|---|---|---|---|---|
| `users` | `memberships` | 1 : 0..1 | `memberships.user_id` | Ya, guest boleh tanpa akun | `cascade` |
| `users` | `donations` | 1 : 0..* | `donations.user_id` | Ya, donasi guest | `nullOnDelete` |
| `users` | `donations` | 1 : 0..* | `donations.verified_by` | Ya, belum diverifikasi | `nullOnDelete` |
| `users` | `comments` | 1 : 0..* | `comments.user_id` | Tidak | `cascade` |
| `categories` | `campaigns` | 1 : 0..* | `campaigns.category_id` | Tidak | `cascade` |
| `categories` | `donations` | 1 : 0..* | `donations.category_id` | Ya | `nullOnDelete` |
| `campaigns` | `campaign_updates` | 1 : 0..* | `campaign_updates.campaign_id` | Tidak | `cascade` |
| `campaigns` | `campaign_disbursements` | 1 : 0..* | `campaign_disbursements.campaign_id` | Tidak | `cascade` |
| `campaigns` | `donations` | 1 : 0..* | `donations.campaign_id` | Ya | `nullOnDelete` |
| `posts` | `comments` | 1 : 0..* | `comments.post_id` | Tidak | `cascade` |
| `comments` | `comments` | 0..1 : 0..* | `comments.parent_id` | Ya, komentar root | `cascade` |
| `struktur_organisasi` | `struktur_organisasi` | 0..1 : 0..* | `struktur_organisasi.parent_id` | Ya, node root | `nullOnDelete` |

Catatan penting:
- Relasi `users` ke `memberships` adalah **one-to-one secara aplikasi**, tetapi database **tidak** memasang unique constraint pada `memberships.user_id`. Jika menggambar LRS, tandai sebagai `FK` saja, bukan `FK, UK`.
- `memberships.user_id` boleh `NULL` karena pendaftaran guest.
- `donations.user_id`, `campaign_id`, dan `category_id` boleh `NULL`; jangan menggambarnya sebagai relasi wajib.
- `donations.verified_by` menunjuk ke `users.id`, tetapi relasi Eloquent-nya bernama `verifiedBy`.
- `galleries`, `banners`, dan `bidang_galleries` adalah entitas independen tanpa foreign key.
- `struktur_organisasi` adalah tabel self-reference; `parent_id` null berarti root.

### 5.2 Entitas Tanpa Relasi

| Tabel | Fungsi | Catatan |
|---|---|---|
| `galleries` | Galeri umum | `title` nullable; `image` wajib |
| `banners` | Banner beranda | `is_active` menentukan tampil |
| `bidang_galleries` | Galeri per bidang | `bidang` adalah kunci string, bukan FK |
| `password_reset_tokens` | Reset password | Tabel framework, bukan domain |
| `sessions` | Session login | Tabel framework |
| `cache`, `cache_locks` | Cache Laravel | Tabel framework |
| `jobs`, `job_batches`, `failed_jobs` | Queue | Tabel framework |

---

## 6. Data Flow Diagram (DFD)

### 6.1 Penjelasan Level

| Level | Diagram | Isi |
|---|---|---|
| Context | DFD-00 | Satu proses `0 Sistem MPS Indonesia` dan entitas eksternal |
| Level 0 | DFD-01 | Proses utama P1–P7 dan data store D1–D8 |
| Level 1 donasi | DFD-02 | P3.1–P3.5, D2, D3, F1 |
| Level 1 keanggotaan | DFD-03 | P4.1–P4.4, D1, D4, F2 |
| Level 1 admin | DFD-04 | P6.1–P6.5, D1–D8, F3 |

### 6.2 Entitas Eksternal

| Kode | Entitas | Interaksi |
|---|---|---|
| E1 | Guest | Registrasi, login, lihat konten, donasi, daftar anggota |
| E2 | User / Member | Login, profil, donasi, komentar, dashboard |
| E3 | Admin | Login panel, CRUD, validasi, laporan |
| E4 | Google OAuth | Redirect dan profil Google |
| E5 | SMTP / Email | Email verifikasi, reset password, notifikasi admin |
| E6 | Telegram API | Notifikasi donasi baru, tervalidasi, ditolak |

### 6.3 Proses

| Kode | Proses | Input | Output | Sumber |
|---|---|---|---|---|
| P1 | Autentikasi dan akun | Kredensial, OAuth, token reset | Session, user, role | `LoginController`, `RegisterController`, `CustomerController`, controller Breeze |
| P2 | Konten publik | Permintaan halaman | HTML/XML | `BerandaController`, `ProgramController`, `BeritaController`, `GaleriController`, `BidangController`, `StrukturOrganisasiController`, `SitemapController` |
| P3 | Donasi | Data donasi, bukti, keputusan admin | Donation, perubahan campaign, notifikasi | `DonasiController`, `ValidasiDonasi`, `Donation` |
| P4 | Keanggotaan | Form anggota, status admin | Membership, role user | `KeanggotaanController`, `MembershipResource`, `Membership` |
| P5 | Komentar | Body, parent_id, user | Comment, notifikasi | `BeritaController`, `Comment`, `NewCommentNotification` |
| P6 | Admin Filament | Aksi CRUD, validasi, filter | Perubahan data, file, laporan | `app/Filament/*` |
| P7 | Laporan dan notifikasi | Data donasi/pencairan, pesan | PDF/Excel, email, Telegram | `FinancialReport`, `FinancialExport`, mail, job |

### 6.4 Data Store

| Kode | Data store | Isi | Produsen | Konsumen |
|---|---|---|---|---|
| D1 | `users` | Akun, role, profil dasar | P1, P4 | P1, P4, P5, P6 |
| D2 | `categories`, `campaigns`, `campaign_updates` | Program dan kabar | P6 | P2, P3, P6 |
| D3 | `donations` | Donasi dan status | P3 | P2, P3, P6, P7 |
| D4 | `memberships` | Pendaftaran anggota | P4 | P4, P6 |
| D5 | `posts` | Berita | P6 | P2, P5, P6 |
| D6 | `comments` | Komentar dan balasan | P5 | P2, P5, P6 |
| D7 | `galleries`, `banners`, `bidang_galleries`, `struktur_organisasi` | Konten statis | P6 | P2, P6 |
| D8 | `campaign_disbursements` | Pencairan dana | P6 | P2, P6, P7 |
| F1 | `uploads/bukti_transfer` | File bukti transfer | P3 | P3, P6 |
| F2 | `uploads/membership_photos` | Foto anggota | P4 | P4, P6 |
| F3 | `uploads/*` | Gambar konten hasil WebP | P6 | P2, P6 |

### 6.5 Aturan Keseimbangan DFD

- Setiap aliran keluar dari context diagram harus muncul sebagai aliran masuk ke proses level 0.
- P3 pada DFD-01 dipecah menjadi P3.1–P3.5 pada DFD-02.
- P4 pada DFD-01 dipecah menjadi P4.1–P4.4 pada DFD-03.
- P6 dan P7 pada DFD-01 dipecah menjadi P6.1–P6.5 pada DFD-04.
- File store F1–F3 adalah penyimpanan disk, bukan tabel database; tetap digambar sebagai data store bertanda `F`.
- Cache bukan data store permanen; cache dibahas sebagai mekanisme TTL, bukan DFD store.

---

## 7. Logical Record Structure (LRS)

### 7.1 Aturan Transformasi

1. Setiap entitas menjadi tabel dengan nama plural snake_case.
2. Primary key setiap tabel domain adalah `id` bigint unsigned auto increment.
3. Relasi 1:N menempatkan FK di sisi many.
4. Relasi 1:1 `users`–`memberships` menempatkan `user_id` di `memberships`; keunikan hanya dijaga aplikasi.
5. Relasi opsional digambarkan dengan `NULL` pada FK.
6. Self-reference memakai `parent_id`.
7. Tipe mengikuti migration; `decimal` memakai presisi `(15,2)`.
8. `timestamps()` menghasilkan `created_at` dan `updated_at` yang nullable.

### 7.2 `users`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK, auto increment | |
| `name` | varchar(255) | not null | |
| `email` | varchar(255) | unique, not null | |
| `email_verified_at` | timestamp | nullable | |
| `password` | varchar(255) | not null | hashed |
| `google_id` | varchar(255) | nullable, unique | OAuth Google |
| `avatar_url` | varchar(255) | nullable | |
| `phone_number` | varchar(255) | nullable | |
| `role` | enum(`admin`,`member`,`user`) | default `user` | |
| `remember_token` | varchar(100) | nullable | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.3 `categories`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `name` | varchar(255) | not null | |
| `slug` | varchar(255) | unique, not null | |
| `type` | enum(`campaign`,`zakat`) | default `campaign` | |
| `image` | varchar(255) | nullable | |
| `description` | text | nullable | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.4 `campaigns`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `category_id` | bigint unsigned | FK `categories.id`, cascade | wajib |
| `title` | varchar(255) | not null | |
| `slug` | varchar(255) | unique, not null | |
| `description` | longtext | not null | |
| `image` | varchar(255) | nullable | |
| `target_amount` | decimal(15,2) | nullable | |
| `current_amount` | decimal(15,2) | default 0 | diubah hook donasi |
| `end_date` | date | nullable | |
| `is_active` | boolean | default true | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.5 `campaign_updates`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `campaign_id` | bigint unsigned | FK `campaigns.id`, cascade | wajib |
| `title` | varchar(255) | not null | |
| `content` | longtext | not null | |
| `image` | varchar(255) | nullable | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.6 `campaign_disbursements`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `campaign_id` | bigint unsigned | FK `campaigns.id`, cascade | wajib |
| `amount` | decimal(15,2) | not null | |
| `platform_fee` | decimal(15,2) | default 0 | dipindah dari campaigns |
| `disbursement_date` | date | not null | |
| `recipient_name` | varchar(255) | not null | |
| `description` | text | not null | |
| `proof_of_transfer` | varchar(255) | nullable | |
| `status` | enum(`pending`,`approved`) | default `pending` | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.7 `memberships`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `user_id` | bigint unsigned | FK `users.id`, cascade, nullable | guest boleh null |
| `name` | varchar(255) | nullable | disusun dari first + last |
| `email` | varchar(255) | nullable | |
| `phone` | varchar(255) | nullable | |
| `dob` | date | not null | |
| `gender` | enum(`L`,`P`) | not null | |
| `address` | text | not null | |
| `field_of_interest` | varchar(255) | nullable | diubah dari wajib |
| `motivation` | text | nullable | diubah dari wajib |
| `status` | enum(`pending`,`approved`,`rejected`) | default `pending` | |
| `first_name` | varchar(255) | not null | |
| `last_name` | varchar(255) | nullable | |
| `nickname` | varchar(255) | nullable | |
| `place_of_birth` | varchar(255) | not null | |
| `age` | integer | nullable | |
| `religion` | varchar(255) | not null | |
| `personal_status` | varchar(255) | nullable | |
| `blood_type` | varchar(255) | nullable | |
| `citizenship` | varchar(255) | not null | |
| `social_media` | json | nullable | array |
| `last_education` | varchar(255) | not null | |
| `organizational_history` | json | not null | array |
| `organizational_history_other` | varchar(255) | nullable | |
| `marital_status` | varchar(255) | not null | |
| `spouse_name` | varchar(255) | nullable | |
| `spouse_occupation` | varchar(255) | nullable | |
| `children_count` | integer | nullable | |
| `family_members_count` | integer | nullable | |
| `rt_rw` | varchar(255) | not null | |
| `village` | varchar(255) | not null | |
| `district` | varchar(255) | not null | |
| `city` | varchar(255) | not null | |
| `province` | varchar(255) | not null | |
| `residence_duration` | integer | not null | tahun |
| `residence_status` | varchar(255) | not null | |
| `skills` | json | nullable | array |
| `skills_other` | varchar(255) | nullable | |
| `occupation` | varchar(255) | not null | |
| `workplace` | varchar(255) | nullable | |
| `position` | varchar(255) | nullable | |
| `work_duration` | varchar(255) | nullable | |
| `monthly_income` | varchar(255) | nullable | |
| `dependents_count` | integer | nullable | |
| `vehicles` | json | nullable | array |
| `social_assistance` | json | nullable | array |
| `social_assistance_other` | varchar(255) | nullable | |
| `economic_condition` | varchar(255) | not null | |
| `has_business` | varchar(255) | not null | nilai `Ada`/`Tidak` |
| `business_name` | varchar(255) | nullable | |
| `business_type` | varchar(255) | nullable | |
| `business_duration` | integer | nullable | |
| `business_address` | text | nullable | |
| `business_products` | text | nullable | |
| `business_employees_count` | integer | nullable | |
| `business_promotions` | json | nullable | array |
| `business_promotions_other` | varchar(255) | nullable | |
| `business_legalities` | json | nullable | array |
| `business_legalities_other` | varchar(255) | nullable | |
| `business_constraints` | text | nullable | |
| `medical_history` | text | nullable | |
| `disability` | text | nullable | |
| `has_insurance` | varchar(255) | not null | nilai `Ada`/`Tidak` |
| `emergency_contact_phone` | varchar(255) | nullable | |
| `emergency_contact_relationship` | varchar(255) | nullable | |
| `mpsi_membership_type` | json | not null | array |
| `monthly_donation_amount` | json | nullable | array |
| `monthly_donation_amount_other` | varchar(255) | nullable | |
| `mpsi_savings_program` | json | nullable | array |
| `mpsi_savings_program_other` | varchar(255) | nullable | |
| `expected_program` | text | nullable | |
| `suggestions` | text | nullable | |
| `ready_to_be_board` | varchar(255) | nullable | |
| `board_position_interest` | varchar(255) | nullable | |
| `ready_to_be_committee` | varchar(255) | nullable | |
| `committee_position_interest` | varchar(255) | nullable | |
| `photo` | varchar(255) | nullable | |
| `statement_accepted` | boolean | default false | |
| `statement_date` | date | nullable | |
| `signature` | text | nullable | data URL/teks tanda tangan |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

Catatan:
- `memberships.user_id` tidak unique di database.
- Field lama `field_of_interest` dan `motivation` tetap ada dan sekarang nullable.
- Nama tabel tetap `memberships`, bukan `membership`.

### 7.8 `donations`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `order_id` | varchar(255) | unique, nullable | nomor internal `DNT-UUID` |
| `user_id` | bigint unsigned | FK `users.id`, nullOnDelete, nullable | guest null |
| `campaign_id` | bigint unsigned | FK `campaigns.id`, nullOnDelete, nullable | |
| `category_id` | bigint unsigned | FK `categories.id`, nullOnDelete, nullable | |
| `amount` | decimal(15,2) | not null | |
| `platform_fee` | decimal(15,2) | default 0 | legacy payment gateway |
| `payment_method` | varchar(255) | nullable | kode metode |
| `payment_status` | enum(`pending`,`paid`,`failed`) | default `pending` | |
| `snap_token` | varchar(255) | nullable | legacy Midtrans |
| `transaction_id` | varchar(255) | nullable, indexed | legacy Midtrans |
| `is_anonymous` | boolean | default false | |
| `message` | text | nullable | |
| `bukti_transfer` | varchar(255) | nullable | path file |
| `donor_name` | varchar(255) | nullable | |
| `donor_email` | varchar(255) | nullable | |
| `donor_phone` | varchar(255) | nullable | |
| `paid_at` | timestamp | nullable | |
| `verified_at` | timestamp | nullable | |
| `verified_by` | bigint unsigned | FK `users.id`, nullOnDelete, nullable | admin |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

Index tambahan:
- `(payment_status, created_at)`
- `(campaign_id, payment_status)`
- `order_id` unique dan index
- `transaction_id` index

### 7.9 `posts`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `title` | varchar(255) | not null | |
| `slug` | varchar(255) | unique, not null | |
| `content` | longtext | not null | |
| `view_count` | int unsigned | default 0 | |
| `image` | varchar(255) | nullable | |
| `meta_description` | varchar(255) | nullable | |
| `meta_keywords` | varchar(255) | nullable | |
| `is_published` | boolean | default false | |
| `published_at` | datetime | nullable | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

Index tambahan: `(is_published, published_at)`.

### 7.10 `comments`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `post_id` | bigint unsigned | FK `posts.id`, cascade | |
| `user_id` | bigint unsigned | FK `users.id`, cascade | |
| `parent_id` | bigint unsigned | FK `comments.id`, cascade, nullable | balasan |
| `body` | text | not null | maksimal 1000 saat validasi |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.11 `galleries`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `title` | varchar(255) | nullable | diubah dari wajib |
| `description` | text | nullable | |
| `image` | varchar(255) | not null | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.12 `banners`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `image` | varchar(255) | not null | |
| `is_active` | boolean | default true | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.13 `bidang_galleries`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `bidang` | varchar(255) | not null, indexed | kunci bidang |
| `image` | varchar(255) | not null | |
| `title` | varchar(255) | nullable | |
| `description` | varchar(255) | nullable | string, bukan text |
| `is_active` | boolean | default true | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

Nilai `bidang` yang dikenal aplikasi: `sosial`, `keagamaan`, `pendidikan`, `ekonomi`, `seni-olahraga`, `media`, `keanggotaan`.

### 7.14 `struktur_organisasi`

| Field | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | PK | |
| `jabatan` | varchar(255) | not null | |
| `nama` | varchar(255) | nullable | |
| `foto_url` | varchar(255) | nullable | |
| `parent_id` | bigint unsigned | FK self, nullOnDelete, nullable | |
| `urutan` | integer | default 0 | |
| `is_active` | boolean | default true | |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

### 7.15 Tabel Framework

| Tabel | Field inti | Catatan |
|---|---|---|
| `password_reset_tokens` | `email` PK, `token`, `created_at` | Tidak memakai `id` |
| `sessions` | `id` PK, `user_id` indexed nullable, `ip_address`, `user_agent`, `payload`, `last_activity` | `user_id` bukan FK constraint |
| `cache` | `key` PK, `value`, `expiration` | Key aplikasi: `homepage`, `sitemap` |
| `cache_locks` | `key` PK, `owner`, `expiration` | |
| `jobs` | `id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at` | Queue email/Telegram |
| `job_batches` | `id` PK, `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options`, `cancelled_at`, `created_at`, `finished_at` | |
| `failed_jobs` | `id`, `uuid` unique, `connection`, `queue`, `payload`, `exception`, `failed_at` | |

## 8. Traceability Matrix

Matriks ini menghubungkan setiap use case ke route, penanganan kode, data, dan diagram. Gunakan matriks ini untuk memastikan tidak ada aksi yang hilang saat menggambar ulang.

### 8.1 Autentikasi dan Akun

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-A01 | Registrasi akun | `GET/POST /register` | `RegisterController@create/store` | `users` | ACT-01, SEQ-01 |
| UC-A02 | Login email/password | `GET/POST /login` | `LoginController@create/store` | `users`, session | ACT-01, SEQ-01 |
| UC-A03 | Login Google | `GET /auth/google`, callback | `CustomerController@redirectToGoogle/handleGoogleCallback` | `users` | ACT-01, SEQ-01 |
| UC-A04 | Logout | `POST /logout` | `LoginController@destroy` | session | ACT-01 |
| UC-A05 | Lupa password | `GET/POST /forgot-password` | `PasswordResetLinkController` | `password_reset_tokens`, `users` | ACT-01, SEQ-01 |
| UC-A06 | Reset password | `GET/POST /reset-password` | `NewPasswordController` | `password_reset_tokens`, `users` | ACT-01, SEQ-01 |
| UC-A07 | Verifikasi email | `/verify-email`, `/verify-email/{id}/{hash}` | `EmailVerificationPromptController`, `VerifyEmailController` | `users.email_verified_at` | ACT-01 |
| UC-A08 | Kirim ulang verifikasi | `POST /email/verification-notification` | `EmailVerificationNotificationController@store` | `users` | ACT-01 |
| UC-A09 | Konfirmasi password | `GET/POST /confirm-password` | `ConfirmPasswordController` | session | ACT-01 |
| UC-A10 | Ubah password | `PUT /password` | `PasswordController@update` | `users.password` | ACT-01 |
| UC-A11 | Edit profil | `GET/PATCH /profile` | `ProfileController@edit/update` | `users` | ACT-01 |
| UC-A12 | Hapus akun | `DELETE /profile` | `ProfileController@destroy` | `users`, cascade | ACT-01 |
| UC-U01 | Dashboard member | `GET /dashboard` | `DashboardController@index` | `users` | ACT-01 |

### 8.2 Konten Publik

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-P01 | Lihat beranda | `GET /` | `BerandaController@index` | `banners`, `categories`, `campaigns`, `campaign_disbursements`, `posts`; cache `homepage` | ACT-04 |
| UC-P02 | Lihat/filter program | `GET /program` | `ProgramController@index` | `campaigns`, `categories` | ACT-04 |
| UC-P03 | Detail program | `GET /program/{slug}` | `ProgramController@show` | `campaigns`, `campaign_updates`, `campaign_disbursements`, `donations` | ACT-04 |
| UC-P04 | Lihat galeri | `GET /galeri` | `GaleriController@index` | `galleries` | ACT-04 |
| UC-P05 | Daftar berita | `GET /berita` | `BeritaController@index` | `posts`, `comments` count | ACT-04 |
| UC-P06 | Detail berita | `GET /berita/{slug}` | `BeritaController@show` | `posts`, `comments`, `users` | ACT-04 |
| UC-P07 | Halaman statis | `/tentang-kami`, `/sambutan-ketua`, `/legalitas`, `/kontak` | `TentangController`, `SambutanController`, `LegalitasController`, `KontakController` | statis | ACT-04 |
| UC-P08 | Struktur organisasi | `GET /struktur-organisasi` | `StrukturOrganisasiController@index` | `struktur_organisasi` | ACT-04 |
| UC-P09 | Bidang dan galeri bidang | `GET /bidang`, `/bidang/{bidang}` | `BidangController@index/show` | `bidang_galleries` | ACT-04 |
| UC-P10 | Sitemap XML | `GET /sitemap.xml` | `SitemapController` | `campaigns`, `posts`, `bidang_galleries`; cache `sitemap` | ACT-04 |

### 8.3 Komentar

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-C01 | Tulis komentar/balasan | `POST /berita/{slug}/komentar` | `BeritaController@storeComment` | `comments`, `posts`, `users`, `notifications` | ACT-04, SEQ-04 |
| UC-C02 | Hapus komentar sendiri | `DELETE /komentar/{comment}` | `BeritaController@destroyComment` | `comments` | ACT-04, SEQ-04 |

### 8.4 Donasi

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-D01 | Buka form donasi | `GET /program/{slug}/donasi` | `DonasiController@create` | `campaigns` | ACT-02, SEQ-02 |
| UC-D02 | Kirim donasi manual | `POST /program/{slug}/donasi` | `DonasiController@store` | `donations`, `campaigns`, file `bukti_transfer`, email, queue | ACT-02, SEQ-02, ST-01 |
| UC-D03 | Lihat sukses donasi | `GET /donasi/sukses/{orderId}` | `DonasiController@success` | `donations`, `campaigns` | ACT-02, SEQ-02 |
| UC-D04 | Validasi donasi | `/gba-mpsi/validasi-donasi` | `App\Filament\Pages\ValidasiDonasi` | `donations`, `campaigns`, queue Telegram | ACT-02, SEQ-02, ST-01 |
| UC-D05 | Tolak donasi | `/gba-mpsi/validasi-donasi` | `App\Filament\Pages\ValidasiDonasi` | `donations`, queue Telegram | ACT-02, SEQ-02, ST-01 |

### 8.5 Keanggotaan

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-M01 | Buka form anggota | `GET /keanggotaan/daftar` | `KeanggotaanController@create` | `memberships` | ACT-03, SEQ-03 |
| UC-M02 | Kirim pendaftaran | `POST /keanggotaan/daftar` | `KeanggotaanController@store` | `memberships`, `users`, file foto, email | ACT-03, SEQ-03, ST-02 |
| UC-M03 | Lihat/filter anggota | `/gba-mpsi/memberships` | `MembershipResource`, `ListMemberships`, `MembershipsTable` | `memberships`, `users` | ACT-03, SEQ-03 |
| UC-M04 | Ubah status anggota | `/gba-mpsi/memberships/{record}/edit` | `EditMembership`, `MembershipForm`, `Membership` | `memberships`, `users.role` | ACT-03, SEQ-03, ST-02 |
| UC-M05 | Hapus data anggota | `/gba-mpsi/memberships` | `MembershipsTable` delete action | `memberships`, `users.role` | ACT-03, SEQ-03, ST-02 |

### 8.6 Admin dan Filament

| ID | Use case | Entry point | Handler | Data utama | Diagram |
|---|---|---|---|---|---|
| UC-G01 | Dashboard admin | `/gba-mpsi` | Filament `Dashboard` | widget donasi | ACT-04, SEQ-05 |
| UC-G02 | Kelola campaign | `/gba-mpsi/campaigns` | `CampaignResource`, form/table, relation manager | `campaigns`, `categories`, `campaign_updates`, `campaign_disbursements` | ACT-04, SEQ-05 |
| UC-G03 | Kelola kategori | `/gba-mpsi/categories` | `CategoryResource` | `categories` | ACT-04, SEQ-05 |
| UC-G04 | Kelola berita | `/gba-mpsi/posts` | `PostResource` | `posts` | ACT-04, SEQ-05 |
| UC-G05 | Moderasi komentar | `/gba-mpsi/comments` | `CommentResource` | `comments`, `posts`, `users` | ACT-04, SEQ-05 |
| UC-G06 | Kelola galeri | `/gba-mpsi/galleries` | `GalleryResource` | `galleries` | ACT-04, SEQ-05 |
| UC-G07 | Kelola banner | `/gba-mpsi/banners` | `BannerResource` | `banners` | ACT-04, SEQ-05 |
| UC-G08 | Kelola bidang gallery | `/gba-mpsi/bidang-galleries` | `BidangGalleryResource` | `bidang_galleries` | ACT-04, SEQ-05 |
| UC-G09 | Kelola struktur organisasi | `/gba-mpsi/struktur-organisasies/struktur-organisasis` | `StrukturOrganisasiResource` | `struktur_organisasi` | ACT-04, SEQ-05 |
| UC-G10 | Kelola pengguna | `/gba-mpsi/users` | `UserResource` | `users` | ACT-04, SEQ-05 |
| UC-G11 | Riwayat donasi | `/gba-mpsi/donations` | `DonationResource`, `DonationForm`, `DonationsTable` | `donations`, `campaigns`, `categories`, `users` | ACT-02, ACT-04, SEQ-02, SEQ-05, ST-01 |
| UC-G12 | Kelola update campaign | `/gba-mpsi/campaigns/{record}/edit` | `CampaignUpdatesRelationManager` | `campaign_updates`, `campaigns` | ACT-04, SEQ-05 |
| UC-G13 | Kelola pencairan dana | `/gba-mpsi/campaigns/{record}/edit` | `CampaignDisbursementsRelationManager` | `campaign_disbursements`, `campaigns` | ACT-04, SEQ-05 |
| UC-G14 | Laporan keuangan | `/gba-mpsi/financial-report` | `FinancialReport`, `FinancialExport` | `donations`, `campaign_disbursements`, `categories` | ACT-04, SEQ-05 |
| UC-G15 | Backend beranda Blade | `GET /backend/beranda` | `BerandaController@beranda` | tidak ada | ACT-04 |
| UC-G16 | Profil admin | `/gba-mpsi/profile` | Filament profile page | `users` | ACT-01, SEQ-05 |
| UC-G17 | Logout admin | `/gba-mpsi/logout`, `POST /logout` | Filament logout, `LoginController@destroy` | session | ACT-01 |

Catatan route:
- Route struktur organisasi mengikuti slug resource yang ter-generate: `/gba-mpsi/struktur-organisasies/struktur-organisasis`. Jangan “memperbaiki” path ini di dokumen tanpa mengubah kode.
- Resource yang tidak memiliki halaman create (membership, komentar) tetap dapat diedit atau dihapus sesuai aksi yang tersedia di tabel.
- Donasi publik dan riwayat donasi admin memakai tabel yang sama dengan aturan akses berbeda.

---

## 9. Panduan Pembuatan Diagram dan Lampiran

### 9.1 Urutan Pengerjaan yang Disarankan

1. **UC-01** untuk menyepakati aktor dan batas sistem.
2. **ER-01** dan **LR-01** untuk menyepakati data sebelum menggambar alur.
3. **DFD-00 → DFD-01 → DFD-02/03/04** untuk memetakan aliran data.
4. **ACT-01 → ACT-04** untuk alur pengguna dan admin.
5. **SEQ-01 → SEQ-05** untuk interaksi teknis.
6. **ST-01/ST-02** untuk status yang memiliki transisi.
7. **Traceability matrix** untuk audit cakupan.

Alasan urutan ini: data dan status lebih stabil daripada detail UI, sehingga diagram alur tidak perlu dibuat ulang saat label tombol berubah.

### 9.2 Validasi Mermaid

- Gunakan `flowchart` untuk use case overview, activity, dan DFD.
- Gunakan `classDiagram` untuk class dan LRS.
- Gunakan `erDiagram` untuk ERD.
- Gunakan `sequenceDiagram` untuk interaksi.
- Gunakan `stateDiagram-v2` untuk state machine.
- Bungkus label yang berisi spasi, tanda kurung, garis miring, atau tanda baca dalam tanda kutip ganda.
- Hindari karakter `;` di dalam label Mermaid karena dapat dianggap pemisah statement.
- Jangan memakai nama node yang sama dengan kata kunci (`end`, `class`, `state`).
- Render diagram satu per satu di Mermaid Live Editor atau VS Code Markdown Preview sebelum menggabungkannya.
- Jika sebuah diagram terlalu lebar, pecah secara vertikal, bukan menambah subgraph yang bersarang terlalu dalam.

### 9.3 Lampiran Enum dan Status

| Tabel | Field | Nilai | Default | Dipakai oleh |
|---|---|---|---|---|
| `users` | `role` | `admin`, `member`, `user` | `user` | Middleware, Filament, membership |
| `categories` | `type` | `campaign`, `zakat` | `campaign` | Kategori program |
| `memberships` | `gender` | `L`, `P` | tidak ada | Form anggota |
| `memberships` | `status` | `pending`, `approved`, `rejected` | `pending` | MembershipResource, ST-02 |
| `donations` | `payment_status` | `pending`, `paid`, `failed` | `pending` | Validasi, laporan, ST-01 |
| `campaign_disbursements` | `status` | `pending`, `approved` | `pending` | Laporan, ringkasan campaign |

Nilai `payment_method` yang diterima form donasi:
- `btn_syariah`
- `jateng_syariah`
- `bri`
- `bsi`
- `qris`

Label tampilan metode:
| Kode | Label |
|---|---|
| `btn_syariah` | Bank BTN Syariah / BSN |
| `jateng_syariah` | Bank Jateng Syariah |
| `bri` | Bank BRI |
| `bsi` | Bank Syariah Indonesia (BSI) |
| `qris` | QRIS |

### 9.4 Lampiran Notifikasi dan Queue

| Pemicu | Kelas | Penerima | Kanal | Sifat |
|---|---|---|---|---|
| Donasi baru | `NewDonationNotificationMail` | `mpsi260325@gmail.com` | Email | Mailable `ShouldQueue`; dikirim dalam `try/catch` |
| Donasi baru | `SendTelegramNotification` | Chat admin | Telegram | Job queue, 3 percobaan, timeout 15 detik |
| Donasi tervalidasi | `SendTelegramNotification` | Chat admin | Telegram | Job queue |
| Donasi ditolak | `SendTelegramNotification` | Chat admin | Telegram | Job queue |
| Pendaftaran anggota | `NewMembershipMail` | `mpsi260325@gmail.com` | Email | Mailable `ShouldQueue`; dikirim dalam `try/catch` |
| Komentar baru | `NewCommentNotification` | Admin selain penulis | Email | Notification `ShouldQueue` |
| Reset password | Laravel default notification | Pemilik email | Email | Sinkron/queue sesuai konfigurasi |
| Verifikasi email | Laravel default notification | Pemilik akun | Email | Dipicu event `Registered` |

Catatan:
- `DonationReceiptMail` ada di kode, tetapi tidak dipanggil oleh alur donasi aktif. Jangan menggambarnya sebagai bagian alur utama.
- Kegagalan email donasi/anggota dicatat dengan `Log::error` dan tidak membatalkan transaksi.
- `SendTelegramNotification` memakai `TelegramService`; jika token/chat ID kosong, service mencatat warning dan mengembalikan `false`.

### 9.5 Lampiran Cache dan File

| Objek | Lokasi | Masa berlaku | Invalidasi |
|---|---|---|---|
| Cache beranda | key `homepage` | 300 detik | TTL; tidak ada invalidasi eksplisit dari CRUD |
| Cache sitemap | key `sitemap` | 3600 detik | TTL; tidak ada invalidasi eksplisit dari CRUD |
| Bukti transfer | disk `uploads`, `bukti_transfer/` | permanen sampai dihapus | Dihapus saat record dihapus atau file diganti |
| Foto anggota | disk `uploads`, `membership_photos/` | permanen sampai dihapus | Trait `HandlesFiles` |
| Gambar campaign | disk `uploads`, `campaigns/` | permanen | Trait `HandlesFiles` |
| Gambar update campaign | disk `uploads`, `campaign_updates/` | permanen | Trait `HandlesFiles` |
| Gambar berita | disk `uploads`, `posts/` | permanen | Trait `HandlesFiles` |
| Gambar galeri | disk `uploads`, `galleries/` | permanen | Trait `HandlesFiles` |
| Gambar banner | disk `uploads`, `banners/` | permanen | Trait `HandlesFiles` |
| Gambar bidang | disk `uploads`, `bidang_galleries/` | permanen | Trait `HandlesFiles` |
| Foto struktur | disk `uploads`, `struktur-organisasi/` | permanen | Trait `HandlesFiles` |
| Bukti pencairan | disk `uploads`, `disbursements/` | permanen | Trait `HandlesFiles` |

Aturan WebP:
- Ekstensi `jpg`, `jpeg`, `png`, dan `gif` dikonversi ke WebP kualitas 80.
- File asli dihapus setelah konversi berhasil.
- File `.webp` tidak dikonversi ulang.
- Saat update, file lama dihapus jika path berubah.
- Saat delete, file terkait dihapus.
- Konversi gagal tidak membatalkan penyimpanan; error dilaporkan dan path asli dipertahankan.

### 9.6 Lampiran Midtrans Legacy

| Field | Status | Keterangan |
|---|---|---|
| `donations.order_id` | Aktif | Dipakai sebagai nomor internal `DNT-*`, bukan untuk Midtrans |
| `donations.snap_token` | Dormant | Tidak diisi alur aktif |
| `donations.transaction_id` | Dormant | Tidak diisi alur aktif |
| `donations.platform_fee` | Aktif secara skema | Bernilai 0 pada alur manual |
| Paket Midtrans | Terpasang | Tidak dipanggil route/controller aktif |

Untuk diagram utama:
- Jangan menggambar webhook, callback payment gateway, atau status `settlement`.
- Jangan menggambar `snap_token` sebagai input alur donasi.
- Jika ERD/LRS memuat kolom legacy, beri anotasi “legacy/dormant”.

### 9.7 Konsistensi Lintas Diagram

Gunakan aturan berikut agar semua diagram bercerita sama:

| Fakta | Nilai yang harus konsisten |
|---|---|
| Jumlah use case | 52 |
| Aktor manusia | Guest, User, Member, Admin |
| Aktor sistem | System |
| Login admin | `/gba-mpsi/login` dan redirect role dari `/login` |
| Panel admin | `/gba-mpsi` |
| Backend Blade | `/backend/beranda` |
| Status donasi | `pending → paid/failed`; koreksi admin diperbolehkan |
| Status anggota | `pending → approved/rejected`; koreksi admin diperbolehkan |
| Donasi valid | `payment_status = paid` |
| Pencairan dihitung | `status = approved` |
| Sinkron campaign | Hook `Donation` menambah/mengurangi `current_amount` |
| Sinkron role | Hook `Membership` mengubah `users.role` |
| Bukti transfer | Wajib pada donasi publik |
| Komentar | Wajib login dan email terverifikasi |
| Midtrans | Tidak ada di alur aktif |

### 9.8 Checklist Akhir

- [ ] UC-01 memuat semua aktor dan tidak menempatkan Admin sebagai guest.
- [ ] ER-01 membedakan relasi wajib dan opsional.
- [ ] LR-01 menandai `memberships.user_id` sebagai FK tanpa unique.
- [ ] DFD-02 menunjukkan perubahan `current_amount` sebagai efek validasi.
- [ ] DFD-03 menunjukkan sinkron role pada approve/reject/delete.
- [ ] ACT-01 menunjukkan redirect role admin vs user/member.
- [ ] ACT-02 menunjukkan status pending dan dua keputusan admin.
- [ ] ACT-03 menunjukkan pendaftaran guest dan user login.
- [ ] ACT-04 menunjukkan komentar hanya untuk email terverifikasi.
- [ ] SEQ-02 membedakan validasi dan penolakan.
- [ ] SEQ-03 menunjukkan hook `saved` dan `deleted`.
- [ ] SEQ-04 menunjukkan notifikasi hanya ke admin lain.
- [ ] SEQ-05 menunjukkan laporan memakai donasi paid dan pencairan approved.
- [ ] ST-01 dan ST-02 menunjukkan transisi koreksi admin.
- [ ] Traceability matrix mencakup 52 use case.
- [ ] Tidak ada diagram yang menampilkan Midtrans sebagai alur aktif.
- [ ] Semua diagram berhasil dirender tanpa error Mermaid.




