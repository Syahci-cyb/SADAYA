@props([
    'variant' => 'light', // 'light' (white text, primary border for dark/blue backgrounds), 'dark' (primary text, gray border for light/white backgrounds)
    'label' => ''
])

@php
    $themeClasses = $variant === 'dark' 
        ? 'border-gray-200 bg-white text-primary-600' 
        : 'border-primary-200 bg-primary-700/30 text-white';
    
    $defaultDotColor = $variant === 'dark' ? 'text-primary-600' : 'text-white';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full border ' . $themeClasses]) }}>
    @if ($slot->isEmpty())
        <!-- Default Dot Icon -->
        <svg class="w-2 h-2 {{ $defaultDotColor }} shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="8"></circle>
        </svg>
    @else
        {{ $slot }}
    @endif
    
    <span class="text-[10px] sm:text-xs font-extrabold tracking-widest uppercase leading-none">
        {{ $label }}
    </span>
</div>
