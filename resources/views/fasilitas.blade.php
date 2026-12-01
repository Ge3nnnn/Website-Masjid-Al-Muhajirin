<x-layouts.app title="Fasilitas - Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur">
    <div class="flex flex-col w-full">
        <x-page-banner
            breadcrumb="Fasilitas"
            eyebrow="Sarana Ibadah & Khidmat Umat"
            title="Fasilitas Masjid Jami' Al-Muhajirin"
            description="Dirancang nyaman, bersih, dan inklusif bagi jamaah dari segala usia — mulai dari ruang sholat utama dua lantai, lift difabel, hingga aula serbaguna."
        >
            <x-slot:aside>
                <a
                    href="https://wa.me/6281318380167?text=Assalamu'alaikum%2C%20saya%20ingin%20bertanya%20mengenai%20fasilitas%20atau%20peminjaman%20aula%20masjid"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-space-xs min-h-[48px] px-space-lg rounded-lg bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-container hover:text-on-tertiary font-label-lg text-label-lg transition-all shadow-md self-start lg:self-auto"
                >
                    <span class="material-symbols-outlined text-[20px]">event_available</span>
                    <span>Ajukan Peminjaman Aula</span>
                </a>
            </x-slot:aside>
        </x-page-banner>

        <section class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                @foreach ($facilities as $facility)
                    <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md">
                        <div class="flex flex-col gap-space-sm">
                            {{-- Flex-wrap mencegah badge kapasitas panjang bertabrakan dengan ikon di 320px --}}
                            <div class="flex items-center justify-between flex-wrap gap-space-sm">
                                <div class="w-12 h-12 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[26px]">{{ $facility['icon'] }}</span>
                                </div>
                                <span class="px-space-sm py-1 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm">
                                    {{ $facility['badge'] }} • {{ $facility['capacity'] }}
                                </span>
                            </div>

                            <h2 class="font-title-lg text-title-lg text-primary mt-space-xs">{{ $facility['title'] }}</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">{{ $facility['description'] }}</p>
                        </div>

                        {{-- Gunakan text-body-sm agar daftar fasilitas minimal 16px di HP --}}
                        <ul class="pt-space-sm border-t border-outline-variant/40 flex flex-col gap-space-xs font-body-sm text-body-sm md:font-label-md md:text-label-md text-on-surface-variant">
                            @foreach ($facility['highlights'] as $highlight)
                                <li class="flex items-center gap-space-xs">
                                    <span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div class="bg-surface-container-low rounded-xl p-space-lg lg:p-space-xl flex flex-col gap-space-lg">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
                    <div>
                        <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-bold">Layanan Tambahan Warga</span>
                        <h2 class="font-headline-md text-headline-md text-primary mt-1">Pelayanan Sosial &amp; Sarana Pendukung</h2>
                    </div>
                    <a
                        href="{{ route('profil') }}"
                        class="min-h-[44px] inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-primary hover:bg-secondary-fixed font-label-md text-label-md transition-colors self-start md:self-auto"
                    >
                        <span>Lihat Struktur Pengurus DKM</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>

                {{-- Grid 1 kolom HP, 2 kolom tablet portrait, 3 kolom tablet landscape & desktop --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-md">
                    @foreach ($services as $service)
                        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-sm">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-[22px]">{{ $service['icon'] }}</span>
                            </div>
                            <h3 class="font-title-md text-title-md text-primary">{{ $service['title'] }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $service['detail'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
