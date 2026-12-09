@extends('frontend.layouts.app')

@section('content')
    <x-auth-card title="Verifikasi Email">
        <p class="text-sm text-gray-600 -mt-4 mb-6 text-center">
            Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email
            <span class="font-semibold text-blue-600">{{ $email }}</span>
            dengan mengeklik link yang baru saja kami kirimkan ke kotak masuk atau
            <span class="font-semibold text-red-600">folder spam</span>.
            Jika Anda tidak menerima email tersebut, kami dengan senang hati akan mengirimkan ulang.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                Link verifikasi baru telah dikirimkan ke
                <span class="text-blue-600">{{ $email }}</span>.
                Silakan cek di kotak masuk atau <span class="text-red-600">folder spam</span>.
            </div>
        @endif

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
            <form method="POST" action="{{ route('verification.send') }}" x-on:submit="
                if (cooldown > 0) { $event.preventDefault(); return; }
                cooldown = 60;
                localStorage.setItem('verify_email_cooldown', Date.now() + 60000);
                const tick = setInterval(() => {
                    cooldown--;
                    if (cooldown <= 0) { clearInterval(tick); cooldown = 0; localStorage.removeItem('verify_email_cooldown'); }
                }, 1000);
            ">
                @csrf

                <div>
                    <x-primary-button x-bind:disabled="cooldown > 0" x-bind:class="cooldown > 0 ? 'opacity-50 cursor-not-allowed' : ''">
                        <span x-show="cooldown === 0">{{ __('Kirim Ulang Email Verifikasi') }}</span>
                        <span x-show="cooldown > 0" x-text="'Kirim ulang dalam ' + cooldown + ' detik'"></span>
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    {{ __('Keluar') }}
                </button>
            </form>
        </div>
    </x-auth-card>
@endsection
