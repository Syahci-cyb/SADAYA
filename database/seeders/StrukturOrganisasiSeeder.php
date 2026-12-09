<?php

namespace Database\Seeders;

use App\Models\StrukturOrganisasi;
use Illuminate\Database\Seeder;

class StrukturOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // Level 1
            ['jabatan' => 'Pelindung', 'urutan' => 1, 'parent' => null],

            // Level 2
            ['jabatan' => 'Pembina 1', 'urutan' => 1, 'parent' => 'Pelindung'],
            ['jabatan' => 'Pembina 2', 'urutan' => 2, 'parent' => 'Pelindung'],
            ['jabatan' => 'Penasehat 1', 'urutan' => 3, 'parent' => 'Pelindung'],
            ['jabatan' => 'Penasehat 2', 'urutan' => 4, 'parent' => 'Pelindung'],

            // Level 3
            ['jabatan' => 'Ketua Umum', 'urutan' => 5, 'parent' => 'Pelindung'],

            // Level 4 (under Ketua Umum)
            ['jabatan' => 'Sekretaris Umum', 'urutan' => 1, 'parent' => 'Ketua Umum'],
            ['jabatan' => 'Wakil Sekretaris Umum', 'urutan' => 2, 'parent' => 'Ketua Umum'],
            ['jabatan' => 'Bendahara Umum', 'urutan' => 3, 'parent' => 'Ketua Umum'],
            ['jabatan' => 'Wakil Bendahara Umum', 'urutan' => 4, 'parent' => 'Ketua Umum'],

            // Level 5 (under Ketua Umum)
            ['jabatan' => 'Wakil Ketua Umum 1', 'urutan' => 5, 'parent' => 'Ketua Umum'],
            ['jabatan' => 'Wakil Ketua Umum 2', 'urutan' => 6, 'parent' => 'Ketua Umum'],
            ['jabatan' => 'Wakil Ketua Umum 3', 'urutan' => 7, 'parent' => 'Ketua Umum'],

            // Level 6 under WKU 1
            ['jabatan' => 'Ketua Bidang Ekonomi', 'urutan' => 1, 'parent' => 'Wakil Ketua Umum 1'],
            ['jabatan' => 'Ketua Bidang Media & Informasi', 'urutan' => 2, 'parent' => 'Wakil Ketua Umum 1'],

            // Level 6 under WKU 2
            ['jabatan' => 'Ketua Bidang Pendidikan & Pelatihan', 'urutan' => 1, 'parent' => 'Wakil Ketua Umum 2'],
            ['jabatan' => 'Ketua Bidang Seni & Olahraga', 'urutan' => 2, 'parent' => 'Wakil Ketua Umum 2'],
            ['jabatan' => 'Ketua Bidang Keanggotaan', 'urutan' => 3, 'parent' => 'Wakil Ketua Umum 2'],

            // Level 6 under WKU 3
            ['jabatan' => 'Ketua Bidang Keagamaan', 'urutan' => 1, 'parent' => 'Wakil Ketua Umum 3'],
            ['jabatan' => 'Ketua Bidang Sosial Kemanusiaan', 'urutan' => 2, 'parent' => 'Wakil Ketua Umum 3'],
        ];

        foreach ($positions as $pos) {
            $parentId = null;
            if ($pos['parent'] !== null) {
                $parent = StrukturOrganisasi::where('jabatan', $pos['parent'])->first();
                $parentId = $parent?->id;
            }

            StrukturOrganisasi::updateOrCreate(
                ['jabatan' => $pos['jabatan']],
                [
                    'parent_id' => $parentId,
                    'urutan' => $pos['urutan'],
                    'is_active' => true,
                ]
            );
        }
    }
}
