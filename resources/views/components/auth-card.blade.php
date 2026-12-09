@props(['title' => null, 'description' => null])

<div class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8 py-12">
    <div class="w-full max-w-5xl bg-white rounded-lg shadow-xl overflow-hidden flex flex-col lg:flex-row border border-gray-100">

        <!-- Left Side: Illustration (Hidden on Mobile, Visible on Laptop/Desktop) -->
        <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden">
            <img src="{{ asset('frontend/img/ilustrasi_login_daftar.webp') }}" alt="Ilustrasi Bersama" width="500" height="500" loading="lazy" class="w-full h-auto object-contain max-w-md relative z-10 hover:scale-105 transition-transform duration-500">
        </div>

        <!-- Right Side: Form Content -->
        <div class="w-full lg:w-1/2 p-6 sm:p-12 flex flex-col justify-center">

            <!-- Title / Logo -->
            <div class="text-center mb-8">
                @if ($title)
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 font-sans">
                        {{ $title }}
                    </h2>
                    @if ($description)
                        <p class="text-sm text-gray-600 mt-2">
                            {{ $description }}
                        </p>
                    @endif
                @else
                    <div class="flex justify-center mb-2">
                        <a href="{{ route('home') }}">
                            <x-application-logo class="h-14 sm:h-16 w-auto" />
                        </a>
                    </div>
                @endif
            </div>

            <!-- The Login / Register Form (Slot) -->
            <div class="w-full max-w-md mx-auto">
                {{ $slot }}
            </div>

        </div>

    </div>
</div>
