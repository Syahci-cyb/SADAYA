@extends('frontend.layouts.app')

@section('content')
    <x-auth-card title="Lupa Kata Sandi" description="Silakan masukkan email Anda untuk menerima link reset kata sandi.">

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" x-data="{ cooldown: 0 }" x-init="
            const saved = localStorage.getItem('forgot_password_cooldown');
            if (saved && Date.now() < parseInt(saved)) {
                cooldown = Math.ceil((parseInt(saved) - Date.now()) / 1000);
                const tick = setInterval(() => {
                    cooldown--;
                    if (cooldown <= 0) { clearInterval(tick); cooldown = 0; }
                }, 1000);
            }
        " x-on:submit="
            if (cooldown > 0) { $event.preventDefault(); return; }
            cooldown = 60;
            localStorage.setItem('forgot_password_cooldown', Date.now() + 60000);
        ">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button x-bind:disabled="cooldown > 0" x-bind:class="cooldown > 0 ? 'opacity-50 cursor-not-allowed' : ''">
                    <span x-show="cooldown === 0">{{ __('Kirim Link Reset Kata Sandi') }}</span>
                    <span x-show="cooldown > 0" x-text="'Kirim ulang dalam ' + cooldown + ' detik'"></span>
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>
@endsection
