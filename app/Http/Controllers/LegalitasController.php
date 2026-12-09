<?php

namespace App\Http\Controllers;

/**
 * LegalitasController
 * -------------------
 * Model  : Tidak memakai model (halaman statis).
 * Views  : resources/views/frontend/legalitas/index.blade.php
 * Routes : GET /legalitas (frontend.legality)
 */
class LegalitasController extends Controller
{
    public function index()
    {
        return view('frontend.legalitas.index');
    }
}
