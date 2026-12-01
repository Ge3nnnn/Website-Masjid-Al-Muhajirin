@props([
    'initials',
    'name' => null,
    'role',
    'color' => 'emerald',
    'featured' => false,
    'vacant' => false,
])

@php
    $avatarBg = match ($color) {
        'teal' => 'bg-[#0f766e]',
        'blue' => 'bg-[#1d4ed8]',
        'purple' => 'bg-[#7b2cbf]',
        'rose' => 'bg-[#9d2553]',
        'amber' => 'bg-[#b56c00]',
        'crimson' => 'bg-[#b9312b]',
        'green' => 'bg-[#14532d]',
        default => 'bg-primary-container',
    };
@endphp

@if ($featured)
    <div {{ $attributes->merge(['class' => 'bg-primary text-on-primary rounded-xl p-space-lg shadow-md flex flex-col items-center text-center gap-2 min-w-0']) }}>
        <div class="w-16 h-16 rounded-full {{ $avatarBg }} text-white border-2 border-tertiary-fixed flex items-center justify-center font-title-lg text-title-lg font-bold shadow-sm shrink-0">
            {{ $initials }}
        </div>
        <h3 class="font-headline-sm text-headline-sm text-surface-container-lowest mt-1 break-words">{{ $name }}</h3>
        <span class="px-3 py-1 rounded-full bg-primary-container text-tertiary-fixed font-label-sm text-label-sm font-semibold leading-snug">
            {{ $role }}
        </span>
    </div>
@else
    <div {{ $attributes->merge([
        'class' => 'bg-surface-container-lowest rounded-xl p-4 shadow-sm border border-outline-variant/40 flex flex-col items-center text-center gap-2 min-w-0',
    ]) }}>
        <div class="w-12 h-12 rounded-full {{ $avatarBg }} text-white flex items-center justify-center font-title-sm text-title-sm font-bold shadow-sm shrink-0">
            {{ $initials }}
        </div>
        @if ($vacant)
            <p class="font-title-sm text-title-sm text-on-surface-variant italic break-words">{{ $name ?? 'Belum Diisi' }}</p>
        @else
            <h4 class="font-title-sm text-title-sm text-on-surface font-bold leading-snug break-words">{{ $name }}</h4>
        @endif
        <span class="px-2.5 py-1 rounded-full bg-secondary-fixed/60 text-on-secondary-fixed font-label-sm text-label-sm font-semibold leading-snug max-w-full">
            {{ $role }}
        </span>
    </div>
@endif
