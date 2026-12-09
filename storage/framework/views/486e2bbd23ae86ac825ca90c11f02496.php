<?php $__env->startSection('content'); ?>
    <div class="bg-gray-50 py-12 sm:py-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Success Header -->
                <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-8 text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-white mb-2">Terima Kasih!</h1>
                    <p class="text-amber-100 text-sm">Donasi Anda sedang kami proses</p>
                </div>

                <div class="p-6 sm:p-8">
                    <!-- Status Badge -->
                    <div class="flex justify-center mb-6">
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-bold bg-amber-100 text-amber-700">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.414L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Menunggu Validasi
                        </span>
                    </div>

                    <!-- Donation Details -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 mb-6">
                        <h3 class="text-sm font-bold text-gray-900 mb-4">Detail Donasi</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Order ID</span>
                                <span class="font-medium text-gray-900 font-mono text-xs"><?php echo e($donation->order_id); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Program</span>
                                <span class="font-medium text-gray-900 text-right max-w-[60%] truncate"><?php echo e($donation->campaign->title ?? '-'); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jumlah Donasi</span>
                                <span class="font-bold text-primary-600 text-lg">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->payment_method): ?>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Metode Pembayaran</span>
                                    <span class="font-medium text-gray-900"><?php echo e($donation->payment_method_label); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tanggal</span>
                                <span class="font-medium text-gray-900"><?php echo e($donation->created_at->translatedFormat('d M Y, H:i')); ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->message): ?>
                        <div class="bg-primary-50 rounded-xl p-4 border border-primary-100 mb-6">
                            <p class="text-sm font-medium text-primary-900 mb-1">Pesan Anda:</p>
                            <p class="text-sm text-primary-700 italic">"<?php echo e($donation->message); ?>"</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-200 mb-6">
                        <p class="text-sm text-amber-800">
                            <strong>Catatan:</strong> Tim kami akan memvalidasi donasi Anda dalam 1×24 jam.
                            Donasi Anda akan muncul di daftar donatur setelah terverifikasi oleh admin.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="<?php echo e(route('frontend.campaigns.show', $donation->campaign->slug ?? '')); ?>"
                            class="flex-1 flex items-center justify-center gap-2 px-6 py-3 border border-gray-200 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Program
                        </a>
                        <a href="<?php echo e(route('frontend.campaigns.index')); ?>"
                            class="flex-1 flex items-center justify-center gap-2 px-6 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-700 transition">
                            Lihat Program Lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/donasi/sukses.blade.php ENDPATH**/ ?>