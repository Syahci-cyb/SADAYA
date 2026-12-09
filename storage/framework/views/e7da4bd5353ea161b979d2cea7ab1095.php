<?php $__env->startSection('seo-title', 'Bidang & Program MPS Indonesia'); ?>
<?php $__env->startSection('seo-description', 'Bidang-bidang dan program kerja Masyarakat Peduli Sesama Indonesia (MPSI) yang bergerak di bidang sosial, keagamaan, pendidikan, ekonomi, seni-olahraga, media, dan keanggotaan.'); ?>
<?php $__env->startSection('seo-keywords', 'bidang MPS Indonesia, program MPSI, struktur organisasi MPS, bidang sosial keagamaan pendidikan'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/bidang'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Header Section -->
    <div class="relative bg-white pt-0 overflow-x-clip">
        <div class="relative py-16 sm:py-20 text-center">
            <div class="absolute top-[-10%] left-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-blue-500 opacity-35 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] rounded-full bg-emerald-500 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute top-[20%] right-[10%] w-[300px] h-[300px] sm:w-[500px] sm:h-[500px] rounded-full bg-teal-400 opacity-25 blur-[80px] sm:blur-[130px] pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <?php if (isset($component)) { $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.section-badge','data' => ['label' => 'Struktur Organisasi','variant' => 'dark','class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.section-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Struktur Organisasi','variant' => 'dark','class' => 'mb-6']); ?>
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
                    Bidang-Bidang MPSI
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-medium leading-relaxed">
                    MPSI aktif bergerak di berbagai bidang untuk memastikan aksi sosial dan program kemanusiaan
                    tersalurkan dengan tepat sasaran.
                </p>
            </div>
        </div>
    </div>

    <!-- Bidang-Bidang MPS Section -->
    <div class="pb-8 md:pb-12 bg-white" x-data="{
        modalOpen: false,
        activeTitle: '',
        activePrograms: [],
        activeBidangId: '',
        galleries: <?php echo e($bidangGalleriesJson); ?>,
        lightboxImg: null
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bidangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div @click='activeTitle = "<?php echo e($bidang['title']); ?>"; activePrograms = <?php echo json_encode($bidang['programs'], 15, 512) ?>; activeBidangId = "<?php echo e($bidang['id']); ?>"; modalOpen = true'
                        class="bg-primary-600 border border-primary-600 rounded-2xl p-5 sm:p-6 flex flex-col items-center justify-center text-center cursor-pointer shadow-md hover:shadow-xl hover:shadow-primary-600/40 hover:bg-primary-700 hover:border-primary-700 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center mb-4 transition-colors duration-300 border text-white bg-white/20 border-white/30 group-hover:bg-white/30">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <?php echo $bidang['icon']; ?>

                            </svg>
                        </div>
                        <h4
                            class="text-sm sm:text-base font-bold text-white transition-colors mb-4 line-clamp-2 min-h-[2.5rem] flex-grow">
                            <?php echo e($bidang['title']); ?>

                        </h4>
                        <div class="mt-auto">
                            <span
                                class="text-[10px] sm:text-xs font-semibold bg-white/20 text-white group-hover:bg-white group-hover:text-primary-700 px-3 py-1.5 rounded-full transition-colors flex items-center gap-1">
                                Lihat Program
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <!-- CTA: Gabung Menjadi Bagian MPSI -->
            <div class="mt-10 sm:mt-14">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-600 via-primary-500 to-teal-500 p-6 sm:p-10 shadow-lg">
                    <div class="absolute top-[-40%] right-[-10%] w-[300px] h-[300px] rounded-full bg-white opacity-15 blur-[60px] pointer-events-none"></div>
                    <div class="absolute bottom-[-40%] left-[-5%] w-[250px] h-[250px] rounded-full bg-teal-200 opacity-25 blur-[60px] pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-6 sm:gap-10">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 shrink-0 rounded-2xl flex items-center justify-center bg-white/20 border border-white/30 text-white">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-white bg-white/20 px-3 py-1 rounded-full mb-3">Ikut Bergerak</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">Gabung Menjadi Bagian MPSI</h2>
                            <p class="text-white/90 text-sm sm:text-base leading-relaxed max-w-xl">
                                Ada tempat untuk setiap orang yang ingin berbuat baik. Bergabunglah sebagai anggota
                                atau relawan MPS Indonesia dan berkontribusi langsung di bidang yang Anda minati.
                            </p>
                        </div>
                        <div class="shrink-0">
                            <a href="<?php echo e(route('frontend.memberships.create')); ?>"
                                class="inline-flex items-center justify-center gap-2 w-full sm:w-auto bg-white text-primary-700 font-bold px-6 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                Daftar Sekarang
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alpine.js Modal -->
        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <!-- Background overlay -->
                <div x-show="modalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-gray-900/75 backdrop-blur-sm"
                    @click="modalOpen = false" aria-hidden="true"></div>

                <!-- Modal panel -->
                <div x-show="modalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative inline-block w-full max-w-lg p-6 sm:p-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-2xl sm:my-8">
                    <!-- Close button -->
                    <div class="absolute top-0 right-0 pt-4 pr-4">
                        <button @click="modalOpen = false" type="button"
                            class="text-gray-400 bg-white rounded-md hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <span class="sr-only">Tutup</span>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-xl sm:text-2xl font-extrabold leading-6 text-gray-900 mb-6"
                                id="modal-title" x-text="activeTitle"></h3>

                            <div class="mt-2">
                                <h4 class="text-sm font-bold text-primary-600 uppercase tracking-wider mb-3">Daftar
                                    Program:</h4>
                                <ul class="space-y-3">
                                    <template x-for="(program, index) in activePrograms" :key="index">
                                        <li class="flex items-start text-sm sm:text-base text-gray-700">
                                            <svg class="w-5 h-5 text-primary-500 mr-2 shrink-0 mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span x-text="program"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Galeri preview (dokumentasi bidang terpilih) -->
                            <div class="mt-6 border-t border-gray-100 pt-6"
                                x-show="galleries[activeBidangId] && galleries[activeBidangId].length > 0" x-cloak>
                                <h4 class="text-sm font-bold text-primary-600 uppercase tracking-wider mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Dokumentasi Kegiatan
                                </h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <template x-for="(img, i) in (galleries[activeBidangId] || []).slice(0, 4)" :key="i">
                                        <div class="group relative overflow-hidden rounded-xl border border-gray-100 bg-gray-50">
                                            <img :src="img.image" :alt="img.title || 'Dokumentasi'" loading="lazy"
                                                class="w-full h-32 sm:h-40 object-cover transition duration-300 group-hover:scale-105 cursor-zoom-in"
                                                @click="lightboxImg = img.image">
                                            <template x-if="img.title">
                                                <div class="absolute bottom-0 inset-x-0 bg-black/50 text-white text-[10px] px-2 py-1 truncate">
                                                    <span x-text="img.title"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row sm:justify-end gap-3">
                        <a :href="'<?php echo e(url('/bidang')); ?>/' + activeBidangId"
                            class="inline-flex justify-center items-center gap-2 w-full px-6 py-3 text-base font-bold text-primary-700 border-2 border-primary-500 rounded-full shadow-sm bg-primary-50 hover:bg-primary-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:w-auto sm:text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Lihat Galeri</span>
                        </a>
                        <button @click="modalOpen = false" type="button"
                            class="inline-flex justify-center w-full px-6 py-3 text-base font-medium text-white border border-transparent rounded-full shadow-sm bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:w-auto sm:text-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Foto -->
        <div x-show="lightboxImg" style="display: none;" class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm" @click="lightboxImg = null" @keydown.escape.window="lightboxImg = null">
            <button @click="lightboxImg = null" type="button"
                class="absolute top-4 right-4 z-10 text-white bg-white/10 hover:bg-white/25 rounded-full p-2.5 focus:outline-none transition">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <img :src="lightboxImg" alt="Foto Dokumentasi" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl cursor-zoom-out">
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 bg-black/60 text-white text-sm px-4 py-2 rounded-full">Klik di mana saja untuk menutup</div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/bidang/index.blade.php ENDPATH**/ ?>