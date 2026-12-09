<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['jabatan', 'foto', 'nama', 'all', 'depth' => 0]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['jabatan', 'foto', 'nama', 'all', 'depth' => 0]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $item = $all[$jabatan] ?? null;
    $f = $item && $item->foto_url ? asset('uploads/' . $item->foto_url) : null;
    $n = $item && $item->nama ? $item->nama : 'Belum diisi';
    $hasChildren = $slot->isNotEmpty();
?>

<div class="<?php echo e($depth > 0 ? 'ml-' . min($depth * 4, 12) : ''); ?>">
    <button
        <?php if($hasChildren): ?> @click="$dispatch('toggle-<?php echo e(Str::slug($jabatan)); ?>')" <?php endif; ?>
        class="w-full flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-4 py-3 text-left shadow-sm hover:shadow-md transition-all duration-200"
    >
        
        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($f): ?>
                <img src="<?php echo e($f); ?>" alt="<?php echo e($jabatan); ?>" width="40" height="40" loading="lazy" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-primary-700"><?php echo e($jabatan); ?></p>
            <p class="text-[10px] text-gray-500 truncate"><?php echo e($n); ?></p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasChildren): ?>
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0"
                 x-data="{ open: false }"
                 x-on:toggle-<?php echo e(Str::slug($jabatan)); ?>.window="open = !open"
                 :class="{'rotate-180': open}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasChildren): ?>
        <div class="mt-1 space-y-1"
             x-data="{ open: false }"
             x-on:toggle-<?php echo e(Str::slug($jabatan)); ?>.window="open = !open"
             x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             style="display: none;">
            <?php echo e($slot); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/components/struktur/mobile-node.blade.php ENDPATH**/ ?>