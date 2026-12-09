
# SADAYA
### Sarana Donasi dan Informasi Masyarakat

SADAYA merupakan aplikasi berbasis website yang dikembangkan untuk mendukung pengelolaan donasi sosial dan penyampaian informasi masyarakat secara digital.

Aplikasi ini merupakan pengembangan dari Masyarakat Peduli (MPSI) yang berfokus pada pengelolaan dana sosial, transparansi donasi, informasi kegiatan, serta keterlibatan masyarakat dalam kegiatan sosial.

## Tujuan Pengembangan

- Mempermudah pengelolaan dan pencatatan donasi masyarakat.
- Meningkatkan transparansi pengelolaan dana sosial.
- Menyediakan informasi kegiatan dan program sosial.
- Memfasilitasi partisipasi masyarakat melalui program keanggotaan dan donasi.
- Mendukung pengelolaan informasi secara terintegrasi.

## Fitur Utama

- **Manajemen Kampanye:** Pengelolaan program dan penggalangan dana sosial.
- **Manajemen Donasi:** Pencatatan dan pengelolaan data donasi.
- **Transparansi Dana:** Pengelolaan informasi penyaluran dan pencairan dana.
- **Keanggotaan:** Pengelolaan data keanggotaan masyarakat.
- **Berita dan Informasi:** Publikasi artikel, berita, dan komentar.
- **Galeri:** Dokumentasi kegiatan sosial.
- **Struktur Organisasi:** Informasi pengurus dan organisasi.
- **Dashboard Admin:** Pengelolaan data dan konten aplikasi.
- **Integrasi Pendukung:** Dukungan Midtrans dan Google OAuth sesuai konfigurasi aplikasi.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman |
| Laravel 12 | Backend framework |
| MySQL | Database |
| Filament 5 | Administrasi dan dashboard |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaktivitas |
| Vite | Asset bundling |
| Midtrans | Integrasi pembayaran |

## Persyaratan Sistem

- PHP versi 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Git.

## Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/Syahci-cyb/SADAYA.git
cd SADAYA
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file konfigurasi:

```bash
cp .env.example .env
```

Atur konfigurasi database pada file `.env` sesuai lingkungan lokal.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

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

Aplikasi dapat diakses melalui:

`http://127.0.0.1:8000`

## Struktur Project

```text
SADAYA/
├── app/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Repository

Source code project SADAYA tersedia di GitHub:

https://github.com/Syahci-cyb/SADAYA

## Pengembang

**Teguh Firmansyah**

Project Sistem Informasi Masyarakat Peduli (MPSI).

---

*Dikembangkan sebagai bagian dari pengembangan sistem informasi berbasis teknologi untuk mendukung pengelolaan dan transparansi kegiatan sosial masyarakat.*












