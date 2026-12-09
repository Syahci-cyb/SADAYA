@extends('frontend.layouts.app')

@section('seo-title', 'Berita & Artikel')
@section('seo-description', 'Informasi terkini seputar kegiatan, program, dan donasi MPS Indonesia. Baca berita terbaru tentang kemanusiaan dan kegiatan relawan.')
@section('seo-keywords', 'berita MPS Indonesia, artikel donasi, berita kemanusiaan, berita relawan, artikel charity Indonesia')
@section('seo-url', 'https://masyarakatpeduli.com/berita')

@section('content')
    <!-- Header Section -->
    <div class="relative bg-white overflow-x-clip">
        <!-- Blurred Glowing Blobs Background Header (No dark bg, unbounded blobs) -->
        <div class="relative py-16 sm:py-20 text-center">
            <!-- Glowing Blobs (Fog/Mist Effect, Unbounded & Vivid) -->
            <div class="absolute top-[-10%] left-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-blue-500 opacity-35 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-emerald-500 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute top-[20%] right-[10%] w-[300px] h-[300px] sm:w-[500px] sm:h-[500px] rounded-full bg-teal-400 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>

            <!-- Grid Pattern Overlay for Texture (Light Mode Grid) -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-frontend.section-badge label="Kabar Terbaru" variant="dark" class="mb-6" />
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-gray-900">
                    Berita & Artikel
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-medium leading-relaxed">
                    Ikuti perkembangan terbaru, inspirasi kebaikan, dan artikel edukatif seputar program yayasan.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Articles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($posts as $post)
                    <x-frontend.post-card :post="$post" />
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada berita</h3>
                        <p class="mt-1 text-sm text-gray-500">Nantikan kabar terbaru dan inspirasi kebaikan dari kami.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection
