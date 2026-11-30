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
    <div
        class="h-20 w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin flex items-center justify-between gap-space-md">
        <a href="{{ route('home') }}" class="flex items-center gap-space-sm shrink-0">
            <x-mosque-logo class="h-9 w-9 shrink-0" />
            <div class="flex flex-col">
                <span
                    class="font-headline-sm text-headline-sm text-primary leading-tight whitespace-nowrap">Al-Muhajirin</span>
                <span
                    class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider hidden sm:inline whitespace-nowrap">Cakung
                    Jakarta Timur</span>
            </div>
        </a>

        <nav class="hidden xl:flex items-center gap-space-sm 2xl:gap-space-md" aria-label="Navigasi Utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    data-nav-key="{{ $item['key'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'px-space-sm py-space-xs rounded-lg font-label-lg text-label-lg transition-colors whitespace-nowrap',
                        'bg-primary-container text-on-primary font-bold' => $item['active'],
                        'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-space-sm shrink-0">
            <a href="https://wa.me/6281318380167" target="_blank" rel="noopener noreferrer"
                class="hidden sm:flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-high text-primary hover:bg-secondary-container hover:text-on-secondary-container transition-all font-label-md text-label-md whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span>WhatsApp Takmir</span>
            </a>

            <a href="{{ route('infaq') }}"
                class="flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-container hover:text-on-tertiary font-label-lg text-label-lg transition-all shadow-[0_2px_8px_-2px_rgba(15,81,50,0.08)] whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                <span>Infaq Sekarang</span>
            </a>

            <button type="button" id="mobile-menu-toggle" aria-controls="mobile-nav" aria-expanded="false"
                aria-label="Buka menu navigasi"
                class="xl:hidden w-10 h-10 rounded-lg bg-surface-container-low text-primary hover:bg-surface-container flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[22px]" data-menu-icon>menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" aria-label="Navigasi Seluler"
        class="hidden xl:hidden border-t border-outline-variant/40 bg-surface-container-lowest px-margin-mobile lg:px-margin py-space-md">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-space-xs">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    data-nav-key="{{ $item['key'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'px-space-md py-space-sm rounded-lg font-label-lg text-label-lg transition-colors',
                        'bg-primary-container text-on-primary font-bold' => $item['active'],
                        'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="https://wa.me/6281318380167" target="_blank" rel="noopener noreferrer"
                class="sm:hidden mt-space-xs flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-high text-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span>WhatsApp Takmir</span>
            </a>
        </div>
    </nav>
</header>
