<?php $__env->startSection('seo-title', 'SADAYA'); ?>
<?php $__env->startSection('seo-description', 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi online, program kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik. Donasi sekarang!'); ?>
<?php $__env->startSection('seo-keywords', 'donasi online, MPS Indonesia, Masyarakat Peduli Sesama, charity Indonesia, donasi kemanusiaan, relawan Indonesia, zakat, infaq, sedekah'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Banner Slider Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banners->count() > 0): ?>
        <div class="bg-white pt-6 sm:pt-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative w-full bg-gray-200 rounded-lg overflow-hidden shadow-sm" x-data="{
                        activeSlide: 0,
                        slides: <?php echo e($banners->count()); ?>,
                        touchStartX: 0,
                        touchEndX: 0,
                        autoSlide() {
                            setInterval(() => {
                                this.activeSlide = this.activeSlide === this.slides - 1 ? 0 : this.activeSlide + 1;
                            }, 5000); // 5 seconds interval
                        },
                        handleTouchStart(e) {
                            this.touchStartX = e.changedTouches[0].screenX;
                        },
                        handleTouchEnd(e) {
                            this.touchEndX = e.changedTouches[0].screenX;
                            this.handleSwipe();
                        },
                        handleSwipe() {
                            const threshold = 50;
                            if (this.touchStartX - this.touchEndX > threshold) {
                                this.activeSlide = this.activeSlide === this.slides - 1 ? 0 : this.activeSlide + 1;
                            } else if (this.touchEndX - this.touchStartX > threshold) {
                                this.activeSlide = this.activeSlide === 0 ? this.slides - 1 : this.activeSlide - 1;
                            }
                        }
                    }"
                    x-init="autoSlide()"
                    @touchstart="handleTouchStart($event)"
                    @touchend="handleTouchEnd($event)"
                >
                    <!-- Slides -->
                    <div class="relative h-[200px] sm:h-[350px] md:h-[450px] lg:h-[550px] overflow-hidden">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div
                                class="absolute inset-0 w-full h-full"
                                x-show="activeSlide === <?php echo e($index); ?>"
                                x-cloak
                                x-transition:enter="transition-opacity duration-1000 ease-in-out"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition-opacity duration-1000 ease-in-out"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                            >
                                <img src="<?php echo e(asset('uploads/' . $banner->image)); ?>" alt="Banner <?php echo e($index + 1); ?>" width="1200" height="550" class="w-full h-full object-cover">
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <!-- Indicators -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banners->count() > 1): ?>
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button
                                    @click="activeSlide = <?php echo e($index); ?>"
                                    :class="{'w-8 bg-primary-600': activeSlide === <?php echo e($index); ?>, 'w-2 bg-white/60 hover:bg-white': activeSlide !== <?php echo e($index); ?>}"
                                    class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                                ></button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Fallback if no banners -->
        <div class="relative bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto">
                <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-10 sm:pt-16 lg:pt-20">
                    <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                        <div class="sm:text-center lg:text-left">
                            <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                                <span class="block xl:inline">Satu Kebaikan,</span>
                                <span class="block text-primary-600 xl:inline">Berjuta Senyuman</span>
                            </h1>
                            <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                                Mari bersama-sama wujudkan harapan mereka yang membutuhkan. Setiap donasi Anda adalah langkah kecil menuju perubahan besar.
                            </p>
                            <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                                <div class="rounded-md shadow">
                                    <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10 transition">
                                        Donasi Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Kategori Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($categories) && $categories->count() > 0): ?>
    <div class="bg-white py-4 sm:py-6 lg:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-t from-primary-300 to-primary-600 rounded-lg py-10 px-6 sm:py-12 sm:px-10 shadow-lg">
                <div class="text-center mb-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Pilih Kategori Kebaikan</h2>
                </div>

                <div class="grid grid-cols-3 sm:flex sm:flex-wrap justify-center gap-4 sm:gap-6 max-w-4xl mx-auto">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route('frontend.campaigns.index', ['category' => $category->slug])); ?>"
                           class="flex flex-col sm:flex-row items-center justify-start sm:justify-center sm:bg-white sm:hover:bg-primary-50 rounded-2xl sm:rounded-full p-2 sm:px-5 sm:py-3 transition group whitespace-normal sm:whitespace-nowrap sm:shadow-sm sm:hover:shadow-md border border-transparent sm:hover:border-primary-100 w-full sm:w-auto h-full">
                            <!-- Icon Wrapper -->
                            <div class="w-16 h-16 sm:w-6 sm:h-6 rounded-2xl sm:rounded-none bg-white sm:bg-transparent shadow-sm sm:shadow-none border border-transparent sm:border-none group-hover:border-primary-200 group-hover:scale-105 sm:group-hover:scale-100 flex items-center justify-center transition duration-300 shrink-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->image): ?>
                                    <img src="<?php echo e(asset('uploads/' . $category->image)); ?>" alt="<?php echo e($category->name); ?>" width="32" height="32" loading="lazy" class="w-8 h-8 sm:w-5 sm:h-5 object-contain">
                                <?php else: ?>
                                    <svg class="w-8 h-8 sm:w-5 sm:h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <!-- Category Name -->
                            <span class="text-xs sm:text-sm font-semibold sm:font-medium text-white sm:text-gray-700 group-hover:text-primary-100 sm:group-hover:text-primary-700 mt-2 sm:mt-0 sm:ml-2 text-center sm:text-left max-w-[100px] sm:max-w-none leading-tight sm:leading-none transition duration-200 whitespace-normal">
                                <?php echo e($category->name); ?>

                            </span>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->count() > 5): ?>
                        <a href="<?php echo e(route('frontend.campaigns.index')); ?>"
                           class="flex flex-col sm:flex-row items-center justify-start sm:justify-center sm:bg-white/15 sm:hover:bg-white/25 rounded-2xl sm:rounded-full p-2 sm:px-5 sm:py-3 transition group whitespace-normal sm:whitespace-nowrap sm:shadow-sm sm:hover:shadow-md  w-full sm:w-auto h-full">
                            <!-- Icon Wrapper for 'Lainnya' -->
                            <div class="w-16 h-16 sm:w-6 sm:h-6 rounded-2xl sm:rounded-none bg-white/10 sm:bg-transparent border border-white/20 sm:border-none group-hover:border-white/30 sm:group-hover:border-none group-hover:scale-105 sm:group-hover:scale-100 flex items-center justify-center transition duration-300 shrink-0">
                                <svg class="w-6 h-6 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </div>
                            <!-- Text 'Lainnya' -->
                            <span class="text-xs sm:text-sm font-semibold text-white mt-2 sm:mt-0 sm:ml-1.5 text-center sm:text-left max-w-[100px] sm:max-w-none leading-tight sm:leading-none transition duration-200 whitespace-normal">
                                Lainnya
                            </span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Program Pilihan Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($featuredCampaigns) && $featuredCampaigns->count() > 0): ?>
    <div class="bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-8 sm:mb-10">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Program Mendesak</h2>
                    <p class="mt-3 text-base text-gray-500 hidden sm:block">Mari wujudkan harapan mereka yang sangat membutuhkan bantuan saat ini.</p>
                </div>
                <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="bg-primary-600 hover:bg-primary-700 text-white font-bold flex items-center pl-4 pr-1.5 py-1.5 rounded-lg transition shadow-sm shrink-0 w-fit">
                    <span class="text-xs sm:text-sm mr-2">Lihat Semua</span>
                    <span class="bg-white text-primary-600 rounded-md p-1.5 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </span>
                </a>
            </div>

            <!-- Campaign Grid (Copied from campaigns index) -->
            <div class="flex overflow-x-auto no-scrollbar snap-x snap-mandatory gap-4 pb-6 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-8 md:overflow-visible -mx-4 px-4 sm:mx-0 sm:px-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="w-[260px] shrink-0 snap-center md:w-auto bg-white rounded-xl shadow-sm overflow-hidden flex flex-col transition hover:shadow-md border border-gray-100">

                        <!-- Top Section: Image + Title/Creator -->
                        <div class="flex flex-col p-0 gap-0 items-stretch">

                            <!-- Image -->
                            <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>" class="block relative w-full shrink-0 h-40 sm:h-48 overflow-hidden bg-gray-100">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->image): ?>
                                    <img src="<?php echo e(asset('uploads/' . $campaign->image)); ?>" alt="<?php echo e($campaign->title); ?>" width="400" height="192" loading="lazy" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                        <svg class="w-8 h-8 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>

                            <!-- Title & Creator -->
                            <div class="flex flex-col flex-grow p-4 pb-0 sm:p-6 sm:pb-0">
                                <!-- Desktop Category & Time (Hidden on Mobile) -->
                                <div class="hidden sm:flex items-center gap-2 mb-2">
                                    <span class="bg-primary-50 text-primary-700 text-xs font-bold px-3 py-1 rounded-full">
                                        <?php echo e($campaign->category->name ?? 'Umum'); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->end_date): ?>
                                        <?php
                                            $daysLeft = (int) ceil(now()->diffInDays(\Carbon\Carbon::parse($campaign->end_date), false));
                                        ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daysLeft > 0): ?>
                                            <span class="text-xs text-gray-500 font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Sisa <?php echo e($daysLeft); ?> hari
                                            </span>
                                        <?php else: ?>
                                            <span class="text-xs text-red-500 font-medium flex items-center gap-1">
                                                Berakhir
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xs text-green-600 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Selamanya
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>" class="block">
                                    <h3 class="text-sm sm:text-xl font-bold text-gray-900 hover:text-primary-600 transition line-clamp-2 sm:line-clamp-2 leading-snug">
                                        <?php echo e($campaign->title); ?>

                                    </h3>
                                </a>

                                <!-- Creator / Verified Badge -->
                                <div class="flex items-center gap-1.5 mt-2">
                                    <div class="w-4 h-4 sm:w-5 sm:h-5 rounded-full bg-primary-100 flex items-center justify-center shrink-0">
                                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-primary-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16z" /></svg>
                                    </div>
                                    <span class="text-[11px] sm:text-xs text-gray-600 font-medium">MPS Donasi</span>
                                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Section: Stats & Progress -->
                        <div class="px-4 pb-4 sm:p-6 sm:pt-4 flex flex-col flex-grow">
                            <div class="mt-auto">
                                <!-- Progress Bar -->
                                <?php
                                    $progress = 100;
                                    if ($campaign->target_amount > 0) {
                                        $progress = ($campaign->current_amount / $campaign->target_amount) * 100;
                                        if ($progress > 100) $progress = 100;
                                    }
                                ?>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 sm:h-2 mb-2 sm:mb-4 overflow-hidden">
                                    <div class="bg-primary-600 h-full rounded-full transition-all duration-500" style="width: <?php echo e($progress); ?>%"></div>
                                </div>

                                <div class="flex justify-between items-end text-xs sm:text-sm mb-3 sm:mb-4">
                                    <div>
                                        <p class="text-gray-500 text-[10px] sm:text-xs mb-0.5">Terkumpul</p>
                                        <p class="font-bold text-primary-600 sm:text-gray-900 text-sm sm:text-base">Rp <?php echo e(number_format($campaign->current_amount, 0, ',', '.')); ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-gray-500 text-[10px] sm:text-xs mb-0.5">Target</p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->target_amount > 0): ?>
                                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></p>
                                        <?php else: ?>
                                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Tidak Terbatas</p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <!-- Label Kategori & Sisa Waktu untuk Layar Mobile (Di Bawah) -->
                                <div class="sm:hidden flex items-center justify-between border-t border-gray-100 pt-3">
                                    <span class="bg-gray-100 text-gray-600 text-[10px] font-medium px-2.5 py-1 rounded-full border border-gray-200">
                                        <?php echo e($campaign->category->name ?? 'Umum'); ?>

                                    </span>

                                    <!-- Sisa Hari / Waktu -->
                                    <div class="flex items-center gap-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->end_date): ?>
                                            <?php
                                                $daysLeft = (int) ceil(now()->diffInDays(\Carbon\Carbon::parse($campaign->end_date), false));
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daysLeft > 0): ?>
                                                <span class="text-[10px] text-gray-500 font-medium flex items-center gap-1 bg-gray-50 px-2 py-1 rounded-md">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Sisa <?php echo e($daysLeft); ?> hari
                                                </span>
                                            <?php else: ?>
                                                <span class="text-[10px] text-red-500 font-medium flex items-center gap-1 bg-red-50 px-2 py-1 rounded-md">
                                                    Berakhir
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-[10px] text-green-600 font-medium flex items-center gap-1 bg-green-50 px-2 py-1 rounded-md">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Selamanya
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>" class="hidden sm:flex w-full items-center justify-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 transition">
                                    Donasi Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Update Laporan Terbaru Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($latestDisbursements) && $latestDisbursements->count() > 0): ?>
    <div class="bg-gradient-to-b from-[#005BA4] to-primary-600 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-start md:text-center mb-10 text-white">
                <h2 class="text-2xl sm:text-3xl font-extrabold ">Kabar Transparansi Terkini</h2>
                <p class="mt-3 text-base ">Lihat bagaimana donasi Anda membawa perubahan dan disalurkan kepada mereka yang berhak.</p>
            </div>

            <div class="flex overflow-x-auto no-scrollbar snap-x snap-mandatory gap-4 pb-6 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-6 md:overflow-visible -mx-4 px-4 sm:mx-0 sm:px-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $latestDisbursements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disbursement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('frontend.campaigns.show', $disbursement->campaign->slug)); ?>?tab=pencairan" class="w-[260px] shrink-0 snap-center md:w-auto bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col hover:shadow-md hover:border-primary-200 transition group">
                        <!-- Header: Tanggal & Badge -->
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-50">
                            <span class="text-[10px] sm:text-xs text-gray-500 font-medium">
                                <svg class="w-3.5 h-3.5 inline-block mr-1 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <?php echo e(\Carbon\Carbon::parse($disbursement->disbursement_date)->translatedFormat('d M Y')); ?>

                            </span>
                            <span class="bg-green-50 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded">
                                Dana Cair
                            </span>
                        </div>

                        <!-- Program Title (Ditabalkan) -->
                        <div class="mb-4">
                            <p class="text-[10px] sm:text-xs text-gray-400 mb-1 uppercase tracking-wider font-semibold">Program Donasi:</p>
                            <h3 class="font-extrabold text-gray-900 text-sm sm:text-base group-hover:text-primary-600 transition line-clamp-2 leading-snug">
                                <?php echo e($disbursement->campaign->title); ?>

                            </h3>
                        </div>

                        <!-- Info Pencairan -->
                        <div class="bg-primary-50/50 rounded-lg p-3 mb-4 mt-auto">
                            <p class="text-[10px] sm:text-xs text-gray-500 mb-1">Telah disalurkan sebesar:</p>
                            <p class="font-extrabold text-primary-700 text-lg sm:text-xl tracking-tight">
                                Rp <?php echo e(number_format($disbursement->amount, 0, ',', '.')); ?>

                            </p>
                        </div>

                        <!-- Penerima / Deskripsi Singkat -->
                        <div class="text-xs text-gray-600 line-clamp-2">
                            <span class="font-semibold text-gray-900">Kepada:</span> <?php echo e($disbursement->recipient_name); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($disbursement->description): ?>
                                - <?php echo e($disbursement->description); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Berita Terbaru Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($latestPosts) && $latestPosts->count() > 0): ?>
    <div class="bg-white py-12 sm:py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-8 sm:mb-10">
                <div class="text-start">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Berita Terbaru</h2>
                    <p class="mt-2 text-sm sm:text-base text-gray-500 hidden sm:block">Ikuti perkembangan terbaru dan artikel edukatif dari kami.</p>
                </div>
                <a href="<?php echo e(route('frontend.posts.index')); ?>" class="bg-primary-600 hover:bg-primary-700 text-white font-bold flex items-center pl-4 pr-1.5 py-1.5 rounded-lg transition shadow-sm shrink-0 w-fit">
                    <span class="text-xs sm:text-sm mr-2">Lihat Semua</span>
                    <span class="bg-white text-primary-600 rounded-md p-1.5 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </span>
                </a>
            </div>

            <div class="flex overflow-x-auto no-scrollbar snap-x snap-mandatory gap-4 pb-6 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 md:overflow-visible -mx-4 px-4 sm:mx-0 sm:px-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $latestPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal1402624dc76016492baac8c3719b26fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1402624dc76016492baac8c3719b26fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.post-card','data' => ['post' => $post,'class' => 'w-[280px] shrink-0 snap-center md:w-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.post-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post),'class' => 'w-[280px] shrink-0 snap-center md:w-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1402624dc76016492baac8c3719b26fc)): ?>
<?php $attributes = $__attributesOriginal1402624dc76016492baac8c3719b26fc; ?>
<?php unset($__attributesOriginal1402624dc76016492baac8c3719b26fc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1402624dc76016492baac8c3719b26fc)): ?>
<?php $component = $__componentOriginal1402624dc76016492baac8c3719b26fc; ?>
<?php unset($__componentOriginal1402624dc76016492baac8c3719b26fc); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal335835ee4b9588efa77462bf0457b151 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal335835ee4b9588efa77462bf0457b151 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.partner-marquee','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.partner-marquee'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal335835ee4b9588efa77462bf0457b151)): ?>
<?php $attributes = $__attributesOriginal335835ee4b9588efa77462bf0457b151; ?>
<?php unset($__attributesOriginal335835ee4b9588efa77462bf0457b151); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal335835ee4b9588efa77462bf0457b151)): ?>
<?php $component = $__componentOriginal335835ee4b9588efa77462bf0457b151; ?>
<?php unset($__componentOriginal335835ee4b9588efa77462bf0457b151); ?>
<?php endif; ?>

    <!-- CTA Donasi Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-gradient-to-b from-[#005BA4] to-primary-600 rounded-3xl shadow-xl overflow-hidden p-8 sm:p-12 md:p-16">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute -left-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

                <div class="relative z-10 flex flex-col  items-center justify-center gap-8">
                    <div class="text-center max-w-2xl">
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight mb-4">
                            Mari Bantu Sesama Hari Ini
                        </h2>
                        <p class="text-primary-100 text-sm sm:text-base opacity-90 leading-relaxed">
                            Setiap donasi yang Anda berikan adalah secercah harapan bagi saudara-saudara kita yang membutuhkan. Salurkan kebaikan Anda bersama kami sekarang secara aman dan transparan.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                        <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="w-full lg:w-auto text-center bg-white text-primary-700 hover:bg-primary-50 font-bold px-8 py-4 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                            Donasi Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="<?php echo e(route('frontend.memberships.create')); ?>" class="w-full lg:w-auto text-center bg-primary-700/50 hover:bg-primary-700 text-white font-semibold px-8 py-4 rounded-lg transition border border-white/20 flex items-center justify-center gap-2">
                            Gabung Relawan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('json-ld'); ?>
    <?php if (isset($component)) { $__componentOriginal5d274eedfa525aaedd4f1eb40b10d976 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.json-ld','data' => ['data' => [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Masyarakat Peduli Sesama Indonesia',
        'alternateName' => 'MPS Indonesia',
        'url' => 'https://masyarakatpeduli.com',
        'logo' => asset('frontend/img/logo.webp'),
        'description' => 'Organisasi nirlaba untuk donasi, kemanusiaan, dan keanggotaan relawan di Indonesia.',
    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('json-ld'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Masyarakat Peduli Sesama Indonesia',
        'alternateName' => 'MPS Indonesia',
        'url' => 'https://masyarakatpeduli.com',
        'logo' => asset('frontend/img/logo.webp'),
        'description' => 'Organisasi nirlaba untuk donasi, kemanusiaan, dan keanggotaan relawan di Indonesia.',
    ])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976)): ?>
<?php $attributes = $__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976; ?>
<?php unset($__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d274eedfa525aaedd4f1eb40b10d976)): ?>
<?php $component = $__componentOriginal5d274eedfa525aaedd4f1eb40b10d976; ?>
<?php unset($__componentOriginal5d274eedfa525aaedd4f1eb40b10d976); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/index.blade.php ENDPATH**/ ?>