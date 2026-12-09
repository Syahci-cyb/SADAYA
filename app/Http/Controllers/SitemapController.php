<?php

namespace App\Http\Controllers;

use App\Models\BidangGallery;
use App\Models\Campaign;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * SitemapController
 * -----------------
 * Model  : App\Models\Campaign + App\Models\Post
 * Output : XML sitemap untuk SEO (https://masyarakatpeduli.com/sitemap.xml)
 * Routes : GET /sitemap.xml (sitemap)
 *
 * Catatan: Hasil di-cache 1 jam (key 'sitemap').
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap', 3600, function () {
            $baseUrl = 'https://masyarakatpeduli.com';

            $posts = Post::where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->get(['slug', 'updated_at']);

            $campaigns = Campaign::where('is_active', true)
                ->orderBy('updated_at', 'desc')
                ->get(['slug', 'updated_at']);

            $staticPages = [
                ['url' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
                ['url' => '/program', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['url' => '/berita', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['url' => '/tentang-kami', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['url' => '/bidang', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['url' => '/struktur-organisasi', 'priority' => '0.5', 'changefreq' => 'monthly'],
                ['url' => '/galeri', 'priority' => '0.7', 'changefreq' => 'weekly'],
                ['url' => '/legalitas', 'priority' => '0.4', 'changefreq' => 'yearly'],
                ['url' => '/kontak', 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['url' => '/keanggotaan/daftar', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ];

            $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

            foreach ($staticPages as $page) {
                $xml .= '  <url>'."\n";
                $xml .= '    <loc>'.$baseUrl.$page['url'].'</loc>'."\n";
                $xml .= '    <changefreq>'.$page['changefreq'].'</changefreq>'."\n";
                $xml .= '    <priority>'.$page['priority'].'</priority>'."\n";
                $xml .= '  </url>'."\n";
            }

            foreach (array_keys(BidangGallery::bidangOptions()) as $bidang) {
                $xml .= '  <url>'."\n";
                $xml .= '    <loc>'.$baseUrl.'/bidang/'.$bidang.'</loc>'."\n";
                $xml .= '    <changefreq>monthly</changefreq>'."\n";
                $xml .= '    <priority>0.5</priority>'."\n";
                $xml .= '  </url>'."\n";
            }

            foreach ($posts as $post) {
                $xml .= '  <url>'."\n";
                $xml .= '    <loc>'.$baseUrl.'/berita/'.$post->slug.'</loc>'."\n";
                $xml .= '    <lastmod>'.$post->updated_at->format('Y-m-d').'</lastmod>'."\n";
                $xml .= '    <changefreq>weekly</changefreq>'."\n";
                $xml .= '    <priority>0.8</priority>'."\n";
                $xml .= '  </url>'."\n";
            }

            foreach ($campaigns as $campaign) {
                $xml .= '  <url>'."\n";
                $xml .= '    <loc>'.$baseUrl.'/program/'.$campaign->slug.'</loc>'."\n";
                $xml .= '    <lastmod>'.$campaign->updated_at->format('Y-m-d').'</lastmod>'."\n";
                $xml .= '    <changefreq>weekly</changefreq>'."\n";
                $xml .= '    <priority>0.8</priority>'."\n";
                $xml .= '  </url>'."\n";
            }

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
