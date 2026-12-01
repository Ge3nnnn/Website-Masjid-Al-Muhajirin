@props([
    'activity',
])

<article {{ $attributes->merge(['class' => 'group flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300']) }}>
    {{-- Rasio aspect-video menjaga gambar tetap proporsional di semua ukuran kolom --}}
    <div class="relative aspect-video w-full overflow-hidden bg-surface-container">
        <img src="{{ asset($activity['image']) }}" alt="{{ $activity['alt'] }}" loading="lazy"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        <div class="absolute top-space-sm left-space-sm">
            <span
                class="px-space-sm py-1 rounded-full font-label-sm text-label-sm shadow {{ $activity['badgeClass'] }}">
                {{ $activity['category'] }}
            </span>
        </div>
    </div>

    <div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-xs text-tertiary font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px]">schedule</span>
                <span>{{ $activity['schedule'] }}</span>
            </div>

            <h3 class="font-title-md text-title-md text-on-surface group-hover:text-primary transition-colors">
                {{ $activity['title'] }}
            </h3>

            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                {{ $activity['excerpt'] }}
            </p>
        </div>

        {{-- Perbesar area sentuh tautan lokasi kartu minimal 44px --}}
        <a href="{{ $activity['url'] }}"
            class="min-h-[44px] flex items-center justify-between gap-space-xs py-2 -my-1 text-on-surface-variant hover:text-primary transition-colors">
            <span class="font-label-sm text-label-sm">{{ $activity['location'] }}</span>
            <span
                class="material-symbols-outlined text-primary group-hover:translate-x-1 transition-transform">arrow_right_alt</span>
        </a>
    </div>
</article>