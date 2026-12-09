<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Campaign;
use App\Models\CampaignDisbursement;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

/**
 * BerandaController
 * -----------------
 * Model  : Tidak pakai model tunggal (mengambil Banner, Campaign, Category,
 *          CampaignDisbursement, Post untuk halaman depan).
 * Views  : resources/views/frontend/index.blade.php (homepage publik)
 *          resources/views/backend/beranda/index.blade.php (admin, method beranda())
 * Routes : GET /                    (home)
 *          GET /backend/beranda     (backend.beranda, khusus admin)
 *
 * Catatan: Method index() di-cache 5 menit (key 'homepage').
 */
class BerandaController extends Controller
{
    public function index()
    {
        $data = Cache::remember('homepage', 300, function () {
            $banners = Banner::where('is_active', true)->get();
            $categories = Category::all();
            $featuredCampaigns = Campaign::where('is_active', true)
                ->with('category')
                ->latest()
                ->take(6)
                ->get();
            $latestDisbursements = CampaignDisbursement::with('campaign')
                ->where('status', 'approved')
                ->latest('disbursement_date')
                ->take(4)
                ->get();
            $latestPosts = Post::withCount('comments')
                ->where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get();

            return compact('banners', 'categories', 'featuredCampaigns', 'latestDisbursements', 'latestPosts');
        });

        return view('frontend.index', $data);
    }

    public function beranda()
    {
        return view('backend.beranda.index');
    }
}
