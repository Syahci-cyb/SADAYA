<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * ProgramController
 * -----------------
 * Model  : App\Models\Campaign
 * Views  : resources/views/frontend/program/index.blade.php, detail.blade.php
 * Routes : GET /program              (frontend.campaigns.index)
 *          GET /program/{slug}       (frontend.campaigns.show)
 */
class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::where('is_active', true)->with('category')->latest();

        if ($request->has('category') && $request->category !== '') {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $campaigns = $query->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('frontend.program.index', compact('campaigns', 'categories'));
    }

    public function show($slug)
    {
        $campaign = Campaign::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category',
                'campaignUpdates' => function ($query) {
                    $query->latest()->take(10);
                },
                'campaignDisbursements' => function ($query) {
                    $query->where('status', 'approved')->latest()->take(10);
                },
                'donations' => function ($query) {
                    $query->where('payment_status', 'paid')->latest()->take(5);
                },
                'donations.user',
            ])
            ->withCount(['donations as donations_paid_count' => function ($query) {
                $query->where('payment_status', 'paid');
            }])
            ->firstOrFail();

        $totalPlatformFee = $campaign->campaignDisbursements->where('status', 'approved')->sum('platform_fee');
        $totalDisbursed = $campaign->campaignDisbursements->sum('amount');
        $remainingBalance = $campaign->current_amount - $totalPlatformFee - $totalDisbursed;

        // Kalkulasi sisa target
        $progressPercentage = 100;
        if ($campaign->target_amount > 0) {
            $progressPercentage = ($campaign->current_amount / $campaign->target_amount) * 100;
            // Batasi persentase maksimal 100% jika dana berlebih
            if ($progressPercentage > 100) {
                $progressPercentage = 100;
            }
        }

        return view('frontend.program.detail', compact('campaign', 'progressPercentage', 'totalPlatformFee', 'totalDisbursed', 'remainingBalance'));
    }
}
