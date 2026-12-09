<footer class="bg-secondary-600 text-white pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <!-- Brand & About -->
            <div class="col-span-1">
                <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3 mb-6">
                    <img src="<?php echo e(asset('frontend/img/logo.webp')); ?>" alt="<?php echo e(config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama')); ?>" width="48" height="48" loading="lazy" class="h-12 w-auto bg-white rounded-full p-1 shadow-sm">
                    <div class="flex flex-col justify-center">
                        <span class="font-extrabold text-xl text-white leading-none tracking-tight mb-1">MPS Indonesia</span>
                        <span class="text-[11px] text-primary-200 font-bold leading-none tracking-wide uppercase">Masyarakat Peduli Sesama</span>
                    </div>
                </a>
                <p class="text-white text-sm leading-relaxed mb-4 opacity-80">
                    Menebar kebaikan, berbagi kebahagiaan. Platform donasi dan zakat terpercaya untuk membantu sesama yang membutuhkan.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-span-1">
                <h3 class="font-semibold text-lg mb-4 text-white">Tautan Cepat</h3>
                <ul class="space-y-2">
                    <li><a href="<?php echo e(route('frontend.about')); ?>" class="text-white hover:opacity-100 transition text-sm opacity-80">Tentang Kami</a></li>
                    <li><a href="<?php echo e(route('frontend.campaigns.index')); ?>" class="text-white hover:opacity-100 transition text-sm opacity-80">Program Donasi</a></li>
                    <li><a href="<?php echo e(route('frontend.memberships.create')); ?>" class="text-white hover:opacity-100 transition text-sm opacity-80">Keanggotaan Relawan</a></li>
                    <li><a href="<?php echo e(route('frontend.posts.index')); ?>" class="text-white hover:opacity-100 transition text-sm opacity-80">Berita & Artikel</a></li>
                    <li><a href="<?php echo e(route('frontend.contact')); ?>" class="text-white hover:opacity-100 transition text-sm opacity-80">Kontak Kami</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-span-1 md:col-span-1">
                <h3 class="font-semibold text-lg mb-4 text-white">Hubungi Kami</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <svg class="h-5 w-5 text-white opacity-80 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div class="text-white text-sm opacity-80 flex flex-col gap-2">
                            <span class="font-bold text-white opacity-100">Sekretariat DPP MPSI</span>
                            <span class="leading-relaxed"><strong class="text-xs uppercase tracking-wider block text-primary-200">Kota Tegal:</strong>Jl. Perintis Kemerdekaan gg.20 No.1 Panggung Kota Tegal</span>
                            <span class="leading-relaxed"><strong class="text-xs uppercase tracking-wider block text-primary-200">Kabupaten Tegal:</strong>Jl.Sadewa GG.Tukul RT.25/03 Kaligayam kabupaten Tegal</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white opacity-80 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:mpsi260325@gmail.com" class="text-white text-sm opacity-80 hover:opacity-100 hover:text-white transition break-all">mpsi260325@gmail.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white opacity-80 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <a href="https://wa.me/6281931021135" target="_blank" rel="noopener noreferrer" class="text-white text-sm opacity-80 hover:opacity-100 hover:text-white transition">081931021135</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-primary-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-white text-sm text-center md:text-left opacity-80">
                &copy; <?php echo e(date('Y')); ?> <?php echo e(config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama')); ?>. Hak Cipta Dilindungi.
            </p>
            <!-- Social Media -->
            <div class="flex gap-4">
                <a href="https://www.facebook.com/share/g/1JeMsAg7my/" target="_blank" rel="noopener noreferrer" class="text-white opacity-80 hover:opacity-100 transition">
                    <span class="sr-only">Facebook</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="https://www.instagram.com/mps_indonesiaofficial?igsh=d2FiYWlmdDZxdTdr" target="_blank" rel="noopener noreferrer" class="text-white opacity-80 hover:opacity-100 transition">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="https://www.tiktok.com/@mps.indonesia.official?_r=1&_t=ZS-96UiCtLmwc4" target="_blank" rel="noopener noreferrer" class="text-white opacity-80 hover:opacity-100 transition">
                    <span class="sr-only">TikTok</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.02 1.62 4.17.94.99 2.26 1.57 3.62 1.77v3.78c-1.86-.09-3.61-.83-4.96-2.12-.11.75-.12 1.52-.08 2.28-.02 3.44.02 6.88-.02 10.32-.13 2.19-1.28 4.28-3.26 5.27-2.07 1.09-4.73 1.05-6.73-.12-2.19-1.21-3.48-3.72-3.25-6.22.14-2.61 2.05-4.97 4.63-5.39.88-.16 1.78-.08 2.62.2v3.74c-.75-.24-1.58-.26-2.32.07-1.07.42-1.78 1.54-1.73 2.69.03 1.48 1.35 2.72 2.83 2.62 1.44-.04 2.58-1.28 2.53-2.72V0h.03z"/>
                    </svg>
                </a>
                <a href="https://youtube.com/@mpsindonesiaofficial-o1w?si=s24iSjUUQrmIDKu5" target="_blank" rel="noopener noreferrer" class="text-white opacity-80 hover:opacity-100 transition">
                    <span class="sr-only">YouTube</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M23.498 6.163a3.003 3.003 0 00-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 00-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 002.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.003 3.003 0 002.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/frontend/layouts/partials/footer.blade.php ENDPATH**/ ?>