@php
    $categories = ['Semua', 'Rutin Mingguan', "Pendidikan Al-Qur'an", 'Khidmat Umat'];
@endphp

<x-layouts.app title="Kegiatan & Kajian - Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur">
    <div class="flex flex-col w-full">
        <x-page-banner
            breadcrumb="Kegiatan"
            eyebrow="Agenda & Majelis Taklim"
            title="Jadwal Kegiatan & Kajian Islam"
            description="Semarakkan syiar masjid melalui kajian kitab bersama asatidz pembina, kelas tahsin Al-Qur'an, dan aksi khidmat sosial untuk masyarakat Cakung."
        />

        <section class="w-full max-w-[1280px] mx-auto px-margin-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
            {{-- Filterable Activities Grid --}}
            <div class="flex flex-col gap-space-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
                    <h2 class="font-headline-md text-headline-md text-primary">Agenda Terdekat</h2>

                    <div class="flex flex-wrap items-center gap-space-xs">
                        @foreach ($categories as $category)
                            <button
                                type="button"
                                data-filter-category="{{ $category === 'Semua' ? 'all' : $category }}"
                                @class([
                                    'min-h-[44px] px-space-md py-2 rounded-full font-label-md text-label-md transition-colors inline-flex items-center',
                                    'bg-primary text-on-primary' => $loop->first,
                                    'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high hover:text-primary' => ! $loop->first,
                                ])
                            >
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Grid 1 kolom HP, 2 kolom tablet portrait, 3 kolom tablet landscape & desktop --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                    @foreach ($activities as $activity)
                        <x-activity-card :activity="$activity" data-activity-category="{{ $activity['category'] }}" />
                    @endforeach
                </div>
            </div>

            {{-- Weekly Routine Schedule --}}
            <div id="jadwal-rutin" class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-md scroll-mt-24">
                <div>
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-bold">Jadwal Sepekan</span>
                    <h2 class="font-headline-md text-headline-md text-primary mt-1">Majelis Ilmu &amp; Pembinaan Rutin</h2>
                </div>

                <div class="divide-y divide-outline-variant/40">
                    @foreach ($weeklySchedule as $row)
                        <div class="py-space-md flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
                            <div class="flex flex-col md:w-56 shrink-0">
                                <span class="font-title-sm text-title-sm text-primary">{{ $row['day'] }}</span>
                                <span class="font-label-md text-label-md text-tertiary">{{ $row['time'] }}</span>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <h3 class="font-title-md text-title-md text-on-surface">{{ $row['program'] }}</h3>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $row['speaker'] }}</span>
                            </div>
                            <span class="px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm self-start md:self-center">
                                {{ $row['audience'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
