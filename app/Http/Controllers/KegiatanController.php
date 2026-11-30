<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class KegiatanController extends Controller
{
    /**
     * Display the mosque activities and lectures page.
     */
    public function __invoke(): View
    {
        return view('kegiatan', [
            'activities' => $this->activities(),
            'weeklySchedule' => $this->weeklySchedule(),
        ]);
    }

    /**
     * @return array<int, array{
     *     image: string,
     *     alt: string,
     *     category: string,
     *     badgeClass: string,
     *     schedule: string,
     *     title: string,
     *     excerpt: string,
     *     location: string,
     *     url: string
     * }>
     */
    private function activities(): array
    {
        return [
            [
                'image' => 'images/kegiatan-subuh.jpg',
                'alt' => 'Suasana kajian subuh berjamaah di ruang utama Masjid Jami Al-Muhajirin',
                'category' => 'Rutin Mingguan',
                'badgeClass' => 'bg-secondary text-on-secondary',
                'schedule' => 'Setiap Ahad • 05.00 WIB - Selesai',
                'title' => 'Kajian Subuh Berjamaah & Bedah Kitab Riyadus Shalihin',
                'excerpt' => "Kajian mendalam fiqih dan tazkiyatun nafs bersama Ustadz Pengasuh Ma'had, dilanjutkan sarapan bersama jamaah.",
                'location' => 'Ruang Utama Sholat Lt. 1',
                'url' => '#jadwal-rutin',
            ],
            [
                'image' => 'images/kegiatan-tahsin.jpg',
                'alt' => "Mushaf Al-Qur'an terbuka di atas rehal kayu pada kelas tahsin dan tahfidz",
                'category' => "Pendidikan Al-Qur'an",
                'badgeClass' => 'bg-primary-container text-on-primary',
                'schedule' => "Selasa & Kamis • Ba'da Isya (20.00 WIB)",
                'title' => "Bimbingan Tahsin & Tahfidz Al-Qur'an Dewasa",
                'excerpt' => "Kelas perbaikan makharijul huruf, tajwid praktis, dan hafalan juz 'amma khusus jamaah bapak-bapak dan ibu-ibu.",
                'location' => 'Serambi Timur & Kelas Belajar',
                'url' => '#jadwal-rutin',
            ],
            [
                'image' => 'images/kegiatan-jumat.jpg',
                'alt' => 'Kegiatan Jumat Berkah pembagian nasi kotak dan cek kesehatan gratis bagi jamaah',
                'category' => 'Khidmat Umat',
                'badgeClass' => 'bg-tertiary text-on-tertiary',
                'schedule' => 'Jumat • 11.30 WIB - Selesai Sholat',
                'title' => 'Jumat Berkah: Berbagi 250 Nasi Kotak & Cek Kesehatan Gratis',
                'excerpt' => 'Penyaluran sedekah makanan bernutrisi bagi jamaah sholat jumat serta posko medis gratis bekerjasama dengan puskesmas Cakung.',
                'location' => 'Halaman Utama & Posko Medis',
                'url' => '#jadwal-rutin',
            ],
        ];
    }

    /**
     * @return array<int, array{day: string, time: string, program: string, speaker: string, audience: string}>
     */
    private function weeklySchedule(): array
    {
        return [
            [
                'day' => 'Selasa Pagi',
                'time' => '09.00 - 11.00 WIB',
                'program' => 'Majelis Taklim Akhwat & Parenting Nabawi',
                'speaker' => 'Ustadzah Hj. Nurul Hidayati, M.Pd.',
                'audience' => 'Khusus Ibu-ibu / Akhwat',
            ],
            [
                'day' => 'Selasa & Kamis',
                'time' => "Ba'da Isya (20.00 WIB)",
                'program' => "Bimbingan Tahsin & Tahfidz Al-Qur'an Dewasa",
                'speaker' => 'Tim Pengajar Tahfidz DKM',
                'audience' => 'Umum (Kelas Terpisah)',
            ],
            [
                'day' => 'Rabu Malam (Malam Kamis)',
                'time' => "Ba'da Maghrib - Isya",
                'program' => 'Tafsir Tematik Ayat-Ayat Keluarga',
                'speaker' => 'Ustadz H. Abdul Malik, S.Th.I., M.Ag.',
                'audience' => 'Terbuka untuk Umum',
            ],
            [
                'day' => 'Sabtu (Pekan II & IV)',
                'time' => "Ba'da Isya - 21.00 WIB",
                'program' => 'Pembinaan Aqidah & Akhlak Pemuda (RISMA)',
                'speaker' => 'Ustadz Muhammad Syukron, S.Pd.I.',
                'audience' => 'Pemuda & Remaja Masjid',
            ],
            [
                'day' => 'Ahad Subuh',
                'time' => '05.00 - 07.00 WIB',
                'program' => 'Kajian Subuh & Bedah Kitab Riyadus Shalihin',
                'speaker' => 'Ustadz Dr. H. Ahmad Fauzan, Lc., M.A.',
                'audience' => 'Terbuka untuk Umum',
            ],
        ];
    }
}
