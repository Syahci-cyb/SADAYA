<?php

namespace App\Http\Controllers;

/**
 * KontakController
 * ----------------
 * Model  : Tidak memakai model (halaman statis).
 * Views  : resources/views/frontend/kontak/index.blade.php
 * Routes : GET /kontak (frontend.contact)
 */
class KontakController extends Controller
{
    public function index()
    {
        return view('frontend.kontak.index');
    }
}
