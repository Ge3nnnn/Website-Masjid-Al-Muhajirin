@props([
    'activeNav' => null,
])

@php
    $navItems = [
        [
            'key' => 'home',
            'label' => 'Beranda',
            'href' => route('home'),
            'active' => $activeNav ? $activeNav === 'home' : request()->routeIs('home'),
        ],
        [
            'key' => 'profil',
            'label' => 'Profil Masjid',
            'href' => route('profil'),
            'active' => $activeNav ? $activeNav === 'profil' : request()->routeIs('profil*'),
        ],
        [
            'key' => 'fasilitas',
            'label' => 'Fasilitas',
            'href' => route('fasilitas'),
            'active' => $activeNav ? $activeNav === 'fasilitas' : request()->routeIs('fasilitas*'),
        ],
        [
            'key' => 'kegiatan',
            'label' => 'Kegiatan',
            'href' => route('kegiatan'),
            'active' => $activeNav ? $activeNav === 'kegiatan' : request()->routeIs('kegiatan*'),
        ],
        [
            'key' => 'infaq',
            'label' => 'Infaq Masjid',
            'href' => route('infaq'),
            'active' => $activeNav ? $activeNav === 'infaq' : request()->routeIs('infaq*'),
        ],
        [
            'key' => 'laporan',
            'label' => 'Laporan Keuangan',
            'href' => route('laporan'),
            'active' => $activeNav ? $activeNav === 'laporan' : request()->routeIs('laporan*'),
        ],
    ];
@endphp

<header
    class="fixed top-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    {{-- Perbaikan header mobile-first: ruang responsif agar CTA & hamburger tidak terpotong di 320-412px dan menu horizontal aktif mulai tablet landscape (lg: 1024px) --}}
    <div
        class="h-20 w-full max-w-[1280px] mx-auto px-3 min-[375px]:px-margin-mobile lg:px-4 xl:px-margin flex items-center justify-between gap-2 xl:gap-space-md">
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 min-[375px]:gap-space-sm min-h-[44px] shrink-0">
            <x-mosque-logo class="h-7 w-7 min-[360px]:h-8 min-[360px]:w-8 sm:h-9 sm:w-9 shrink-0" />
            <div class="flex flex-col">
                <span
                    class="font-headline-sm text-[0.9375rem] min-[360px]:text-[1.0625rem] sm:text-headline-sm text-primary leading-tight whitespace-nowrap">Al-Muhajirin</span>
                <span
                    class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden sm:inline whitespace-nowrap">Cakung
                    Jakarta Timur</span>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-0.5 xl:gap-space-sm 2xl:gap-space-md" aria-label="Navigasi Utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    data-nav-key="{{ $item['key'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'min-h-[44px] inline-flex items-center px-2 xl:px-space-sm py-space-xs rounded-lg font-label-lg text-[0.8125rem] xl:text-label-lg transition-colors whitespace-nowrap',
                        'bg-primary-container text-on-primary font-bold' => $item['active'],
                        'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-1.5 min-[375px]:gap-space-sm shrink-0">
            <a href="https://wa.me/6281318380167" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Takmir"
                class="hidden md:inline-flex items-center justify-center gap-space-xs min-h-[44px] min-w-[44px] px-3 xl:px-space-md py-space-sm rounded-lg bg-surface-container-high text-primary hover:bg-secondary-container hover:text-on-secondary-container transition-all font-label-md text-label-md whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span class="md:inline lg:sr-only xl:not-sr-only xl:inline">WhatsApp Takmir</span>
            </a>

            <a href="{{ route('infaq') }}"
                class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-2.5 min-[375px]:px-3 xl:px-space-md py-space-sm rounded-lg bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-container hover:text-on-tertiary font-label-lg text-[0.8125rem] xl:text-label-lg transition-all shadow-[0_2px_8px_-2px_rgba(15,81,50,0.08)] whitespace-nowrap">
                {{-- Bungkus ikon agar kelas hidden tidak kalah prioritas dari stylesheet eksternal Material Symbols --}}
                <span class="hidden min-[400px]:inline-flex items-center">
                    <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                </span>
                <span>Infaq Sekarang</span>
            </a>

            <button type="button" id="mobile-menu-toggle" aria-controls="mobile-nav" aria-expanded="false"
                aria-label="Buka menu navigasi"
                class="lg:hidden w-11 h-11 min-w-[44px] min-h-[44px] rounded-lg bg-surface-container-low text-primary hover:bg-surface-container flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[22px]" data-menu-icon>menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" aria-label="Navigasi Seluler"
        class="hidden lg:hidden border-t border-outline-variant/40 bg-surface-container-lowest px-margin-mobile lg:px-margin py-space-md max-h-[calc(100dvh-5rem)] overflow-y-auto shadow-lg">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-space-xs">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    data-nav-key="{{ $item['key'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'min-h-[44px] flex items-center px-space-md py-2.5 rounded-lg font-label-lg text-label-lg transition-colors',
                        'bg-primary-container text-on-primary font-bold' => $item['active'],
                        'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="https://wa.me/6281318380167" target="_blank" rel="noopener noreferrer"
                class="md:hidden mt-space-xs min-h-[44px] flex items-center justify-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-high text-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span>WhatsApp Takmir</span>
            </a>
        </div>
    </nav>
</header>
