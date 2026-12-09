@props(['jabatan', 'foto', 'nama', 'all', 'depth' => 0])

@php
    $item = $all[$jabatan] ?? null;
    $f = $item && $item->foto_url ? asset('uploads/' . $item->foto_url) : null;
    $n = $item && $item->nama ? $item->nama : 'Belum diisi';
    $hasChildren = $slot->isNotEmpty();
@endphp

<div class="{{ $depth > 0 ? 'ml-' . min($depth * 4, 12) : '' }}">
    <button
        @if($hasChildren) @click="$dispatch('toggle-{{ Str::slug($jabatan) }}')" @endif
        class="w-full flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-4 py-3 text-left shadow-sm hover:shadow-md transition-all duration-200"
    >
        {{-- Foto --}}
        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
            @if ($f)
                <img src="{{ $f }}" alt="{{ $jabatan }}" width="40" height="40" loading="lazy" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
            @endif
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-primary-700">{{ $jabatan }}</p>
            <p class="text-[10px] text-gray-500 truncate">{{ $n }}</p>
        </div>

        @if ($hasChildren)
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0"
                 x-data="{ open: false }"
                 x-on:toggle-{{ Str::slug($jabatan) }}.window="open = !open"
                 :class="{'rotate-180': open}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        @endif
    </button>

    @if ($hasChildren)
        <div class="mt-1 space-y-1"
             x-data="{ open: false }"
             x-on:toggle-{{ Str::slug($jabatan) }}.window="open = !open"
             x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             style="display: none;">
            {{ $slot }}
        </div>
    @endif
</div>
