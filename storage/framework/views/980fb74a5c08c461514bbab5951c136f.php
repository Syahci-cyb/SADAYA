<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['comment', 'depth' => 0, 'postSlug' => null]));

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

foreach (array_filter((['comment', 'depth' => 0, 'postSlug' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div id="comment-<?php echo e($comment->id); ?>" class="<?php echo e($depth === 0 ? 'comment-item' : ''); ?>">
    <div class="flex gap-4">
        <div class="flex-shrink-0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comment->user->avatar_url): ?>
                <img src="<?php echo e($comment->user->avatar_url); ?>" alt="<?php echo e($comment->user->name); ?>" loading="lazy" class="w-10 h-10 rounded-full object-cover">
            <?php else: ?>
                <div class="w-10 h-10 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-bold uppercase">
                    <?php echo e(substr($comment->user->name, 0, 1)); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="flex-grow min-w-0">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="text-sm font-bold text-gray-900"><?php echo e($comment->user->name); ?></h4>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comment->user->role === 'admin'): ?>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-primary-600 text-white">MPS</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <span class="text-xs text-gray-400"><?php echo e($comment->created_at->diffForHumans()); ?></span>
            </div>
            <p class="mt-1 text-sm text-gray-700 leading-relaxed break-words"><?php echo e($comment->body); ?></p>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <div class="mt-2 flex items-center gap-3 text-xs">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($depth === 0): ?>
                        <button type="button" class="font-semibold text-primary-600 hover:text-primary-700 transition" data-reply-toggle="reply-form-<?php echo e($comment->id); ?>">
                            Balas
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->id() === $comment->user_id): ?>
                        <button type="button" class="font-semibold text-red-500 hover:text-red-600 transition" data-comment-delete>
                            Hapus
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($depth === 0): ?>
        
        <div id="reply-form-<?php echo e($comment->id); ?>" class="hidden mt-3 ml-14">
            <form method="POST"
                  data-comment-form
                  data-action="<?php echo e(route('frontend.posts.comment', $postSlug ?? $comment->post->slug)); ?>"
                  data-parent-id="<?php echo e($comment->id); ?>">
                <?php echo csrf_field(); ?>
                <textarea rows="2" placeholder="Tulis balasan Anda..." maxlength="1000" class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm"></textarea>
                <div class="mt-1.5 flex items-center justify-between gap-2">
                    <button type="submit" class="px-3 py-1.5 bg-primary-600 text-white text-xs font-bold rounded-lg hover:bg-primary-700 transition shadow-sm">Kirim Balasan</button>
                    <span class="comment-error hidden text-xs text-red-600"></span>
                </div>
            </form>
        </div>

        
        <div id="replies-<?php echo e($comment->id); ?>" class="mt-4 ml-12 sm:ml-14 space-y-4 border-l-2 border-gray-100 pl-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $comment->replies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php echo $__env->make('frontend.berita._comment', ['comment' => $reply, 'depth' => 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/berita/_comment.blade.php ENDPATH**/ ?>