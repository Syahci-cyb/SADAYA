<?php $__env->startSection('seo-title', $post->title); ?>
<?php $__env->startSection('seo-description', $post->meta_description ?: $post->excerpt); ?>
<?php $__env->startSection('seo-keywords', $post->meta_keywords ?: 'berita MPS Indonesia, artikel donasi, kemanusiaan'); ?>
<?php $__env->startSection('seo-url', url()->full()); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex text-sm text-gray-500 mb-8">
                <a href="<?php echo e(route('home')); ?>" class="hover:text-primary-600">Beranda</a>
                <span class="mx-2">/</span>
                <a href="<?php echo e(route('frontend.posts.index')); ?>" class="hover:text-primary-600">Berita</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 truncate w-48 sm:w-auto"><?php echo e($post->title); ?></span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Main Article -->
                <div class="lg:col-span-2">
                    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->image): ?>
                            <div class="w-full">
                                <img src="<?php echo e(asset('uploads/' . $post->image)); ?>" alt="<?php echo e($post->title); ?>" width="800" height="400" loading="lazy" class="w-full max-h-[500px] object-cover">
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="p-6 sm:p-10">
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <?php echo e($post->published_at ? $post->published_at->translatedFormat('d F Y') : $post->created_at->translatedFormat('d F Y')); ?>

                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <?php echo e(number_format($post->view_count)); ?> dilihat
                                </span>
                            </div>

                            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-8 leading-tight">
                                <?php echo e($post->title); ?>

                            </h1>

                            <div class="prose prose-lg prose-primary max-w-none text-gray-700">
                                <?php echo $post->content; ?>

                            </div>

                            <!-- Share Buttons -->
                            <div class="mt-10 pt-6 border-t border-gray-200">
                                <h3 class="text-sm font-bold text-gray-900 mb-4">Bagikan Artikel Ini:</h3>
                                <div class="flex gap-3">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->fullUrl())); ?>" target="_blank" class="w-10 h-10 rounded-full bg-[#1877F2] text-white flex items-center justify-center hover:opacity-90 transition">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"></path></svg>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?text=<?php echo e(urlencode($post->title)); ?>&url=<?php echo e(urlencode(request()->fullUrl())); ?>" target="_blank" class="w-10 h-10 rounded-full bg-[#1DA1F2] text-white flex items-center justify-center hover:opacity-90 transition">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($post->title . ' - ' . request()->fullUrl())); ?>" target="_blank" class="w-10 h-10 rounded-full bg-[#25D366] text-white flex items-center justify-center hover:opacity-90 transition">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.218A11.96 11.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10.031 9.218z"></path><path fill="#fff" d="M16.5 14.5c-.3-1.2-1.5-1.5-1.5-1.5s-.3-.1-.5 0c-.2.1-.5.3-.6.5s-.8.7-1 1c-.2.3-.6.4-.9.2-.8-.4-1.8-1.1-2.4-2.1-.3-.4-.2-.8.2-1.1.2-.2.3-.4.5-.6.2-.2.3-.5.1-.8-.2-.3-.6-.8-.8-1.2-.2-.4-.4-.4-.7-.4h-.5c-.3 0-.7.1-1 .4-.3.3-1 1-1 2.3 0 1.4.9 2.7 1 2.9.1.2 2.1 3.2 5 4.4.9.4 1.5.5 2 .7.6.1 1.1.1 1.5 0 .5-.1 1.5-.6 1.7-1.3.2-.6.2-1.1.1-1.3-.1-.1-.3-.2-.6-.3z"></path></svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Comments Section -->
                            <?php $topLevelComments = $post->comments->whereNull('parent_id')->values(); ?>
                            <div class="mt-10 pt-6 border-t border-gray-200">
                                <h3 class="text-sm font-bold text-gray-900 mb-1 flex items-center gap-2">
                                    Komentar
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-primary-50 text-primary-700" id="comment-count"><?php echo e($post->comments->count()); ?></span>
                                </h3>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                    <form id="comment-form"
                                          class="mt-4"
                                          method="POST"
                                          data-comment-form
                                          data-action="<?php echo e(route('frontend.posts.comment', $post->slug)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <textarea id="comment-body" rows="4" required maxlength="1000" oninput="document.getElementById('comment-counter').textContent = this.value.length + ' / 1000'" class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm" placeholder="Tulis komentar Anda..."></textarea>
                                        <div class="mt-2 flex items-center justify-between">
                                            <span class="text-xs text-gray-400" id="comment-counter">0 / 1000</span>
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-bold rounded-lg hover:bg-primary-700 transition shadow-sm">Kirim Komentar</button>
                                        </div>
                                        <p class="comment-error hidden mt-2 text-sm text-red-600"></p>
                                    </form>
                                <?php else: ?>
                                    <div class="mt-4 bg-gray-50 rounded-xl p-4 text-sm text-gray-600">
                                        <a href="<?php echo e(route('login')); ?>" class="font-bold text-primary-600 hover:text-primary-700">Login</a>
                                        untuk berkomentar.
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div id="comment-list" class="mt-6 space-y-6">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topLevelComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div class="comment-item" <?php if($index >= 5): ?> hidden <?php endif; ?>>
                                            <?php echo $__env->make('frontend.berita._comment', ['comment' => $comment, 'depth' => 0, 'postSlug' => $post->slug], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <p class="text-sm text-gray-500" id="comment-empty">Belum ada komentar. Jadilah yang pertama berkomentar.</p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($topLevelComments->count() > 5): ?>
                                    <div class="mt-6 text-center">
                                        <button type="button" id="load-more-comments" class="px-5 py-2.5 bg-primary-50 text-primary-700 text-sm font-bold rounded-lg hover:bg-primary-100 transition">
                                            Muat Lebih Banyak Komentar (<?php echo e($topLevelComments->count() - 5); ?>)
                                        </button>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-3">Berita Terkait</h3>

                        <div class="space-y-6">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a href="<?php echo e(route('frontend.posts.show', $recent->slug)); ?>" class="flex group">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-gray-200">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recent->image): ?>
                                            <img src="<?php echo e(asset('uploads/' . $recent->image)); ?>" width="80" height="80" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-sm font-bold text-gray-900 group-hover:text-primary-600 transition line-clamp-2"><?php echo e($recent->title); ?></h4>
                                        <p class="text-xs text-gray-500 mt-1"><?php echo e($recent->published_at ? $recent->published_at->translatedFormat('d M Y') : $recent->created_at->translatedFormat('d M Y')); ?></p>
                                    </div>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <p class="text-sm text-gray-500">Belum ada berita terkait lainnya.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- CTA Donasi Banner -->
                        <div class="mt-10 bg-primary-50 rounded-xl p-6 text-center">
                            <h4 class="font-bold text-primary-900 mb-2">Salurkan Kebaikan</h4>
                            <p class="text-sm text-primary-700 mb-4">Mari bergabung bersama ribuan donatur lainnya untuk mewujudkan senyuman mereka.</p>
                            <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="inline-block w-full px-4 py-2 bg-primary-600 text-white text-sm font-bold rounded-lg hover:bg-primary-700 transition shadow-sm">Lihat Program Donasi</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('json-ld'); ?>
    <?php if (isset($component)) { $__componentOriginal5d274eedfa525aaedd4f1eb40b10d976 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.json-ld','data' => ['data' => [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->meta_description ?: $post->excerpt,
        'image' => $post->image ? asset('uploads/posts/' . $post->image) : asset('frontend/img/logo.webp'),
        'url' => url()->full(),
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'commentCount' => $post->comments->count(),
        'interactionStatistic' => [
            [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/CommentAction',
                'userInteractionCount' => $post->comments->count(),
            ],
            [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/WatchAction',
                'userInteractionCount' => $post->view_count,
            ],
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'MPS Indonesia',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('frontend/img/logo.webp'),
            ],
        ],
    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('json-ld'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->meta_description ?: $post->excerpt,
        'image' => $post->image ? asset('uploads/posts/' . $post->image) : asset('frontend/img/logo.webp'),
        'url' => url()->full(),
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'commentCount' => $post->comments->count(),
        'interactionStatistic' => [
            [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/CommentAction',
                'userInteractionCount' => $post->comments->count(),
            ],
            [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/WatchAction',
                'userInteractionCount' => $post->view_count,
            ],
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'MPS Indonesia',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('frontend/img/logo.webp'),
            ],
        ],
    ])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976)): ?>
<?php $attributes = $__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976; ?>
<?php unset($__attributesOriginal5d274eedfa525aaedd4f1eb40b10d976); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d274eedfa525aaedd4f1eb40b10d976)): ?>
<?php $component = $__componentOriginal5d274eedfa525aaedd4f1eb40b10d976; ?>
<?php unset($__componentOriginal5d274eedfa525aaedd4f1eb40b10d976); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        window.submitCommentSubmit = async function (event) {
            const form = typeof event === 'object' ? event.target : event;
            const textarea = form.querySelector('textarea');
            const body = (textarea ? textarea.value : '').trim();
            if (!body) return;

            const parentId = form.dataset.parentId || null;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalLabel = submitBtn ? submitBtn.innerHTML : '';
            const errorBox = form.querySelector('.comment-error');

            if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = 'Mengirim...'; }
            if (errorBox) { errorBox.classList.add('hidden'); }

            try {
                const res = await fetch(form.dataset.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ body, parent_id: parentId || undefined }),
                });
                const data = await res.json();

                if (!res.ok) {
                    const message = data.message || (data.errors ? Object.values(data.errors)[0] : 'Terjadi kesalahan. Coba lagi.');
                    if (errorBox) { errorBox.textContent = message; errorBox.classList.remove('hidden'); }
                    return;
                }

                if (parentId) {
                    const container = document.getElementById('replies-' + parentId);
                    if (container) container.insertAdjacentHTML('beforeend', data.comment_html);
                } else {
                    const list = document.getElementById('comment-list');
                    const empty = document.getElementById('comment-empty');
                    if (empty) empty.remove();
                    list.insertAdjacentHTML('afterbegin', data.comment_html);
                }

                const count = document.getElementById('comment-count');
                if (count) count.textContent = data.comment_count;
                if (textarea) textarea.value = '';

                return data;
            } catch (e) {
                if (errorBox) { errorBox.textContent = 'Terjadi kesalahan jaringan. Coba lagi.'; errorBox.classList.remove('hidden'); }
            } finally {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalLabel; }
            }
        };

        window.deleteCommentSubmit = async function (btn) {
            if (!confirm('Hapus komentar ini?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const res = await fetch(btn.dataset.deleteUrl, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                });
                const data = await res.json();
                if (!res.ok) { alert(data.message || 'Terjadi kesalahan. Coba lagi.'); return; }

                const commentNode = btn.closest('[id^="comment-"]');
                if (commentNode) commentNode.remove();

                const count = document.getElementById('comment-count');
                if (count) {
                    const current = parseInt(count.textContent, 10);
                    count.textContent = Math.max(0, current - 1);
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan. Coba lagi.');
            }
        };

        document.addEventListener('click', function (e) {
            const toggle = e.target.closest('[data-reply-toggle]');
            if (toggle) {
                const form = document.getElementById(toggle.dataset.replyToggle);
                if (form) form.classList.toggle('hidden');
                return;
            }

            const del = e.target.closest('[data-comment-delete]');
            if (del) {
                e.preventDefault();
                window.deleteCommentSubmit(del);
                return;
            }

            const loadMore = e.target.closest('#load-more-comments');
            if (loadMore) {
                document.querySelectorAll('#comment-list .comment-item[hidden]').forEach(el => { el.hidden = false; });
                loadMore.closest('div').remove();
            }
        });

        document.addEventListener('submit', function (e) {
            const form = e.target.closest('[data-comment-form]');
            if (form) {
                e.preventDefault();
                window.submitCommentSubmit(e);
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/berita/detail.blade.php ENDPATH**/ ?>