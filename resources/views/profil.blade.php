@php
    $tabs = [
        ['id' => 'tab-info', 'icon' => 'mosque', 'label' => 'Info Masjid', 'active' => true],
        ['id' => 'tab-adart', 'icon' => 'gavel', 'label' => 'AD / ART', 'active' => false],
        ['id' => 'tab-asatidz', 'icon' => 'school', 'label' => 'Mubaligh & Asatidz', 'active' => false],
        ['id' => 'tab-struktur', 'icon' => 'account_tree', 'label' => 'Struktur DKM', 'active' => false],
        ['id' => 'tab-program', 'icon' => 'fact_check', 'label' => 'Program Kerja 2024-2025', 'active' => false],
    ];
@endphp

<x-layouts.app title="Profil Masjid - Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur">
    <div class="flex flex-col w-full">
        <x-page-banner
            breadcrumb="Profil Masjid"
            eyebrow="Pusat Ibadah & Dakwah Cakung"
            title="Mengenal Khidmat Masjid Jami' Al-Muhajirin"
            description="Menelusuri sejarah dedikasi, arah perjuangan dakwah, pedoman organisasi, hingga struktur asatidz yang membina keharmonisan umat di RGTC Cakung Barat."
        >
            <x-slot:aside>
                {{-- Grid responsif agar metrik banner tidak berdesakan di 320-390px --}}
                <div class="grid grid-cols-1 min-[420px]:grid-cols-3 gap-3 sm:gap-space-md bg-primary/80 backdrop-blur-sm px-4 sm:px-space-lg py-space-md rounded-xl text-on-primary shadow-sm w-full lg:w-auto">
                    <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-surface-dim uppercase">Tahun Berdiri</span>
                        <span class="font-headline-sm text-headline-sm text-tertiary-fixed">1998</span>
                    </div>
                    <div class="flex flex-col min-[420px]:border-x min-[420px]:border-on-primary-container/30 min-[420px]:px-space-md">
                        <span class="font-label-sm text-label-sm text-surface-dim uppercase">Daya Tampung</span>
                        <span class="font-headline-sm text-headline-sm text-surface-container-lowest">1.200 <span class="text-xs font-normal">Jamaah</span></span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-surface-dim uppercase">Status Lahan</span>
                        <span class="font-title-sm text-title-sm text-tertiary-fixed">Wakaf Sah</span>
                    </div>
                </div>
            </x-slot:aside>
        </x-page-banner>

        {{-- Interactive Sticky Tab Bar --}}
        <section class="sticky top-20 z-40 bg-surface-container-lowest shadow-sm">
            <div class="max-w-[1280px] mx-auto px-margin-mobile lg:px-margin">
                <div class="flex items-center gap-2 overflow-x-auto py-3 snap-x" role="tablist" aria-label="Kategori Profil Masjid">
                    @foreach ($tabs as $tab)
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $tab['active'] ? 'true' : 'false' }}"
                            data-tab-target="{{ $tab['id'] }}"
                            @class([
                                'min-h-[44px] snap-start flex items-center gap-2 px-space-md py-2.5 rounded-lg font-label-lg text-label-lg whitespace-nowrap transition-all duration-200',
                                'bg-primary text-on-primary shadow-sm' => $tab['active'],
                                'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high hover:text-primary' => ! $tab['active'],
                            ])
                        >
                            <span class="material-symbols-outlined text-[20px]">{{ $tab['icon'] }}</span>
                            <span>{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Main Body Content Area --}}
        <div class="max-w-[1280px] mx-auto w-full px-margin-mobile lg:px-margin py-8 lg:py-12">
            {{-- TAB 1: INFO MASJID --}}
            <div class="tab-pane flex flex-col gap-12" id="tab-info" role="tabpanel">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
                    <div class="lg:col-span-5 flex flex-col gap-space-md">
                        <div class="relative aspect-[16/10] rounded-xl overflow-hidden shadow-md group">
                            {{-- Tambah loading="lazy" dan aspect-[16/10] agar proporsional di semua layar --}}
                            <img
                                src="{{ asset('images/profil-fasad.jpg') }}"
                                alt="Tampak depan arsitektur Masjid Jami' Al-Muhajirin RGTC Cakung Barat"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent flex items-end p-6">
                                <div class="text-on-primary">
                                    <span class="font-label-sm text-label-sm text-tertiary-fixed uppercase">Fasad Utama</span>
                                    <p class="font-title-sm text-title-sm font-semibold">Tampak Depan Masjid Jami' Al-Muhajirin RGTC</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[24px]">verified</span>
                            </div>
                            <div>
                                <h2 class="font-title-sm text-title-sm text-primary">Status Kepemilikan Sah</h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Sertifikat Tanah Wakaf Kementerian Agama RI No. W.3/02/09/2005</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-surface-container-lowest p-5 sm:p-6 lg:p-10 rounded-xl shadow-sm flex flex-col justify-between">
                        <div class="flex flex-col gap-space-md">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-tertiary-container"></span>
                                <span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">Kilasan Perjalanan</span>
                            </div>
                            <h2 class="font-headline-md text-headline-md text-primary">Dari Musholla Sederhana Menuju Masjid Jami' Sentral Umat</h2>
                            <div class="space-y-4 font-body-md text-body-md text-on-surface-variant leading-relaxed">
                                <p>
                                    Masjid Jami' Al-Muhajirin bermula pada tahun <strong>1998</strong> atas inisiatif dan swadaya warga muslim Komplek RGTC Cakung Barat. Pada awalnya, bangunan ini berdiri berupa musholla kayu seluas 80 m² yang digunakan untuk sholat berjamaah lima waktu dan pengajian anak-anak sekitar kompleks.
                                </p>
                                <p>
                                    Seiring bertambahnya populasi dan semangat hijrah warga, pada tahun 2011 diresmikan renovasi akbar bertahap menjadi bangunan representatif <strong>2 lantai seluas 950 m²</strong>. Kini, masjid mampu menampung hingga <strong>1.200 jamaah</strong> secara serentak untuk shalat Jum'at, Shalat Ied, dan agenda syiar akbar tingkat kotamadya Jakarta Timur.
                                </p>
                            </div>
                        </div>

                        {{-- Milestone: 1 kolom di HP agar teks tidak terhimpit di 320-360px --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 mt-6 bg-surface-container-low p-4 rounded-lg">
                            <div class="flex flex-col">
                                <span class="font-headline-sm text-headline-sm text-primary">1998</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Pendirian Musholla Perdana</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-headline-sm text-headline-sm text-primary">2011</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Pemugaran Total 2 Lantai</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-headline-sm text-headline-sm text-primary">2024</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Sentra Digitalisasi &amp; Sosial</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Visi & Misi --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
                    <div class="lg:col-span-5 bg-primary text-on-primary p-8 lg:p-10 rounded-xl shadow-md flex flex-col justify-between relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-44 h-44 rounded-full bg-secondary opacity-20 pointer-events-none" aria-hidden="true"></div>
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-container text-tertiary-fixed font-label-sm text-label-sm uppercase mb-4">
                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                <span>Arah Pandang Utama</span>
                            </div>
                            <h3 class="font-headline-sm text-headline-sm text-surface-container-lowest mb-4">Visi Luhur</h3>
                            <blockquote class="font-headline-md font-display italic text-tertiary-fixed leading-snug">
                                "Menjadikan Masjid Jami' Al-Muhajirin sebagai pusat ibadah yang makmur, mandiri, dan mempererat ukhuwah islamiyah berlandaskan Al-Qur'an dan Sunnah."
                            </blockquote>
                        </div>
                        <div class="mt-8 pt-4 flex items-center gap-3 text-surface-dim font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-tertiary-fixed text-[20px]">auto_stories</span>
                            <span>Berlandaskan manhaj wasathiyah (moderat) &amp; rahmatan lil 'alamin.</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex flex-col gap-space-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-primary"></span>
                                <span class="font-headline-sm text-headline-sm text-primary">Empat Pilar Misi</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-high px-2.5 py-1 rounded-md">Implementasi 2024–2027</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            @foreach ($missionPillars as $pillar)
                                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-xs">
                                    <div class="w-10 h-10 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[22px]">{{ $pillar['icon'] }}</span>
                                    </div>
                                    <h4 class="font-title-md text-title-md text-primary mt-2">{{ $pillar['title'] }}</h4>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">{{ $pillar['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Lokasi & Kontak Cepat --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
                    <div class="lg:col-span-7 bg-surface-container-lowest p-5 sm:p-6 rounded-xl shadow-sm flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <div>
                                <h3 class="font-title-lg text-title-lg text-primary">Akses &amp; Lokasi Geografis</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Strategis di tengah Komplek RGTC Cakung Barat, Jakarta Timur</p>
                            </div>
                            <a
                                href="https://www.google.com/maps/search/?api=1&query=Masjid+Al-Muhajirin+RGTC"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="min-h-[44px] inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container-high text-primary font-label-md text-label-md hover:bg-secondary-container transition-colors"
                            >
                                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                <span>Buka Google Maps</span>
                            </a>
                        </div>

                        {{-- Aspect ratio responsif agar peta proporsional di portrait maupun landscape HP --}}
                        <div class="w-full aspect-[4/3] sm:aspect-video max-h-[360px] rounded-xl overflow-hidden shadow-inner relative bg-surface-container">
                            <iframe
                                title="Peta Lokasi Masjid Al-Muhajirin RGTC"
                                src="https://maps.google.com/maps?q=Masjid+Al-Muhajirin+RGTC&t=&z=17&ie=UTF8&iwloc=&output=embed"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen
                            ></iframe>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-on-surface-variant font-body-sm text-body-sm">
                            <div class="flex items-start gap-2 bg-surface-container-low p-3 rounded-lg">
                                <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">train</span>
                                <span><strong>5 Menit</strong> dari Stasiun KRL Klender Baru / Stasiun Cakung.</span>
                            </div>
                            <div class="flex items-start gap-2 bg-surface-container-low p-3 rounded-lg">
                                <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">directions_car</span>
                                <span>Parkir luas tersedia untuk 40 mobil &amp; 150 motor di halaman samping.</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-surface-container-lowest p-6 rounded-xl shadow-sm flex flex-col justify-between gap-6">
                        <div>
                            <h3 class="font-title-lg text-title-lg text-primary mb-2">Pusat Informasi &amp; Kontak</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">Sekretariat DKM melayani jamaah setiap hari pukul 08.00 - 21.00 WIB.</p>

                            <div class="space-y-4">
                                <div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
                                    <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">pin_drop</span>
                                    </div>
                                    <div>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Alamat Sekretariat</span>
                                        <p class="font-title-sm text-title-sm text-on-surface">Komplek RGTC RT 02 / RW 10, Kel. Cakung Barat, Kec. Cakung, Kota Jakarta Timur 13910</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
                                    <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">call</span>
                                    </div>
                                    <div>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Telepon Kantor DKM</span>
                                        <p class="font-title-sm text-title-sm text-on-surface">(021) 460-8921 / 0813-1838-0167</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
                                    <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">email</span>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Surel Korespondensi</span>
                                        <p class="font-title-sm text-title-sm text-on-surface break-all sm:break-normal">sekretariat@almuhajirin-cakung.id</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a
                            href="https://wa.me/6281318380167?text=Assalamu'alaikum%20Pengurus%20Masjid%20Al-Muhajirin"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full min-h-[44px] flex items-center justify-center gap-2 py-3 px-4 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors font-label-lg text-label-lg shadow-sm"
                        >
                            <span class="material-symbols-outlined text-[20px]">chat</span>
                            <span>Hubungi Sekretariat via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- TAB 2: AD / ART --}}
            <div class="tab-pane hidden flex-col gap-8" id="tab-adart" role="tabpanel">
                <div class="bg-surface-container-lowest p-6 lg:p-10 rounded-xl shadow-sm">
                    <div class="max-w-3xl">
                        <span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">Landasan Hukum &amp; Tata Kelola</span>
                        <h2 class="font-headline-md text-headline-md text-primary mt-1">Anggaran Dasar &amp; Anggaran Rumah Tangga (AD/ART)</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-2 leading-relaxed">
                            AD/ART merupakan pedoman hukum tertinggi yang mengatur prinsip kepengurusan, batas wewenang takmir, serta mekanisme pengelolaan amanah umat di Masjid Jami' Al-Muhajirin RGTC Cakung Barat.
                        </p>
                    </div>

                    <div class="mt-8 space-y-4">
                        @foreach ($adArtArticles as $article)
                            <div class="rounded-xl bg-surface-container-low overflow-hidden transition-all duration-200" id="{{ $article['id'] }}">
                                <button
                                    type="button"
                                    data-accordion-toggle="{{ $article['id'] }}"
                                    aria-expanded="false"
                                    class="w-full min-h-[44px] flex items-center justify-between gap-3 p-4 sm:p-5 text-left hover:bg-surface-container-high transition-colors"
                                >
                                    <div class="flex items-center gap-4">
                                        <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm shrink-0">
                                            {{ $article['number'] }}
                                        </span>
                                        <div>
                                            <h3 class="font-title-md text-title-md text-primary font-semibold">{{ $article['title'] }}</h3>
                                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $article['subtitle'] }}</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-primary acc-chevron transition-transform duration-200">expand_more</span>
                                </button>
                                <div class="acc-content hidden p-6 pt-0 font-body-md text-body-md text-on-surface-variant leading-relaxed space-y-3">
                                    <p>{{ $article['summary'] }}</p>
                                    <ul class="list-disc pl-5 space-y-1 text-body-sm">
                                        @foreach ($article['points'] as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 p-6 rounded-xl bg-surface-container-high flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-tertiary-container text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[28px]">picture_as_pdf</span>
                            </div>
                            <div>
                                <h4 class="font-title-md text-title-md text-primary font-semibold">Salinan Resmi Dokumen AD/ART</h4>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Format PDF Dokumen Otentik Pengesahan Notaris (Ukuran 2.4 MB)</p>
                            </div>
                        </div>
                        <a
                            href="https://wa.me/6281318380167?text=Assalamu'alaikum%2C%20mohon%20salinan%20PDF%20AD/ART%20DKM%20Al-Muhajirin"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-surface-container-lowest text-primary hover:bg-tertiary-fixed hover:text-on-tertiary-fixed transition-all font-label-lg text-label-lg shadow-sm"
                        >
                            <span class="material-symbols-outlined text-[20px]">download</span>
                            <span>Minta Salinan Resmi AD/ART</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- TAB 3: MUBALIGH & DEWAN ASATIDZ --}}
            <div class="tab-pane hidden flex-col gap-8" id="tab-asatidz" role="tabpanel">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">Sanad Ilmu &amp; Bimbingan Rohani</span>
                        <h2 class="font-headline-md text-headline-md text-primary mt-1">Dewan Asatidz &amp; Mubaligh Pembina</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Para guru yang membimbing kajian tafsir, syariat fiqih, serta tazkiyatun nafs bagi jamaah.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md self-start md:self-auto">
                        <span class="material-symbols-outlined text-[16px]">event_repeat</span>
                        <span>Kajian Rutin Terjadwal</span>
                    </span>
                </div>

                {{-- Grid 1 kolom HP, 2 kolom tablet portrait, 4 kolom tablet landscape & desktop --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                    @foreach ($asatidz as $ustadz)
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group">
                            <div>
                                {{-- Aspect 4:3 + object-top menjaga bagian kepala potret tidak terpotong --}}
                                <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-container">
                                    <img
                                        src="{{ asset($ustadz['image']) }}"
                                        alt="{{ $ustadz['alt'] }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300"
                                    />
                                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-primary text-tertiary-fixed font-label-sm text-label-sm">
                                        {{ $ustadz['specialty'] }}
                                    </span>
                                </div>
                                <div class="p-5">
                                    <h3 class="font-title-md text-title-md text-primary font-bold">{{ $ustadz['name'] }}</h3>
                                    <p class="font-label-sm text-label-sm text-secondary font-semibold mt-0.5">{{ $ustadz['role'] }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">{{ $ustadz['bio'] }}</p>
                                </div>
                            </div>
                            <div class="p-5 pt-0">
                                <div class="p-3 rounded-lg bg-surface-container-low flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">calendar_month</span>
                                    <div class="flex flex-col">
                                        <span class="font-label-sm text-label-sm text-on-surface font-semibold">{{ $ustadz['scheduleDay'] }}</span>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $ustadz['scheduleTime'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 4: STRUKTUR DKM --}}
            <div class="tab-pane hidden flex-col gap-10" id="tab-struktur" role="tabpanel">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">Amanah &amp; Tata Pamong</span>
                    <h2 class="font-headline-md text-headline-md text-primary mt-1">Struktur Kepengurusan DKM Al-Muhajirin</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Struktur Organisasi Dewan Kemakmuran Masjid Jami' Al-Muhajirin RGTC Cakung Barat</p>
                </div>

                <div class="flex flex-col items-center gap-8 w-full">
                    {{-- Dewan Penasehat / Pembina --}}
                    <div class="w-full max-w-2xl bg-surface-container-low/70 rounded-xl p-5 border border-outline-variant/40 flex flex-col items-center gap-4">
                        <span class="font-label-sm text-label-sm text-tertiary uppercase tracking-wider font-bold">Penasehat / Pembina</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                            @foreach ($dkmStructure['advisors'] as $advisor)
                                <x-dkm-member-card
                                    :initials="$advisor['initials']"
                                    :name="$advisor['name']"
                                    :role="$advisor['role']"
                                    :color="$advisor['color']"
                                />
                            @endforeach
                        </div>
                    </div>

                    {{-- Ketua Umum DKM --}}
                    <div class="flex flex-col items-center w-full max-w-md">
                        <x-dkm-member-card
                            :initials="$dkmStructure['chairperson']['initials']"
                            :name="$dkmStructure['chairperson']['name']"
                            :role="$dkmStructure['chairperson']['role']"
                            :color="$dkmStructure['chairperson']['color']"
                            :featured="true"
                            class="w-full"
                        />
                        <div class="w-0.5 h-8 bg-secondary/50" aria-hidden="true"></div>
                    </div>

                    {{-- Unsur Pimpinan Harian: Sekretaris & Bendahara --}}
                    <div class="w-full max-w-3xl flex flex-col items-center">
                        <div class="hidden md:block w-1/2 h-0.5 bg-secondary/50" aria-hidden="true"></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                            @foreach ($dkmStructure['executives'] as $branch)
                                <div class="flex flex-col items-center">
                                    <div class="hidden md:block w-0.5 h-5 bg-secondary/50" aria-hidden="true"></div>
                                    <x-dkm-member-card
                                        :initials="$branch['lead']['initials']"
                                        :name="$branch['lead']['name']"
                                        :role="$branch['lead']['role']"
                                        :color="$branch['lead']['color']"
                                        class="w-full"
                                    />
                                    <div class="w-0.5 h-5 bg-secondary/50" aria-hidden="true"></div>
                                    <x-dkm-member-card
                                        :initials="$branch['deputy']['initials']"
                                        :name="$branch['deputy']['name']"
                                        :role="$branch['deputy']['role']"
                                        :color="$branch['deputy']['color']"
                                        class="w-full"
                                    />
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="w-0.5 h-6 bg-secondary/50" aria-hidden="true"></div>

                    {{-- Bidang-Bidang & Koordinator --}}
                    <div class="w-full flex flex-col gap-6">
                        <div class="text-center">
                            <span class="px-4 py-1.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md font-bold">
                                Koordinator Bidang &amp; Anggota
                            </span>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">
                            @foreach ($dkmStructure['divisions'] as $division)
                                <div @class([
                                    'bg-surface-container-low/70 rounded-xl p-5 border border-outline-variant/40 flex flex-col items-center gap-4',
                                    'lg:col-span-2' => $division['wide'],
                                ])>
                                    <div class="w-full max-w-xs flex flex-col items-center">
                                        <x-dkm-member-card
                                            :initials="$division['coordinator']['initials']"
                                            :name="$division['coordinator']['name']"
                                            :role="$division['coordinator']['role']"
                                            :color="$division['coordinator']['color']"
                                            :vacant="$division['coordinator']['vacant'] ?? false"
                                            class="w-full"
                                        />
                                        @if (count($division['members']) > 0)
                                            <div class="w-0.5 h-5 bg-secondary/50" aria-hidden="true"></div>
                                        @endif
                                    </div>

                                    @if (count($division['members']) > 0)
                                        {{-- 1 kolom di HP agar nama & peran organisasi tidak terjepit --}}
                                        <div @class([
                                            'grid gap-3 w-full pt-2 border-t-2 border-secondary/35',
                                            'grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5' => count($division['members']) === 5,
                                            'grid-cols-1 sm:grid-cols-2' => count($division['members']) === 2,
                                            'grid-cols-1 max-w-xs mx-auto' => count($division['members']) === 1,
                                        ])>
                                            @foreach ($division['members'] as $member)
                                                <x-dkm-member-card
                                                    :initials="$member['initials']"
                                                    :name="$member['name']"
                                                    :role="$member['role']"
                                                    :color="$member['color']"
                                                />
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 5: PROGRAM KERJA --}}
            <div class="tab-pane hidden flex-col gap-8" id="tab-program" role="tabpanel">
                <div class="bg-surface-container-lowest p-5 sm:p-6 lg:p-10 rounded-xl shadow-sm">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6">
                        <div>
                            <span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">Roadmap Kemakmuran Masjid</span>
                            <h2 class="font-headline-md text-headline-md text-primary mt-1">Program Kerja Strategis 2024 - 2025</h2>
                            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Transparansi komitmen pembangunan fisik, digitalisasi layanan, dan kegiatan sosial jamaah.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
                                <span class="w-2 h-2 rounded-full bg-secondary"></span> Selesai
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
                                <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span> Berjalan
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
                                <span class="w-2 h-2 rounded-full bg-outline"></span> Direncanakan
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($workPrograms as $program)
                            <div class="p-4 sm:p-5 rounded-xl bg-surface-container-low flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-surface-container transition-colors">
                                <div class="flex items-start gap-3 sm:gap-4 min-w-0">
                                    <div class="w-12 h-12 rounded-lg {{ $program['iconBoxClass'] }} flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[24px]">{{ $program['icon'] }}</span>
                                    </div>
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <h3 class="font-title-md text-title-md text-primary font-bold">{{ $program['title'] }}</h3>
                                            <span class="px-2.5 py-0.5 rounded-full {{ $program['badgeClass'] }} font-label-sm text-label-sm font-bold flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $program['dotClass'] }}"></span> {{ $program['status'] }}
                                            </span>
                                        </div>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $program['description'] }}</p>
                                        <div class="flex flex-wrap items-center gap-2 text-label-sm font-label-sm text-on-surface-variant pt-1">
                                            @foreach ($program['meta'] as $metaItem)
                                                @if (! $loop->first)
                                                    <span>•</span>
                                                @endif
                                                <span>{{ $metaItem }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full md:w-48 shrink-0 flex flex-col gap-1.5">
                                    <div class="flex justify-between font-label-sm text-label-sm">
                                        <span class="text-on-surface-variant">{{ $program['progressLabel'] }}</span>
                                        <span class="font-bold {{ $program['progressValueClass'] }}">{{ $program['progressValueText'] }}</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
                                        <div class="h-full {{ $program['progressBarClass'] }} rounded-full" style="width: {{ $program['progressWidth'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
