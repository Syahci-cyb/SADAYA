# BAB IV
## PERANCANGAN SISTEM

BAB IV membahas proses perancangan sistem informasi MPS Indonesia (Masyarakat Peduli Sesama Indonesia) berdasarkan hasil analisis kebutuhan pada bab sebelumnya. Perancangan sistem bertujuan untuk menggambarkan struktur sistem, hubungan antar komponen, alur data, serta teknologi yang digunakan sebagai acuan utama dalam proses implementasi dan pengujian sistem.

Adapun pembahasan pada bab ini dibagi menjadi tiga subbab, yaitu sebagai berikut :

### 4.1 Desain Arsitektur Sistem

Desain arsitektur sistem menjelaskan struktur umum sistem informasi yang dikembangkan, meliputi komponen utama, hubungan antar komponen, serta alur kerja sistem secara keseluruhan. Sistem MPS Indonesia dibangun dengan menerapkan arsitektur berbasis web dengan pola *Model-View-Controller* (MVC) yang telah diimplementasikan oleh framework Laravel 12.

#### 4.1.1 Komponen Arsitektur Sistem

Arsitektur sistem MPS Indonesia terdiri atas beberapa komponen utama, yaitu sebagai berikut :

1. **Client (Pengguna)**  
   Pengguna mengakses sistem melalui peramban web (*browser*) seperti Google Chrome, Mozilla Firefox, maupun Microsoft Edge. Terdapat beberapa jenis pengguna, yaitu *Guest* (pengunjung belum login), *User* (pengguna terdaftar), *Member* (anggota yang telah disetujui), dan *Admin* (pengelola sistem).

2. **Web Server (Laravel dan Filament)**  
   Laravel 12 berperan sebagai *backend* utama yang menangani *routing*, autentikasi, validasi, logika bisnis, serta pemrosesan data. Sementara itu, *Filament* 5 digunakan sebagai *admin panel* yang terintegrasi langsung dengan Laravel dan dapat diakses melalui alamat `/gba-mpsi`.

3. **Basis Data (Database)**  
   Sistem menggunakan *Relational Database Management System* (RDBMS) berupa MySQL atau MariaDB untuk menyimpan seluruh data yang dibutuhkan, seperti data pengguna, program kampanye, donasi, keanggotaan, berita, komentar, galeri, banner, struktur organisasi, serta data pendukung lainnya.

4. **Layanan Pendukung**  
   Beberapa layanan pendukung yang digunakan dalam sistem antara lain :

   - **Laravel Queue** : Digunakan untuk memproses pengiriman email dan notifikasi Telegram secara *asynchronous* agar tidak memperlambat respon sistem.
   - **Laravel Mail** : Digunakan untuk mengirimkan notifikasi terkait donasi baru maupun pendaftaran keanggotaan ke pihak pengelola.
   - **Laravel Storage** : Digunakan untuk menyimpan berkas unggahan seperti bukti transfer, foto pendaftaran keanggotaan, foto kampanye, galeri, banner, maupun berkas lainnya.
   - **Trait `HandlesFiles`** : Merupakan *trait* kustom yang berfungsi untuk mengunggah gambar, mengonversi secara otomatis ke format `.webp` dengan kualitas 80, menghapus file lama saat pembaruan data, serta menghapus file terkait saat data dihapus.
   - **Cache** : Digunakan untuk mengoptimasi performa halaman publik, diantaranya *cache* `homepage` dengan masa berlaku 300 detik dan *cache* `sitemap.xml` dengan masa berlaku 3600 detik.

#### 4.1.2 Alur Kerja Sistem

Secara umum, alur kerja sistem MPS Indonesia dapat dijelaskan sebagai berikut :

1. **Input**  
   Pengguna melakukan *input* data melalui form yang tersedia, seperti form donasi (nominal, metode transfer, data donatur, pesan, dan unggahan bukti transfer), form pendaftaran keanggotaan, form komentar pada halaman berita, maupun pengisian data melalui panel *Filament* oleh *Admin*.

2. **Proses**  
   Permintaan dari pengguna akan diterima melalui *route* Laravel, kemudian diproses oleh *Controller*, maupun oleh *Resource*, *Page*, *Action* dan *Relation Manager* pada *Filament*. Pada tahap ini sistem melakukan validasi data secara *inline*, pengolahan berkas, penerapan *business logic*, pembaruan status, perubahan *role* pengguna, serta eksekusi *Job* atau *Queue* apabila diperlukan.

3. **Output**  
   Sistem menghasilkan *output* berupa halaman web, notifikasi keberhasilan atau kegagalan, pengiriman email ke pihak terkait, notifikasi Telegram ke pengelola, serta laporan keuangan berupa file PDF dan Excel yang dapat diunduh melalui panel admin.

Sistem ini memiliki dua jalur akses utama, yaitu jalur publik untuk pengunjung dan pengguna terdaftar, serta panel admin *Filament* pada `/gba-mpsi` untuk pengelolaan seluruh konten, validasi donasi, pengelolaan keanggotaan, dan pelaporan keuangan. Selain itu, terdapat pula area *backend* berbasis *Blade* pada `/backend/beranda` sebagai pendukung sistem.

### 4.2 Diagram Sistem (UML, ERD, DFD, LRS dan Sequence Diagram)

Untuk memvisualisasikan rancangan sistem secara terstruktur dan menjadi pedoman teknis dalam tahap implementasi, digunakan beberapa jenis diagram. Seluruh diagram tersebut telah dirancang dan didokumentasikan secara lengkap pada file `DESAIN-UML.md`.

#### 4.2.1 Unified Modeling Language (UML)

*Unified Modeling Language* (UML) digunakan untuk menggambarkan interaksi aktor dengan sistem, struktur, serta alur proses yang terjadi. Diagram UML yang digunakan pada perancangan ini adalah sebagai berikut :

| Kode Diagram | Nama Diagram | Kegunaan |
|---|---|---|
| `UC-01` | *Use Case Diagram* | Menggambarkan interaksi antara aktor (*Guest*, *User*, *Member*, *Admin*, dan *System*) dengan fungsi-fungsi sistem. Terdapat sebanyak 52 *use case* yang meliputi autentikasi, donasi manual, keanggotaan, komentar, konten publik, serta pengelolaan pada panel admin. |
| `CL-01` | *Class Diagram* | Menggambarkan struktur kelas berdasarkan *Model* Laravel (*User*, *Campaign*, *Donation*, *Membership*, *Post*, *Comment*, *Category*, *Gallery*, dll) beserta atribut, *method*, dan relasi antar kelas. |
| `ACT-01` – `ACT-04` | *Activity Diagram* | Menggambarkan alur aktivitas sistem, meliputi autentikasi dan akun (`ACT-01`), donasi dan validasi admin (`ACT-02`), keanggotaan (`ACT-03`), serta konten publik, komentar, pengelolaan admin dan laporan keuangan (`ACT-04`). |
| `SEQ-01` – `SEQ-05` | *Sequence Diagram* | Menggambarkan urutan interaksi antar objek (*Browser*, *Controller/Filament*, *Model*, *Mail*, *Queue*, *Telegram*) pada tiap proses, seperti registrasi, login, *Google OAuth*, *reset password*, pengajuan donasi, validasi donasi, pendaftaran keanggotaan, persetujuan keanggotaan, komentar, serta pengelolaan data pada panel *Filament*. |
| `ST-01` – `ST-02` | *State Machine Diagram* | Menggambarkan transisi status entitas penting, yaitu status donasi (`pending` → `paid`/`failed`) pada `ST-01` dan status keanggotaan (`pending` → `approved`/`rejected`) pada `ST-02`, termasuk kemungkinan koreksi status oleh *Admin*. |

#### 4.2.2 Entity Relationship Diagram (ERD)

*Entity Relationship Diagram* (ERD) dengan kode `ER-01` digunakan untuk memodelkan struktur basis data sistem. ERD ini menggambarkan entitas, atribut, *Primary Key* (PK), *Foreign Key* (FK), *Unique Key* (UK), serta hubungan (*cardinality*) antar tabel.

Beberapa ketentuan penting pada perancangan basis data ini yaitu :

- Relasi antara `campaigns` dan `donations` bersifat *one-to-many*, dimana satu program dapat menerima lebih dari satu donasi.
- Relasi antara `users` dan `memberships` bersifat *one-to-one* secara logika aplikasi, namun secara fisik pada tabel `memberships`, kolom `user_id` bersifat *nullable* dan **tidak** memiliki *unique constraint*.
- Relasi antara `posts` dan `comments` bersifat *one-to-many* dengan penerapan *self-referencing* pada `comments.parent_id` untuk mendukung fitur balasan komentar.
- Relasi antara `campaigns` dengan `campaign_updates` dan `campaign_disbursements` digunakan untuk mencatat perkembangan program serta realisasi pencairan dana.
- Terdapat beberapa kolom *legacy* seperti `donations.snap_token` dan `donations.transaction_id` yang saat ini tidak digunakan karena sistem menerapkan mekanisme donasi manual melalui transfer bank maupun QRIS beserta unggahan bukti transfer.

#### 4.2.3 Data Flow Diagram (DFD)

*Data Flow Diagram* (DFD) digunakan untuk menggambarkan aliran data dalam sistem, meliputi data masuk, proses pengolahan, entitas eksternal, maupun data yang disimpan (*data store*). DFD pada sistem ini dibuat secara bertahap sebagai berikut :

| Kode Diagram | Nama Diagram | Kegunaan |
|---|---|---|
| `DFD-00` | *Context Diagram* | Menggambarkan sistem MPS Indonesia sebagai satu kesatuan proses yang berinteraksi dengan entitas eksternal, seperti *Guest/User/Member*, *Admin*, *Google OAuth*, *SMTP*, dan *Telegram API*. |
| `DFD-01` | *Level 0 Diagram* | Memecah sistem menjadi proses-proses utama, meliputi autentikasi, manajemen konten publik, donasi manual, pendaftaran keanggotaan, moderasi komentar, pengelolaan data, serta pelaporan keuangan. |
| `DFD-02` | *Level 1 – Donasi Manual* | Menjabarkan alur pengajuan donasi, unggah bukti transfer, proses validasi atau penolakan oleh *Admin*, serta pembaruan nilai `campaigns.current_amount` hanya apabila donasi berstatus `paid`. |
| `DFD-03` | *Level 1 – Keanggotaan* | Menjabarkan alur pendaftaran keanggotaan, pemeriksaan berkas oleh *Admin*, persetujuan atau penolakan pendaftaran, serta perubahan *role* pengguna menjadi `member` apabila pendaftaran disetujui. |
| `DFD-04` | *Level 1 – Admin, Konten & Laporan* | Menjabarkan pengelolaan konten (*Post*, *Gallery*, *Banner*, *Bidang Gallery*, *Struktur Organisasi*), moderasi komentar, pengelolaan riwayat donasi, pencairan dana program, serta pembuatan laporan keuangan. |

#### 4.2.4 Logical Record Structure (LRS)

*Logical Record Structure* (LRS) dengan kode `LR-01` digunakan untuk merepresentasikan struktur tabel secara logis berdasarkan hasil ERD. Pada LRS dijelaskan secara rinci nama tabel, nama field, tipe data, *key*, *constraint*, relasi, nilai *default*, serta keterangan. Hal ini berfungsi sebagai penghubung antara perancangan konseptual dengan struktur *migration* Laravel yang benar-benar diimplementasikan, seperti pemindahan `platform_fee` ke tabel `campaign_disbursements` serta pencatatan kolom *legacy* pada tabel `donations`.

Keseluruhan diagram di atas saling berkaitan dan telah disusun secara konsisten untuk menjamin keselarasan antara perancangan, logika sistem, maupun struktur basis data.

### 4.3 Teknologi yang Digunakan

Dalam pengembangan sistem MPS Indonesia, penulis menggunakan berbagai teknologi yang dipilih berdasarkan kesesuaian dengan kebutuhan sistem, kemudahan pengembangan, performa, keamanan, serta ketersediaan dukungan komunitas.

#### 4.3.1 Bahasa Pemrograman, Framework dan Library Utama

| Teknologi | Versi | Kegunaan | Alasan Pemilihan |
|---|---|---|---|
| **PHP** | 8.2+ | Bahasa pemrograman utama | Stabil, aman, kompatibel dengan Laravel, serta didukung luas oleh penyedia *hosting*. |
| **Laravel** | 12 | *Backend Framework* berbasis MVC | Memiliki struktur yang terorganisir, dilengkapi fitur autentikasi, *routing*, validasi, *Eloquent ORM*, *queue*, *mail*, dan pengelolaan file. |
| **Filament** | 5 | *Admin Panel Framework* | Mempercepat pembangunan panel admin dengan antarmuka modern, *table*, *form*, *relation manager*, validasi, serta sistem *authorization* yang terintegrasi dengan Laravel. |
| **Livewire** | Terintegrasi Filament | *Full-stack framework* untuk UI interaktif | Memungkinkan pembuatan komponen interaktif tanpa perlu menulis JavaScript berlebihan, sehingga pengembangan lebih efisien. |
| **Laravel Socialite** | Terintegrasi | Autentikasi melalui Google OAuth | Mempermudah pengguna untuk melakukan registrasi maupun login menggunakan akun Google. |

#### 4.3.2 Frontend, Styling dan Build Tools

| Teknologi | Versi | Kegunaan | Alasan Pemilihan |
|---|---|---|---|
| **Blade Template Engine** | Bawaan Laravel | *Templating* halaman publik dan *backend* Blade | Ringan, mudah dipahami, terintegrasi penuh dengan Laravel, serta mendukung pewarisan *layout*. |
| **Tailwind CSS** | 3.x / 4.x | *Utility-first CSS Framework* | Mempercepat styling, responsif, fleksibel, serta menghasilkan tampilan yang konsisten di seluruh halaman. |
| **Vite** | Terintegrasi Laravel 12 | *Asset Bundler* | Memiliki kecepatan kompilasi yang tinggi, mendukung *Hot Module Replacement* (HMR), serta optimal untuk lingkungan produksi. |
| **Alpine.js** | Terintegrasi | *JavaScript Framework* ringan | Digunakan untuk menambahkan interaktivitas sederhana pada sisi frontend, seperti *modal* popup galeri tanpa beban berlebih. |

#### 4.3.3 Basis Data, Penyimpanan dan Layanan Pendukung

| Teknologi | Kegunaan | Alasan Pemilihan |
|---|---|---|
| **MySQL / MariaDB** | *Relational Database* | Andal, kompatibel dengan Laravel, mudah dikonfigurasi, serta umum digunakan pada proyek berbasis web. |
| **Laravel Storage** | Pengelolaan berkas unggahan | Terpusat, terintegrasi dengan *filesystem* Laravel, serta mudah diatur untuk kebutuhan upload dan penghapusan berkas. |
| **Laravel Queue & Mail** | Pengiriman email dan pemrosesan *background job* | Meningkatkan kenyamanan pengguna dengan menghindari proses menunggu saat mengirim notifikasi ke email atau Telegram. |
| **Job `SendTelegramNotification`** | Notifikasi real-time ke admin via Telegram | Membantu admin mendapatkan pemberitahuan langsung terkait donasi baru, validasi donasi, maupun pendaftaran keanggotaan. |
| **Trait `HandlesFiles` (Kustom)** | Konversi gambar ke WebP, validasi dan pembersihan file | Dibuat khusus untuk proyek ini guna menghemat ruang penyimpanan, mempercepat loading gambar, serta menjaga keteraturan direktori *upload*. |

#### 4.3.4 Tools Pengembangan

| Tools | Kegunaan | Alasan Pemilihan |
|---|---|---|
| **Visual Studio Code (VS Code)** | *Code Editor* utama | Ringan, memiliki banyak *extension*, dukungan penuh terhadap PHP, Laravel, Blade, Tailwind CSS, Git, serta integrasi dengan *AI Assistant*. |
| **OpenCode** | *AI Coding Assistant* berbasis CLI | Membantu dalam analisis kodebase, *refactoring*, penulisan kode, pembuatan dokumentasi, serta penyusunan perancangan sistem seperti `BAB IV.md` dan `DESAIN-UML.md`. |
| **Git & GitHub** | *Version Control System* | Digunakan untuk mengelola versi kode, melacak perubahan, serta menjaga histori pengembangan proyek secara terstruktur. |
| **Laravel Artisan** | *Command Line Interface* Laravel | Mempermudah berbagai pekerjaan pengembangan, seperti pembuatan *migration*, *model*, *controller*, *resource* Filament, menjalankan *queue worker*, *cache*, serta perintah bantu lainnya. |

#### 4.3.5 Alasan Pemilihan Teknologi Secara Keseluruhan

Berdasarkan pertimbangan di atas, pemilihan teknologi pada sistem MPS Indonesia dapat disimpulkan sebagai berikut :

1. **Efisien dan Terpadu** – Kombinasi Laravel 12 dan Filament 5 memungkinkan pengembangan fitur yang kompleks, seperti donasi manual, keanggotaan, dan pelaporan keuangan, dapat dibangun secara cepat dan terstruktur.
2. **Responsif dan Ringan** – Penggunaan Tailwind CSS, Blade, Alpine.js, serta optimasi gambar berbasis WebP mampu menghasilkan tampilan yang responsif dengan beban *loading* yang lebih ringan.
3. **Aman dan Terkontrol** – Sistem memanfaatkan mekanisme autentikasi bawaan Laravel, *middleware*, validasi data, verifikasi email, pengelolaan berkas terkontrol, serta pembatasan akses pada panel admin berbasis *role*.
4. **Performa Optimal** – Penerapan *Laravel Queue*, *caching* halaman publik, serta pemrosesan *background job* untuk notifikasi mampu menjaga performa sistem tetap stabil.
5. **Mudah Dikembangkan dan Dipelihara** – Pola MVC, *Eloquent ORM*, kode yang terorganisir, serta dokumentasi perancangan yang terdokumentasi dalam `DESAIN-UML.md` mempermudah pengembangan lanjutan di masa mendatang.
6. **Berbasis Open Source** – Seluruh teknologi yang digunakan bersifat *open source*, memiliki dokumentasi lengkap, serta didukung oleh komunitas aktif, sehingga mempermudah pencarian solusi apabila terdapat kendala saat pengembangan.

Dengan demikian, perancangan arsitektur, diagram sistem, dan pemilihan teknologi yang telah diuraikan pada bab ini menjadi acuan yang tepat untuk dilanjutkan ke tahap implementasi pada bab selanjutnya.
