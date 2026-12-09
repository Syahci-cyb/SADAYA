<?php $__env->startSection('seo-title', 'Berita & Artikel'); ?>
<?php $__env->startSection('seo-description', 'Informasi terkini seputar kegiatan, program, dan donasi MPS Indonesia. Baca berita terbaru tentang kemanusiaan dan kegiatan relawan.'); ?>
<?php $__env->startSection('seo-keywords', 'berita MPS Indonesia, artikel donasi, berita kemanusiaan, berita relawan, artikel charity Indonesia'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/berita'); ?>

<?php $__env->startSection('content'); ?>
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
                <?php if (isset($component)) { $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.section-badge','data' => ['label' => 'Kabar Terbaru','variant' => 'dark','class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.section-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Kabar Terbaru','variant' => 'dark','class' => 'mb-6']); ?>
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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal1402624dc76016492baac8c3719b26fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1402624dc76016492baac8c3719b26fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.post-card','data' => ['post' => $post]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.post-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post)]); ?>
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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada berita</h3>
                        <p class="mt-1 text-sm text-gray-500">Nantikan kabar terbaru dan inspirasi kebaikan dari kami.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                <?php echo e($posts->links()); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/berita/index.blade.php ENDPATH**/ ?>