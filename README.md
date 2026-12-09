# 🌐 SADAYA
### Sarana Donasi dan Informasi Masyarakat

**SADAYA** merupakan aplikasi berbasis website yang dikembangkan untuk mendukung pengelolaan donasi sosial dan penyampaian informasi masyarakat secara digital.

Aplikasi ini berfokus pada pengelolaan dana sosial, transparansi donasi, publikasi informasi, serta peningkatan partisipasi masyarakat dalam berbagai kegiatan sosial.

---

## 🎯 Tujuan Pengembangan

- Mempermudah pengelolaan dan pencatatan donasi masyarakat.
- Meningkatkan transparansi pengelolaan dana sosial.
- Menyediakan informasi kegiatan dan program sosial.
- Memfasilitasi partisipasi masyarakat melalui program keanggotaan dan donasi.
- Mendukung pengelolaan informasi secara terintegrasi melalui platform digital.

## ✨ Fitur Utama

- **Manajemen Kampanye:** Pengelolaan program dan penggalangan dana sosial.
- **Manajemen Donasi:** Pencatatan dan pengelolaan data donasi.
- **Transparansi Dana:** Informasi penyaluran dan pencairan dana.
- **Keanggotaan:** Pengelolaan data keanggotaan masyarakat.
- **Berita dan Informasi:** Publikasi artikel, berita, dan komentar.
- **Galeri:** Dokumentasi kegiatan sosial.
- **Struktur Organisasi:** Informasi pengurus dan organisasi.
- **Dashboard Admin:** Pengelolaan data dan konten aplikasi.
- **Integrasi Pembayaran:** Dukungan pembayaran melalui Midtrans.
- **Autentikasi:** Dukungan login dan integrasi Google OAuth.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 12 | Backend framework |
| MySQL | Database management system |
| Filament | Administrasi dan dashboard |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaktivitas aplikasi |
| Vite | Asset bundling |
| Midtrans | Integrasi pembayaran |
| Google OAuth | Autentikasi pengguna |

## ⚙️ Persyaratan Sistem

Sebelum menjalankan project, pastikan perangkat telah memiliki:

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Git.

## 🚀 Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/Syahci-cyb/SADAYA.git
cd SADAYA
```

### 2. Install Dependency

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file konfigurasi:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

Pastikan database sudah dibuat terlebih dahulu, kemudian jalankan:

```bash
php artisan migrate --seed
```

### 6. Build Asset

```bash
npm run build
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui alamat:

`http://127.0.0.1:8000`

## 📁 Struktur Project

```text
SADAYA/
├── app/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── deploy/
├── lang/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```

## 🔒 Keamanan

- File `.env` tidak disertakan dalam repository.
- Konfigurasi sensitif disimpan pada environment lokal.
- File dependency dikelola melalui Composer dan NPM.
- Kredensial layanan eksternal harus dikonfigurasi secara mandiri.

## 🔗 Repository GitHub

Source code project SADAYA dapat diakses melalui repository berikut:

**GitHub:** https://github.com/Syahci-cyb/SADAYA
**Website** https://masyarakatpeduli.com

## 👨‍💻 Tim Pengembang

Project SADAYA dikembangkan oleh:

1. **Teguh Firmansyah**
2. **Niken Aprillia**

## 📌 Penutup

SADAYA diharapkan dapat menjadi sarana digital yang membantu pengelolaan donasi dan penyebaran informasi masyarakat secara lebih terstruktur, transparan, dan mudah diakses.

---

<p align="center">
  <strong>🌐 SADAYA — Sarana Donasi dan Informasi Masyarakat</strong>
  <br>
  <sub>Digitalisasi untuk transparansi dan kepedulian sosial.</sub>
</p>
