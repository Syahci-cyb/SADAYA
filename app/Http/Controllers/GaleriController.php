<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

/**
 * GaleriController
 * -----------------
 * Model  : App\Models\Gallery
 * Views  : resources/views/frontend/galeri/index.blade.php
 * Routes : GET /galeri (frontend.galleries.index)
 */
class GaleriController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(15);

        return view('frontend.galeri.index', compact('galleries'));
    }
}
