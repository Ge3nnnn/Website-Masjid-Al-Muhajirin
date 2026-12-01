@props([
    'merchantName' => "MASJID JAMI' AL-MUHAJIRIN RGTC",
    'nmid' => 'ID102025000001234',
])

@php
    $size = 25;
    $modules = [];

    for ($r = 0; $r < $size; $r++) {
        for ($c = 0; $c < $size; $c++) {
            $inTopLeft = $r < 7 && $c < 7;
            $inTopRight = $r < 7 && $c >= $size - 7;
            $inBottomLeft = $r >= $size - 7 && $c < 7;
            $inSeparator = ($r === 7 && $c <= 7) || ($c === 7 && $r <= 7)
                || ($r === 7 && $c >= $size - 8) || ($c === $size - 8 && $r <= 7)
                || ($r === $size - 8 && $c <= 7) || ($c === 7 && $r >= $size - 8);
            $inAlignment = $r >= 16 && $r <= 20 && $c >= 16 && $c <= 20;
            $inCenterBadge = $r >= 10 && $r <= 14 && $c >= 10 && $c <= 14;

            if ($inTopLeft || $inTopRight || $inBottomLeft) {
                $localR = $r >= $size - 7 ? $r - ($size - 7) : $r;
                $localC = $c >= $size - 7 ? $c - ($size - 7) : $c;
                $isBorder = $localR === 0 || $localR === 6 || $localC === 0 || $localC === 6;
                $isCore = $localR >= 2 && $localR <= 4 && $localC >= 2 && $localC <= 4;
                $modules[$r][$c] = $isBorder || $isCore;
            } elseif ($inSeparator || $inCenterBadge) {
                $modules[$r][$c] = false;
            } elseif ($inAlignment) {
                $localR = $r - 16;
                $localC = $c - 16;
                $isBorder = $localR === 0 || $localR === 4 || $localC === 0 || $localC === 4;
                $isCore = $localR === 2 && $localC === 2;
                $modules[$r][$c] = $isBorder || $isCore;
            } elseif ($r === 6 || $c === 6) {
                $modules[$r][$c] = ($r + $c) % 2 === 0;
            } else {
                $hash = ($r * 31 + $c * 17 + $r * $c * 7) % 11;
                $modules[$r][$c] = in_array($hash, [0, 2, 3, 5, 7, 9], true);
            }
        }
    }
@endphp

{{-- Ukuran QRIS responsif agar tetap muat di 320px tanpa overflow --}}
<div {{ $attributes->merge(['class' => 'inline-flex flex-col items-center max-w-full rounded-xl bg-surface-container-lowest p-4 sm:p-space-md border border-outline-variant/60 shadow-sm']) }}>
    <div class="w-full flex items-center justify-between gap-space-xs pb-space-xs mb-space-xs border-b border-outline-variant/40">
        <span class="font-label-sm text-label-sm font-bold tracking-wider uppercase text-primary">QRIS</span>
        <span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">
            Dummy
        </span>
    </div>

    <div class="relative p-2 bg-surface-container-lowest rounded-lg w-full max-w-[11rem]">
        <svg
            viewBox="0 0 {{ $size }} {{ $size }}"
            class="w-full h-auto aspect-square"
            role="img"
            aria-label="Kode QR Dummy Infaq {{ $merchantName }}"
        >
            <rect width="{{ $size }}" height="{{ $size }}" fill="#FFFFFF" />
            @for ($r = 0; $r < $size; $r++)
                @for ($c = 0; $c < $size; $c++)
                    @if ($modules[$r][$c])
                        <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#121C2A" />
                    @endif
                @endfor
            @endfor
            <rect x="10.2" y="10.2" width="4.6" height="4.6" rx="0.9" fill="#003820" />
            <path d="M12.5 11.1C12 11.8 11.1 12.4 10.9 13.5H14.1C13.9 12.4 13 11.8 12.5 11.1Z" fill="#CEA62B" />
            <rect x="11.1" y="13.7" width="2.8" height="0.4" rx="0.2" fill="#FFFFFF" />
        </svg>
    </div>

    <div class="mt-space-xs text-center">
        <span class="block font-label-md text-label-md font-bold text-on-surface leading-tight">{{ $merchantName }}</span>
        <span class="block font-label-sm text-label-sm text-on-surface-variant mt-0.5">NMID: {{ $nmid }}</span>
    </div>
</div>
