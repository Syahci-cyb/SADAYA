<?php $__env->startSection('content'); ?>
    <div class="bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="hidden sm:flex text-sm text-gray-500 mb-8">
                <a href="<?php echo e(route('home')); ?>" class="hover:text-primary-600">Beranda</a>
                <span class="mx-2">/</span>
                <a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="hover:text-primary-600">Program Donasi</a>
                <span class="mx-2">/</span>
                <a href="<?php echo e(route('frontend.campaigns.show', $campaign->slug)); ?>" class="hover:text-primary-600 truncate w-32 sm:w-auto"><?php echo e($campaign->title); ?></a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Donasi</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
                <!-- LEFT: Donation Form -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-5">
                            <h1 class="text-xl font-bold text-white">Donasi Sekarang</h1>
                            <p class="text-primary-100 text-sm mt-1">Setiap rupiah Anda sangat berarti</p>
                        </div>

                        <form action="<?php echo e(route('frontend.donations.store', $campaign->slug)); ?>" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8" x-data="donationForm()">
                            <?php echo csrf_field(); ?>

                            <!-- Error Messages -->
                            <div x-show="errorMessage" x-cloak
                                class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                                <p class="font-medium">Terjadi kesalahan:</p>
                                <p x-text="errorMessage"></p>
                            </div>

                            <!-- Amount Selection -->
                            <div class="mb-8">
                                <label class="block text-sm font-bold text-gray-900 mb-3">Pilih Nominal Donasi</label>
                                <div class="grid grid-cols-3 gap-3 mb-4">
                                    <template x-for="preset in presetAmounts" :key="preset">
                                        <button type="button"
                                            @click="selectPreset(preset)"
                                            :class="{ 'ring-2 ring-primary-600 bg-primary-50 border-primary-600 text-primary-700': selectedPreset === preset, 'border-gray-200 text-gray-700 hover:border-primary-300 hover:bg-primary-50/50': selectedPreset !== preset }"
                                            class="py-2.5 sm:py-3 px-1.5 sm:px-2 border rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 focus:outline-none">
                                            <span x-text="formatRupiah(preset)"></span>
                                        </button>
                                    </template>
                                </div>

                                <!-- Custom Amount -->
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-sm pointer-events-none">Rp</span>
                                    <input type="hidden" name="amount" :value="amount">
                                    <input type="text"
                                        x-model="displayAmount"
                                        @input="onAmountInput($event)"
                                        @focus="selectedPreset = null"
                                        placeholder="Atau masukkan nominal lain"
                                        class="w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition placeholder:font-normal placeholder:text-gray-400">
                                </div>
                                <p class="text-xs text-gray-400 mt-2">Minimal donasi Rp 10.000</p>
                            </div>

                            <!-- Donor Info -->
                            <div class="mb-8 space-y-4">
                                <div class="flex flex-col gap-1.5">
                                    <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Informasi Donatur
                                    </h3>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
                                        <p class="text-xs text-gray-500 leading-relaxed">
                                            Silakan lengkapi data berikut, atau <a href="<?php echo e(route('login')); ?>" class="text-primary-600 hover:text-primary-700 font-bold underline">Masuk ke Akun Anda</a>
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div>
                                    <input type="text" name="donor_name" x-model="donorName" placeholder="Nama Lengkap *"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition placeholder:text-gray-400">
                                </div>
                                <div>
                                    <input type="email" name="donor_email" x-model="donorEmail" placeholder="Email (opsional)"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition placeholder:text-gray-400">
                                </div>
                                <div>
                                    <input type="tel" name="donor_phone" x-model="donorPhone" placeholder="No. Telepon *"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition placeholder:text-gray-400">
                                    <p class="text-xs text-gray-400 mt-1">Wajib diisi untuk keperluan verifikasi</p>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-900 mb-2">Pesan / Doa (Opsional)</label>
                                <textarea name="message" x-model="message" rows="3" maxlength="500"
                                    placeholder="Tulis pesan atau doa untuk penerima donasi..."
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition resize-none placeholder:text-gray-400"></textarea>
                                <p class="text-xs text-gray-400 mt-1"><span x-text="message.length"></span>/500 karakter</p>
                            </div>

                            <!-- Anonymous -->
                            <div class="mb-8">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox" name="is_anonymous" x-model="isAnonymous" value="1"
                                        class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500 w-5 h-5">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition">Sembunyikan nama saya (Donasi Anonim)</span>
                                        <p class="text-xs text-gray-500 mt-0.5">Nama Anda tidak akan ditampilkan di daftar donatur</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-8">
                                <label class="block text-sm font-bold text-gray-900 mb-3">Metode Pembayaran</label>
                                <select name="payment_method" x-model="paymentMethod"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 transition bg-white">
                                    <option value="">— Pilih Metode Pembayaran —</option>
                                    <option value="btn_syariah">Bank BTN Syariah / BSN</option>
                                    <option value="jateng_syariah">Bank Jateng Syariah</option>
                                    <option value="bri">Bank BRI</option>
                                    <option value="bsi">Bank Syariah Indonesia (BSI)</option>
                                    <option value="qris">QRIS</option>
                                </select>

                                <!-- Bank Detail Cards -->
                                <div x-show="paymentMethod" x-cloak class="mt-4">

                                    <!-- BTN Syariah -->
                                    <div x-show="paymentMethod === 'btn_syariah'" x-transition
                                        class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                                <img src="<?php echo e(asset('uploads/method_payment/bsn_logo.webp')); ?>" alt="BTN Syariah" width="40" height="40" class="w-10 h-10 object-contain rounded-lg">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">Bank BTN Syariah / BSN</p>
                                                <p class="text-xs text-gray-500">Transfer ke rekening ini</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-lg p-3 flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-500">Nomor Rekening</p>
                                                <p class="text-lg font-bold text-gray-900 font-mono tracking-wide">2003355660</p>
                                            </div>
                                            <button type="button" @click="copyRekening('2003355660', 'btn_syariah')"
                                                class="px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition">
                                                <span x-text="copiedField === 'btn_syariah' ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-2"><strong>Atas nama:</strong> YYS MASYARAKAT PEDULI SESAMA INDONESIA</p>
                                    </div>

                                    <!-- Bank Jateng Syariah -->
                                    <div x-show="paymentMethod === 'jateng_syariah'" x-transition
                                        class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                                <img src="<?php echo e(asset('uploads/method_payment/Bank Jateng Syariah.webp')); ?>" alt="Bank Jateng Syariah" width="40" height="40" class="w-10 h-10 object-contain rounded-lg">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">Bank Jateng Syariah</p>
                                                <p class="text-xs text-gray-500">Transfer ke rekening ini</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-lg p-3 flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-500">Nomor Rekening</p>
                                                <p class="text-lg font-bold text-gray-900 font-mono tracking-wide">6102030902</p>
                                            </div>
                                            <button type="button" @click="copyRekening('6102030902', 'jateng_syariah')"
                                                class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition">
                                                <span x-text="copiedField === 'jateng_syariah' ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-2"><strong>Atas nama:</strong> YAYASAN MPS INDONESIA</p>
                                    </div>

                                    <!-- BRI -->
                                    <div x-show="paymentMethod === 'bri'" x-transition
                                        class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                                <img src="<?php echo e(asset('uploads/method_payment/bank-bri-logo.webp')); ?>" alt="Bank BRI" width="40" height="40" class="w-10 h-10 object-contain rounded-lg">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">Bank BRI</p>
                                                <p class="text-xs text-gray-500">Transfer ke rekening ini</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-lg p-3 flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-500">Nomor Rekening</p>
                                                <p class="text-lg font-bold text-gray-900 font-mono tracking-wide">010101029743536</p>
                                            </div>
                                            <button type="button" @click="copyRekening('010101029743536', 'bri')"
                                                class="px-3 py-1.5 bg-blue-700 text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition">
                                                <span x-text="copiedField === 'bri' ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-2"><strong>Atas nama:</strong> YAYASAN MASYARAKAT PEDULI SESAMA INDONES</p>
                                    </div>

                                    <!-- BSI -->
                                    <div x-show="paymentMethod === 'bsi'" x-transition
                                        class="bg-teal-50 border border-teal-200 rounded-xl p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                                <img src="<?php echo e(asset('uploads/method_payment/BSI.webp')); ?>" alt="Bank BSI" width="40" height="40" class="w-10 h-10 object-contain rounded-lg">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">Bank Syariah Indonesia (BSI)</p>
                                                <p class="text-xs text-gray-500">Transfer ke rekening ini</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-lg p-3 flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-500">Nomor Rekening</p>
                                                <p class="text-lg font-bold text-gray-900 font-mono tracking-wide">7321307412</p>
                                            </div>
                                            <button type="button" @click="copyRekening('7321307412', 'bsi')"
                                                class="px-3 py-1.5 bg-teal-600 text-white text-xs font-bold rounded-lg hover:bg-teal-700 transition">
                                                <span x-text="copiedField === 'bsi' ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-2"><strong>Atas nama:</strong> YAYASAN MPS INDONESIA</p>
                                    </div>

                                    <!-- QRIS -->
                                    <div x-show="paymentMethod === 'qris'" x-transition
                                        class="bg-purple-50 border border-purple-200 rounded-xl p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                                <img src="<?php echo e(asset('uploads/method_payment/QRIS.webp')); ?>" alt="QRIS" width="40" height="40" class="w-10 h-10 object-contain rounded-lg">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">QRIS</p>
                                                <p class="text-xs text-gray-500">Scan kode QR berikut</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-lg p-4 flex flex-col items-center gap-2">
                                            <button type="button" @click="showQrisModal = true"
                                                class="cursor-pointer group relative">
                                                <img src="<?php echo e(asset('uploads/method_payment/qris-mps_thumb.webp')); ?>" alt="QRIS MPS Indonesia" width="224" height="224" loading="lazy"
                                                    class="w-56 h-56 object-contain rounded-lg border border-gray-200 group-hover:border-purple-400 group-hover:shadow-md transition">
                                                <span class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/10 rounded-lg transition">
                                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                                    </svg>
                                                </span>
                                            </button>
                                            <p class="text-xs text-gray-400">Klik gambar untuk memperbesar</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Bukti Transfer -->
                            <div class="mb-8">
                                <label class="block text-sm font-bold text-gray-900 mb-3">Upload Bukti Transfer</label>
                                <div class="relative">
                                    <input type="file" name="bukti_transfer" accept="image/*"
                                        @change="onBuktiChange($event)"
                                        class="hidden" x-ref="buktiInput">
                                    <div @click="$refs.buktiInput.click()"
                                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-primary-400 hover:bg-primary-50/30 transition">
                                        <template x-if="!buktiPreview">
                                            <div>
                                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="text-sm font-medium text-gray-600">Klik untuk upload bukti transfer</p>
                                                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP (maks. 5MB)</p>
                                            </div>
                                        </template>
                                        <template x-if="buktiPreview">
                                            <div>
                                                <img :src="buktiPreview" class="w-40 h-40 object-cover rounded-lg mx-auto mb-2">
                                                <p class="text-xs text-gray-500">Klik untuk ganti foto</p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['bukti_transfer'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                :disabled="isLoading || !isValid()"
                                :class="{ 'opacity-50 cursor-not-allowed': isLoading || !isValid() }"
                                class="w-full flex items-center justify-center gap-2 px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                                <template x-if="isLoading">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                <span x-text="isLoading ? 'Mengirim...' : 'Kirim Donasi'"></span>
                            </button>

                            <!-- Validation Errors -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                                <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                                    <ul class="list-disc list-inside space-y-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <li><?php echo e($error); ?></li>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <!-- QRIS Modal -->
                            <div x-show="showQrisModal" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4"
                                @click.self="showQrisModal = false"
                                @keydown.escape.window="showQrisModal = false">
                                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    @click.stop>
                                    <div class="flex items-center justify-between p-4 border-b border-gray-100">
                                        <h3 class="text-sm font-bold text-gray-900">QRIS MPS Indonesia</h3>
                                        <button type="button" @click="showQrisModal = false"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition">
                                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-6 flex justify-center">
                                         <img src="<?php echo e(asset('uploads/method_payment/qris-mps.webp')); ?>" alt="QRIS MPS Indonesia" width="400" height="400"
                                            class="max-w-full h-auto rounded-lg">
                                    </div>
                                    <div class="px-6 pb-4 text-center">
                                        <p class="text-xs text-gray-400">Scan kode QR ini untuk melakukan pembayaran</p>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- RIGHT: Campaign Summary -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 lg:sticky lg:top-24">
                        <!-- Campaign Image -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->image): ?>
                            <img src="<?php echo e(asset('uploads/' . $campaign->image)); ?>" alt="<?php echo e($campaign->title); ?>" width="400" height="160" loading="lazy"
                                class="w-full h-40 object-cover rounded-xl mb-4">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <h2 class="text-lg font-bold text-gray-900 mb-2"><?php echo e($campaign->title); ?></h2>

                        <div class="flex items-center gap-2 mb-4">
                            <span class="bg-primary-100 text-primary-700 text-xs font-bold px-3 py-1 rounded-full">
                                <?php echo e($campaign->category->name ?? 'Umum'); ?>

                            </span>
                        </div>

                        <!-- Progress -->
                        <div class="mb-4">
                            <p class="text-xl font-extrabold text-primary-600 mb-1">
                                Rp <?php echo e(number_format($campaign->current_amount, 0, ',', '.')); ?>

                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->target_amount > 0): ?>
                                <p class="text-xs text-gray-500">
                                    terkumpul dari target <span class="font-medium text-gray-900">Rp <?php echo e(number_format($campaign->target_amount, 0, ',', '.')); ?></span>
                                </p>
                            <?php else: ?>
                                <p class="text-xs text-gray-500">Target Tidak Terbatas</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php
                                $progressPercentage = 100;
                                if ($campaign->target_amount > 0) {
                                    $progressPercentage = min(($campaign->current_amount / $campaign->target_amount) * 100, 100);
                                }
                            ?>

                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-primary-600 h-2 rounded-full transition-all duration-500"
                                    style="width: <?php echo e($progressPercentage); ?>%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between text-sm font-medium text-gray-900 pt-4 border-t border-gray-100">
                            <div class="flex flex-col">
                                <span><?php echo e($campaign->donations_paid_count ?? 0); ?></span>
                                <span class="text-gray-500 font-normal text-xs">Donatur</span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($campaign->end_date): ?>
                                <div class="flex flex-col text-right">
                                    <?php
                                        $daysLeft = (int) ceil(now()->diffInDays(\Carbon\Carbon::parse($campaign->end_date), false));
                                    ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daysLeft > 0): ?>
                                        <span><?php echo e($daysLeft); ?> Hari</span>
                                        <span class="text-gray-500 font-normal text-xs">Lagi</span>
                                    <?php else: ?>
                                        <span class="text-red-500">Berakhir</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function donationForm() {
        return {
            amount: 0,
            displayAmount: '',
            selectedPreset: null,
            presetAmounts: [10000, 25000, 50000, 100000, 250000, 500000],
            donorName: '',
            donorEmail: '',
            donorPhone: '',
            message: '',
            isAnonymous: false,
            paymentMethod: '',
            buktiPreview: null,
            hasBukti: false,
            copiedField: '',
            showQrisModal: false,
            isLoading: false,
            errorMessage: '',

            selectPreset(amount) {
                this.selectedPreset = amount;
                this.amount = amount;
                this.displayAmount = this.formatNumber(amount);
            },

            onAmountInput(event) {
                this.selectedPreset = null;
                let raw = event.target.value.replace(/\D/g, '');
                this.amount = parseInt(raw) || 0;
                this.displayAmount = raw ? this.formatNumber(parseInt(raw)) : '';
            },

            formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            },

            formatRupiah(num) {
                if (num >= 1000000) {
                    return 'Rp ' + (num / 1000000) + ' Jt';
                }
                return 'Rp ' + this.formatNumber(num);
            },

            onBuktiChange(event) {
                const file = event.target.files[0];
                if (file) {
                    if (file.size > 5 * 1024 * 1024) {
                        this.errorMessage = 'Ukuran file maksimal 5MB.';
                        return;
                    }
                    this.hasBukti = true;
                    this.errorMessage = '';
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.buktiPreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },

            async copyRekening(number, field) {
                try {
                    await navigator.clipboard.writeText(number);
                    this.copiedField = field;
                    setTimeout(() => { this.copiedField = ''; }, 2000);
                } catch {
                    const textarea = document.createElement('textarea');
                    textarea.value = number;
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                    this.copiedField = field;
                    setTimeout(() => { this.copiedField = ''; }, 2000);
                }
            },

            isValid() {
                if (this.amount < 10000) return false;
                if (!this.paymentMethod) return false;

                <?php if(auth()->guard()->guest()): ?>
                if (!this.donorName.trim()) return false;
                <?php endif; ?>

                if (!this.donorPhone.trim()) return false;

                if (!this.hasBukti) return false;

                return true;
            },

            async submitDonation() {
                if (!this.isValid() || this.isLoading) return;
                this.$el.closest('form').submit();
            }
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/donasi/create.blade.php ENDPATH**/ ?>