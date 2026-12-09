<?php $__env->startSection('seo-title', 'Daftar Keanggotaan'); ?>
<?php $__env->startSection('seo-description', 'Bergabung menjadi anggota Masyarakat Peduli Sesama Indonesia (MPS Indonesia). Daftar sekarang dan jadi bagian dari gerakan kemanusiaan.'); ?>
<?php $__env->startSection('seo-keywords', 'daftar anggota MPS Indonesia, keanggotaan Masyarakat Peduli Sesama, jadi relawan, gabung MPS Indonesia'); ?>
<?php $__env->startSection('seo-url', 'https://masyarakatpeduli.com/keanggotaan/daftar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
                 x-data="{
                    step: 1,
                    hasBusiness: '<?php echo e(old('has_business', 'Tidak')); ?>',
                    mpsiMembershipType: '<?php echo e(old('mpsi_membership_type.0', '')); ?>',
                    readyToBoard: '<?php echo e(old('ready_to_be_board', '')); ?>',
                    readyToCommittee: '<?php echo e(old('ready_to_be_committee', '')); ?>',
                    otherOrg: <?php echo e(old('organizational_history.other') ? 'true' : 'false'); ?>,
                    otherSkill: <?php echo e(old('skills.other') ? 'true' : 'false'); ?>,
                    otherAssistance: <?php echo e(old('social_assistance.other') ? 'true' : 'false'); ?>,
                    otherPromotion: <?php echo e(old('business_promotions.other') ? 'true' : 'false'); ?>,
                    otherLegality: <?php echo e(old('business_legalities.other') ? 'true' : 'false'); ?>,
                    otherDonation: <?php echo e(old('monthly_donation_amount.other') ? 'true' : 'false'); ?>,
                    otherSaving: <?php echo e(old('mpsi_savings_program.other') ? 'true' : 'false'); ?>,

                    isMemberTypeChecked() {
                        return typeof this.mpsiMembershipType === 'string' && this.mpsiMembershipType.includes('ANGGOTA MEMBER');
                    }
                 }"
                 x-init="$watch('step', (val) => {
                     if (window.saveMpsiDraft) window.saveMpsiDraft();
                     if (val === 6 && window.resizeMpsiCanvas) {
                         setTimeout(() => window.resizeMpsiCanvas(), 50);
                     }
                 })">

                <!-- Header -->
                <div class="bg-gradient-to-r from-primary-600 to-primary-800 px-6 py-8 text-white text-center relative overflow-hidden">

                    <h2 class="text-2xl sm:text-3xl font-extrabold mb-2 relative z-10">Formulir Pendaftaran Keanggotaan</h2>
                    <p class="text-primary-100 text-sm sm:text-base relative z-10">Masyarakat Peduli Sesama (MPS) Indonesia</p>
                </div>

                <!-- Step Stepper -->
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4">
                    <div class="flex items-center justify-between text-xs text-gray-400 uppercase tracking-wider mb-2">
                        <span>Langkah <span x-text="step"></span> dari 6</span>
                        <span x-text="step === 1 ? 'Data Pribadi & Identitas' :
                                   step === 2 ? 'Alamat & Status Keluarga' :
                                   step === 3 ? 'Pendidikan, Pekerjaan & Keahlian' :
                                   step === 4 ? 'Usaha / UMKM' :
                                   step === 5 ? 'Kesehatan & Kontak Darurat' : 'Keanggotaan & Komitmen'"></span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                        <div class="bg-primary-600 h-2 transition-all duration-300" :style="'width: ' + (step * 16.66) + '%'"></div>
                    </div>
                </div>

                <div class="p-6 sm:p-10">
                    <!-- Warning / Error Messages -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-xl text-sm border border-red-200">
                            <div class="font-bold mb-2">Terjadi kesalahan pengisian formulir. Silakan periksa kembali:</div>
                            <ul class="list-disc list-inside space-y-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <li><?php echo e($error); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(route('frontend.memberships.store')); ?>" enctype="multipart/form-data" class="space-y-8" id="membership-form">
                        <?php echo csrf_field(); ?>

                        <!-- ================= LANGKAH 1: DATA PRIBADI ================= -->
                        <div x-show="step === 1" data-step="1" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">I. DATA PRIBADI & IDENTITAS</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Depan <span class="text-red-500">*</span></label>
                                    <input type="text" name="first_name" value="<?php echo e(old('first_name')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama Depan">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Belakang (Jika ada titel dapat diisi)</label>
                                    <input type="text" name="last_name" value="<?php echo e(old('last_name')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama Belakang / Gelar">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Panggilan</label>
                                    <input type="text" name="nickname" value="<?php echo e(old('nickname')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama Panggilan">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                    <input type="text" name="place_of_birth" value="<?php echo e(old('place_of_birth')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kota/Kabupaten Tempat Lahir">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <input type="date" name="dob" value="<?php echo e(old('dob')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Usia</label>
                                    <input type="number" name="age" value="<?php echo e(old('age')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: 23">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                    <select name="religion" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">Pilih Agama</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Khonghucu', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($rel); ?>" <?php echo e(old('religion') === $rel ? 'selected' : ''); ?>><?php echo e($rel); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="gender" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" <?php echo e(old('gender') === 'L' ? 'selected' : ''); ?>>Laki - Laki</option>
                                        <option value="P" <?php echo e(old('gender') === 'P' ? 'selected' : ''); ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status Keanggotaan Personal</label>
                                    <select name="personal_status" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">Pilih Status</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Janda', 'Duda', 'Bersuami/Beristri']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($stat); ?>" <?php echo e(old('personal_status') === $stat ? 'selected' : ''); ?>><?php echo e($stat); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Golongan Darah</label>
                                    <select name="blood_type" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">Pilih Golongan Darah</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['A', 'B', 'AB', 'O', 'Tidak Tahu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blood): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($blood); ?>" <?php echo e(old('blood_type') === $blood ? 'selected' : ''); ?>><?php echo e($blood); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kewarganegaraan <span class="text-red-500">*</span></label>
                                    <select name="citizenship" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">Pilih Kewarganegaraan</option>
                                        <option value="WNI" <?php echo e(old('citizenship', 'WNI') === 'WNI' ? 'selected' : ''); ?>>WNI</option>
                                        <option value="WNA" <?php echo e(old('citizenship') === 'WNA' ? 'selected' : ''); ?>>WNA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                                    <input type="tel" name="phone" value="<?php echo e(old('phone', auth()->user()?->phone_number)); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Format: 08xxxxxxxxxx">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email (Jika tidak ada lewati saja)</label>
                                    <input type="email" name="email" value="<?php echo e(old('email', auth()->user()?->email)); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Email aktif">
                                </div>

                                <div class="sm:col-span-2">
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Media Sosial Yang Dimiliki</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Facebook', 'Instagram', 'Tiktok', 'Youtube', 'Threads']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" name="social_media[]" value="<?php echo e($sm); ?>" <?php echo e(in_array($sm, old('social_media', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($sm); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= LANGKAH 2: ALAMAT & KELUARGA ================= -->
                        <div x-show="step === 2" data-step="2" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">II. ALAMAT DOMISILI &amp; KELUARGA</h3>
                                <p class="text-xs text-gray-500 mb-4">Isi alamat rumah sekarang yang Anda tempati.</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <textarea name="address" rows="3" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama Jalan, Blok, No. Rumah"><?php echo e(old('address')); ?></textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">RT/RW <span class="text-red-500">*</span></label>
                                        <input type="text" name="rt_rw" value="<?php echo e(old('rt_rw')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: RT 03/RW 04">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kelurahan / Desa <span class="text-red-500">*</span></label>
                                        <input type="text" name="village" value="<?php echo e(old('village')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kelurahan/Desa">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                                        <input type="text" name="district" value="<?php echo e(old('district')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kecamatan">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kabupaten / Kota <span class="text-red-500">*</span></label>
                                        <input type="text" name="city" value="<?php echo e(old('city')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kabupaten/Kota">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                                        <input type="text" name="province" value="<?php echo e(old('province')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Provinsi">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Lama Tinggal (Tahun) <span class="text-red-500">*</span></label>
                                        <input type="number" name="residence_duration" value="<?php echo e(old('residence_duration')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Lama tinggal (tahun)">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status Tempat Tinggal <span class="text-red-500">*</span></label>
                                        <select name="residence_status" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih Status Rumah --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Milik Sendiri', 'Kontrak', 'Kos', 'Ikut dengan orangtua/saudara', 'Rumah Dinas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resS): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($resS); ?>" <?php echo e(old('residence_status') === $resS ? 'selected' : ''); ?>><?php echo e($resS); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mt-6">
                                    <h4 class="text-md font-bold text-gray-800 mb-4">Status Keluarga</h4>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status Pernikahan <span class="text-red-500">*</span></label>
                                        <select name="marital_status" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih Status Pernikahan --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Belum Menikah', 'Menikah', 'Cerai Mati', 'Cerai Hidup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($ms); ?>" <?php echo e(old('marital_status') === $ms ? 'selected' : ''); ?>><?php echo e($ms); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Suami/Istri</label>
                                        <input type="text" name="spouse_name" value="<?php echo e(old('spouse_name')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jika ada">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pekerjaan Suami/Istri</label>
                                        <input type="text" name="spouse_occupation" value="<?php echo e(old('spouse_occupation')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jika ada">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Tanggungan Anak</label>
                                        <input type="number" name="children_count" value="<?php echo e(old('children_count')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jumlah anak">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Anggota Keluarga Dalam Satu Rumah</label>
                                        <input type="number" name="family_members_count" value="<?php echo e(old('family_members_count')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jumlah anggota keluarga">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= LANGKAH 3: PENDIDIKAN & PEKERJAAN ================= -->
                        <div x-show="step === 3" data-step="3" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">III. PENDIDIKAN, PEKERJAAN &amp; KEAHLIAN</h3>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                                    <select name="last_education" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">-- Pilih Pendidikan Terakhir --</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['SD/MI', 'SMP/MTs', 'SMA/SMK/MA', 'D3', 'S1', 'S2', 'S3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($edu); ?>" <?php echo e(old('last_education') === $edu ? 'selected' : ''); ?>><?php echo e($edu); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Riwayat Organisasi/Komunitas yang Diikuti <span class="text-red-500">*</span></span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['DPP MPSI', 'DPD/KORWIL MPSI', 'GEMASPI ( Gerakan Wanita MPSI )', 'GAWAPSI ( Gerakan Muda MPSI )']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $org): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" name="organizational_history[]" value="<?php echo e($org); ?>" <?php echo e(in_array($org, old('organizational_history', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($org); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm col-span-1 sm:col-span-2">
                                            <input type="checkbox" @change="otherOrg = $el.checked" :checked="otherOrg" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span>Komunitas/Organisasi Lainnya</span>
                                        </label>
                                    </div>
                                    <div class="mt-2" x-show="otherOrg" x-transition>
                                        <input type="text" name="organizational_history_other" value="<?php echo e(old('organizational_history_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik nama organisasi lainnya...">
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Keahlian / Kompetensi</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Petani/Peternak', 'Olahraga', 'Konten Kreator', 'Pendidikan', 'Public Speaking', 'Teknologi Informasi', 'Administrasi', 'Wirausaha', 'Seni dan Kerajinan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" name="skills[]" value="<?php echo e($skill); ?>" <?php echo e(in_array($skill, old('skills', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($skill); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm col-span-2 sm:col-span-3">
                                            <input type="checkbox" @change="otherSkill = $el.checked" :checked="otherSkill" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span>Lainnya</span>
                                        </label>
                                    </div>
                                    <div class="mt-2" x-show="otherSkill" x-transition>
                                        <input type="text" name="skills_other" value="<?php echo e(old('skills_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik keahlian lainnya...">
                                    </div>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mt-6">
                                    <h4 class="text-md font-bold text-gray-800 mb-4">Pekerjaan &amp; Keuangan</h4>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pekerjaan Utama <span class="text-red-500">*</span></label>
                                        <input type="text" name="occupation" value="<?php echo e(old('occupation')); ?>" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: Guru, Karyawan Swasta, IRT, Petani">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Instansi / Tempat Kerja</label>
                                        <input type="text" name="workplace" value="<?php echo e(old('workplace')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama instansi">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jabatan</label>
                                        <input type="text" name="position" value="<?php echo e(old('position')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jabatan">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Lama Bekerja</label>
                                        <input type="text" name="work_duration" value="<?php echo e(old('work_duration')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: 3 tahun">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Penghasilan Per Bulan</label>
                                        <select name="monthly_income" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih Penghasilan --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['< Rp1.000.000', 'Rp1–3 Juta', 'Rp3–5 Juta', '> Rp5 Juta']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($inc); ?>" <?php echo e(old('monthly_income') === $inc ? 'selected' : ''); ?>><?php echo e($inc); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Tanggungan Keluarga</label>
                                        <input type="number" name="dependents_count" value="<?php echo e(old('dependents_count')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jumlah tanggungan">
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Kepemilikan Kendaraan</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Motor', 'Mobil', 'Sepeda/motor listrik', 'Sepeda gunung/ontel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $veh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" name="vehicles[]" value="<?php echo e($veh); ?>" <?php echo e(in_array($veh, old('vehicles', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($veh); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Bantuan Sosial Pemerintah yang Pernah Diterima</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['PKH', 'KIP', 'BLT (BPNT) / Kartu Sembako (PIP) & KIP Kuliah', 'Tidak Pernah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asst): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" name="social_assistance[]" value="<?php echo e($asst); ?>" <?php echo e(in_array($asst, old('social_assistance', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($asst); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="checkbox" @change="otherAssistance = $el.checked" :checked="otherAssistance" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span>Bansos Lainnya</span>
                                        </label>
                                    </div>
                                    <div class="mt-2" x-show="otherAssistance" x-transition>
                                        <input type="text" name="social_assistance_other" value="<?php echo e(old('social_assistance_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik nama bansos lainnya...">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kondisi Ekonomi <span class="text-red-500">*</span></label>
                                    <select name="economic_condition" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">-- Pilih Kondisi Ekonomi --</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Sangat Mampu', 'Mampu', 'Cukup', 'Tidak Mampu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($ec); ?>" <?php echo e(old('economic_condition') === $ec ? 'selected' : ''); ?>><?php echo e($ec); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ================= LANGKAH 4: USAHA / UMKM ================= -->
                        <div x-show="step === 4" data-step="4" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">IV. USAHA / UMKM</h3>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Apakah Memiliki Usaha/UMKM? <span class="text-red-500">*</span></label>
                                    <select name="has_business" x-model="hasBusiness" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="Tidak">Tidak Memiliki</option>
                                        <option value="Ada">Ada / Memiliki Usaha</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Jika memilih Tidak, lewati bagian ini dengan menekan tombol Selanjutnya.</p>
                                </div>

                                <div x-show="hasBusiness === 'Ada'" class="space-y-4 border-l-4 border-primary-500 pl-4 py-2 mt-4 transition-all duration-300">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Usaha/UMKM</label>
                                            <input type="text" name="business_name" value="<?php echo e(old('business_name')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Nama Usaha">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Usaha</label>
                                            <input type="text" name="business_type" value="<?php echo e(old('business_type')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jenis Usaha">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1">Berapa Lama Usaha Berdiri (Tahun)</label>
                                            <input type="number" name="business_duration" value="<?php echo e(old('business_duration')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: 2">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Karyawan</label>
                                            <input type="number" name="business_employees_count" value="<?php echo e(old('business_employees_count')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Jumlah karyawan">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Tempat Usaha</label>
                                        <textarea name="business_address" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Alamat usaha"><?php echo e(old('business_address')); ?></textarea>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Produk / Jasa yang Dijual</label>
                                        <textarea name="business_products" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Daftar produk/jasa"><?php echo e(old('business_products')); ?></textarea>
                                    </div>

                                    <div>
                                        <span class="block text-sm font-semibold text-gray-700 mb-2">Media Promosi yang Digunakan</span>
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['WhatsApp', 'Facebook', 'Instagram', 'Tiktok', 'Marketplace']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                    <input type="checkbox" name="business_promotions[]" value="<?php echo e($prom); ?>" <?php echo e(in_array($prom, old('business_promotions', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                    <span><?php echo e($prom); ?></span>
                                                </label>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" @change="otherPromotion = $el.checked" :checked="otherPromotion" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span>Lainnya</span>
                                            </label>
                                        </div>
                                        <div class="mt-2" x-show="otherPromotion" x-transition>
                                            <input type="text" name="business_promotions_other" value="<?php echo e(old('business_promotions_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik promosi lainnya...">
                                        </div>
                                    </div>

                                    <div>
                                        <span class="block text-sm font-semibold text-gray-700 mb-2">Legalitas Usaha</span>
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['NIB', 'PIRT', 'Sertifikat Halal', 'Belum Ada']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                    <input type="checkbox" name="business_legalities[]" value="<?php echo e($leg); ?>" <?php echo e(in_array($leg, old('business_legalities', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                    <span><?php echo e($leg); ?></span>
                                                </label>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="checkbox" @change="otherLegality = $el.checked" :checked="otherLegality" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span>Lainnya</span>
                                            </label>
                                        </div>
                                        <div class="mt-2" x-show="otherLegality" x-transition>
                                            <input type="text" name="business_legalities_other" value="<?php echo e(old('business_legalities_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik legalitas lainnya...">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kendala Usaha</label>
                                        <textarea name="business_constraints" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Tuliskan kendala usaha yang sedang dihadapi"><?php echo e(old('business_constraints')); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= LANGKAH 5: KESEHATAN ================= -->
                        <div x-show="step === 5" data-step="5" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">V. KESEHATAN &amp; KONTAK DARURAT</h3>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Riwayat Penyakit (Jika ada)</label>
                                    <textarea name="medical_history" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: Hipertensi, Diabetes. Jika tidak ada, tulis 'Tidak ada'"><?php echo e(old('medical_history')); ?></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Disabilitas (Jika ada)</label>
                                    <textarea name="disability" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Sebutkan jenis disabilitas jika ada"><?php echo e(old('disability')); ?></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Apakah Memiliki BPJS / Asuransi Kesehatan? <span class="text-red-500">*</span></label>
                                    <select name="has_insurance" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <option value="">-- Pilih --</option>
                                        <option value="Ada" <?php echo e(old('has_insurance') === 'Ada' ? 'selected' : ''); ?>>Ada</option>
                                        <option value="Tidak" <?php echo e(old('has_insurance') === 'Tidak' ? 'selected' : ''); ?>>Tidak</option>
                                    </select>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mt-6">
                                    <h4 class="text-md font-bold text-gray-800 mb-4">Kontak Darurat</h4>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kontak Darurat</label>
                                        <input type="text" name="emergency_contact_phone" value="<?php echo e(old('emergency_contact_phone')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kontak keluarga/kerabat terdekat">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hubungan dengan Kontak Darurat</label>
                                        <input type="text" name="emergency_contact_relationship" value="<?php echo e(old('emergency_contact_relationship')); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Contoh: Istri, Suami, Saudara, Anak">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= LANGKAH 6: KEANGGOTAAN & KOMITMEN ================= -->
                        <div x-show="step === 6" data-step="6" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-x-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2 mb-4">VI. KEANGGOTAAN, PARTISIPASI &amp; KOMITMEN</h3>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Pilihan Keanggotaan MPSI <span class="text-red-500">*</span></span>
                                    <div class="space-y-2">
                                        <label class="flex items-start gap-3 bg-gray-50 border border-gray-200 p-3 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="radio" name="mpsi_membership_type[]" required x-model="mpsiMembershipType" value="ANGGOTA MEMBER ( Siap Menjadi Donatur Tetap Min. 10k/bln, Mendapatkan KTA MPSI &amp; Mendapatkan manfaat/benefit di setiap kegiatan MPSI )" class="mt-1 rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <div>
                                                <span class="font-bold">ANGGOTA MEMBER</span>
                                                <p class="text-xs text-gray-500 mt-1">Siap Menjadi Donatur Tetap Min. 10k/bln, Mendapatkan KTA MPSI &amp; Mendapatkan manfaat/benefit di setiap kegiatan MPSI.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 bg-gray-50 border border-gray-200 p-3 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="radio" name="mpsi_membership_type[]" required x-model="mpsiMembershipType" value="ANGGOTA BIASA ( Donatur insidental / bukan donator dan tidak mendapatkan KTA MPSI )" class="mt-1 rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <div>
                                                <span class="font-bold">ANGGOTA BIASA</span>
                                                <p class="text-xs text-gray-500 mt-1">Donatur insidental / bukan donatur dan tidak mendapatkan KTA MPSI.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 bg-gray-50 border border-gray-200 p-3 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="radio" name="mpsi_membership_type[]" required x-model="mpsiMembershipType" value="ANGGOTA SOSMED ( Hanya terdaftar di sosial medianya MPSI )" class="mt-1 rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <div>
                                                <span class="font-bold">ANGGOTA SOSMED</span>
                                                <p class="text-xs text-gray-500 mt-1">Hanya terdaftar di sosial medianya MPSI.</p>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 bg-gray-50 border border-gray-200 p-3 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="radio" name="mpsi_membership_type[]" required x-model="mpsiMembershipType" value="RELAWAN ( Siap menjadi Petugas UPZIS = Unit Pengelola Zakat, Infaq &amp; Sodakoh ) MPSI dan mendapatkan uang transport/hak amil" class="mt-1 rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <div>
                                                <span class="font-bold">RELAWAN</span>
                                                <p class="text-xs text-gray-500 mt-1">Siap menjadi Petugas UPZIS (Unit Pengelola Zakat, Infaq &amp; Sodakoh) MPSI dan mendapatkan uang transport/hak amil.</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Conditional Donatur Tetap Amount -->
                                <div x-show="isMemberTypeChecked()" x-transition class="bg-primary-50/50 border border-primary-100 p-4 rounded-xl space-y-3">
                                    <span class="block text-sm font-semibold text-primary-900">Berapa donasi tetap bulanan yang akan Anda berikan?</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Rp.10.000,-', 'Rp.20.000,-', 'Rp.30.000,-', 'Rp.50.000,-', 'Rp.100.000,-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-white border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-primary-50 text-sm">
                                                <input type="checkbox" name="monthly_donation_amount[]" value="<?php echo e($don); ?>" <?php echo e(in_array($don, old('monthly_donation_amount', [])) ? 'checked' : ''); ?> class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span class="font-medium text-gray-700"><?php echo e($don); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 bg-white border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-primary-50 text-sm col-span-2">
                                            <input type="checkbox" @change="otherDonation = $el.checked" :checked="otherDonation" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span class="text-gray-700 font-medium">Lainnya</span>
                                        </label>
                                    </div>
                                    <div class="mt-2" x-show="otherDonation" x-transition>
                                        <input type="text" name="monthly_donation_amount_other" value="<?php echo e(old('monthly_donation_amount_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik nominal donasi lainnya per bulan...">
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-gray-700 mb-2">Program Tabungan Anggota MPSI</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Tabungan Family Ghatering', 'Tabungan Umroh', 'Tabungan Haji Plus', 'Investasi Modal Usaha Riil MPSI', 'Tidak Ikut Program Menabung']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sav): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                                <input type="radio" name="mpsi_savings_program[]" @change="otherSaving = false" value="<?php echo e($sav); ?>" <?php echo e(in_array($sav, old('mpsi_savings_program', [])) ? 'checked' : ''); ?> class="rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                                <span><?php echo e($sav); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <label class="flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-100 transition text-sm">
                                            <input type="radio" name="mpsi_savings_program[]" @change="otherSaving = $el.checked" :checked="otherSaving" value="Lainnya" class="rounded-full border-gray-300 text-primary-600 focus:ring-primary-500">
                                            <span>Lainnya</span>
                                        </label>
                                    </div>
                                    <div class="mt-2" x-show="otherSaving" x-transition>
                                        <input type="text" name="mpsi_savings_program_other" :required="otherSaving" value="<?php echo e(old('mpsi_savings_program_other')); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500" placeholder="Ketik program tabungan lainnya...">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Program/Kegiatan yang Diharapkan di MPSI</label>
                                    <textarea name="expected_program" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Harapan Anda terhadap program MPSI"><?php echo e(old('expected_program')); ?></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Saran / Masukan untuk Pengembangan MPSI</label>
                                    <textarea name="suggestions" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50" placeholder="Kritik/saran kontruktif"><?php echo e(old('suggestions')); ?></textarea>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-gray-100 pt-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kesediaan Menjadi Pengurus MPSI &amp; Komitmen Siap Aktif</label>
                                        <select name="ready_to_be_board" x-model="readyToBoard" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih --</option>
                                            <option value="Bersedia">Bersedia</option>
                                            <option value="Tidak Bersedia">Tidak Bersedia</option>
                                        </select>
                                    </div>
                                    <div x-show="readyToBoard === 'Bersedia'" x-transition>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Posisi/Jabatan Kepengurusan yang diminati</label>
                                        <select name="board_position_interest" :required="readyToBoard === 'Bersedia'" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih Posisi --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Ketua Umum/Korwil', 'Wakil Ketua', 'Bendahara', 'Sekretaris', 'Ketua Bidang Sosial Kemanusiaan', 'Ketua Bidang Ekonomi', 'Ketua Bidang Pendidikan & Pelatihan', 'Ketua Bidang Keagamaan', 'Ketua Bidang Seni & Olahraga', 'Ketua Bidang Media & Informasi', 'Ketua Bidang Keanggotaan', 'Anggota Bidang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $posB): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($posB); ?>" <?php echo e(old('board_position_interest') === $posB ? 'selected' : ''); ?>><?php echo e($posB); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kesediaan Menjadi Panitia Kegiatan &amp; Komitmen Siap Aktif</label>
                                        <select name="ready_to_be_committee" x-model="readyToCommittee" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih --</option>
                                            <option value="Bersedia">Bersedia</option>
                                            <option value="Tidak Bersedia">Tidak Bersedia</option>
                                        </select>
                                    </div>
                                    <div x-show="readyToCommittee === 'Bersedia'" x-transition>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Posisi/Jabatan Kepanitiaan yang diminati</label>
                                        <select name="committee_position_interest" :required="readyToCommittee === 'Bersedia'" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                            <option value="">-- Pilih Posisi --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Ketua Panitia', 'Wakil Ketua', 'Bendahara', 'Sekretaris', 'Koordinator Seksi', 'Anggota seksi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $posC): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($posC); ?>" <?php echo e(old('committee_position_interest') === $posC ? 'selected' : ''); ?>><?php echo e($posC); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mt-6">
                                    <h4 class="text-md font-bold text-gray-800 mb-4">Upload Foto &amp; Tanda Tangan</h4>
                                </div>

                                <!-- Photo Upload with Preview -->
                                <div class="bg-gray-50 border border-gray-200 p-4 rounded-xl">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Pas Foto 3x4 <span class="text-red-500">*</span></label>
                                    <div class="flex items-center gap-6" x-data="{ photoPreview: null }">
                                        <div class="w-24 h-32 border border-gray-300 bg-gray-200 rounded-lg overflow-hidden flex items-center justify-center relative">
                                            <template x-if="photoPreview">
                                                <img :src="photoPreview" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!photoPreview">
                                                <span class="text-xs text-gray-400 text-center px-2">Foto 3x4</span>
                                            </template>
                                        </div>
                                        <div>
                                            <input type="file" name="photo" id="photo" required accept="image/*"
                                                   @change="
                                                        const file = $event.target.files[0];
                                                        if (file) {
                                                            const reader = new FileReader();
                                                            reader.onload = (e) => { photoPreview = e.target.result; };
                                                            reader.readAsDataURL(file);
                                                        }
                                                   "
                                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 file:cursor-pointer hover:file:bg-primary-100">
                                            <span class="text-xs text-gray-500 mt-2 block">Format JPG/PNG, Maksimal 5MB.</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 8 Statements -->
                                <div class="bg-red-50/50 border border-red-100 p-4 rounded-xl">
                                    <span class="block text-sm font-bold text-red-900 mb-3">PERNYATAAN KEANGGOTAAN (Centang seluruhnya untuk menyetujui) <span class="text-red-500">*</span></span>
                                    <div class="space-y-2 text-sm text-gray-700">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                                            'Seluruh data yang saya isi dalam formulir ini adalah benar dan dapat dipertanggungjawabkan.',
                                            'Bersedia mematuhi aturan, tata tertib, dan kebijakan organisasi MPS INDONESIA.',
                                            'Bersedia menjaga nama baik, kehormatan, dan marwah organisasi.',
                                            'Siap berpartisipasi aktif dalam kegiatan yang diselenggarakan oleh MPS INDONESIA.',
                                            'Tidak akan menggunakan nama organisasi untuk kepentingan pribadi yang merugikan organisasi.',
                                            'Bersedia menerima sanksi organisasi apabila melanggar aturan yang berlaku.',
                                            'Menjunjung tinggi nilai persaudaraan, gotong royong, integritas, dan profesionalisme.',
                                            'Wajib Gabung di Sosmednya MPSI.'
                                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $statement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <label class="flex items-start gap-2.5 cursor-pointer py-1">
                                                <input type="checkbox" name="statement_accepted[]" required value="<?php echo e($statement); ?>" class="mt-0.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                <span><?php echo e($statement); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>

                                <!-- Date and Signature Canvas -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Pernyataan <span class="text-red-500">*</span></label>
                                        <input type="date" name="statement_date" required value="<?php echo e(old('statement_date', date('Y-m-d'))); ?>" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50">
                                        <span class="text-xs text-gray-500 mt-1 block">Tanggal pengisian formulir.</span>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanda Tangan Pendaftar <span class="text-red-500">*</span></label>
                                        <div class="border border-gray-300 rounded-lg bg-gray-50 p-2">
                                            <canvas id="signature-canvas" width="400" height="200" class="border border-dashed border-gray-400 bg-white w-full h-40 rounded cursor-crosshair touch-none"></canvas>
                                            <div class="flex justify-between items-center mt-2">
                                                <button type="button" id="clear-signature" class="px-2 py-1 bg-gray-200 text-gray-700 text-xs font-semibold rounded hover:bg-gray-300 transition">Hapus</button>
                                                <span class="text-[10px] text-gray-400">Gunakan mouse/layar sentuh</span>
                                            </div>
                                            <input type="hidden" name="signature" id="signature-input" value="<?php echo e(old('signature')); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stepper Controls -->
                        <div class="pt-6 border-t border-gray-100 flex justify-between gap-3">
                            <button type="button" x-show="step > 1" @click="step--" class="w-full sm:w-auto px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg text-center hover:bg-gray-50 transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Sebelumnya
                            </button>

                            <!-- Spacing when step is 1 -->
                            <div x-show="step === 1"></div>

                             <button type="button" x-show="step < 6" @click="if (window.validateMpsiStep && window.validateMpsiStep(step)) { step++; }" class="w-full sm:w-auto px-8 py-3 bg-primary-600 text-white font-bold rounded-lg shadow-sm hover:bg-primary-700 transition flex items-center justify-center gap-2 ml-auto">
                                 Selanjutnya
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                             </button>

                            <button type="submit" x-show="step === 6" id="submit-btn" class="w-full sm:w-auto px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow-md transition flex items-center justify-center gap-2 ml-auto">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Kirim Pendaftaran</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('membership-form');
    const canvas = document.getElementById('signature-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const input = document.getElementById('signature-input');
    const clearBtn = document.getElementById('clear-signature');

    let drawing = false;
    let isSubmitting = false;

    // Set line styles
    ctx.strokeStyle = '#1e3a8a'; // Dark blue stroke
    ctx.lineWidth = 3;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    // Setup high DPI canvas scaling to prevent pixelation
    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) return;

        canvas.width = rect.width * 2;
        canvas.height = rect.height * 2;
        ctx.scale(2, 2);

        ctx.strokeStyle = '#1e3a8a';
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        if (input.value) {
            const img = new Image();
            img.onload = function() {
                ctx.drawImage(img, 0, 0, rect.width, rect.height);
            };
            img.src = input.value;
        }
    }

    // Expose resizeCanvas globally to trigger when Step 6 becomes visible
    window.resizeMpsiCanvas = resizeCanvas;

    // Reset submission state on form page load
    localStorage.setItem('mpsi_membership_submitted', 'false');

    // Save draft function
    function saveDraft() {
        if (!form) return;

        const data = {};
        const inputs = form.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            if (input.name === '_token' || input.type === 'file') return;

            if (input.type === 'checkbox') {
                if (!data[input.name]) {
                    data[input.name] = [];
                }
                if (input.checked) {
                    data[input.name].push(input.value);
                }
            } else if (input.type === 'radio') {
                if (input.checked) {
                    data[input.name] = input.value;
                }
            } else {
                data[input.name] = input.value;
            }
        });

        // Also save current Alpine step
        const alpineEl = document.querySelector('[x-data]');
        if (alpineEl) {
            let stepVal = 1;
            if (alpineEl.__x && alpineEl.__x.$data) {
                stepVal = alpineEl.__x.$data.step;
            } else if (typeof Alpine !== 'undefined') {
                const $data = Alpine.$data(alpineEl);
                if ($data) stepVal = $data.step;
            }
            data['_wizard_step'] = stepVal;
        }

        // Add timestamp for expiration check (24 hours TTL)
        data['_timestamp'] = new Date().getTime();

        localStorage.setItem('mpsi_membership_draft', JSON.stringify(data));
    }

    // Expose saveDraft globally to be called by Alpine step watcher
    window.saveMpsiDraft = saveDraft;

    // Restore draft function
    function restoreDraft() {
        const saved = localStorage.getItem('mpsi_membership_draft');
        if (!saved) return;

        try {
            const data = JSON.parse(saved);

            // Check if draft has expired (24 hours TTL)
            const expirationTime = 24 * 60 * 60 * 1000; // 24 hours in milliseconds
            const now = new Date().getTime();
            if (data._timestamp && (now - data._timestamp > expirationTime)) {
                localStorage.removeItem('mpsi_membership_draft');
                return; // Draft expired, load fresh form
            }

            for (const name in data) {
                if (name === '_wizard_step' || name === '_timestamp') continue;

                const value = data[name];
                const inputs = form.querySelectorAll(`[name="${name}"], [name="${name}[]"]`);

                if (inputs.length === 0) continue;

                if (inputs[0].type === 'checkbox') {
                    inputs.forEach(input => {
                        if (Array.isArray(value)) {
                            input.checked = value.includes(input.value);
                        } else {
                            input.checked = (input.value === value);
                        }
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                } else if (inputs[0].type === 'radio') {
                    inputs.forEach(input => {
                        input.checked = (input.value === value);
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                } else {
                    inputs.forEach(input => {
                        input.value = value;
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                }
            }

            // Sync with Alpine
            setTimeout(() => {
                const alpineEl = document.querySelector('[x-data]');
                if (alpineEl) {
                    let $data = null;
                    if (alpineEl.__x && alpineEl.__x.$data) {
                        $data = alpineEl.__x.$data;
                    } else if (typeof Alpine !== 'undefined') {
                        $data = Alpine.$data(alpineEl);
                    }

                    if ($data) {
                        if (data['organizational_history_other']) $data.otherOrg = true;
                        if (data['skills_other']) $data.otherSkill = true;
                        if (data['social_assistance_other']) $data.otherAssistance = true;
                        if (data['business_promotions_other']) $data.otherPromotion = true;
                        if (data['business_legalities_other']) $data.otherLegality = true;
                        if (data['monthly_donation_amount_other']) $data.otherDonation = true;
                        if (data['mpsi_savings_program_other']) $data.otherSaving = true;

                        if (data._wizard_step) {
                            $data.step = parseInt(data._wizard_step);
                        }
                    }
                }
            }, 100);
        } catch (e) {
            console.error('Gagal memulihkan draf formulir:', e);
        }
    }

    // Restore draft immediately
    restoreDraft();

    // Run resize setup
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getMousePos(canvasDom, touchOrClickEvent) {
        const rect = canvasDom.getBoundingClientRect();
        const clientX = touchOrClickEvent.touches ? touchOrClickEvent.touches[0].clientX : touchOrClickEvent.clientX;
        const clientY = touchOrClickEvent.touches ? touchOrClickEvent.touches[0].clientY : touchOrClickEvent.clientY;

        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
    }

    function startDrawing(e) {
        drawing = true;
        const pos = getMousePos(canvas, e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        e.preventDefault();
    }

    function draw(e) {
        if (!drawing) return;
        const pos = getMousePos(canvas, e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        e.preventDefault();
    }

    function stopDrawing() {
        if (!drawing) return;
        drawing = false;
        input.value = canvas.toDataURL();
        saveDraft(); // Save signature draft immediately
    }

    // Mouse events
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseleave', stopDrawing);

    // Touch events
    canvas.addEventListener('touchstart', startDrawing, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', stopDrawing);

    // Clear canvas
    clearBtn.addEventListener('click', function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        input.value = '';
        saveDraft(); // Save empty signature draft
    });

    // If we return back with validation errors, redraw signature if there was one
    if (input.value) {
        const img = new Image();
        img.onload = function() {
            const rect = canvas.getBoundingClientRect();
            ctx.drawImage(img, 0, 0, rect.width, rect.height);
        };
        img.src = input.value;
    }

    // Validation function for steps
    function validateCurrentStep(currentStep) {
        const container = document.querySelector(`[data-step="${currentStep}"]`);
        if (!container) return true;

        // 1. Native HTML5 Required Fields Validation
        const requiredInputs = container.querySelectorAll('[required]');
        for (let i = 0; i < requiredInputs.length; i++) {
            const input = requiredInputs[i];
            if (!input.checkValidity()) {
                input.focus();
                input.reportValidity();
                return false;
            }
        }

        // 2. Custom Validation for Checkbox Groups and Conditionals
        const alpineEl = document.querySelector('[x-data]');
        let $data = null;
        if (alpineEl) {
            if (alpineEl.__x && alpineEl.__x.$data) {
                $data = alpineEl.__x.$data;
            } else if (typeof Alpine !== 'undefined') {
                $data = Alpine.$data(alpineEl);
            }
        }

        if (currentStep === 3) {
            // Validate organizational_history checkbox group (at least one check)
            const checkboxes = Array.from(container.querySelectorAll('input[name="organizational_history[]"]'));
            const otherOrgChecked = $data ? $data.otherOrg : false;
            const anyChecked = checkboxes.some(cb => cb.checked) || otherOrgChecked;

            if (!anyChecked) {
                const firstCb = checkboxes[0];
                if (firstCb) {
                    firstCb.focus();
                    firstCb.setCustomValidity('Pilih minimal satu Riwayat Organisasi/Komunitas.');
                    firstCb.reportValidity();
                    firstCb.setCustomValidity('');
                } else {
                    alert('Pilih minimal satu Riwayat Organisasi/Komunitas.');
                }
                return false;
            }

            if (otherOrgChecked) {
                const otherInput = container.querySelector('input[name="organizational_history_other"]');
                if (otherInput && !otherInput.value.trim()) {
                    otherInput.focus();
                    otherInput.setCustomValidity('Tuliskan nama organisasi lainnya.');
                    otherInput.reportValidity();
                    otherInput.setCustomValidity('');
                    return false;
                }
            }
        }

        if (currentStep === 6) {
            // Validate mpsi_membership_type checkbox group (at least one check)
            const membershipTypeCbs = Array.from(container.querySelectorAll('input[name="mpsi_membership_type[]"]'));
            const anyMembershipChecked = membershipTypeCbs.some(cb => cb.checked);
            if (!anyMembershipChecked) {
                const firstCb = membershipTypeCbs[0];
                if (firstCb) {
                    firstCb.focus();
                    firstCb.setCustomValidity('Pilih minimal satu Pilihan Keanggotaan MPSI.');
                    firstCb.reportValidity();
                    firstCb.setCustomValidity('');
                } else {
                    alert('Pilih minimal satu Pilihan Keanggotaan MPSI.');
                }
                return false;
            }

            // Validate monthly_donation_amount if "ANGGOTA MEMBER" is selected
            const isMember = $data ? $data.isMemberTypeChecked() : false;
            if (isMember) {
                const donationCbs = Array.from(container.querySelectorAll('input[name="monthly_donation_amount[]"]'));
                const otherDonationChecked = $data ? $data.otherDonation : false;
                const anyDonationChecked = donationCbs.some(cb => cb.checked) || otherDonationChecked;
                if (!anyDonationChecked) {
                    alert('Silakan pilih minimal satu nominal donasi bulanan untuk tipe Anggota Member.');
                    return false;
                }
                if (otherDonationChecked) {
                    const otherDonationInput = container.querySelector('input[name="monthly_donation_amount_other"]');
                    if (otherDonationInput && !otherDonationInput.value.trim()) {
                        otherDonationInput.focus();
                        otherDonationInput.setCustomValidity('Tuliskan nominal donasi lainnya.');
                        otherDonationInput.reportValidity();
                        otherDonationInput.setCustomValidity('');
                        return false;
                    }
                }
            }

            // Validate signature hidden input (browser native required ignores hidden inputs)
            const signatureInput = container.querySelector('#signature-input');
            if (signatureInput && !signatureInput.value) {
                alert('Silakan tanda tangani formulir pendaftaran Anda pada kolom yang disediakan.');
                const canvasEl = container.querySelector('#signature-canvas');
                if (canvasEl) canvasEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
        }

        return true;
    }

    // Expose validation function globally
    window.validateMpsiStep = validateCurrentStep;

    // Set isSubmitting to true when the user actually clicks the submit button (double safeguard)
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            isSubmitting = true;
        });
    }

    // Submit handler - Validate all steps before submission
    form.addEventListener('submit', function(e) {
        isSubmitting = true;
        for (let s = 1; s <= 6; s++) {
            if (!validateCurrentStep(s)) {
                e.preventDefault();
                isSubmitting = false; // Reset if validation fails
                // Switch Alpine step to the invalid step
                const alpineEl = document.querySelector('[x-data]');
                if (alpineEl) {
                    let $data = null;
                    if (alpineEl.__x && alpineEl.__x.$data) {
                        $data = alpineEl.__x.$data;
                    } else if (typeof Alpine !== 'undefined') {
                        $data = Alpine.$data(alpineEl);
                    }
                    if ($data) $data.step = s;
                }
                return false;
            }
        }
        // Show loading state immediately in Vanilla JS
        const submitBtn = document.getElementById('submit-btn');
        if (submitBtn) {
            submitBtn.classList.add('pointer-events-none', 'opacity-75');
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mengirim...</span>
            `;
        }

        saveDraft();
        localStorage.setItem('mpsi_membership_submitted', 'true');
    });

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/keanggotaan/daftar.blade.php ENDPATH**/ ?>