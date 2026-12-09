<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangGallery extends Model
{
    use HandlesFiles, HasFactory;

    protected $fillable = [
        'bidang',
        'image',
        'title',
        'description',
        'is_active',
    ];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'bidang_galleries'],
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function bidangOptions(): array
    {
        return [
            'sosial' => 'Bidang Sosial Kemanusiaan',
            'keagamaan' => 'Bidang Keagamaan',
            'pendidikan' => 'Bidang Pendidikan & Pelatihan',
            'ekonomi' => 'Bidang Ekonomi',
            'seni-olahraga' => 'Bidang Seni & Olahraga',
            'media' => 'Bidang Media & Informasi',
            'keanggotaan' => 'Bidang Keanggotaan',
        ];
    }

    /**
     * Daftar bidang beserta ikon dan program kerjanya.
     *
     * @return array<int, array{id: string, title: string, icon: string, programs: array<int, string>}>
     */
    public static function bidangPrograms(): array
    {
        return [
            [
                'id' => 'sosial',
                'title' => 'Bidang Sosial Kemanusiaan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />',
                'programs' => [
                    'Peduli Anggota',
                    'Peduli Lingkungan',
                    'Peduli Yatim & Dhuafa',
                    'Peduli Bencana',
                    'Kerjasama Dengan Dinas Sosial, DLH, BPBD & Dinas Terkait Lainnya',
                ],
            ],
            [
                'id' => 'keagamaan',
                'title' => 'Bidang Keagamaan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />',
                'programs' => [
                    'Pengajian Rutin',
                    'Bersih-bersih Masjid & Mushola',
                    'Wisata Religi',
                    'Peringatan Hari Besar Islam',
                    'Tim Rebana',
                    'Rumah Qur\'an',
                    'Menyalurkan Amal Zakat, infaq & sodakoh',
                    'Kerjasama Dengan Kemanag, DKM, Baznas & Instansi Terkait Lainnya',
                ],
            ],
            [
                'id' => 'pendidikan',
                'title' => 'Bidang Pendidikan & Pelatihan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />',
                'programs' => [
                    'Pelatihan-Pelatihan / Workshop',
                    'Mendirikan Lembaga Formal & Non Formal',
                    'Studi Banding',
                    'Kerjasama Dengan Dinas Pendidikan, LPK & Instansi Terkait Lainnya',
                ],
            ],
            [
                'id' => 'ekonomi',
                'title' => 'Bidang Ekonomi',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />',
                'programs' => [
                    'UMKM & Toko Online & Offline',
                    'Usaha Riil',
                    'Biro Umroh & Haji Plus',
                    'Koperasi MPS',
                    'Biro Wisata',
                    'Bazzar MPS',
                    'Kerjasama Dengan DINKOP & Instansi Terkait Lainnya',
                ],
            ],
            [
                'id' => 'seni-olahraga',
                'title' => 'Bidang Seni & Olahraga',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" />',
                'programs' => [
                    'Training Sport Center',
                    'Senam & Cek Kesehatan Gratis',
                    'Festival & Lomba-Lomba',
                    'Jalan Sehat Peduli Sesama',
                    'Turnamen Mini Futsal & Voli Antar Komunitas',
                    'Olahraga Tradisional Bersama Anggota',
                    'Apresiasi Seni Sastra dan Musik',
                    'Kerjasama Dengan DISPORA & Instansi Terkait Lainnya',
                ],
            ],
            [
                'id' => 'media',
                'title' => 'Bidang Media & Informasi',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />',
                'programs' => [
                    'Membuat Sosmed MPS',
                    'Membuat Website Donasi',
                    'Live Talkshow : Ngobrol Bareng MPS',
                    'Lelang Amal Online',
                    'Kerjasama Dengan DISKOMINFO & Instansi Terkait Lainnya',
                ],
            ],
            [
                'id' => 'keanggotaan',
                'title' => 'Bidang Keanggotaan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />',
                'programs' => [
                    'Penerimaan Anggota Baru',
                    'Pendataan & Pengelolaan Data Anggota',
                    'Relawan MPS',
                    'Kartu Anggota / Keanggotaan',
                    'Silaturahmi & Kegiatan Internal Anggota',
                    'Kerjasama Dengan Pengurus, Komunitas & Instansi Terkait Lainnya',
                ],
            ],
        ];
    }

    /**
     * Ambil satu bidang berdasarkan id, null bila tidak ada.
     *
     * @return array{id: string, title: string, icon: string, programs: array<int, string>}|null
     */
    public static function findBidang(string $id): ?array
    {
        foreach (static::bidangPrograms() as $bidang) {
            if ($bidang['id'] === $id) {
                return $bidang;
            }
        }

        return null;
    }

    /**
     * Galeri aktif yang dikelompokkan per bidang.
     *
     * @return array<string, array<int, array{image: string, title: ?string, description: ?string}>>
     */
    public static function groupedGalleries(): array
    {
        return static::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('bidang')
            ->map(fn ($items) => $items->map(fn ($item) => [
                'image' => asset('uploads/'.$item->image),
                'title' => $item->title,
                'description' => $item->description,
            ])->values()->all())
            ->all();
    }
}
