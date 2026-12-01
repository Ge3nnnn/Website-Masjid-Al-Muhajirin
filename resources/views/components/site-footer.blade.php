@php
    $serviceLinks = [
        ['label' => "Tentang & DKM Al-Muhajirin", 'href' => route('profil')],
        ['label' => 'Fasilitas Ruang Utama & Aula', 'href' => route('fasilitas')],
        ['label' => 'Jadwal Kajian & Majelis Taklim', 'href' => route('kegiatan')],
        ['label' => 'Rekening Infaq & Shadaqah', 'href' => route('infaq')],
        ['label' => 'Transparansi Kas Masjid', 'href' => route('laporan')],
    ];
@endphp

<footer id="tentang" class="w-full bg-primary-container text-on-primary scroll-mt-24">
    <div class="h-[3px] w-full bg-tertiary-container"></div>

    <div class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin py-space-xl">
        {{-- Perbaikan grid 2 kolom mulai sm/md & area sentuh minimum 44x44px pada tautan dan ikon sosial --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-xl">
            <div class="flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <div class="p-space-xs bg-surface-container-lowest rounded-lg inline-flex">
                        <x-mosque-logo class="h-8 w-8" />
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline-sm text-headline-sm text-surface-container-lowest leading-tight">Al-Muhajirin</span>
                        <span class="font-label-sm text-label-sm text-on-primary-container">Masjid Jami' Cakung</span>
                    </div>
                </div>

                <p class="font-body-sm text-body-sm text-surface-variant leading-relaxed">
                    Digital sanctuary dan pusat kemaslahatan umat bernapaskan khidmat, inklusif, dan keanggunan peradaban Islam di Cakung Barat.
                </p>

                <div class="flex items-center gap-space-sm pt-space-xs">
                    <a
                        href="https://youtube.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="YouTube Masjid Jami Al-Muhajirin"
                        class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-primary flex items-center justify-center text-tertiary-fixed hover:bg-surface-container-lowest hover:text-primary transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">smart_display</span>
                    </a>
                    <a
                        href="https://instagram.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram Masjid Jami Al-Muhajirin"
                        class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-primary flex items-center justify-center text-tertiary-fixed hover:bg-surface-container-lowest hover:text-primary transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                    </a>
                    <a
                        href="https://wa.me/6281318380167"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp Takmir Masjid Jami Al-Muhajirin"
                        class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-primary flex items-center justify-center text-tertiary-fixed hover:bg-surface-container-lowest hover:text-primary transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">call</span>
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-space-md">
                <span class="font-title-md text-title-md text-tertiary-fixed pb-space-xs border-b border-primary">Alamat &amp; Lokasi</span>
                <div class="flex items-start gap-space-sm text-surface-variant font-body-sm text-body-sm">
                    <span class="material-symbols-outlined text-tertiary-fixed text-[20px] mt-0.5 shrink-0">location_on</span>
                    <span>Komplek RGTC RT 02/ RW 10, Cakung Barat, Cakung, Jakarta Timur 13910</span>
                </div>
                <div class="flex items-center gap-space-sm text-surface-variant font-body-sm text-body-sm">
                    <span class="material-symbols-outlined text-tertiary-fixed text-[20px] shrink-0">schedule</span>
                    <span>Operasional Sholat: 24 Jam Terbuka</span>
                </div>
            </div>

            <div class="flex flex-col gap-space-md">
                <span class="font-title-md text-title-md text-tertiary-fixed pb-space-xs border-b border-primary">Layanan Jamaah</span>
                <div class="flex flex-col gap-1 font-body-sm text-body-sm">
                    @foreach ($serviceLinks as $link)
                        <a
                            href="{{ $link['href'] }}"
                            class="min-h-[44px] inline-flex items-center py-1 text-surface-variant hover:text-tertiary-fixed transition-colors"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-space-md">
                <span class="font-title-md text-title-md text-tertiary-fixed pb-space-xs border-b border-primary">Hubungi Pengurus</span>
                <p class="font-body-sm text-body-sm text-surface-variant">
                    Pertanyaan seputar peminjaman aula, konsultasi keagamaan, atau pendaftaran qurban &amp; zakat:
                </p>
                <a
                    href="https://wa.me/6281318380167"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="min-h-[44px] inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-container hover:text-on-tertiary font-label-lg text-label-lg transition-all"
                >
                    <span class="material-symbols-outlined text-[18px]">forum</span>
                    <span>WhatsApp Pengurus DKM</span>
                </a>
            </div>
        </div>

        <div class="mt-space-xl pt-space-md border-t border-primary flex flex-col md:flex-row items-center justify-between gap-space-sm text-surface-dim font-label-sm text-label-sm">
            <div>© 2024 DKM Masjid Jami' Al-Muhajirin Cakung. Khidmat untuk Umat.</div>
            <div class="flex items-center gap-space-md">
                <span>Cakung Barat, Jakarta Timur</span>
                <span>•</span>
                <span>Amanah &amp; Transparan</span>
            </div>
        </div>
    </div>
</footer>
