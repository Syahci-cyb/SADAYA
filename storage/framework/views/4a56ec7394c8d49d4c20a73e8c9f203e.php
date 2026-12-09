<?php $__env->startSection('seo-title', 'Program Donasi'); ?>
<?php $__env->startSection('seo-description', 'Berbagai program kampanye donasi untuk kemanusiaan di Indonesia. Donasi sekarang untuk membantu sesama melalui MPS Indonesia.'); ?>
<?php $__env->startSection('seo-keywords', 'program donasi, kampanye donasi, donasi kemanusiaan, donasi online Indonesia, MPS Indonesia program'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/program'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Header Section -->
    <div class="relative bg-white pt-0 overflow-x-clip">
        <!-- Blurred Glowing Blobs Background Header (No dark bg, unbounded blobs) -->
        <div class="relative py-16 sm:py-20 text-center">
            <!-- Glowing Blobs (Fog/Mist Effect, Unbounded & Vivid) -->
            <div class="absolute top-[-10%] left-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-blue-500 opacity-35 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-emerald-500 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute top-[20%] right-[10%] w-[300px] h-[300px] sm:w-[500px] sm:h-[500px] rounded-full bg-teal-400 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>

            <!-- Grid Pattern Overlay for Texture (Light Mode Grid) -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <?php if (isset($component)) { $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.section-badge','data' => ['label' => 'Program Kemanusiaan','variant' => 'dark','class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.section-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Program Kemanusiaan','variant' => 'dark','class' => 'mb-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2)): ?>
<?php $attributes = $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2; ?>
<?php unset($__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2)): ?>
<?php $component = $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2; ?>
<?php unset($__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2); ?>
<?php endif; ?>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-gray-900">
                    Program Donasi MPSI
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-medium leading-relaxed">
                    Salurkan bantuan terbaik Anda untuk program-program kemanusiaan dan pemberdayaan masyarakat secara transparan.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white pb-8 md:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Category Filters -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($categories) && $categories->count() > 0): ?>
                <div class="relative  sm:mb-12" x-data="{
                    isScrollable: false,
                    scrolledToRight: false,
                    checkScroll() {
                        const el = this.$refs.catList;
                        this.isScrollable = el.scrollWidth > el.clientWidth;
                        this.scrolledToRight = Math.abs(el.scrollWidth - el.clientWidth - el.scrollLeft) <= 5;
                    }
                }" x-init="$nextTick(() => checkScroll());
                window.addEventListener('resize', () => checkScroll())">

                    <!-- Gradient & Arrow (Right) -->
                    <div x-show="isScrollable && !scrolledToRight" x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                        class="absolute right-0 top-0 bottom-2 w-16 bg-gradient-to-l from-gray-50 to-transparent flex items-center justify-end pointer-events-none z-10 sm:hidden"
                        style="display: none;">
                        <div class="bg-white/80 rounded-full shadow-sm p-1 text-primary-600 animate-pulse mr-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div x-ref="catList" @scroll.passive="checkScroll"
                        class="flex overflow-x-auto no-scrollbar gap-3 pb-3 sm:justify-center relative">
                        <a href="<?php echo e(route('frontend.campaigns.index')); ?>"
                            class="whitespace-nowrap px-4 py-2 rounded-2xl text-sm font-medium transition shadow-sm border shrink-0 <?php echo e(!request('category') ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'); ?>">
                            Semua Program
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e(route('frontend.campaigns.index', ['category' => $category->slug])); ?>"
                                class="whitespace-nowrap px-4 py-2 rounded-2xl text-sm font-medium transition shadow-sm border shrink-0 <?php echo e(request('category') === $category->slug ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'); ?>">
                                <?php echo e($category->name); ?>

                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Campaign Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div
                        class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col transition hover:shadow-md border border-gray-100">

                        <!-- Top Section: Image + Title/Creator -->
                        <div class="flex flex-row sm:flex-col p-4 sm:p-0 gap-4 sm:gap-0 items-center sm:items-stretch">

                            <!-- Image -->
                            <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>"
                                class="block relative w-1/3 sm:w-full shrink-0 sm:h-48 rounded-lg sm:rounded-none overflow-hidden bg-gray-100 self-start">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->image): ?>
                                    <img src="<?php echo e(asset('uploads/' . $campaign->image)); ?>" alt="<?php echo e($campaign->title); ?>" width="400" height="300" loading="lazy"
                                        class="w-full h-auto sm:h-full sm:object-cover">
                                <?php else: ?>
                                    <div
                                        class="w-full aspect-video sm:h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                        <svg class="w-8 h-8 sm:w-12 sm:h-12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>

                            <!-- Title & Creator -->
                            <div class="flex flex-col flex-grow sm:p-6 sm:pb-0">
                                <!-- Desktop Category & Time (Hidden on Mobile) -->
                                <div class="hidden sm:flex items-center gap-2 mb-2">
                                    <span
                                        class="bg-primary-50 text-primary-700 text-xs font-bold px-3 py-1 rounded-full">
                                        <?php echo e($campaign->category->name ?? 'Umum'); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->end_date): ?>
                                        <?php
                                            $daysLeft = (int) ceil(
                                                now()->diffInDays(\Carbon\Carbon::parse($campaign->end_date), false),
                                            );
                                        ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daysLeft > 0): ?>
                                            <span class="text-xs text-gray-500 font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Sisa <?php echo e($daysLeft); ?> hari
                                            </span>
                                        <?php else: ?>
                                            <span class="text-xs text-red-500 font-medium flex items-center gap-1">
                                                Berakhir
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xs text-green-600 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Selamanya
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>" class="block">
                                    <h3
                                        class="text-sm sm:text-xl font-bold text-gray-900 hover:text-primary-600 transition line-clamp-2 sm:line-clamp-2 leading-snug">
                                        <?php echo e($campaign->title); ?>

                                    </h3>
                                </a>

                                <!-- Creator / Verified Badge -->
                                <div class="flex items-center gap-1.5 mt-2">
                                    <img src="<?php echo e(asset('frontend/img/logo.webp')); ?>" alt="MPS Donasi" width="16" height="16" class="w-3 h-3 sm:w-4 sm:h-4">
                                    <span class="text-[11px] sm:text-xs text-gray-600 font-medium">MPS Donasi</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        class="text-blue-500" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <path fill="currentColor"
                                            d="m23 12l-2.44-2.78.34-3.68l-3.61-.82l-1.89-3.18L12 3L8.6 1.54L6.71 4.72l-3.61.81l.34 3.68L1 12l2.44 2.78l-.34 3.69l3.61.82l1.89 3.18L12 21l3.4 1.46l1.89-3.18l3.61-.82l-.34-3.68zm-13 5l-4-4l1.41-1.41L10 14.17l6.59-6.59L18 9z" />
                                    </svg>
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
                                        if ($progress > 100) {
                                            $progress = 100;
                                        }
                                    }
                                ?>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 sm:h-2 mb-2 sm:mb-4 overflow-hidden">
                                    <div class="bg-primary-600 h-full rounded-full transition-all duration-500"
                                        style="width: <?php echo e($progress); ?>%"></div>
                                </div>

                                <div class="flex justify-between items-end text-xs sm:text-sm mb-3 sm:mb-4">
                                    <div>
                                        <p class="text-gray-500 text-[10px] sm:text-xs mb-0.5">Terkumpul</p>
                                        <p class="font-bold text-primary-600 sm:text-gray-900 text-sm sm:text-base">Rp
                                            <?php echo e(number_format($campaign->current_amount, 0, ',', '.')); ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-gray-500 text-[10px] sm:text-xs mb-0.5">Target</p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->target_amount > 0): ?>
                                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Rp
                                                <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></p>
                                        <?php else: ?>
                                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Tidak Terbatas</p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <!-- Label Kategori & Sisa Waktu untuk Layar Mobile (Di Bawah) -->
                                <div class="sm:hidden flex items-center justify-between border-t border-gray-100 pt-3">
                                    <span
                                        class="bg-gray-100 text-gray-600 text-[10px] font-medium px-2.5 py-1 rounded-full border border-gray-200">
                                        <?php echo e($campaign->category->name ?? 'Umum'); ?>

                                    </span>

                                    <!-- Sisa Hari / Waktu -->
                                    <div class="flex items-center gap-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->end_date): ?>
                                            <?php
                                                $daysLeft = (int) ceil(
                                                    now()->diffInDays(
                                                        \Carbon\Carbon::parse($campaign->end_date),
                                                        false,
                                                    ),
                                                );
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daysLeft > 0): ?>
                                                <span
                                                    class="text-[10px] text-gray-500 font-medium flex items-center gap-1 bg-gray-50 px-2 py-1 rounded-md">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Sisa <?php echo e($daysLeft); ?> hari
                                                </span>
                                            <?php else: ?>
                                                <span
                                                    class="text-[10px] text-red-500 font-medium flex items-center gap-1 bg-red-50 px-2 py-1 rounded-md">
                                                    Berakhir
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php else: ?>
                                            <span
                                                class="text-[10px] text-green-600 font-medium flex items-center gap-1 bg-green-50 px-2 py-1 rounded-md">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Selamanya
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>"
                                    class="hidden sm:flex w-full items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 transition">
                                    Donasi Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada program</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada program donasi yang aktif saat ini.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                <?php echo e($campaigns->links()); ?>

            </div>

            <!-- Kartu UPZ -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('services.upz.url')): ?>
                <div class="mt-12 sm:mt-16">
                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-700 via-primary-600 to-teal-600 p-6 sm:p-10 shadow-lg">
                        <div class="absolute top-[-40%] right-[-10%] w-[300px] h-[300px] rounded-full bg-white opacity-10 blur-[60px] pointer-events-none"></div>
                        <div class="absolute bottom-[-40%] left-[-5%] w-[250px] h-[250px] rounded-full bg-teal-300 opacity-20 blur-[60px] pointer-events-none"></div>

                        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-6 sm:gap-10">
                            <div class="flex-1">
                                <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-primary-100 bg-white/10 px-3 py-1 rounded-full mb-3">Unit Pengelola Zakat</span>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-2"><?php echo e(config('services.upz.name')); ?></h2>
                                <p class="text-primary-50 text-sm sm:text-base leading-relaxed max-w-xl">
                                    Salurkan zakat, infaq, dan sedekah Anda melalui <?php echo e(config('services.upz.name')); ?>

                                    untuk program pemberdayaan dan kemanusiaan yang amanah dan transparan.
                                </p>
                            </div>
                            <div class="shrink-0">
                                <a href="<?php echo e(config('services.upz.url')); ?>" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center gap-2 w-full sm:w-auto bg-white text-primary-700 font-bold px-6 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                    Kunjungi Website UPZ
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/program/index.blade.php ENDPATH**/ ?>