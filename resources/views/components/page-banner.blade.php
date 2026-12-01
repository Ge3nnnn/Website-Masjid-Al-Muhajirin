@props([
    'breadcrumb',
    'eyebrow',
    'title',
    'description',
])

<section class="relative w-full bg-primary-container text-on-primary overflow-hidden pt-8 pb-12 lg:pb-16 px-margin-mobile lg:px-margin shadow-md">
    <div class="absolute inset-0 opacity-10 pointer-events-none flex items-center justify-center" aria-hidden="true">
        <svg class="w-[800px] h-[800px] text-tertiary-fixed fill-none stroke-current stroke-1" viewBox="0 0 100 100">
            <polygon points="50,5 61,38 95,38 68,58 79,91 50,70 21,91 32,58 5,38 39,38"></polygon>
            <circle cx="50" cy="50" r="45"></circle>
            <circle cx="50" cy="50" r="30"></circle>
            <rect height="50" width="50" x="25" y="25"></rect>
            <rect height="50" transform="rotate(45 50 50)" width="50" x="25" y="25"></rect>
        </svg>
    </div>

    <div class="max-w-[1280px] mx-auto relative z-10 flex flex-col gap-space-sm">
        {{-- Tambah tinggi sentuh minimum 44px pada tautan breadcrumb Beranda --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-label-md text-label-md text-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-tertiary-fixed transition-colors inline-flex items-center gap-1 min-h-[44px] py-2 -my-2">
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-tertiary-fixed font-semibold">{{ $breadcrumb }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md mt-2">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-tertiary-fixed font-label-sm text-label-sm uppercase tracking-wider mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-tertiary-fixed animate-pulse"></span>
                    {{ $eyebrow }}
                </span>
                <h1 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-surface-container-lowest leading-tight">
                    {{ $title }}
                </h1>
                <p class="font-body-md text-body-md text-surface-dim mt-2 leading-relaxed">
                    {{ $description }}
                </p>
            </div>

            @isset($aside)
                {{ $aside }}
            @endisset
        </div>
    </div>
</section>
