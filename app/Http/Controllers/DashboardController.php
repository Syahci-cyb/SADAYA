<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * DashboardController
 * -------------------
 * Model  : App\Models\User (user yang sedang login)
 * Views  : resources/views/frontend/dashboard/index.blade.php
 * Routes : GET /dashboard (dashboard, khusus member yang sudah login)
 */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalDonations = $user->donations()->where('payment_status', 'paid')->sum('amount');
        $donationsCount = $user->donations()->where('payment_status', 'paid')->count();

        $recentDonations = $user->donations()
            ->with('campaign')
            ->latest()
            ->take(5)
            ->get();

        $membership = $user->membership;

        return view('frontend.dashboard.index', compact(
            'user',
            'totalDonations',
            'donationsCount',
            'recentDonations',
            'membership'
        ));
    }
}
