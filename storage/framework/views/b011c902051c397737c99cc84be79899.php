

<?php $__env->startSection('seo-title', 'Struktur Organisasi'); ?>
<?php $__env->startSection('seo-description', 'Bagan struktur organisasi Masyarakat Peduli Sesama Indonesia (MPS Indonesia) — susunan kepengurusan yang terorganisir secara hierarkis.'); ?>
<?php $__env->startSection('seo-keywords', 'struktur organisasi MPS Indonesia, kepengurusan Masyarakat Peduli Sesama, bagan organisasi MPS Indonesia'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/struktur-organisasi'); ?>

<?php
    $foto = fn ($jabatan) => isset($all[$jabatan]) && $all[$jabatan]->foto_url ? asset('uploads/' . $all[$jabatan]->foto_url) : null;
    $nama = fn ($jabatan) => isset($all[$jabatan]) && $all[$jabatan]->nama ? $all[$jabatan]->nama : 'Belum diisi';
?>

<?php $__env->startSection('content'); ?>
    <div class="relative bg-white pt-0 pb-8 sm:pb-12 overflow-x-clip">
        <div class="relative pt-20 pb-10 sm:pt-28 sm:pb-16 text-center">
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
                <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight mb-4 leading-tight text-gray-900">Hierarki Organisasi MPSI</h1>
                <p class="text-gray-600 text-sm sm:text-lg max-w-2xl mx-auto leading-relaxed font-medium">Struktur kepengurusan Masyarakat Peduli Sesama Indonesia yang terorganisir secara hierarkis.</p>
            </div>
        </div>
    </div>

    <?php
        $card = function ($jabatan, $size = 'md') use ($foto, $nama) {
            $f = $foto($jabatan);
            $n = $nama($jabatan);
            $isTop = $size === 'lg';
            $bg = $isTop ? 'bg-primary-600 text-white border-primary-600 shadow-lg' : 'bg-white text-gray-800 border-2 border-blue-500 shadow-sm';
            $txt = $isTop ? 'text-white' : 'text-gray-800';
            $badge = $isTop ? 'bg-white/20 text-white' : 'bg-primary-50 text-primary-700';
            $bdr = $isTop ? 'border-white/30' : 'border-gray-100';
            $iconBg = $isTop ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-400';
            $w = $isTop ? 'w-16 h-16' : 'w-11 h-11';
            $fs = $isTop ? 'text-sm' : 'text-[11px]';
            $bs = $isTop ? 'text-[10px]' : 'text-[9px]';
            $min = $isTop ? 'min-w-[180px]' : 'min-w-[120px]';
            $o = '<div class="rounded-2xl border '.$bg.' p-3 text-center hover:shadow-md transition-all duration-300 flex flex-col items-center '.$min.'">';
            $o .= '<div class="'.$w.' rounded-full overflow-hidden border-2 '.$bdr.' mb-2 shrink-0">';
            $o .= $f ? '<img src="'.$f.'" alt="'.$jabatan.'" class="w-full h-full object-cover">' : '<div class="w-full h-full flex items-center justify-center '.$iconBg.'"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div>';
            $o .= '</div>';
            $o .= '<p class="'.$fs.' font-semibold '.$txt.' leading-tight mb-1 min-h-[1.5rem] flex items-center justify-center">'.$n.'</p>';
            $o .= '<span class="inline-block px-2 py-0.5 rounded-full font-bold '.$badge.' leading-tight '.$bs.'">'.$jabatan.'</span>';
            $o .= '</div>';
            return $o;
        };
    ?>

    <div class="py-8 sm:py-12 bg-gray-50 border-t border-gray-100">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="hidden lg:block overflow-x-auto pb-8">
                <div id="org-chart" class="relative min-w-[1100px] mx-auto">
                    <svg id="org-lines" class="absolute inset-0 w-full h-full pointer-events-none" style="z-index:1;"></svg>
                    <div class="relative z-10 flex flex-col items-center pt-4 pb-4">
                        <div data-node="pelindung" class="flex flex-col items-center">
                            <?php echo $card('Pelindung', 'lg'); ?>

                        </div>
                        <div style="height:60px;" class="w-full max-w-[1050px]"></div>
                        <div class="flex items-start w-full max-w-[1050px]">
                            <div class="flex gap-4 flex-1 justify-center">
                                <div data-node="pembina-1"><?php echo $card('Pembina 1'); ?></div>
                                <div data-node="pembina-2"><?php echo $card('Pembina 2'); ?></div>
                            </div>
                            <div class="flex flex-col items-center flex-[2]">
                                <div data-node="ketua-umum"><?php echo $card('Ketua Umum', 'lg'); ?></div>
                            </div>
                            <div class="flex gap-4 flex-1 justify-center">
                                <div data-node="penasehat-1"><?php echo $card('Penasehat 1'); ?></div>
                                <div data-node="penasehat-2"><?php echo $card('Penasehat 2'); ?></div>
                            </div>
                        </div>
                        <div style="height:60px;" class="w-full max-w-[650px]"></div>
                        <div class="flex gap-3 w-full max-w-[650px] justify-center">
                            <div class="flex-1" data-node="sekretaris"><?php echo $card('Sekretaris Umum'); ?></div>
                            <div class="flex-1" data-node="wasek"><?php echo $card('Wakil Sekretaris Umum'); ?></div>
                            <div class="flex-1" data-node="bendahara"><?php echo $card('Bendahara Umum'); ?></div>
                            <div class="flex-1" data-node="wabend"><?php echo $card('Wakil Bendahara Umum'); ?></div>
                        </div>
                        <div style="height:80px;" class="w-full max-w-[900px]"></div>
                        <div class="flex w-full max-w-[900px] justify-center gap-4">
                            <div class="flex-1 flex flex-col items-center">
                                <div data-node="wku-1"><?php echo $card('Wakil Ketua Umum 1'); ?></div>
                                <div style="height:50px;"></div>
                                <div class="flex gap-2 justify-center">
                                    <div data-node="bidang-ekonomi"><?php echo $card('Ketua Bidang Ekonomi', 'sm'); ?></div>
                                    <div data-node="bidang-media"><?php echo $card('Ketua Bidang Media & Informasi', 'sm'); ?></div>
                                </div>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div data-node="wku-2"><?php echo $card('Wakil Ketua Umum 2'); ?></div>
                                <div style="height:50px;"></div>
                                <div class="flex gap-2 justify-center">
                                    <div data-node="bidang-pendidikan"><?php echo $card('Ketua Bidang Pendidikan & Pelatihan', 'sm'); ?></div>
                                    <div data-node="bidang-seni"><?php echo $card('Ketua Bidang Seni & Olahraga', 'sm'); ?></div>
                                    <div data-node="bidang-keanggotaan"><?php echo $card('Ketua Bidang Keanggotaan', 'sm'); ?></div>
                                </div>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div data-node="wku-3"><?php echo $card('Wakil Ketua Umum 3'); ?></div>
                                <div style="height:50px;"></div>
                                <div class="flex gap-2 justify-center">
                                    <div data-node="bidang-keagamaan"><?php echo $card('Ketua Bidang Keagamaan', 'sm'); ?></div>
                                    <div data-node="bidang-sosial"><?php echo $card('Ketua Bidang Sosial Kemanusiaan', 'sm'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MOBILE -->
            <div class="lg:hidden space-y-3" x-data="{}">
                <div class="bg-primary-600 text-white rounded-xl px-4 py-3 flex items-center gap-3 shadow-md">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto('Pelindung')): ?>
                        <img src="<?php echo e($foto('Pelindung')); ?>" alt="Pelindung" class="w-10 h-10 rounded-full object-cover border-2 border-white/30 shrink-0">
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <p class="text-[10px] font-bold opacity-80"><?php echo e($nama('Pelindung')); ?></p>
                        <p class="text-xs font-extrabold">Pelindung</p>
                    </div>
                </div>
                <div class="border-l-2 border-gray-900 ml-4 space-y-1 pl-4">
                    <div x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-4 py-3 text-left shadow-sm">
                            <div class="flex -space-x-2 shrink-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Pembina 1', 'Pembina 2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white bg-gray-100">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($p)): ?><img src="<?php echo e($foto($p)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-primary-700">Pembina 1 & 2</p>
                                <p class="text-[10px] text-gray-500">Klik untuk detail</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="mt-1 pl-4 space-y-1" style="display:none;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Pembina 1', 'Pembina 2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2">
                                    <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-100 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($j)): ?><img src="<?php echo e($foto($j)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                    <div><p class="text-[10px] text-gray-500"><?php echo e($nama($j)); ?></p><p class="text-xs font-bold text-gray-800"><?php echo e($j); ?></p></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <div x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-4 py-3 text-left shadow-sm">
                            <div class="flex -space-x-2 shrink-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Penasehat 1', 'Penasehat 2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white bg-gray-100">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($p)): ?><img src="<?php echo e($foto($p)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-primary-700">Penasehat 1 & 2</p>
                                <p class="text-[10px] text-gray-500">Klik untuk detail</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="mt-1 pl-4 space-y-1" style="display:none;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Penasehat 1', 'Penasehat 2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2">
                                    <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-100 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($j)): ?><img src="<?php echo e($foto($j)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                    <div><p class="text-[10px] text-gray-500"><?php echo e($nama($j)); ?></p><p class="text-xs font-bold text-gray-800"><?php echo e($j); ?></p></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <!-- Ketua Umum subtree -->
                    <div x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center gap-3 bg-primary-600 text-white rounded-xl px-4 py-3 text-left shadow-md">
                            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white/30 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto('Ketua Umum')): ?><img src="<?php echo e($foto('Ketua Umum')); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center bg-white/20"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                            <div class="flex-1 min-w-0"><p class="text-[10px] font-bold opacity-80"><?php echo e($nama('Ketua Umum')); ?></p><p class="text-xs font-extrabold">Ketua Umum</p></div>
                            <svg class="w-4 h-5 shrink-0 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="mt-1 ml-4 pl-4 border-l-2 border-gray-900 space-y-1" style="display:none;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Sekretaris Umum', 'Wakil Sekretaris Umum', 'Bendahara Umum', 'Wakil Bendahara Umum']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex items-center gap-3 bg-white border border-gray-200 rounded-lg px-3 py-2">
                                    <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-100 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($j)): ?><img src="<?php echo e($foto($j)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                    <div><p class="text-[10px] text-gray-500"><?php echo e($nama($j)); ?></p><p class="text-xs font-bold text-gray-800"><?php echo e($j); ?></p></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Wakil Ketua Umum 1', 'Wakil Ketua Umum 2', 'Wakil Ketua Umum 3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $bidangList = match($wku) {
                                        'Wakil Ketua Umum 1' => ['Ketua Bidang Ekonomi', 'Ketua Bidang Media & Informasi'],
                                        'Wakil Ketua Umum 2' => ['Ketua Bidang Pendidikan & Pelatihan', 'Ketua Bidang Seni & Olahraga', 'Ketua Bidang Keanggotaan'],
                                        'Wakil Ketua Umum 3' => ['Ketua Bidang Keagamaan', 'Ketua Bidang Sosial Kemanusiaan'],
                                    };
                                ?>
                                <div x-data="{ openWku: false }">
                                    <button @click="openWku = !openWku" class="w-full flex items-center gap-3 bg-primary-50 border border-gray-900 rounded-lg px-3 py-2 text-left">
                                        <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-100 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($wku)): ?><img src="<?php echo e($foto($wku)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                        <div class="flex-1 min-w-0"><p class="text-[10px] text-gray-500"><?php echo e($nama($wku)); ?></p><p class="text-xs font-bold text-primary-800"><?php echo e($wku); ?></p></div>
                                        <svg class="w-4 h-4 text-primary-400 shrink-0 transition-transform duration-200" :class="{'rotate-180': openWku}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                    <div x-show="openWku" x-transition class="mt-1 ml-4 pl-4 border-l border-dotted border-gray-900 space-y-1" style="display:none;">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bidangList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <div class="flex items-center gap-3 bg-white border border-gray-100 rounded-lg px-3 py-2">
                                                <div class="w-7 h-7 rounded-full overflow-hidden bg-gray-100 shrink-0"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($foto($bidang)): ?><img src="<?php echo e($foto($bidang)); ?>" class="w-full h-full object-cover"><?php else: ?><div class="w-full h-full flex items-center justify-center text-gray-400"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                                <div><p class="text-[9px] text-gray-500"><?php echo e($nama($bidang)); ?></p><p class="text-[11px] font-semibold text-gray-700"><?php echo e($bidang); ?></p></div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="py-8 bg-white border-t border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center gap-1.5 mb-3">
                <?php if (isset($component)) { $__componentOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92fe2f8aa08b37c6d01b39124a4c6da2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.frontend.section-badge','data' => ['label' => 'Tertarik Bergabung?','variant' => 'dark']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend.section-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Tertarik Bergabung?','variant' => 'dark']); ?>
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
            </div>
            <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-4">Jadi Bagian dari Kami</h3>
            <p class="text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto mb-8">Ingin berkontribusi dalam kegiatan kemanusiaan? Bergabunglah sebagai anggota relawan MPS Indonesia.</p>
            <a href="<?php echo e(route('frontend.memberships.create')); ?>" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                Daftar Sekarang
            </a>
        </div>
    </div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function drawOrgLines() {
        var svg = document.getElementById('org-lines');
        var chart = document.getElementById('org-chart');
        if (!svg || !chart) return;
        var chartRect = chart.getBoundingClientRect();
        svg.innerHTML = '';
        function getPos(id) {
            var el = chart.querySelector('[data-node="' + id + '"]');
            if (!el) return null;
            var r = el.getBoundingClientRect();
            return { cx: r.left + r.width / 2 - chartRect.left, top: r.top - chartRect.top, bottom: r.bottom - chartRect.top };
        }
        function addLine(x1, y1, x2, y2) {
            var line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', x1); line.setAttribute('y1', y1);
            line.setAttribute('x2', x2); line.setAttribute('y2', y2);
            line.setAttribute('stroke', '#6b7280');
            line.setAttribute('stroke-width', '1.5');
            line.setAttribute('stroke-linecap', 'round');
            svg.appendChild(line);
        }
        function connect(parentId, childIds) {
            var p = getPos(parentId);
            var cs = childIds.map(getPos).filter(Boolean);
            if (!p || !cs.length) return;
            var minChildTop = Math.min.apply(null, cs.map(function(c){return c.top;}));
            var gap = minChildTop - p.bottom;
            var barY = p.bottom + gap * 0.9;
            addLine(p.cx, p.bottom, p.cx, barY);
            var allXs = cs.map(function(c){return c.cx;});
            allXs.push(p.cx);
            var minX = Math.min.apply(null, allXs);
            var maxX = Math.max.apply(null, allXs);
            addLine(minX, barY, maxX, barY);
            cs.forEach(function(c){ addLine(c.cx, barY, c.cx, c.top); });
        }
        connect('pelindung', ['pembina-1', 'pembina-2', 'ketua-umum', 'penasehat-1', 'penasehat-2']);
        connect('ketua-umum', ['sekretaris', 'wasek', 'bendahara', 'wabend']);
        connect('ketua-umum', ['wku-1', 'wku-2', 'wku-3']);
        connect('wku-1', ['bidang-ekonomi', 'bidang-media']);
        connect('wku-2', ['bidang-pendidikan', 'bidang-seni', 'bidang-keanggotaan']);
        connect('wku-3', ['bidang-keagamaan', 'bidang-sosial']);
    }
    drawOrgLines();
    var rt;
    window.addEventListener('resize', function() { clearTimeout(rt); rt = setTimeout(drawOrgLines, 100); });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/struktur/index.blade.php ENDPATH**/ ?>