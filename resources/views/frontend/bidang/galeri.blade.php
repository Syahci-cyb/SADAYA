@extends('frontend.layouts.app')

@section('seo-title', 'Galeri ' . $bidangTitle)
@section('seo-description', 'Dokumentasi kegiatan ' . $bidangTitle . ' MPS Indonesia.')
@section('seo-keywords', 'galeri ' . $bidangTitle . ', MPS Indonesia, dokumentasi kegiatan')
@section('seo-url', 'https://masyarakatpeduli.com/bidang/' . $bidang)

@section('content')
    <!-- Header Section -->
    <div class="relative bg-white overflow-x-clip">
        <div class="relative py-16 sm:py-20 text-center">
            <div class="absolute top-[-10%] left-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-blue-500 opacity-35 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-emerald-500 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute top-[20%] right-[10%] w-[300px] h-[300px] sm:w-[500px] sm:h-[500px] rounded-full bg-teal-400 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <a href="{{ route('frontend.fields.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-primary-700 hover:text-primary-800 mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Bidang-Bidang MPSI
                </a>
                <div class="flex items-center justify-center gap-1.5 mb-3">
                    <x-frontend.section-badge label="Dokumentasi" variant="dark" />
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-gray-900">
                    Galeri {{ $bidangTitle }}
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-medium leading-relaxed">
                    Dokumentasi kegiatan dan program {{ $bidangTitle }} MPS Indonesia.
                </p>
            </div>
        </div>
    </div>

    <!-- Program Kerja -->
    @if (!empty($bidangData['programs']))
        <div class="bg-white pb-8">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-primary-50 border border-primary-100 rounded-2xl p-6 sm:p-8">
                    <h2 class="text-sm font-bold text-primary-700 uppercase tracking-wider mb-4">Program Kerja
                        {{ $bidangTitle }}</h2>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($bidangData['programs'] as $program)
                            <li class="flex items-start text-sm sm:text-base text-gray-700">
                                <svg class="w-5 h-5 text-primary-500 mr-2 shrink-0 mt-0.5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>{{ $program }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white pb-12" x-data="{ modalOpen: false, modalImage: '', modalTitle: '', modalDesc: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Masonry Layout -->
            <div class="columns-2 sm:columns-3 md:columns-4 gap-3 sm:gap-6 space-y-3 sm:space-y-6">
                @forelse ($galleries as $gallery)
                    <div
                        class="break-inside-avoid relative group overflow-hidden rounded-xl bg-gray-200 cursor-pointer shadow-sm hover:shadow-md transition"
                        @click="modalOpen = true; modalImage = '{{ asset('uploads/' . $gallery->image) }}'; modalTitle = '{{ addslashes($gallery->title ?? '') }}'; modalDesc = '{{ addslashes($gallery->description ?? '') }}';"
                    >
                        @if($gallery->image)
                            <img src="{{ asset('uploads/' . $gallery->image) }}" alt="{{ $gallery->title ?? '' }}" width="400" height="300" loading="lazy" class="w-full h-auto object-cover transform group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-64 flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif

                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-4">
                            @if($gallery->title)
                                <h3 class="text-white font-bold text-lg leading-tight">{{ $gallery->title }}</h3>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 break-inside-avoid">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada foto</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada foto kegiatan untuk {{ $bidangTitle }} ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $galleries->links() }}
            </div>
        </div>

        <!-- Alpine.js Modal for Image Popup -->
        <div
            x-show="modalOpen"
            style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title"
            role="dialog"
            aria-modal="true"
        >
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">

                <div
                    x-show="modalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-black/80 backdrop-blur-sm"
                    @click="modalOpen = false"
                    aria-hidden="true"
                ></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div
                    x-show="modalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="inline-block w-full max-w-4xl p-1 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl sm:p-2 sm:my-8"
                >
                    <div class="relative">
                        <button @click="modalOpen = false" type="button" class="absolute top-2 right-2 z-10 p-2 bg-black/50 hover:bg-black/70 text-white rounded-full transition focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        <img :src="modalImage" alt="" width="800" height="600" class="w-full h-auto max-h-[75vh] object-contain rounded-xl bg-gray-100">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2" x-text="modalTitle"></h3>
                            <p class="text-gray-600 text-sm" x-text="modalDesc"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
