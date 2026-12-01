<x-layouts.app title="Laporan Keuangan - Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur">
    <div class="flex flex-col w-full">
        <x-page-banner
            breadcrumb="Laporan Keuangan"
            eyebrow="Prinsip Transparansi & Akuntabilitas"
            title="Laporan Keuangan Kas Masjid"
            description="Catatan pergerakan dana infaq, shadaqah, dan wakaf Masjid Jami' Al-Muhajirin yang dilaporkan secara terbuka kepada jamaah."
        >
            <x-slot:aside>
                <a
                    href="{{ route('infaq') }}"
                    class="inline-flex items-center justify-center gap-space-xs min-h-[48px] px-space-lg rounded-lg bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-container hover:text-on-tertiary font-label-lg text-label-lg transition-all shadow-md self-start lg:self-auto"
                >
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                    <span>Salurkan Infaq Masjid</span>
                </a>
            </x-slot:aside>
        </x-page-banner>

        <section class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
            {{-- Summary KPIs --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <div class="p-5 sm:p-space-lg rounded-xl bg-primary text-on-primary shadow-md flex flex-col justify-between gap-space-xs">
                    <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider font-bold">Total Saldo Kas Terkini</span>
                    <span class="font-headline-md text-headline-md text-surface-container-lowest tabular-nums">{{ $summary['balance'] }}</span>
                    <span class="font-label-sm text-label-sm text-tertiary-fixed">{{ $summary['updatedAt'] }}</span>
                </div>

                <div class="p-5 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-xs">
                    <div class="flex items-center justify-between text-secondary">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Pemasukan</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_downward</span>
                    </div>
                    <span class="font-headline-md text-headline-md text-on-surface tabular-nums">{{ $summary['income'] }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $summary['period'] }}</span>
                </div>

                <div class="p-5 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-xs">
                    <div class="flex items-center justify-between text-error">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Pengeluaran</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_upward</span>
                    </div>
                    <span class="font-headline-md text-headline-md text-on-surface tabular-nums">{{ $summary['expense'] }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Operasional, Listrik, Air &amp; Bisaroh</span>
                </div>

                <div class="p-5 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-xs">
                    <div class="flex items-center justify-between text-primary">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Surplus Bulan Ini</span>
                        <span class="material-symbols-outlined text-[20px]">trending_up</span>
                    </div>
                    <span class="font-headline-md text-headline-md text-primary tabular-nums">{{ $summary['surplus'] }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Alokasi Dana Cadangan</span>
                </div>
            </div>

            {{-- Transaction Ledger --}}
            <div class="bg-surface-container-lowest rounded-xl p-4 sm:p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-md">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                    <div>
                        <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-bold">Mutasi Rekening &amp; Kas Tunai</span>
                        <h2 class="font-headline-md text-headline-md text-primary mt-1">Rincian Transaksi {{ $summary['period'] }}</h2>
                    </div>
                    <span class="px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm self-start sm:self-auto">
                        Diverifikasi Bendahara DKM
                    </span>
                </div>

                {{-- Tampilan kartu khusus HP agar mutasi terbaca utuh tanpa terpotong --}}
                <div class="md:hidden flex flex-col gap-space-sm">
                    @foreach ($transactions as $transaction)
                        <article class="rounded-lg bg-surface-container-low p-4 flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $transaction['date'] }}</span>
                                <span class="px-space-sm py-0.5 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm">
                                    {{ $transaction['category'] }}
                                </span>
                            </div>
                            <p class="font-body-sm text-body-sm font-semibold text-on-surface leading-snug">{{ $transaction['description'] }}</p>
                            <div @class([
                                'font-title-md text-title-md font-bold tabular-nums',
                                'text-secondary' => $transaction['type'] === 'masuk',
                                'text-error' => $transaction['type'] === 'keluar',
                            ])>
                                {{ $transaction['amount'] }}
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Tabel untuk tablet & desktop dengan pembungkus overflow-x-auto --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-outline-variant/60 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                                <th class="py-space-sm pr-space-md">Tanggal</th>
                                <th class="py-space-sm pr-space-md">Uraian Transaksi</th>
                                <th class="py-space-sm pr-space-md">Kategori</th>
                                <th class="py-space-sm text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40 font-body-sm text-body-sm">
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td class="py-space-md pr-space-md whitespace-nowrap text-on-surface-variant">{{ $transaction['date'] }}</td>
                                    <td class="py-space-md pr-space-md font-title-sm text-title-sm text-on-surface">{{ $transaction['description'] }}</td>
                                    <td class="py-space-md pr-space-md whitespace-nowrap">
                                        <span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm">
                                            {{ $transaction['category'] }}
                                        </span>
                                    </td>
                                    <td @class([
                                        'py-space-md text-right font-title-sm text-title-sm whitespace-nowrap tabular-nums',
                                        'text-secondary' => $transaction['type'] === 'masuk',
                                        'text-error' => $transaction['type'] === 'keluar',
                                    ])>
                                        {{ $transaction['amount'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
