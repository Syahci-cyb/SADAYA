# AGENTS.md — Konvensi Project NATech Store (Laravel)

> Ditarik dari analisa langsung kode project `NATECHSTORE`
> (github.com/Syahci-cyb/NATECHSTORE). File ini adalah "kamus gaya coding"
> kamu — dipakai supaya struktur project baru konsisten dengan project lama.
> Taruh sebagai `AGENTS.md` di root project baru.

## 0. Stack
- Laravel 10, PHP 8.1
- Auth: Laravel default auth + `laravel/sanctum` + `laravel/socialite` (Google OAuth)
- Cart: session-based (bukan tabel database)
- Tidak pakai Form Request class terpisah — validasi ditulis inline di method controller pakai `$request->validate([...])`
- Tidak konsisten pakai Repository/Service layer — sebagian besar logic langsung di Controller, sebagian kecil (integrasi API eksternal) dipisah ke `Services/`

---

## 1. Struktur Folder Nyata
```
app/
├── Http/
│   └── Controllers/         # FLAT, tidak ada subfolder Api/ atau Backend/
│       ├── LoginController.php
│       ├── RegisterController.php
│       ├── CustomerController.php    # Google OAuth + logout
│       ├── ProdukController.php      # CRUD backend + method frontend* di file yang SAMA
│       ├── KategoriController.php
│       ├── BrandController.php
│       ├── UserController.php
│       ├── AdminOrderController.php
│       ├── CartController.php
│       ├── ProfileController.php
│       ├── VoucherController.php
│       └── BerandaController.php
├── Models/
│   ├── User.php
│   ├── Customer.php
│   ├── Produk.php
│   ├── Kategori.php
│   ├── Brand.php
│   ├── FotoProduk.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Voucher.php
│   └── UserVoucher.php
├── Services/
│   └── RajaOngkirService.php   # satu-satunya service layer di project ini
└── Helpers/
    └── ImageHelper.php
```
**Aturan:** Controller TIDAK dipecah ke subfolder per fitur. Semua rata di `app/Http/Controllers/`. Ikuti pola ini di project baru kecuali diminta lain.

---

## 2. Penamaan (berdasarkan kode asli)

| Jenis                 | Format                              | Contoh nyata                                   |
|------------------------|--------------------------------------|--------------------------------------------------|
| Controller              | PascalCase + `Controller`, FLAT      | `ProdukController`, `AdminOrderController`       |
| Model                   | PascalCase singular                  | `Produk`, `Kategori`, `Voucher`, `UserVoucher`   |
| Nama field DB            | snake_case, **campur Indonesia-Inggris** | `nama_produk`, `kategori_id`, `harga`, `stok`, `foto`, `status`, `recipient_name`, `shipping_cost` |
| Service                 | PascalCase + `Service`               | `RajaOngkirService`                              |
| Helper                  | PascalCase + `Helper`                | `ImageHelper`                                    |
| Method controller CRUD backend | camelCase, verb standar Laravel resource | `index`, `store`, `update`, `destroy` |
| Method controller khusus frontend | camelCase, **prefix `frontend`** | `frontendIndex`, `frontendProduk`, `frontendDetail`, `frontendKategori` |
| Method laporan/cetak (backend) | camelCase, **prefix `form` / `cetak`** | `formUser`, `cetakUser`, `formProduk`, `cetakProduk`, `formOrder`, `cetakOrder` |
| Route name (backend)     | prefix `backend.`, dot notation      | `backend.orders.index`, `backend.laporan.formuser` |
| Route name (frontend)    | tanpa prefix / prefix fitur, dot notation | `cart.index`, `cart.add`, `frontend.checkout`, `order.history`, `profile.show`, `voucher.claim` |
| Route URI (frontend)     | kebab/plain, campur bahasa Indonesia | `/keranjang`, `/checkout`, `/produk/{id}`, `/vouchers` |
| Route URI (backend)      | prefix `backend/`                    | `backend/produk`, `backend/orders/{id}`          |
| View                     | snake_case, dikelompokkan per fitur di folder | `frontend/produk.blade.php`, `frontend/orders/history.blade.php`, `frontend/profile/edit.blade.php` |

**Catatan penting:** nama Model & field DB pakai **bahasa Indonesia** untuk entitas domain (Produk, Kategori, Brand, nama_produk, harga, stok), tapi pakai **bahasa Inggris** untuk entitas transaksi/generic (User, Order, OrderItem, Voucher, Customer). Ikuti pola campuran ini — jangan diseragamkan ke satu bahasa saat menambah fitur baru.

---

## 3. Pola Routing
- Route backend (admin) selalu digrup dengan prefix `backend/` dan `->middleware('auth')`, pakai `Route::resource(...)->as('backend')` untuk CRUD standar.
- Route frontend (customer) ditaruh flat di root `routes/web.php`, sebagian di-group dengan `Route::middleware('auth')->group(...)` untuk fitur yang butuh login (cart, checkout, profile, voucher, order).
- Satu Controller sering menangani route backend DAN frontend sekaligus (contoh: `ProdukController` punya method CRUD backend + method `frontend*`). **Jangan otomatis pisah jadi 2 controller** kecuali diminta.
- Route laporan/cetak PDF selalu polanya: `backend/laporan/form{Entity}` (GET, tampilkan form) dan `backend/laporan/cetak{Entity}` (POST, generate cetak).

Contoh asli:
```php
Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth');
Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])->name('backend.laporan.formproduk')->middleware('auth');
Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])->name('backend.laporan.cetakproduk')->middleware('auth');
```

---

## 4. Pola Validasi
Validasi ditulis **inline** di dalam method controller, TIDAK pakai Form Request class:
```php
$validated = $request->validate([
    'nama' => 'required|max:255',
    'email' => 'required|email|max:255|unique:user',
    'password' => 'required|min:4|confirmed',
]);
```
Ikuti pola ini untuk fitur baru kecuali user secara eksplisit minta pindah ke Form Request.

---

## 5. Pola Response AJAX/JSON
Endpoint yang dipanggil via AJAX selalu balas JSON dengan struktur ini:
```json
{
  "success": true,
  "message": "Produk ditambahkan ke keranjang",
  "cart_count": 3
}
```
Gunakan status code HTTP yang sesuai (401 belum login, 404 tidak ditemukan, 409 konflik/duplikat, 400 tidak valid).

---

## 6. Pola Cart & Session
- Cart TIDAK pakai tabel database, tapi session: `session('cart', [])`.
- Struktur item: `['id' => produk_id, 'qty' => quantity]`.
- Saat checkout berhasil, baru dikonversi jadi `Order` + `OrderItem` di database lalu `session()->forget('cart')`.

---

## 7. Business Logic
- Logic sederhana (kalkulasi diskon voucher, cek validitas voucher) ditaruh sebagai **method di Model**, bukan Service:
```php
$voucher->calculateDiscount($subtotal);
$voucher->isValid();
```
- Logic integrasi API eksternal (RajaOngkir) ditaruh di `Services/`, di-inject lewat constructor controller:
```php
protected $rajaOngkir;
public function __construct(RajaOngkirService $rajaOngkir) {
    $this->rajaOngkir = $rajaOngkir;
}
```
- Transaksi multi-step (create Order + OrderItem sekaligus) dibungkus `DB::transaction(function () { ... })`.

---

## 8. Struktur View
```
resources/views/
├── auth/                       # login & register (dual tab, satu file)
├── frontend/
│   ├── layouts/navbar.blade.php   # navbar shared, di-@include di semua halaman frontend
│   ├── index.blade.php
│   ├── produk.blade.php
│   ├── detail.blade.php
│   ├── kategori.blade.php
│   ├── keranjang.blade.php
│   ├── checkout.blade.php
│   ├── profile/{show,edit,vouchers}.blade.php
│   └── orders/{history,detail}.blade.php
```
View dikelompokkan per fitur dalam subfolder (`profile/`, `orders/`), bukan flat.

---

## 9. Aturan untuk AI Agent (opencode) saat generate kode baru
1. Controller baru → taruh flat di `app/Http/Controllers/`, JANGAN buat subfolder.
2. Kalau fitur backend + frontend terkait entitas sama → pertimbangkan satu controller dengan prefix method (`frontend...`) mengikuti pola `ProdukController`.
3. Validasi → inline `$request->validate()`, jangan bikin Form Request kecuali diminta.
4. Response AJAX → selalu format `{success, message, ...data}`.
5. Field database baru untuk entitas produk/kategori/brand → pakai bahasa Indonesia. Entitas transaksi/user/sistem → bahasa Inggris.
6. Kalkulasi/validasi yang melekat pada satu entitas → taruh sebagai method di Model. Integrasi pihak ketiga → taruh di `Services/`.
7. Route backend selalu prefix `backend/` + middleware `auth` + name `backend.*`.
8. Ikuti gaya penamaan route method laporan: `form{Entity}` + `cetak{Entity}`.
