<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FasilitasController extends Controller
{
    /**
     * Display the mosque facilities page.
     */
    public function __invoke(): View
    {
        return view('fasilitas', [
            'facilities' => $this->facilities(),
            'services' => $this->communityServices(),
        ]);
    }

    /**
     * @return array<int, array{
     *     icon: string,
     *     badge: string,
     *     title: string,
     *     capacity: string,
     *     description: string,
     *     highlights: array<int, string>
     * }>
     */
    private function facilities(): array
    {
        return [
            [
                'icon' => 'mosque',
                'badge' => 'Utama',
                'title' => 'Ruang Sholat Utama 2 Lantai',
                'capacity' => '1.200 Jamaah',
                'description' => 'Ruang ibadah berkarpet tebal lembut, dilengkapi pendingin ruangan sentral (AC), tata suara akustik jernih, dan pencahayaan alami.',
                'highlights' => ['Karpet Turki bersih rutin divakum', 'AC Sentral & sirkulasi udara optimal', 'Saf khusus jamaah sepuh dengan kursi'],
            ],
            [
                'icon' => 'accessible',
                'badge' => 'Inklusif',
                'title' => 'Lift & Akses Ramah Difabel / Lansia',
                'capacity' => 'Lantai 1 & 2',
                'description' => 'Jalur landai (ramp) kursi roda dari gerbang utama serta lift berkapasitas 8 orang agar jamaah lansia mudah menuju lantai dua.',
                'highlights' => ['Pegangan tangan stainless di selasar', 'Kursi roda siaga di posko keamanan', 'Toilet khusus disabilitas'],
            ],
            [
                'icon' => 'water_drop',
                'badge' => 'Sanitasi',
                'title' => 'Area Wudhu & Sanitasi Terpisah',
                'capacity' => '24 Titik Kran',
                'description' => 'Tempat wudhu ikhwan dan akhwat yang terpisah, tertutup rapat, menggunakan lantai granit anti-selip dan tempat duduk wudhu lansia.',
                'highlights' => ['Keramik anti-selip ramah sepuh', 'Air bersih tersaring dan terjaga suhu', 'Area bilas terpisah & rapi'],
            ],
            [
                'icon' => 'groups',
                'badge' => 'Serbaguna',
                'title' => 'Aula Serbaguna Al-Muhajirin',
                'capacity' => '350 Orang',
                'description' => 'Tersedia untuk akad nikah syar’i, walimatul ursy warga, seminar keislaman, rapat RW/komplek, serta musyawarah kemasyarakatan.',
                'highlights' => ['Panggung & proyektor presentasi', 'Sound system & AC terpisah', 'Akses langsung ke area parkir'],
            ],
            [
                'icon' => 'menu_book',
                'badge' => 'Pendidikan',
                'title' => "Ruang Kelas TPA & Perpustakaan Qur'ani",
                'capacity' => '6 Ruang Belajar',
                'description' => 'Ruang belajar kondusif untuk 180 santri TPA/TPQ sore, kelas tahsin dewasa, serta koleksi kitab tafsir dan bacaan Islam anak.',
                'highlights' => ['Meja rehal ergonomis & papan tulis', 'Koleksi 800+ buku dan kitab rujukan', 'Pojok baca nyaman bagi jamaah'],
            ],
            [
                'icon' => 'local_parking',
                'badge' => 'Mobilitas',
                'title' => 'Lahan Parkir Luas & Air Minum 24 Jam',
                'capacity' => '40 Mobil & 150 Motor',
                'description' => 'Area parkir tertata dengan penjagaan petugas keamanan masjid serta stasiun air minum higienis gratis yang tersedia 24 jam.',
                'highlights' => ['Gratis parkir untuk jamaah sholat', 'CCTV pengawasan 24 jam', 'Dispenser air minum panas & dingin'],
            ],
        ];
    }

    /**
     * @return array<int, array{icon: string, title: string, detail: string}>
     */
    private function communityServices(): array
    {
        return [
            [
                'icon' => 'airport_shuttle',
                'title' => 'Layanan Pengurusan Jenazah & Ambulans',
                'detail' => 'Tim pemulasaraan jenazah ikhwan & akhwat siaga membantu warga Komplek RGTC dan sekitar Cakung Barat.',
            ],
            [
                'icon' => 'event_available',
                'title' => 'Peminjaman Aula & Sarana Akad Nikah',
                'detail' => 'Pemesanan jadwal aula dapat diajukan melalui Sekretariat DKM maksimal 14 hari sebelum pelaksanaan.',
            ],
            [
                'icon' => 'medical_services',
                'title' => 'Posko Kesehatan Berkala',
                'detail' => 'Pemeriksaan tekanan darah, gula darah, dan konsultasi kesehatan lansia setiap pekan bersama puskesmas setempat.',
            ],
        ];
    }
}
