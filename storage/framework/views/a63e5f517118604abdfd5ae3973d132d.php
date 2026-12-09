<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo $__env->yieldContent('title', 'Panel Admin - ' . config('app.name', 'Laravel')); ?></title>
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('frontend/img/favicon.ico')); ?>">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/backend.css']); ?>
        <?php echo $__env->yieldPushContent('head'); ?>
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-100 flex flex-col min-h-screen">

        <!-- Topbar -->
        <nav class="bg-secondary-600 text-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <img src="<?php echo e(asset('frontend/img/logo.webp')); ?>" alt="<?php echo e(config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama')); ?>" width="48" height="48" class="h-10 sm:h-12 w-auto bg-white rounded-full p-1">
                        <div class="flex flex-col justify-center">
                            <span class="font-extrabold text-lg sm:text-xl text-white leading-none tracking-tight mb-0.5">MPS Indonesia</span>
                            <span class="text-[9px] sm:text-[11px] text-primary-200 font-bold leading-none tracking-wide uppercase">Panel Admin</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="<?php echo e(route('filament.admin.pages.dashboard')); ?>" class="text-white hover:text-primary-200 text-sm font-medium transition border-r border-primary-500 pr-3">Kelola Data</a>
                        <a href="<?php echo e(route('home')); ?>" class="text-white hover:text-primary-200 text-sm font-medium transition border-r border-primary-500 pr-3">Lihat Situs</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-white hover:text-primary-200 text-sm font-medium transition">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="text-center text-xs text-gray-400 py-4">
            &copy; <?php echo e(date('Y')); ?> <?php echo e(config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama')); ?>. Panel Admin.
        </footer>

        <?php echo $__env->yieldPushContent('scripts'); ?>
    </body>
</html>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/backend/layouts/app.blade.php ENDPATH**/ ?>