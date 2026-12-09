<?php

use App\Models\BidangGallery;

test('halaman bidang menampilkan seluruh daftar bidang', function () {
    $response = $this->get('/bidang');

    $response->assertOk();

    foreach (BidangGallery::bidangOptions() as $label) {
        $response->assertSee($label);
    }
});

test('halaman galeri bidang menampilkan bidang yang valid', function () {
    $this->get('/bidang/sosial')
        ->assertOk()
        ->assertSee('Bidang Sosial Kemanusiaan')
        ->assertSee('Peduli Anggota');
});

test('halaman galeri bidang menampilkan foto dokumentasi aktif', function () {
    BidangGallery::create([
        'bidang' => 'keagamaan',
        'image' => 'bidang_galleries/contoh.webp',
        'title' => 'Pengajian Rutin',
        'is_active' => true,
    ]);

    $this->get('/bidang/keagamaan')
        ->assertOk()
        ->assertSee('Pengajian Rutin');
});

test('bidang yang tidak dikenal mengembalikan 404', function () {
    $this->get('/bidang/bidang-ngawur')->assertNotFound();
});

test('route galeri lama mengarah ke halaman bidang baru', function () {
    $this->get('/tentang-kami/galeri/sosial')
        ->assertRedirect('/bidang/sosial');
});
