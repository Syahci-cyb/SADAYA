<?php

namespace App\Http\Controllers;

/**
 * TentangController
 * -----------------
 * Views  : resources/views/frontend/tentang/index.blade.php
 * Routes : GET /tentang-kami (frontend.about)
 */
class TentangController extends Controller
{
    public function index()
    {
        return view('frontend.tentang.index');
    }
}
