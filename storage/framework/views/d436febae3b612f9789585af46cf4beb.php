<?php $__env->startSection('seo-title', 'Legalitas'); ?>
<?php $__env->startSection('seo-description', 'Legalitas resmi Masyarakat Peduli Sesama Indonesia (MPS Indonesia). Dokumen pendirian, izin operasional, dan status hukum organisasi.'); ?>
<?php $__env->startSection('seo-keywords', 'legalitas MPS Indonesia, izin organisasi, legal Masyarakat Peduli Sesama, dokumen hukum MPS Indonesia'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/legalitas'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Header Section -->
    <div class="relative bg-white pt-0 pb-12 sm:pb-16 overflow-x-clip">
        <!-- Blurred Glowing Blobs Background Header (No dark bg, unbounded blobs) -->
        <div class="relative pt-20 pb-36 sm:pt-28 sm:pb-48 text-center">
            <!-- Glowing Blobs (Fog/Mist Effect, Unbounded & Vivid) -->
            <div class="absolute top-[-10%] left-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-blue-500 opacity-35 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-emerald-500 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute top-[20%] right-[10%] w-[300px] h-[300px] sm:w-[500px] sm:h-[500px] rounded-full bg-teal-400 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>

            <!-- Grid Pattern Overlay for Texture (Light Mode Grid) -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <?php if (isset($component)) { $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.section-badge','data' => ['label' => 'Transparansi Hukum','variant' => 'dark','class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.section-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Transparansi Hukum','variant' => 'dark','class' => 'mb-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <svg class="w-3.5 h-3.5 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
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
                    Legalitas & Perizinan Yayasan
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-medium leading-relaxed">
                    Dokumen resmi perizinan dan landasan hukum Yayasan Masyarakat Peduli Sesama (MPS) Indonesia yang sah dan diakui oleh negara.
                </p>
            </div>
        </div>

        <!-- Content Area -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 -mt-24 sm:-mt-32">
            <!-- Documents Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-4xl mx-auto mb-16">
                <?php
                    $docs = [
                        [
                            'title' => 'SK Kemenkumham RI',
                            'number' => 'No. AHU-0012345.AH.01.04.Tahun 202X',
                            'desc' => 'Surat Keputusan Menteri Hukum dan Hak Asasi Manusia Republik Indonesia mengenai pengesahan pendirian badan hukum Yayasan Masyarakat Peduli Sesama Indonesia.',
                            'filename' => 'sk_kemenkumham_mpsi.jpeg',
                        ],
                        [
                            'title' => 'Akta Pendirian Yayasan',
                            'number' => 'Akta No. 12 Tanggal XX Bulan 202X',
                            'desc' => 'Akta Notaris pendirian badan hukum yayasan yang dikeluarkan oleh Notaris XXXXX, S.H. sebagai landasan AD/ART awal organisasi.',
                            'filename' => 'akta_pendirian.pdf',
                        ],
                        [
                            'title' => 'NPWP Resmi Yayasan',
                            'number' => '12.345.678.9-012.000',
                            'desc' => 'Nomor Pokok Wajib Pajak (NPWP) resmi atas nama badan hukum Yayasan Masyarakat Peduli Sesama Indonesia sebagai wajib pajak patuh.',
                            'filename' => 'NPWP_MPSI.pdf',
                        ],
                    ];
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-primary-300 transition-all duration-300">
                        <div>
                            <!-- PDF Icon Seal -->
                            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-6 border border-red-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo e($doc['title']); ?></h3>
                            <span class="inline-block text-xs font-mono bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md mb-4"><?php echo e($doc['number']); ?></span>
                            <p class="text-gray-500 text-sm leading-relaxed mb-6">
                                <?php echo e($doc['desc']); ?>

                            </p>
                        </div>

                        <!-- Action Button -->
                        <div class="mt-auto">
                            <a href="<?php echo e(asset('frontend/documents/' . $doc['filename'])); ?>" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold rounded-xl text-sm transition shadow-sm">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Buka Dokumen (PDF)
                            </a>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/legalitas/index.blade.php ENDPATH**/ ?>