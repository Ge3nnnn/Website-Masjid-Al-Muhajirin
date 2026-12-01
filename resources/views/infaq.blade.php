<x-layouts.app title="Infaq Masjid - Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur">
    <div class="flex flex-col w-full">
        <x-page-banner
            breadcrumb="Infaq Masjid"
            eyebrow="Zakat, Infaq, Shadaqah & Wakaf"
            title="Salurkan Infaq & Wakaf Terbaik Anda"
            description="Bersama memakmurkan rumah Allah, merawat sarana ibadah jamaah sepuh, serta mendukung program santunan yatim dan dhuafa di Cakung Barat."
        >
            <x-slot:aside>
                <a
                    href="{{ route('laporan') }}"
                    class="inline-flex items-center justify-center gap-space-xs min-h-[48px] px-space-lg rounded-lg bg-surface-container-lowest text-primary hover:bg-secondary-fixed hover:text-on-secondary-fixed font-label-lg text-label-lg transition-all shadow-md self-start lg:self-auto"
                >
                    <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                    <span>Lihat Laporan Kas Masjid</span>
                </a>
            </x-slot:aside>
        </x-page-banner>

        <section class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
            {{-- QRIS Dummy Infaq Card --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-md grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
                <div class="lg:col-span-7 flex flex-col gap-space-sm">
                    <div class="flex items-center gap-space-sm flex-wrap">
                        <span class="px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
                            {{ $qrisInfaq['badge'] }}
                        </span>
                        <span class="font-label-md text-label-md text-on-surface-variant font-semibold">{{ $qrisInfaq['statusLabel'] }}</span>
                    </div>

                    <h2 class="font-headline-md text-headline-md text-primary">{{ $qrisInfaq['title'] }}</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">{{ $qrisInfaq['description'] }}</p>

                    <div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
                        @foreach ($qrisInfaq['channels'] as $channel)
                            <span class="px-space-sm py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm">
                                {{ $channel }}
                            </span>
                        @endforeach
                    </div>

                    <div class="pt-space-sm">
                        <a
                            href="https://wa.me/6281318380167?text=Assalamu%27alaikum%2C%20saya%20ingin%20konfirmasi%20infaq%20masjid%20via%20QRIS"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-space-xs min-h-[46px] px-space-lg rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg transition-all shadow-sm"
                        >
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>Konfirmasi Infaq via WhatsApp</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center bg-surface-container-low p-4 sm:p-space-lg rounded-xl">
                    <x-qris-code :merchant-name="$qrisInfaq['merchantName']" :nmid="$qrisInfaq['nmid']" />
                </div>
            </div>

            {{-- Rekening Resmi --}}
            <div class="flex flex-col gap-space-md">
                <div>
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-bold">Saluran Transfer Resmi</span>
                    <h2 class="font-headline-md text-headline-md text-primary mt-1">Nomor Rekening Resmi DKM Al-Muhajirin</h2>
                </div>

                {{-- Grid 1 kolom HP, 2 kolom tablet portrait, 3 kolom tablet landscape & desktop --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                    @foreach ($bankAccounts as $account)
                        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
                            <div class="flex flex-col gap-space-xs">
                                <span class="font-label-sm text-label-sm text-tertiary uppercase tracking-wider font-bold">{{ $account['category'] }}</span>
                                <h3 class="font-title-lg text-title-lg text-primary">{{ $account['bank'] }}</h3>
                                <div class="mt-space-xs p-space-md rounded-lg bg-surface-container-low flex flex-col">
                                    <span class="font-label-sm text-label-sm text-on-surface-variant">Nomor Rekening</span>
                                    <span class="font-headline-sm text-headline-sm text-on-surface tracking-wide tabular-nums break-all">{{ $account['accountNumber'] }}</span>
                                    <span class="font-label-md text-label-md text-secondary mt-1">a.n. {{ $account['accountHolder'] }}</span>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">{{ $account['note'] }}</p>
                            </div>

                            <button
                                type="button"
                                data-copy-text="{{ $account['accountNumber'] }}"
                                class="w-full min-h-[44px] rounded-lg bg-surface-container-high text-primary hover:bg-secondary-container hover:text-on-secondary-container font-label-md text-label-md flex items-center justify-center gap-space-xs transition-colors"
                            >
                                <span class="material-symbols-outlined text-[18px]">content_copy</span>
                                <span data-copy-label>Salin Nomor Rekening</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pillars of Accountability --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                @foreach ($distributionPillars as $pillar)
                    <div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-xs">
                        <div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">{{ $pillar['icon'] }}</span>
                        </div>
                        <h3 class="font-title-md text-title-md text-primary mt-space-xs">{{ $pillar['title'] }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $pillar['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
