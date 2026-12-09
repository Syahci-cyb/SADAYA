@extends('frontend.layouts.app')

@section('content')
    <x-auth-card title="Konfirmasi Kata Sandi" description="Ini adalah area aman aplikasi. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.">

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Kata Sandi')" />

                <x-password-input id="password" class="block mt-1 w-full"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end mt-4">
                <x-primary-button>
                    {{ __('Konfirmasi') }}
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>
@endsection
