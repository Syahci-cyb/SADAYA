<?php

namespace App\Http\Controllers;

use App\Models\BidangGallery;

/**
 * BidangController
 * -----------------
 * Model  : App\Models\BidangGallery (program kerja + galeri dokumentasi per bidang).
 * Views  : resources/views/frontend/bidang/{index,galeri}.blade.php
 * Routes : GET /bidang (frontend.fields.index), GET /bidang/{bidang} (frontend.fields.show)
 */
class BidangController extends Controller
{
    public function index()
    {
        $bidangs = BidangGallery::bidangPrograms();

        $bidangGalleriesJson = json_encode(BidangGallery::groupedGalleries());

        return view('frontend.bidang.index', compact('bidangs', 'bidangGalleriesJson'));
    }

    public function show(string $bidang)
    {
        $bidangData = BidangGallery::findBidang($bidang);

        abort_if($bidangData === null, 404);

        $galleries = BidangGallery::where('is_active', true)
            ->where('bidang', $bidang)
            ->latest('created_at')
            ->paginate(9);

        $bidangTitle = $bidangData['title'];

        return view('frontend.bidang.galeri', compact('galleries', 'bidang', 'bidangTitle', 'bidangData'));
    }
}
