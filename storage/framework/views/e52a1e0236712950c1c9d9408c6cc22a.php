<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['post']));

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

foreach (array_filter((['post']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article <?php echo e($attributes->merge(['class' => 'flex flex-col transition duration-300 group'])); ?>>
    <!-- Image Area (Rounded Corners) -->
    <a href="<?php echo e(route('frontend.posts.show', $post->slug)); ?>" class="aspect-video relative overflow-hidden bg-gray-100 block shrink-0 rounded-2xl">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->image): ?>
            <img src="<?php echo e(asset('uploads/' . $post->image)); ?>" alt="<?php echo e($post->title); ?>" width="400" height="225" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-2xl">
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center bg-primary-50 text-primary-400 rounded-2xl">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </a>

    <!-- Content Area (Clean margins, no container padding) -->
    <div class="pt-4 flex flex-col flex-grow">
        <!-- Date (Placed above title and below image) -->
        <div class="flex items-center text-xs text-gray-500 mb-2.5 gap-1.5">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span><?php echo e($post->published_at ? $post->published_at->translatedFormat('d M Y') : $post->created_at->translatedFormat('d M Y')); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($post->comments_count) && $post->comments_count > 0): ?>
                <span class="inline-flex items-center gap-1 text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                    <?php echo e($post->comments_count); ?> komentar
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Title -->
        <h3 class="font-extrabold text-gray-900 text-xl sm:text-2xl group-hover:text-primary-600 transition duration-300 line-clamp-2 leading-snug mb-2">
            <a href="<?php echo e(route('frontend.posts.show', $post->slug)); ?>"><?php echo e($post->title); ?></a>
        </h3>
        <p class="text-xs text-gray-500 line-clamp-2 mb-4 flex-grow">
            <?php echo e(strip_tags($post->content)); ?>

        </p>
        
        <!-- Bottom Row (Action Button) -->
        <div class="mt-auto">
            <!-- Button Baca Selengkapnya with primary background and white rounded icon -->
            <a href="<?php echo e(route('frontend.posts.show', $post->slug)); ?>" class="bg-primary-600 hover:bg-primary-700 text-white font-bold flex items-center pl-3.5 pr-1 py-1 rounded-lg transition duration-300 w-fit shrink-0">
                <span class="text-[11px] sm:text-xs mr-2">Baca Selengkapnya</span>
                <span class="bg-white text-primary-600 rounded-md p-1.5 flex items-center justify-center shrink-0">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</article>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/components/frontend/post-card.blade.php ENDPATH**/ ?>