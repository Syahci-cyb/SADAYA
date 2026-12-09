<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\View\View;

/**
 * StrukturOrganisasiController
 * ----------------------------
 * Model  : App\Models\StrukturOrganisasi
 * Views  : resources/views/frontend/struktur/index.blade.php
 * Routes : GET /struktur-organisasi (frontend.structure)
 */
class StrukturOrganisasiController extends Controller
{
    public function index(): View
    {
        $items = StrukturOrganisasi::where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $tree = $this->buildTree($items);
        $all = $items->keyBy('jabatan');

        return view('frontend.struktur.index', compact('tree', 'all'));
    }

    private function buildTree($items, $parentId = null): array
    {
        $branch = [];

        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $children = $this->buildTree($items, $item->id);
                $node = [
                    'id' => $item->id,
                    'jabatan' => $item->jabatan,
                    'nama' => $item->nama,
                    'foto_url' => $item->foto_url,
                    'urutan' => $item->urutan,
                    'children' => $children,
                ];
                $branch[] = $node;
            }
        }

        return $branch;
    }
}
