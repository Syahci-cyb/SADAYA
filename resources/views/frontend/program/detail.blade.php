@extends('frontend.layouts.app')

@section('seo-title', $campaign->title)
@section('seo-description', Str::limit(strip_tags($campaign->description), 160))
@section('seo-url', url()->full())

@section('content')
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="hidden sm:flex text-sm text-gray-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('frontend.campaigns.index') }}" class="hover:text-primary-600">Program Donasi</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 truncate w-48 sm:w-auto">{{ $campaign->title }}</span>
            </nav>

            <!-- Container: Flex Col on Mobile, Grid on Desktop -->
            <div class="flex flex-col lg:grid lg:grid-cols-3 gap-6 lg:gap-8 lg:items-start">

                <!-- LEFT COLUMN WRAPPER -->
                <div class="contents lg:block lg:col-span-2 lg:space-y-8">

                    <!-- 1. Campaign Image (Mobile: 1, Desktop: Top-Left) -->
                    <div
                        class="order-1 lg:order-none -mx-4 -mt-8 sm:m-0 bg-white sm:rounded-2xl sm:shadow-sm overflow-hidden sm:border border-gray-100">
                        @if ($campaign->image)
                            <img src="{{ asset('uploads/' . $campaign->image) }}" alt="{{ $campaign->title }}" width="800" height="400" loading="lazy"
                                class="w-full max-h-[400px] object-cover">
                        @else
                            <div class="w-full h-[400px] bg-gray-200 flex items-center justify-center text-gray-400">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- 3. Tabs Section (Mobile: 3, Desktop: Bottom-Left) -->
                    <div x-data="{ activeTab: new URLSearchParams(location.search).get('tab') || 'cerita' }"
                        class="order-3 lg:order-none bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                        <!-- Tab Headers -->
                        <div class="grid grid-cols-3 border-b border-gray-200">
                            <button @click="activeTab = 'cerita'"
                                :class="{ 'border-primary-600 text-primary-600': activeTab === 'cerita', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'cerita' }"
                                class="py-3 px-1 sm:px-4 border-b-2 font-medium text-xs sm:text-sm transition focus:outline-none text-center leading-tight flex items-center justify-center">
                                Cerita Program
                            </button>
                            <button @click="activeTab = 'update'"
                                :class="{ 'border-primary-600 text-primary-600': activeTab === 'update', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'update' }"
                                class="py-3 px-1 sm:px-4 border-b-2 font-medium text-xs sm:text-sm transition focus:outline-none text-center leading-tight flex items-center justify-center">
                                Update Laporan
                            </button>
                            <button @click="activeTab = 'pencairan'"
                                :class="{ 'border-primary-600 text-primary-600': activeTab === 'pencairan', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'pencairan' }"
                                class="py-3 px-1 sm:px-4 border-b-2 font-medium text-xs sm:text-sm transition focus:outline-none text-center leading-tight flex items-center justify-center">
                                Riwayat Pencairan
                            </button>
                        </div>

                        <!-- Tab Panels -->
                        <div class="p-6 sm:p-8">

                            <!-- Tab: Cerita Program -->
                            <div x-show="activeTab === 'cerita'" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0">
                                <div class="prose prose-primary max-w-none text-gray-600">
                                    {!! $campaign->description !!}
                                </div>
                            </div>

                            <!-- Tab: Update Laporan -->
                            <div x-show="activeTab === 'update'" style="display: none;"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0">
                                @forelse($campaign->campaignUpdates as $update)
                                    <div class="mb-8 relative pl-6 border-l-2 border-gray-200 last:mb-0">
                                        <div
                                            class="absolute w-3 h-3 bg-primary-600 rounded-full -left-[7px] top-2 ring-4 ring-white">
                                        </div>
                                        <p class="text-sm text-gray-500 mb-1 font-medium">
                                            {{ \Carbon\Carbon::parse($update->created_at)->translatedFormat('d M Y, H:i') }}
                                        </p>
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $update->title }}</h3>
                                        <div class="prose prose-sm max-w-none text-gray-600 mb-3">
                                            {!! $update->content !!}
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-8">
                                        <p class="text-gray-500">Belum ada update laporan untuk program ini.</p>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Tab: Riwayat Pencairan -->
                            <div x-show="activeTab === 'pencairan'" style="display: none;"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0">
                                <div class="space-y-6">
                                    @forelse($campaign->campaignDisbursements as $disbursement)
                                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                            <div
                                                class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-4">
                                                <div>
                                                    <p class="text-sm text-gray-500 mb-1">
                                                        {{ \Carbon\Carbon::parse($disbursement->disbursement_date)->translatedFormat('d F Y') }}
                                                    </p>
                                                    <p class="font-bold text-gray-900">Penerima:
                                                        {{ $disbursement->recipient_name }}</p>
                                                </div>
                                                <div
                                                    class="bg-primary-50 text-primary-700 px-4 py-2 rounded-lg font-bold text-lg whitespace-nowrap">
                                                    Rp {{ number_format($disbursement->amount, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="text-sm text-gray-600 border-t border-gray-200 pt-4 mt-2">
                                                <p class="font-medium text-gray-900 mb-2">Rincian Penggunaan:</p>
                                                <p class="mb-4">{{ $disbursement->description }}</p>

                                                @if ($disbursement->proof_of_transfer)
                                                    <div class="mt-4">
                                                        <p class="font-medium text-gray-900 mb-2">Bukti
                                                            Transfer/Pencairan:</p>
                                                        <a href="{{ asset('uploads/' . $disbursement->proof_of_transfer) }}"
                                                            target="_blank"
                                                            class="block max-w-sm overflow-hidden rounded-lg border border-gray-200 hover:opacity-90 transition">
                                                            <img src="{{ asset('uploads/' . $disbursement->proof_of_transfer) }}"
                                                                alt="Bukti Transfer" width="400" height="300" loading="lazy" class="w-full h-auto object-cover">
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-8">
                                            <p class="text-gray-500">Belum ada riwayat pencairan dana yang disetujui.
                                            </p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN WRAPPER -->
                <div class="contents lg:block lg:col-span-1 lg:space-y-8">

                    <!-- 2. Sidebar Title & Stats (Mobile: 2, Desktop: Top-Right) -->
                    <div
                        class="order-2 lg:order-none bg-white rounded-2xl shadow-sm p-6 border border-gray-100 lg:top-24 z-10">
                        <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $campaign->title }}</h1>

                        <div class="flex items-center gap-2 mb-6">
                            <span class="bg-primary-100 text-primary-700 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $campaign->category->name ?? 'Umum' }}
                            </span>
                        </div>

                        <!-- Donation Stats -->
                        <div class="mb-6">
                            <p class="text-3xl font-extrabold text-primary-600 mb-1">
                                Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-gray-500 mb-4 flex gap-1 items-center">
                                @if ($campaign->target_amount > 0)
                                    terkumpul dari target <span class="font-medium text-gray-900">Rp
                                        {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                                @else
                                    Tidak Terbatas
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em"
                                        viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <path fill="currentColor"
                                            d="M18.6 6.62C21.58 6.62 24 9 24 12c0 2.96-2.42 5.37-5.4 5.37c-1.45 0-2.8-.56-3.82-1.57L12 13.34l-2.83 2.51c-.97.97-2.33 1.53-3.77 1.53C2.42 17.38 0 14.96 0 12s2.42-5.38 5.4-5.38c1.44 0 2.8.56 3.82 1.58L12 10.66l2.83-2.51c.97-.97 2.33-1.53 3.77-1.53M7.8 14.39L10.5 12L7.84 9.65c-.68-.68-1.53-1.03-2.44-1.03C3.53 8.62 2 10.13 2 12s1.53 3.38 3.4 3.38c.91 0 1.76-.35 2.4-.99m8.4-4.78L13.5 12l2.66 2.35c.68.68 1.54 1.03 2.44 1.03c1.87 0 3.4-1.51 3.4-3.38s-1.53-3.38-3.4-3.38c-.91 0-1.76.35-2.4.99" />
                                    </svg>
                                @endif
                            </p>

                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-2 overflow-hidden">
                                <div class="bg-primary-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $progressPercentage }}%"></div>
                            </div>

                            <!-- Detail Info (Donatur, Hari) -->
                            <div
                                class="flex justify-between text-sm font-medium text-gray-900 mt-4 pb-6 border-b border-gray-100">
                                <div class="flex flex-col">
                                    <span>{{ $campaign->donations_paid_count ?? 0 }}</span>
                                    <span class="text-gray-500 font-normal text-xs">Donatur</span>
                                </div>
                                @if ($campaign->end_date)
                                    <div class="flex flex-col text-right">
                                        @php
                                            $daysLeft = (int) ceil(
                                                now()->diffInDays(\Carbon\Carbon::parse($campaign->end_date), false),
                                            );
                                        @endphp
                                        @if ($daysLeft > 0)
                                            <span>{{ $daysLeft }} Hari</span>
                                            <span class="text-gray-500 font-normal text-xs">Lagi</span>
                                        @else
                                            <span class="text-red-500">Berakhir</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Rincian Transparansi Dana -->
                            <div class="mt-6 mb-6 bg-gray-50 rounded-xl p-4 border border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    Transparansi Dana
                                </h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between text-gray-600">
                                        <span>Total Kotor:</span>
                                        <span class="font-medium text-gray-900">Rp
                                            {{ number_format($campaign->current_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-gray-600">
                                        <span>Biaya Platform:</span>
                                        <span class="font-medium text-red-500">- Rp
                                            {{ number_format($totalPlatformFee, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-gray-600">
                                        <span>Sudah Dicairkan:</span>
                                        <span class="font-medium text-yellow-600">- Rp
                                            {{ number_format($totalDisbursed, 0, ',', '.') }}</span>
                                    </div>
                                    <div
                                        class="pt-2 mt-2 border-t border-gray-200 flex justify-between font-bold text-gray-900">
                                        <span>Sisa Saldo:</span>
                                        <span class="text-primary-600">Rp
                                            {{ number_format($remainingBalance, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Button (Desktop) -->
                        <a href="{{ route('frontend.donations.create', $campaign->slug) }}"
                            class="hidden lg:flex w-full items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-sm transition mb-6">
                            Donasi Sekarang
                        </a>
                    </div>

                    <!-- 4. Donatur Terbaru (Mobile: 4, Desktop: Bottom-Right) -->
                    <div class="order-4 lg:order-none bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Donatur Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($campaign->donations as $donation)
                                <div class="flex items-start gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold shrink-0">
                                        {{ $donation->is_anonymous ? 'H' : strtoupper(substr($donation->user->name ?? 'T', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">
                                            {{ $donation->is_anonymous ? 'Hamba Allah' : $donation->user->name ?? 'Tamu' }}
                                        </p>
                                        <p class="text-sm text-gray-600">Berdonasi sebesar <span class="font-bold">Rp
                                                {{ number_format($donation->amount, 0, ',', '.') }}</span></p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $donation->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4 bg-gray-50 rounded-lg">Belum ada
                                    donatur. Jadilah yang pertama!</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Sticky Mobile CTA Footer -->
    <div
        class="lg:hidden fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-50 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <a href="{{ route('frontend.donations.create', $campaign->slug) }}"
            class="w-full flex items-center justify-center px-8 py-3 sm:py-4 border border-transparent text-base sm:text-lg font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-sm transition">
            Donasi Sekarang
        </a>
    </div>

@endsection

@push('json-ld')
    <x-json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $campaign->title,
        'description' => strip_tags($campaign->description),
        'image' => $campaign->image ? asset('uploads/' . $campaign->image) : asset('frontend/img/logo.webp'),
        'url' => url()->full(),
        'organizer' => [
            '@type' => 'Organization',
            'name' => 'MPS Indonesia',
            'url' => 'https://masyarakatpeduli.com',
        ],
    ]" />
@endpush
