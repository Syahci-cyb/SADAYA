<nav x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center">
                <a href="<?php echo e(route('home')); ?>" class="flex-shrink-0 flex items-center gap-2 sm:gap-3">
                    <img src="<?php echo e(asset('frontend/img/logo.webp')); ?>" alt="<?php echo e(config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama')); ?>" width="48" height="48" class="h-10 sm:h-12 w-auto">
                    <div class="flex flex-col justify-center">
                        <span class="font-extrabold text-lg sm:text-xl text-gray-900 leading-none tracking-tight mb-0.5">MPS Indonesia</span>
                        <span class="text-[9px] sm:text-[11px] text-gray-500 font-bold leading-none tracking-wide uppercase">Masyarakat Peduli Sesama</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex lg:items-center gap-1 sm:gap-2">
                <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition">Beranda</a>
                <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="<?php echo e(request()->routeIs('frontend.campaigns.*') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition">Donasi</a>

                <!-- Dropdown Profil -->
                <div x-data="{ openDropdown: false }" @click.away="openDropdown = false" class="relative">
                    <button @click="openDropdown = !openDropdown" class="<?php echo e(request()->routeIs('frontend.about') || request()->routeIs('frontend.legality') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition flex items-center gap-1">
                        <span>Profil</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': openDropdown}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <!-- Dropdown Content -->
                    <div x-show="openDropdown"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 mt-1.5 w-48 rounded-xl bg-white border border-gray-100 shadow-lg py-1.5 z-50 focus:outline-none" style="display: none;">
                        <a href="<?php echo e(route('frontend.sambutan')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Sambutan Ketua</a>
                        <a href="<?php echo e(route('frontend.about')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Tentang Kami</a>
                        <a href="<?php echo e(route('frontend.structure')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Struktur Organisasi</a>
                        <a href="<?php echo e(route('frontend.legality')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Legalitas</a>
                    </div>
                </div>

                <!-- Bidang -->
                <a href="<?php echo e(route('frontend.fields.index')); ?>" class="<?php echo e(request()->routeIs('frontend.fields.*') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition">Bidang</a>

                <!-- Dropdown Media -->
                <div x-data="{ openDropdown: false }" @click.away="openDropdown = false" class="relative">
                    <button @click="openDropdown = !openDropdown" class="<?php echo e(request()->routeIs('frontend.galleries.*') || request()->routeIs('frontend.posts.*') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition flex items-center gap-1">
                        <span>Media</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': openDropdown}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <!-- Dropdown Content -->
                    <div x-show="openDropdown"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 mt-1.5 w-48 rounded-xl bg-white border border-gray-100 shadow-lg py-1.5 z-50 focus:outline-none" style="display: none;">
                        <a href="<?php echo e(route('frontend.galleries.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Galeri</a>
                        <a href="<?php echo e(route('frontend.posts.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">Berita</a>
                    </div>
                </div>
                <a href="<?php echo e(route('frontend.memberships.create')); ?>" class="<?php echo e(request()->routeIs('frontend.memberships.*') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition">Gabung</a>
                <a href="<?php echo e(route('frontend.contact')); ?>" class="<?php echo e(request()->routeIs('frontend.contact') ? 'bg-primary-600 text-white font-bold' : 'text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50'); ?> px-3 py-2 rounded-lg text-sm transition">Kontak</a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('services.upz.url')): ?>
                    <a href="<?php echo e(config('services.upz.url')); ?>" target="_blank" rel="noopener noreferrer" class="text-gray-600 font-medium hover:text-primary-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm transition flex items-center gap-1">
                        <span>UPZ</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('filament.admin.pages.dashboard')); ?>" class="text-gray-600 hover:text-primary-600 px-3 py-2 rounded-lg text-sm font-medium transition border-l border-gray-200 pl-6">Panel Admin</a>
                        <?php else: ?>
                            <div x-data="{ openAccount: false }" @click.away="openAccount = false" class="relative border-l border-gray-200 pl-6">
                                <button @click="openAccount = !openAccount" class="flex items-center gap-1.5 text-gray-600 hover:text-primary-600 px-2 py-2 rounded-lg text-sm font-medium transition">
                                    <span>Akun Saya</span>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': openAccount}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="openAccount"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 mt-1.5 w-56 rounded-xl bg-white border border-gray-100 shadow-lg py-1.5 z-50 focus:outline-none" style="display: none;">
                                    <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-700 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-primary-600'); ?> block px-4 py-2 text-sm transition">Dashboard Saya</a>
                                    <a href="<?php echo e(route('profile.edit')); ?>" class="<?php echo e(request()->routeIs('profile.*') ? 'bg-primary-50 text-primary-700 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-primary-600'); ?> block px-4 py-2 text-sm transition">Pengaturan Profil</a>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="border-t border-gray-100 mt-1 pt-1">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-red-600 transition">Keluar</button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <div class="border-l border-gray-200 pl-6 flex items-center gap-4">
                            <a href="<?php echo e(route('login')); ?>" class="text-gray-600 hover:text-primary-600 text-sm font-medium transition">Masuk</a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                                <a href="<?php echo e(route('register')); ?>" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm">Daftar</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-white bg-primary-600  transition duration-150 ease-in-out">
                    <svg class="h-6 w-6 transform transition-transform duration-300" :class="{'rotate-90': open}" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden border-t border-gray-200 bg-white absolute w-full shadow-lg"
        style="display: none;"
        @click.away="open = false"
    >
        <div class="pt-2 pb-4 space-y-1">
            <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">Beranda</a>
            <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="<?php echo e(request()->routeIs('frontend.campaigns.*') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">Program Donasi</a>

            <!-- Mobile Accordion for Profil -->
            <div x-data="{ openDropdown: false }" class="space-y-1 block w-fit mx-4">
                <button @click="openDropdown = !openDropdown" class="<?php echo e(request()->routeIs('frontend.about') || request()->routeIs('frontend.legality') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg text-base font-semibold transition w-full">
                    <span>Profil</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': openDropdown}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="openDropdown" class="pl-4 space-y-1 py-1" style="display: none;">
                    <a href="<?php echo e(route('frontend.sambutan')); ?>" class="<?php echo e(request()->routeIs('frontend.sambutan') ? 'text-primary-600 bg-primary-50 font-bold' : 'text-gray-600 hover:text-primary-600 hover:bg-gray-50'); ?> block px-4 py-2 rounded-lg text-sm font-medium transition">Sambutan Ketua</a>
                    <a href="<?php echo e(route('frontend.about')); ?>" class="<?php echo e(request()->routeIs('frontend.about') ? 'text-primary-600 bg-primary-50 font-bold' : 'text-gray-600 hover:text-primary-600 hover:bg-gray-50'); ?> block px-4 py-2 rounded-lg text-sm font-medium transition">Tentang Kami</a>
                    <a href="<?php echo e(route('frontend.structure')); ?>" class="block px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50 transition">Struktur Organisasi</a>
                    <a href="<?php echo e(route('frontend.legality')); ?>" class="<?php echo e(request()->routeIs('frontend.legality') ? 'text-primary-600 bg-primary-50 font-bold' : 'text-gray-600 hover:text-primary-600 hover:bg-gray-50'); ?> block px-4 py-2 rounded-lg text-sm font-medium transition">Legalitas</a>
                </div>
            </div>

            <!-- Bidang -->
            <a href="<?php echo e(route('frontend.fields.index')); ?>" class="<?php echo e(request()->routeIs('frontend.fields.*') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">Bidang</a>

            <!-- Mobile Accordion for Media -->
            <div x-data="{ openDropdown: false }" class="space-y-1 block w-fit mx-4">
                <button @click="openDropdown = !openDropdown" class="<?php echo e(request()->routeIs('frontend.galleries.*') || request()->routeIs('frontend.posts.*') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg text-base font-semibold transition w-full">
                    <span>Media</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': openDropdown}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="openDropdown" class="pl-4 space-y-1 py-1" style="display: none;">
                    <a href="<?php echo e(route('frontend.galleries.index')); ?>" class="<?php echo e(request()->routeIs('frontend.galleries.index') ? 'text-primary-600 bg-primary-50 font-bold' : 'text-gray-600 hover:text-primary-600 hover:bg-gray-50'); ?> block px-4 py-2 rounded-lg text-sm font-medium transition">Galeri</a>
                    <a href="<?php echo e(route('frontend.posts.index')); ?>" class="<?php echo e(request()->routeIs('frontend.posts.index') ? 'text-primary-600 bg-primary-50 font-bold' : 'text-gray-600 hover:text-primary-600 hover:bg-gray-50'); ?> block px-4 py-2 rounded-lg text-sm font-medium transition">Berita</a>
                </div>
            </div>
            <a href="<?php echo e(route('frontend.memberships.create')); ?>" class="<?php echo e(request()->routeIs('frontend.memberships.*') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">Gabung Relawan</a>
            <a href="<?php echo e(route('frontend.contact')); ?>" class="<?php echo e(request()->routeIs('frontend.contact') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">Kontak</a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('services.upz.url')): ?>
                <a href="<?php echo e(config('services.upz.url')); ?>" target="_blank" rel="noopener noreferrer" class="text-gray-700 hover:text-primary-600 hover:bg-gray-50 flex items-center gap-2 w-fit mx-4 px-4 py-2.5 rounded-lg text-base font-semibold transition">
                    <span>UPZ</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="border-t border-gray-100 mt-4 pt-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('filament.admin.pages.dashboard')); ?>" class="text-gray-700 hover:text-primary-600 hover:bg-gray-50 block w-fit mx-4 px-4 py-2.5 rounded-xl text-base font-semibold transition">Panel Admin</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-xl text-base font-semibold transition">Dashboard Saya</a>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="<?php echo e(request()->routeIs('profile.*') ? 'text-white bg-primary-600' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'); ?> block w-fit mx-4 px-4 py-2.5 rounded-xl text-base font-semibold transition">Pengaturan Profil</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="block w-fit mx-4 mt-1">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full text-left text-gray-700 hover:text-red-600 hover:bg-gray-50 px-4 py-2.5 rounded-xl text-base font-semibold transition">Keluar</button>
                            </form>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <div class="px-4 flex gap-3">
                            <a href="<?php echo e(route('login')); ?>" class="w-full text-center text-primary-600 bg-primary-50 hover:bg-primary-100 px-4 py-3 rounded-xl text-base font-bold transition">Masuk</a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                                <a href="<?php echo e(route('register')); ?>" class="w-full text-center text-white bg-primary-600 hover:bg-primary-700 px-4 py-3 rounded-xl text-base font-bold transition shadow-sm">Daftar Akun</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/layouts/partials/navbar.blade.php ENDPATH**/ ?>