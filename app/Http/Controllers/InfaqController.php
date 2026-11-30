<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InfaqController extends Controller
{
    /**
     * Display the infaq and wakaf donation page.
     */
    public function __invoke(): View
    {
        return view('infaq', [
            'qrisInfaq' => $this->qrisInfaq(),
            'bankAccounts' => $this->bankAccounts(),
            'distributionPillars' => $this->distributionPillars(),
        ]);
    }

    /**
     * @return array{
     *     badge: string,
     *     statusLabel: string,
     *     title: string,
     *     description: string,
     *     merchantName: string,
     *     nmid: string,
     *     channels: array<int, string>
     * }
     */
    private function qrisInfaq(): array
    {
        return [
            'badge' => 'QRIS Infaq Masjid',
            'statusLabel' => 'QR Dummy / Simulasi',
            'title' => 'Infaq & Shadaqah Praktis via QRIS',
            'description' => 'Pindai kode QRIS di samping melalui aplikasi mobile banking atau dompet digital pilihan Anda untuk menyalurkan infaq operasional dan kemakmuran masjid.',
            'merchantName' => "MASJID JAMI' AL-MUHAJIRIN RGTC",
            'nmid' => 'ID102025000001234',
            'channels' => ['BSI Mobile', 'GoPay', 'OVO', 'DANA', 'ShopeePay', 'Mobile Banking'],
        ];
    }

    /**
     * @return array<int, array{
     *     category: string,
     *     bank: string,
     *     accountNumber: string,
     *     accountHolder: string,
     *     note: string
     * }>
     */
    private function bankAccounts(): array
    {
        return [
            [
                'category' => 'Infaq & Operasional Masjid',
                'bank' => 'Bank Syariah Indonesia (BSI)',
                'accountNumber' => '7123456789',
                'accountHolder' => "DKM Masjid Jami' Al-Muhajirin",
                'note' => 'Untuk operasional rutin ibadah, kebersihan, listrik, air, serta syiar kajian pekanan.',
            ],
            [
                'category' => 'Wakaf Pembangunan & Renovasi',
                'bank' => 'Bank Syariah Indonesia (BSI)',
                'accountNumber' => '7987654321',
                'accountHolder' => 'Wakaf Al-Muhajirin Cakung',
                'note' => 'Untuk pembangunan fisik, perawatan gedung, serta pengembangan sarana prasarana masjid.',
            ],
            [
                'category' => 'Zakat, Yatim & Sosial Dhuafa',
                'bank' => 'Bank Muamalat Indonesia',
                'accountNumber' => '3010045678',
                'accountHolder' => 'LAZIS Al-Muhajirin RGTC',
                'note' => 'Penyaluran santunan anak yatim, beras dhuafa bulanan, Jumat Berkah, dan layanan ambulans gratis.',
            ],
        ];
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function distributionPillars(): array
    {
        return [
            [
                'icon' => 'verified',
                'title' => 'Rekening Terpisah & Diaudit',
                'description' => 'Dana operasional, wakaf pembangunan, dan sosial dhuafa dipisahkan dalam rekening resmi yang diaudit bersama Bendahara dan Dewan Penasehat.',
            ],
            [
                'icon' => 'receipt_long',
                'title' => 'Laporan Mingguan Terbuka',
                'description' => "Setiap penerimaan infaq Jum'at dan transfer bank diumumkan secara berkala sebelum khutbah dan pada halaman Laporan Keuangan.",
            ],
            [
                'icon' => 'chat',
                'title' => 'Konfirmasi Amanah via WhatsApp',
                'description' => 'Jamaah dapat mengirimkan bukti transfer ke Bendahara DKM untuk pencatatan akad donasi (infaq umum, wakaf masjid, atau yatim).',
            ],
        ];
    }
}
