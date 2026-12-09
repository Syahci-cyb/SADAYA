<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo $__env->yieldContent('seo-title', 'MPS Indonesia — Masyarakat Peduli Sesama Indonesia'); ?></title>
        <meta name="description" content="<?php echo $__env->yieldContent('seo-description', 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.'); ?>">
        <meta name="keywords" content="<?php echo $__env->yieldContent('seo-keywords', 'donasi indonesia, MPS Indonesia, Masyarakat Peduli Sesama, charity indonesia, donasi online, kemanusiaan, relawan, zakat, infaq, sedekah, keanggotaan'); ?>">
        <meta property="og:type" content="website">
        <meta property="og:title" content="<?php echo $__env->yieldContent('seo-title', 'MPS Indonesia — Masyarakat Peduli Sesama Indonesia'); ?>">
        <meta property="og:description" content="<?php echo $__env->yieldContent('seo-description', 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.'); ?>">
        <meta property="og:url" content="<?php echo $__env->yieldContent('seo-url', url()->full()); ?>">
        <meta property="og:site_name" content="MPS Indonesia">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?php echo $__env->yieldContent('seo-title', 'MPS Indonesia — Masyarakat Peduli Sesama Indonesia'); ?>">
        <meta name="twitter:description" content="<?php echo $__env->yieldContent('seo-description', 'Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — platform donasi, kegiatan kemanusiaan, dan keanggotaan relawan untuk Indonesia yang lebih baik.'); ?>">
        <link rel="canonical" href="<?php echo $__env->yieldContent('seo-url', url()->full()); ?>">
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('frontend/img/favicon.ico')); ?>">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|marcellus&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <?php echo $__env->yieldPushContent('head'); ?>
        <?php echo $__env->yieldPushContent('json-ld'); ?>
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen">

        <!-- Navbar -->
        <?php echo $__env->make('frontend.layouts.partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Page Content -->
        <main class="flex-grow">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <!-- Footer -->
        <?php echo $__env->make('frontend.layouts.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success') && str_contains(session('success'), 'Pendaftaran anggota MPS')): ?>
            <script>
                localStorage.removeItem('mpsi_membership_draft');
                localStorage.removeItem('mpsi_membership_submitted');
            </script>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success') && !request()->routeIs('dashboard')): ?>
            <!-- Popup Success Alert (Toast) -->
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 8000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="fixed bottom-5 right-5 z-50 max-w-md w-full bg-white border border-green-100 rounded-2xl shadow-2xl p-4 flex items-start gap-3 text-left"
                 style="display: none;">
                <div class="p-2 bg-green-50 text-green-600 rounded-lg shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-gray-900 text-sm">Berhasil!</h4>
                    <p class="text-xs text-gray-600 mt-0.5"><?php echo e(session('success')); ?></p>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php echo $__env->yieldPushContent('scripts'); ?>
    </body>
</html>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/layouts/app.blade.php ENDPATH**/ ?>