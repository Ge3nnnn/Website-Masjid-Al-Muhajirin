@props([
    'name',
    'time',
    'iqamah',
    'icon',
    'isActive' => false,
])

@if ($isActive)
    <div {{ $attributes->merge(['class' => 'relative flex flex-col p-3 sm:p-space-md rounded-lg bg-secondary text-on-secondary shadow-lg overflow-hidden group']) }}>
        <div class="absolute -top-6 -right-6 w-20 h-20 rounded-full bg-secondary-container/20 blur-md pointer-events-none"></div>
        <div class="flex items-center justify-between gap-1 text-secondary-fixed">
            <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">{{ $name }}</span>
            <span class="material-symbols-outlined material-symbols-filled text-[20px] shrink-0">{{ $icon }}</span>
        </div>
        <span class="font-headline-md text-headline-md text-surface-container-lowest mt-space-xs tabular-nums">{{ $time }}</span>
        <div class="flex items-center justify-between mt-space-xs text-secondary-fixed">
            <span class="font-label-sm text-label-sm">{{ $iqamah }}</span>
            <span class="w-2 h-2 rounded-full bg-tertiary-fixed shrink-0"></span>
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'flex flex-col p-3 sm:p-space-md rounded-lg bg-surface-container-low hover:bg-surface-container transition-all']) }}>
        <div class="flex items-center justify-between gap-1 text-on-surface-variant">
            <span class="font-label-sm text-label-sm uppercase tracking-wider">{{ $name }}</span>
            <span class="material-symbols-outlined text-[18px] shrink-0">{{ $icon }}</span>
        </div>
        <span class="font-headline-md text-headline-md text-on-surface mt-space-xs tabular-nums">{{ $time }}</span>
        <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $iqamah }}</span>
    </div>
@endif
