<div class="flex items-center gap-3">
    <img src="{{ asset('frontend/img/logo.webp') }}" alt="{{ config('app.name', 'MPS Indonesia Masyarakat Peduli Sesama') }}" {{ $attributes->merge(['class' => 'h-16 w-auto']) }}>
    <div class="flex flex-col justify-center">
        <span class="font-extrabold text-2xl text-gray-900 leading-none tracking-tight mb-1">MPS Indonesia</span>
        <span class="text-xs text-gray-500 font-bold leading-none tracking-wide uppercase">Masyarakat Peduli Sesama</span>
    </div>
</div>