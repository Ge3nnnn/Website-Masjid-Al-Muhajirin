<?php

namespace App\Http\Controllers;

use App\Services\PrayerScheduleService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PrayerScheduleService $prayerScheduleService,
    ) {}

    /**
     * Display the Masjid Jami' Al-Muhajirin home page.
     */
    public function __invoke(): View
    {
        return view('home', [
            'prayerSchedule' => $this->prayerScheduleService->forDate(),
            'activities' => $this->upcomingActivities(),
            'financeSummary' => $this->financeSummary(),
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
    private function upcomingActivities(): array
    {
        $kegiatanUrl = route('kegiatan');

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
                'url' => $kegiatanUrl,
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
                'url' => $kegiatanUrl,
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
                'url' => $kegiatanUrl,
            ],
        ];
    }

    /**
     * @return array{
     *     periodLabel: string,
     *     balance: string,
     *     balanceNote: string,
     *     updatedAt: string,
     *     metrics: array<int, array{
     *         label: string,
     *         amount: string,
     *         note: string,
     *         icon: string,
     *         headerClass: string,
     *         amountClass: string
     *     }>,
     *     qrisInfaq: array{
     *         badge: string,
     *         statusLabel: string,
     *         title: string,
     *         description: string,
     *         merchantName: string,
     *         nmid: string,
     *         ctaLabel: string,
     *         ctaUrl: string
     *     }
     * }
     */
    private function financeSummary(): array
    {
        return [
            'periodLabel' => 'Laporan pergerakan dana infaq, sedekah, dan wakaf operasional bulan Januari 2025.',
            'balance' => 'Rp 84.750.000',
            'balanceNote' => 'Tersimpan aman pada Rekening BSI & Kas Tunai Operasional',
            'updatedAt' => 'Diperbarui otomatis per 26 Januari 2025',
            'metrics' => [
                [
                    'label' => 'Pemasukan',
                    'amount' => 'Rp 32.400.000',
                    'note' => 'Infaq Tromol & QRIS',
                    'icon' => 'arrow_downward',
                    'headerClass' => 'text-secondary',
                    'amountClass' => 'text-on-surface',
                ],
                [
                    'label' => 'Pengeluaran',
                    'amount' => 'Rp 14.850.000',
                    'note' => 'Listrik, Air & Bisaroh',
                    'icon' => 'arrow_upward',
                    'headerClass' => 'text-error',
                    'amountClass' => 'text-on-surface',
                ],
                [
                    'label' => 'Surplus Bulan Ini',
                    'amount' => '+Rp 17.550.000',
                    'note' => 'Alokasi Dana Cadangan',
                    'icon' => 'trending_up',
                    'headerClass' => 'text-primary',
                    'amountClass' => 'text-primary',
                ],
            ],
            'qrisInfaq' => [
                'badge' => 'QRIS Infaq Masjid',
                'statusLabel' => 'QR Dummy / Simulasi',
                'title' => 'Salurkan Infaq & Shadaqah via QRIS',
                'description' => 'Pindai kode QRIS berikut menggunakan aplikasi mobile banking atau dompet digital untuk berinfaq kapan saja.',
                'merchantName' => "MASJID JAMI' AL-MUHAJIRIN RGTC",
                'nmid' => 'ID102025000001234',
                'ctaLabel' => 'Konfirmasi Infaq via WhatsApp',
                'ctaUrl' => 'https://wa.me/6281318380167?text=Assalamu%27alaikum%2C%20saya%20ingin%20konfirmasi%20infaq%20masjid%20via%20QRIS',
            ],
        ];
    }
}
