<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalc3ffbec469e53ba0c225d6242a0ccc8d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc3ffbec469e53ba0c225d6242a0ccc8d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-card','data' => ['title' => 'Verifikasi Email']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Verifikasi Email']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <p class="text-sm text-gray-600 -mt-4 mb-6 text-center">
            Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email
            <span class="font-semibold text-blue-600"><?php echo e($email); ?></span>
            dengan mengeklik link yang baru saja kami kirimkan ke kotak masuk atau
            <span class="font-semibold text-red-600">folder spam</span>.
            Jika Anda tidak menerima email tersebut, kami dengan senang hati akan mengirimkan ulang.
        </p>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status') == 'verification-link-sent'): ?>
            <div class="mb-4 font-medium text-sm text-green-600">
                Link verifikasi baru telah dikirimkan ke
                <span class="text-blue-600"><?php echo e($email); ?></span>.
                Silakan cek di kotak masuk atau <span class="text-red-600">folder spam</span>.
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mt-4 flex items-center justify-between" x-data="{ cooldown: 0 }" x-init="
            const saved = localStorage.getItem('verify_email_cooldown');
            if (saved && Date.now() < parseInt(saved)) {
                cooldown = Math.ceil((parseInt(saved) - Date.now()) / 1000);
                const tick = setInterval(() => {
                    cooldown--;
                    if (cooldown <= 0) { clearInterval(tick); cooldown = 0; }
                }, 1000);
            }
        ">
            <form method="POST" action="<?php echo e(route('verification.send')); ?>" x-on:submit="
                if (cooldown > 0) { $event.preventDefault(); return; }
                cooldown = 60;
                localStorage.setItem('verify_email_cooldown', Date.now() + 60000);
                const tick = setInterval(() => {
                    cooldown--;
                    if (cooldown <= 0) { clearInterval(tick); cooldown = 0; localStorage.removeItem('verify_email_cooldown'); }
                }, 1000);
            ">
                <?php echo csrf_field(); ?>

                <div>
                    <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['xBind:disabled' => 'cooldown > 0','xBind:class' => 'cooldown > 0 ? \'opacity-50 cursor-not-allowed\' : \'\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-bind:disabled' => 'cooldown > 0','x-bind:class' => 'cooldown > 0 ? \'opacity-50 cursor-not-allowed\' : \'\'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <span x-show="cooldown === 0"><?php echo e(__('Kirim Ulang Email Verifikasi')); ?></span>
                        <span x-show="cooldown > 0" x-text="'Kirim ulang dalam ' + cooldown + ' detik'"></span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                </div>
            </form>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>

                <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <?php echo e(__('Keluar')); ?>

                </button>
            </form>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc3ffbec469e53ba0c225d6242a0ccc8d)): ?>
<?php $attributes = $__attributesOriginalc3ffbec469e53ba0c225d6242a0ccc8d; ?>
<?php unset($__attributesOriginalc3ffbec469e53ba0c225d6242a0ccc8d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc3ffbec469e53ba0c225d6242a0ccc8d)): ?>
<?php $component = $__componentOriginalc3ffbec469e53ba0c225d6242a0ccc8d; ?>
<?php unset($__componentOriginalc3ffbec469e53ba0c225d6242a0ccc8d); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/auth/verify-email.blade.php ENDPATH**/ ?>