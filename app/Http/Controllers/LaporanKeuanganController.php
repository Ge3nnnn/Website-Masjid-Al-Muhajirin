<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LaporanKeuanganController extends Controller
{
    /**
     * Display the financial transparency report page.
     */
    public function __invoke(): View
    {
        return view('laporan-keuangan', [
            'summary' => $this->summary(),
            'transactions' => $this->transactions(),
        ]);
    }

    /**
     * @return array{
     *     period: string,
     *     updatedAt: string,
     *     balance: string,
     *     income: string,
     *     expense: string,
     *     surplus: string
     * }
     */
    private function summary(): array
    {
        return [
            'period' => 'Periode Januari 2025',
            'updatedAt' => 'Diperbarui per 26 Januari 2025',
            'balance' => 'Rp 84.750.000',
            'income' => 'Rp 32.400.000',
            'expense' => 'Rp 14.850.000',
            'surplus' => '+Rp 17.550.000',
        ];
    }

    /**
     * @return array<int, array{
     *     date: string,
     *     description: string,
     *     category: string,
     *     type: string,
     *     amount: string
     * }>
     */
    private function transactions(): array
    {
        return [
            [
                'date' => '24 Jan 2025',
                'description' => "Infaq Tromol Sholat Jum'at & QRIS Pekan IV",
                'category' => 'Infaq Operasional',
                'type' => 'masuk',
                'amount' => '+Rp 9.650.000',
            ],
            [
                'date' => '22 Jan 2025',
                'description' => 'Pembayaran Listrik PLN & Air Bersih Bulan Januari',
                'category' => 'Utilitas Masjid',
                'type' => 'keluar',
                'amount' => '-Rp 4.350.000',
            ],
            [
                'date' => '19 Jan 2025',
                'description' => 'Donasi Wakaf Kanopi & Keramik Area Wudhu (Transfer BSI)',
                'category' => 'Wakaf Fisik',
                'type' => 'masuk',
                'amount' => '+Rp 12.500.000',
            ],
            [
                'date' => '17 Jan 2025',
                'description' => 'Bisaroh Imam, Muadzin, Marbot & Pengajar TPA',
                'category' => 'Operasional SDM',
                'type' => 'keluar',
                'amount' => '-Rp 6.800.000',
            ],
            [
                'date' => '12 Jan 2025',
                'description' => 'Infaq Kajian Ahad Subuh & Sarapan Berkah Jamaah',
                'category' => 'Infaq Kajian',
                'type' => 'masuk',
                'amount' => '+Rp 10.250.000',
            ],
            [
                'date' => '10 Jan 2025',
                'description' => 'Pengadaan 250 Paket Jumat Berkah & Perawatan AC Sentral',
                'category' => 'Sosial & Sarpras',
                'type' => 'keluar',
                'amount' => '-Rp 3.700.000',
            ],
        ];
    }
}
