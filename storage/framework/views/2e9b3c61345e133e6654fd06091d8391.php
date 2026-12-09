<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'light', // 'light' (white text, primary border for dark/blue backgrounds), 'dark' (primary text, gray border for light/white backgrounds)
    'label' => ''
]));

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

foreach (array_filter(([
    'variant' => 'light', // 'light' (white text, primary border for dark/blue backgrounds), 'dark' (primary text, gray border for light/white backgrounds)
    'label' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $themeClasses = $variant === 'dark' 
        ? 'border-gray-200 bg-white text-primary-600' 
        : 'border-primary-200 bg-primary-700/30 text-white';
    
    $defaultDotColor = $variant === 'dark' ? 'text-primary-600' : 'text-white';
?>

<div <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full border ' . $themeClasses])); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->isEmpty()): ?>
        <!-- Default Dot Icon -->
        <svg class="w-2 h-2 <?php echo e($defaultDotColor); ?> shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="8"></circle>
        </svg>
    <?php else: ?>
        <?php echo e($slot); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <span class="text-[10px] sm:text-xs font-extrabold tracking-widest uppercase leading-none">
        <?php echo e($label); ?>

    </span>
</div>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/components/frontend/section-badge.blade.php ENDPATH**/ ?>