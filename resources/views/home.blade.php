<x-layouts.app title="Masjid Jami' Al-Muhajirin Cakung Jakarta Timur">
    <div class="flex flex-col w-full">
        {{-- Top Hero with Bleed & Depth --}}
        <section class="relative w-full -mt-20 pt-24 pb-28 overflow-hidden bg-primary text-on-primary">
            {{-- Atmospheric Visual Layer --}}
            <div
                class="absolute inset-0 bg-cover bg-center mix-blend-overlay opacity-30 transform scale-105 transition-transform duration-1000 ease-out"
                style="background-image: url('{{ asset('images/hero-masjid.jpg') }}')"
                aria-hidden="true"
            ></div>

            {{-- Soft Emerald & Amber Radial Halos --}}
            <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full bg-tertiary-fixed/15 blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative max-w-[1280px] mx-auto px-margin-mobile lg:px-margin pt-10 pb-8 flex flex-col items-start gap-space-lg">
                {{-- Eyebrow Badge --}}
                <div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-surface-container-lowest/15 backdrop-blur-md shadow-sm">
                    <span class="material-symbols-outlined material-symbols-filled text-tertiary-fixed text-[18px]">mosque</span>
                    <span class="font-label-sm text-label-sm text-surface tracking-wider uppercase">Baitullah &amp; Pusat Umat Cakung Barat</span>
                </div>

                {{-- Main Headline Stack --}}
                <div class="flex flex-col gap-space-sm max-w-3xl">
                    <h1 class="font-display text-display-mobile sm:text-display text-surface-container-lowest leading-tight">
                        Selamat Datang di Masjid Jami' Al-Muhajirin
                    </h1>
                    <p class="font-headline-sm text-headline-sm text-primary-fixed-dim font-normal">
                        Pusat Ibadah, Pembinaan Umat, dan Kebersamaan Warga Cakung
                    </p>
                </div>

                {{-- Location Pin --}}
                <div class="flex items-center gap-space-xs text-surface-dim font-body-md text-body-md">
                    <span class="material-symbols-outlined text-tertiary-fixed text-[20px]">location_on</span>
                    <span>Komplek RGTC RT 02/ RW 10, Cakung Barat, Jakarta Timur</span>
                </div>

                {{-- Dual Action Buttons --}}
                <div class="flex flex-wrap items-center gap-space-md pt-space-xs">
                    <a
                        href="{{ route('infaq') }}"
                        class="min-h-[48px] px-space-lg rounded-lg bg-tertiary-container text-on-tertiary font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-xs shadow-md hover:bg-tertiary hover:scale-[1.02] active:scale-[0.98] transition-all"
                    >
                        <span class="material-symbols-outlined material-symbols-filled text-[20px]">volunteer_activism</span>
                        <span>Infaq Sekarang</span>
                    </a>
                    <a
                        href="{{ route('kegiatan') }}"
                        class="min-h-[48px] px-space-lg rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-xs shadow-md hover:bg-surface-tint hover:scale-[1.02] active:scale-[0.98] transition-all"
                    >
                        <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                        <span>Lihat Kegiatan &amp; Kajian</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Interactive Floating Prayer Schedule Widget --}}
        <section class="relative w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin -mt-16 z-20" aria-label="Jadwal Sholat Harian">
            <div class="w-full bg-surface-container-lowest rounded-xl shadow-xl p-4 sm:p-space-lg flex flex-col gap-space-md">
                {{-- Widget Header: Calendar & Dynamic Next Prayer Tracker --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm pb-space-xs">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined text-[22px]">calendar_today</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Kalender Hijriyah &amp; Masehi</span>
                            <span class="font-title-sm text-title-sm text-on-surface">{{ $prayerSchedule['dateLabel'] }}</span>
                        </div>
                    </div>

                    {{-- Dynamic Counter Pill --}}
                    <div class="inline-flex items-center gap-space-sm px-space-md py-1.5 rounded-full bg-secondary-fixed text-on-secondary-fixed shadow-sm self-start md:self-auto">
                        <span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                        <span class="font-label-md text-label-md">
                            Menuju {{ $prayerSchedule['nextPrayerName'] }} :
                            <strong
                                id="prayer-countdown"
                                data-initial-seconds="{{ $prayerSchedule['countdownSeconds'] }}"
                                class="font-bold font-title-sm tabular-nums"
                            >{{ $prayerSchedule['countdownInitial'] }}</strong>
                        </span>
                    </div>
                </div>

                {{-- Prayer Time Grid Cards --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-space-sm">
                    @foreach ($prayerSchedule['prayers'] as $prayer)
                        <x-prayer-card
                            :name="$prayer['name']"
                            :time="$prayer['time']"
                            :iqamah="$prayer['iqamah']"
                            :icon="$prayer['icon']"
                            :is-active="$prayer['isActive']"
                            :class="$prayer['class']"
                        />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Cuplikan 3 Kegiatan Terdekat --}}
        <section id="kegiatan" class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin mt-space-xl flex flex-col gap-space-lg scroll-mt-24">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
                <div class="flex flex-col gap-space-xs max-w-xl">
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">Agenda &amp; Majelis Taklim</span>
                    <h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-primary">Cuplikan Kegiatan Terdekat</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Semarakkan syiar masjid melalui majelis ilmu, tadarus kalamullah, dan gerakan sosial kemanusiaan.
                    </p>
                </div>

                <a
                    href="{{ route('kegiatan') }}"
                    class="min-h-[44px] inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-high text-primary hover:bg-secondary-container hover:text-on-secondary-container font-label-lg text-label-lg transition-all self-start md:self-auto"
                >
                    <span>Lihat Semua Kegiatan</span>
                    <span class="material-symbols-outlined text-[18px]">trending_flat</span>
                </a>
            </div>

            {{-- Grid responsif: 1 kolom HP, 2 kolom tablet portrait, 3 kolom tablet landscape & desktop --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" />
                @endforeach
            </div>
        </section>

        {{-- Ringkasan Saldo Kas Bulan Ini & Program Renovasi --}}
        <section id="keuangan" class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin mt-space-xl mb-space-xl scroll-mt-24">
            <div class="bg-surface-container-low rounded-xl p-4 sm:p-space-lg lg:p-space-xl flex flex-col gap-space-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm pb-space-xs">
                    <div class="flex flex-col gap-space-xs">
                        <div class="flex items-center gap-space-xs text-secondary font-label-sm text-label-sm uppercase tracking-wider font-bold">
                            <span class="material-symbols-outlined text-[18px]">verified_user</span>
                            <span>Prinsip Transparansi &amp; Akuntabilitas</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md-mobile sm:text-headline-md text-primary">Ringkasan Keuangan Kas Masjid</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $financeSummary['periodLabel'] }}</p>
                    </div>

                    <a
                        href="{{ route('laporan') }}"
                        class="min-h-[44px] inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-primary shadow-sm hover:bg-secondary-fixed hover:text-on-secondary-fixed font-label-md text-label-md transition-all self-start md:self-auto"
                    >
                        <span>Lihat Rincian Laporan Keuangan Lengkap</span>
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
                    {{-- Quick Stat Pills (7 cols) --}}
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                        {{-- Saldo Terkini --}}
                        <div class="sm:col-span-3 p-5 sm:p-space-lg rounded-xl bg-primary text-on-primary shadow-md flex flex-col justify-between gap-space-md relative overflow-hidden">
                            <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-secondary/30 blur-2xl pointer-events-none" aria-hidden="true"></div>
                            <div class="flex items-center justify-between text-primary-fixed-dim">
                                <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Total Saldo Kas Terkini</span>
                                <span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-display text-display-mobile sm:text-display text-surface-container-lowest leading-none tabular-nums">{{ $financeSummary['balance'] }}</span>
                                <span class="font-body-sm text-body-sm text-primary-fixed-dim mt-space-xs">{{ $financeSummary['balanceNote'] }}</span>
                            </div>
                            <div class="flex items-center gap-space-xs text-tertiary-fixed font-label-sm text-label-sm">
                                <span class="material-symbols-outlined text-[16px]">schedule</span>
                                <span>{{ $financeSummary['updatedAt'] }}</span>
                            </div>
                        </div>

                        @foreach ($financeSummary['metrics'] as $metric)
                            <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-xs">
                                <div class="flex items-center justify-between {{ $metric['headerClass'] }}">
                                    <span class="font-label-sm text-label-sm uppercase tracking-wider">{{ $metric['label'] }}</span>
                                    <span class="material-symbols-outlined text-[20px]">{{ $metric['icon'] }}</span>
                                </div>
                                <span class="font-headline-sm text-headline-sm {{ $metric['amountClass'] }}">{{ $metric['amount'] }}</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $metric['note'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- QRIS Infaq Card (5 cols) --}}
                    @php($qris = $financeSummary['qrisInfaq'])
                    <div id="infaq-qris" class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col justify-between gap-space-md scroll-mt-24">
                        <div class="flex flex-col gap-space-xs">
                            <div class="flex items-center justify-between gap-space-sm">
                                <span class="px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
                                    {{ $qris['badge'] }}
                                </span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-semibold">{{ $qris['statusLabel'] }}</span>
                            </div>
                            <h3 class="font-title-lg text-title-lg text-on-surface">{{ $qris['title'] }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $qris['description'] }}</p>
                        </div>

                        <div class="flex justify-center bg-surface-container-low p-space-md rounded-lg">
                            <x-qris-code :merchant-name="$qris['merchantName']" :nmid="$qris['nmid']" />
                        </div>

                        <a
                            href="{{ $qris['ctaUrl'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full min-h-[46px] rounded-lg bg-primary text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-xs hover:bg-primary-container transition-all shadow-sm"
                        >
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>{{ $qris['ctaLabel'] }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Community Sanctuary Quote & Interactive Direction Banner --}}
        <section id="kunjungan" class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin mb-space-xl scroll-mt-24">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg items-center">
                <div class="flex flex-col gap-space-md p-space-lg bg-surface-container rounded-xl">
                    <span class="material-symbols-outlined text-primary text-[32px]">format_quote</span>
                    <blockquote class="font-headline-sm text-headline-sm text-primary italic leading-relaxed">
                        "Hanyalah yang memakmurkan masjid-masjid Allah ialah orang-orang yang beriman kepada Allah dan hari kemudian, serta tetap mendirikan shalat, menunaikan zakat dan tidak takut melainkan kepada Allah..."
                    </blockquote>
                    <div class="flex items-center gap-space-sm pt-space-xs">
                        <div class="w-1.5 h-6 rounded-full bg-tertiary"></div>
                        <span class="font-label-lg text-label-lg text-on-surface font-semibold">QS. At-Taubah : 18</span>
                    </div>
                </div>

                <div class="flex flex-col gap-space-md p-space-lg bg-surface-container-lowest rounded-xl shadow-md">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-12 h-12 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed shrink-0">
                            <span class="material-symbols-outlined text-[28px]">explore</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title-md text-title-md text-on-surface">Panduan Arah &amp; Kunjungan</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Akses mudah dari Jalan Raya Bekasi dan Stasiun Klender Baru</span>
                        </div>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Menyediakan fasilitas parkir mobil dan motor luas, pendingin ruangan sentral, lift khusus difabel, serta air minum higienis gratis 24 jam.
                    </p>

                    <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Masjid+Al-Muhajirin+RGTC"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="min-h-[44px] px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-md text-label-md inline-flex items-center gap-space-xs hover:bg-primary transition-all"
                        >
                            <span class="material-symbols-outlined text-[18px]">directions</span>
                            <span>Buka Google Maps</span>
                        </a>
                        <a
                            href="{{ route('fasilitas') }}"
                            class="min-h-[44px] px-space-md py-space-sm rounded-lg bg-surface-container-high text-primary font-label-md text-label-md inline-flex items-center gap-space-xs hover:bg-surface-container-highest transition-all"
                        >
                            <span class="material-symbols-outlined text-[18px]">domain</span>
                            <span>Jelajahi Fasilitas</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
