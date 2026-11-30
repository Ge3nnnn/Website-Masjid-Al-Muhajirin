<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PrayerScheduleService
{
    private const string TIMEZONE = 'Asia/Jakarta';

    private const int MYQURAN_JAKARTA_CITY_ID = 1301;

    private const float CAKUNG_LATITUDE = -6.170278;

    private const float CAKUNG_LONGITUDE = 106.937500;

    /** @var array<int, string> */
    private const array INDONESIAN_DAYS = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /** @var array<int, string> */
    private const array INDONESIAN_MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /** @var array<int, string> */
    private const array HIJRI_MONTHS = [
        1 => 'Muharram',
        2 => 'Safar',
        3 => 'Rabiul Awal',
        4 => 'Rabiul Akhir',
        5 => 'Jumadil Awal',
        6 => 'Jumadil Akhir',
        7 => 'Rajab',
        8 => "Sya'ban",
        9 => 'Ramadhan',
        10 => 'Syawal',
        11 => "Dzulqa'dah",
        12 => 'Dzulhijjah',
    ];

    /** @var array<int, array{key: string, label: string, icon: string, iqamahMinutes: int, class: string}> */
    private const array PRAYER_DEFINITIONS = [
        [
            'key' => 'subuh',
            'label' => 'Subuh',
            'icon' => 'wb_twilight',
            'iqamahMinutes' => 15,
            'class' => '',
        ],
        [
            'key' => 'dzuhur',
            'label' => 'Dzuhur',
            'icon' => 'wb_sunny',
            'iqamahMinutes' => 12,
            'class' => '',
        ],
        [
            'key' => 'ashar',
            'label' => 'Ashar',
            'icon' => 'wb_sunny',
            'iqamahMinutes' => 12,
            'class' => '',
        ],
        [
            'key' => 'maghrib',
            'label' => 'Maghrib',
            'icon' => 'wb_twilight',
            'iqamahMinutes' => 10,
            'class' => '',
        ],
        [
            'key' => 'isya',
            'label' => 'Isya',
            'icon' => 'bedtime',
            'iqamahMinutes' => 12,
            'class' => 'col-span-2 sm:col-span-1',
        ],
    ];

    /**
     * Build today's prayer schedule, Hijri & Gregorian date labels, and active countdown.
     *
     * @return array{
     *     dateLabel: string,
     *     nextPrayerName: string,
     *     countdownInitial: string,
     *     countdownSeconds: int,
     *     prayers: array<int, array{
     *         name: string,
     *         time: string,
     *         iqamah: string,
     *         icon: string,
     *         isActive: bool,
     *         class: string
     *     }>
     * }
     */
    public function forDate(?CarbonImmutable $now = null): array
    {
        $current = ($now ?? CarbonImmutable::now(self::TIMEZONE))->setTimezone(self::TIMEZONE);
        $dayData = $this->resolveDaySchedule($current);
        $timings = $dayData['timings'];

        $activeIndex = null;
        $nextPrayerName = 'Subuh';
        $countdownSeconds = 0;

        foreach (self::PRAYER_DEFINITIONS as $index => $definition) {
            $prayerAt = $this->combineDateAndTime($current, $timings[$definition['key']]);

            if ($prayerAt->greaterThan($current)) {
                $activeIndex = $index;
                $nextPrayerName = $definition['label'];
                $countdownSeconds = (int) $current->diffInSeconds($prayerAt);
                break;
            }
        }

        if ($activeIndex === null) {
            $tomorrow = $current->addDay();
            $tomorrowData = $this->resolveDaySchedule($tomorrow);
            $tomorrowSubuh = $this->combineDateAndTime($tomorrow, $tomorrowData['timings']['subuh']);
            $activeIndex = 0;
            $nextPrayerName = 'Subuh';
            $countdownSeconds = (int) $current->diffInSeconds($tomorrowSubuh);
        }

        $prayers = [];

        foreach (self::PRAYER_DEFINITIONS as $index => $definition) {
            $adzanTime = $timings[$definition['key']];
            $iqamahTime = $this->combineDateAndTime($current, $adzanTime)
                ->addMinutes($definition['iqamahMinutes'])
                ->format('H:i');
            $isActive = $index === $activeIndex;

            $prayers[] = [
                'name' => $isActive ? "{$definition['label']} (Berikutnya)" : $definition['label'],
                'time' => $adzanTime,
                'iqamah' => "Iqamah {$iqamahTime}",
                'icon' => $definition['icon'],
                'isActive' => $isActive,
                'class' => $definition['class'],
            ];
        }

        return [
            'dateLabel' => $this->formatCombinedDate($current, $dayData['hijriLabel']),
            'nextPrayerName' => $nextPrayerName,
            'countdownInitial' => $this->formatCountdown($countdownSeconds),
            'countdownSeconds' => $countdownSeconds,
            'prayers' => $prayers,
        ];
    }

    /**
     * @return array{
     *     timings: array{subuh: string, dzuhur: string, ashar: string, maghrib: string, isya: string},
     *     hijriLabel: string
     * }
     */
    private function resolveDaySchedule(CarbonImmutable $date): array
    {
        $cacheKey = 'prayer_schedule_jakarta_'.$date->format('Y-m-d');
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['timings'], $cached['hijriLabel'])) {
            return $cached;
        }

        $apiSchedule = $this->fetchFromMyQuran($date);

        if ($apiSchedule !== null) {
            Cache::put($cacheKey, $apiSchedule, $date->endOfDay());

            return $apiSchedule;
        }

        return [
            'timings' => $this->calculateKemenagFallback($date),
            'hijriLabel' => $this->formatHijriFallback($date),
        ];
    }

    /**
     * @return ?array{
     *     timings: array{subuh: string, dzuhur: string, ashar: string, maghrib: string, isya: string},
     *     hijriLabel: string
     * }
     */
    private function fetchFromMyQuran(CarbonImmutable $date): ?array
    {
        $prayerUrl = sprintf(
            'https://api.myquran.com/v2/sholat/jadwal/%d/%s',
            self::MYQURAN_JAKARTA_CITY_ID,
            $date->format('Y/m/d'),
        );
        $hijriUrl = sprintf(
            'https://api.myquran.com/v2/cal/hijr/%s/0',
            $date->format('Y-m-d'),
        );

        try {
            $responses = Http::pool(fn (Pool $pool): array => [
                $pool->as('prayer')->connectTimeout(2)->timeout(3)->get($prayerUrl),
                $pool->as('hijri')->connectTimeout(2)->timeout(3)->get($hijriUrl),
            ]);
        } catch (Throwable) {
            return null;
        }

        $prayerResponse = $responses['prayer'] ?? null;

        if (! $prayerResponse instanceof Response || ! $prayerResponse->successful()) {
            return null;
        }

        $jadwal = $prayerResponse->json('data.jadwal');

        if (! is_array($jadwal)) {
            return null;
        }

        $timings = [];

        foreach (['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $key) {
            $value = $jadwal[$key] ?? null;

            if (! is_string($value) || preg_match('/^\d{2}:\d{2}$/', $value) !== 1) {
                return null;
            }

            $timings[$key] = $value;
        }

        $hijriLabel = null;
        $hijriResponse = $responses['hijri'] ?? null;

        if ($hijriResponse instanceof Response && $hijriResponse->successful()) {
            $candidate = $hijriResponse->json('data.date.1');

            if (is_string($candidate) && $candidate !== '') {
                $hijriLabel = $candidate;
            }
        }

        return [
            'timings' => $timings,
            'hijriLabel' => $hijriLabel ?? $this->formatHijriFallback($date),
        ];
    }

    /**
     * Calculate deterministic Kemenag-aligned prayer times for Cakung Barat, Jakarta Timur when offline.
     *
     * @return array{subuh: string, dzuhur: string, ashar: string, maghrib: string, isya: string}
     */
    private function calculateKemenagFallback(CarbonImmutable $date): array
    {
        $timezoneHours = 7.0;
        $jdn = $this->julianDayNumber($date->year, $date->month, $date->day);
        $jd = $jdn - 0.5 - ($timezoneHours / 24.0);

        $d = $jd - 2451545.0;
        $g = deg2rad(fmod(357.529 + 0.98560028 * $d, 360.0));
        $q = fmod(280.459 + 0.98564736 * $d, 360.0);
        $l = deg2rad(fmod($q + 1.915 * sin($g) + 0.020 * sin(2 * $g), 360.0));
        $e = deg2rad(23.439 - 0.00000036 * $d);

        $ra = rad2deg(atan2(cos($e) * sin($l), cos($l))) / 15.0;
        $ra = fmod($ra + 24.0, 24.0);
        $decl = asin(sin($e) * sin($l));
        $eqt = ($q / 15.0) - $ra;

        if ($eqt > 12.0) {
            $eqt -= 24.0;
        }

        if ($eqt < -12.0) {
            $eqt += 24.0;
        }

        $transit = 12.0 + $timezoneHours - (self::CAKUNG_LONGITUDE / 15.0) - $eqt;
        $latRad = deg2rad(self::CAKUNG_LATITUDE);

        $hourAngle = static function (float $angleDeg) use ($latRad, $decl): float {
            $num = -sin(deg2rad($angleDeg)) - sin($latRad) * sin($decl);
            $den = cos($latRad) * cos($decl);

            return rad2deg(acos(max(-1.0, min(1.0, $num / $den)))) / 15.0;
        };

        $asrShadow = 1.0 + tan(abs($latRad - $decl));
        $asrAngle = rad2deg(atan(1.0 / $asrShadow));
        $asrNum = sin(deg2rad($asrAngle)) - sin($latRad) * sin($decl);
        $asrOffset = rad2deg(acos(max(-1.0, min(1.0, $asrNum / (cos($latRad) * cos($decl)))))) / 15.0;

        $ihtiyatHours = 2.0 / 60.0;

        return [
            'subuh' => $this->formatSolarHours($transit - $hourAngle(20.0) + $ihtiyatHours),
            'dzuhur' => $this->formatSolarHours($transit + $ihtiyatHours),
            'ashar' => $this->formatSolarHours($transit + $asrOffset + $ihtiyatHours),
            'maghrib' => $this->formatSolarHours($transit + $hourAngle(0.833) + $ihtiyatHours),
            'isya' => $this->formatSolarHours($transit + $hourAngle(18.0) + $ihtiyatHours),
        ];
    }

    private function formatHijriFallback(CarbonImmutable $date): string
    {
        $jd = $this->julianDayNumber($date->year, $date->month, $date->day) + 1;

        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = (intdiv(10985 - $l, 5316)) * (intdiv(50 * $l, 17719))
            + (intdiv($l, 5670)) * (intdiv(43 * $l, 15238));
        $l = $l - (intdiv(30 - $j, 15)) * (intdiv(17719 * $j, 50))
            - (intdiv($j, 16)) * (intdiv(15238 * $j, 43)) + 29;
        $hijriMonth = intdiv(24 * $l, 709);
        $hijriDay = $l - intdiv(709 * $hijriMonth, 24);
        $hijriYear = 30 * $n + $j - 30;
        $monthName = self::HIJRI_MONTHS[$hijriMonth] ?? 'Muharram';

        return sprintf('%d %s %d H', $hijriDay, $monthName, $hijriYear);
    }

    private function julianDayNumber(int $year, int $month, int $day): int
    {
        $a = intdiv(14 - $month, 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;

        return $day
            + intdiv(153 * $m + 2, 5)
            + 365 * $y
            + intdiv($y, 4)
            - intdiv($y, 100)
            + intdiv($y, 400)
            - 32045;
    }

    private function formatSolarHours(float $hours): string
    {
        $totalMinutes = (int) round($hours * 60);
        $hour = intdiv($totalMinutes, 60) % 24;
        $minute = $totalMinutes % 60;

        return sprintf('%02d:%02d', $hour, $minute);
    }

    private function combineDateAndTime(CarbonImmutable $date, string $time): CarbonImmutable
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));

        return $date->setTime($hour, $minute, 0);
    }

    private function formatCombinedDate(CarbonImmutable $date, string $hijriLabel): string
    {
        $dayName = self::INDONESIAN_DAYS[$date->dayOfWeek];
        $monthName = self::INDONESIAN_MONTHS[$date->month];

        return sprintf('%s, %s • %d %s %d', $dayName, $hijriLabel, $date->day, $monthName, $date->year);
    }

    private function formatCountdown(int $seconds): string
    {
        $clamped = max(0, $seconds);
        $hours = intdiv($clamped, 3600);
        $minutes = intdiv($clamped % 3600, 60);
        $secs = $clamped % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
}
