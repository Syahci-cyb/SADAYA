<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KeanggotaanController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LegalitasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SambutanController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES — MPS Indonesia
|--------------------------------------------------------------------------
| Entrypoint utama seluruh route aplikasi.
| Dibagi dalam beberapa bagian untuk memperjelas alur:
|
|   1) FRONTEND (PUBLIK)   -> halaman yang bisa diakses semua orang
|   2) MEMBER / DASHBOARD  -> hanya untuk user yang sudah login
|   3) KEANGGOTAAN (PUBLIK)-> pendaftaran menjadi relawan/anggota
|   4) DONASI (PUBLIK)     -> alur donasi manual + bukti transfer
|   5) BACKEND (ADMIN)     -> halaman admin non-Filament (prefix /backend)
|   6) AUTH                -> login, register, reset password (di routes/auth.php)
|
| NOTE: Backend CRUD (campaign, post, gallery, dll) ditangani oleh Filament
| panel id 'admin' (URL /gba-mpsi), bukan lewat controller biasa.
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 1) FRONTEND (PUBLIK)
|--------------------------------------------------------------------------
| Halaman yang dapat diakses semua pengunjung (guest).
*/
// Beranda
Route::get('/', [BerandaController::class, 'index'])->name('home');
// [BerandaController@index] -> tidak pakai model tunggal -> view frontend/index

// Program / Kampanye Donasi
Route::get('/program', [ProgramController::class, 'index'])->name('frontend.campaigns.index');
Route::get('/program/{slug}', [ProgramController::class, 'show'])->name('frontend.campaigns.show');
// [ProgramController@index/show] -> Model Campaign -> view frontend/program/index, frontend/program/detail

// Galeri
Route::get('/galeri', [GaleriController::class, 'index'])->name('frontend.galleries.index');
// [GaleriController@index] -> Model Gallery -> view frontend/galeri/index

// Berita
Route::get('/berita', [BeritaController::class, 'index'])->name('frontend.posts.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('frontend.posts.show');
Route::post('/berita/{slug}/komentar', [BeritaController::class, 'storeComment'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('frontend.posts.comment');
Route::delete('/komentar/{comment}', [BeritaController::class, 'destroyComment'])
    ->middleware('auth')
    ->name('frontend.comments.destroy');
// [BeritaController@index/show] -> Model Post -> view frontend/berita/index, frontend/berita/detail

// Halaman Statis
Route::get('/tentang-kami', [TentangController::class, 'index'])->name('frontend.about');
Route::get('/tentang-kami/galeri/{bidang}', fn (string $bidang) => redirect()->route('frontend.fields.show', $bidang));
Route::get('/sambutan-ketua', [SambutanController::class, 'index'])->name('frontend.sambutan');
Route::get('/struktur-organisasi', [StrukturOrganisasiController::class, 'index'])->name('frontend.structure');
Route::get('/legalitas', [LegalitasController::class, 'index'])->name('frontend.legality');
Route::get('/kontak', [KontakController::class, 'index'])->name('frontend.contact');
// [TentangController] -> view frontend/tentang/index
// [StrukturOrganisasiController] -> Model StrukturOrganisasi -> view frontend/struktur/index
// [LegalitasController] -> view frontend/legalitas/index
// [KontakController] -> view frontend/kontak/index

// Bidang & Program Kerja
Route::get('/bidang', [BidangController::class, 'index'])->name('frontend.fields.index');
Route::get('/bidang/{bidang}', [BidangController::class, 'show'])->name('frontend.fields.show');
// [BidangController@index/show] -> Model BidangGallery -> view frontend/bidang/index, frontend/bidang/galeri

// SEO
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
// [SitemapController (__invoke)] -> Model Campaign + Post -> output XML

/*
|--------------------------------------------------------------------------
| 2) MEMBER / DASHBOARD (AUTH)
|--------------------------------------------------------------------------
| Halaman khusus user yang sudah login & terverifikasi.
| Middleware 'redirect.admin' mengarahkan admin ke panel Filament.
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'redirect.admin'])
    ->name('dashboard');
// [DashboardController@index] -> user sedang login -> view frontend/dashboard/index

// Profil
Route::middleware(['auth', 'redirect.admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// [ProfileController@edit/update/destroy] -> Model User -> view frontend/profile/edit

/*
|--------------------------------------------------------------------------
| 3) KEANGGOTAAN (PUBLIK)
|--------------------------------------------------------------------------
| Pendaftaran menjadi anggota/relawan MPS. Bisa diakses guest maupun member.
*/
Route::get('/keanggotaan/daftar', [KeanggotaanController::class, 'create'])->name('frontend.memberships.create');
Route::post('/keanggotaan/daftar', [KeanggotaanController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('frontend.memberships.store');
// [KeanggotaanController@create/store] -> Model Membership -> view frontend/keanggotaan/daftar

/*
|--------------------------------------------------------------------------
| 4) DONASI (PUBLIK)
|--------------------------------------------------------------------------
| Alur donasi manual: pilih program -> isi form -> upload bukti transfer.
| Notifikasi via email + Telegram (job SendTelegramNotification).
*/
Route::get('/program/{slug}/donasi', [DonasiController::class, 'create'])->name('frontend.donations.create');
Route::post('/program/{slug}/donasi', [DonasiController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('frontend.donations.store');
Route::get('/donasi/sukses/{orderId}', [DonasiController::class, 'success'])->name('frontend.donations.success');
// [DonasiController@create/store/success] -> Model Donation + Campaign -> view frontend/donasi/create, frontend/donasi/sukses

/*
|--------------------------------------------------------------------------
| 5) BACKEND (ADMIN)
|--------------------------------------------------------------------------
| Halaman admin berbasis Blade (non-Filament). CRUD utama tetap di Filament.
*/
Route::middleware(['auth', 'verified', 'is.admin'])->prefix('backend')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'beranda'])->name('backend.beranda');
});
// [BerandaController@beranda] -> tidak pakai model -> view backend/beranda/index

/*
|--------------------------------------------------------------------------
| 6) AUTH
|--------------------------------------------------------------------------
| Login, register, reset password, verifikasi email, dan login Google.
| Definisi lengkap ada di routes/auth.php.
*/
require __DIR__.'/auth.php';
