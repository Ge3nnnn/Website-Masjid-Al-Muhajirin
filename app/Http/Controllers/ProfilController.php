<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    /**
     * Display the Masjid Jami' Al-Muhajirin profile page.
     */
    public function __invoke(): View
    {
        return view('profil', [
            'missionPillars' => $this->missionPillars(),
            'adArtArticles' => $this->adArtArticles(),
            'asatidz' => $this->asatidz(),
            'dkmStructure' => $this->dkmStructure(),
            'workPrograms' => $this->workPrograms(),
        ]);
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function missionPillars(): array
    {
        return [
            [
                'icon' => 'diversity_1',
                'title' => 'Kualitas Peribadahan',
                'description' => 'Meningkatkan kekhusyukan dan kenyamanan jamaah melalui sholat rawatib berjamaah, imam bersertifikasi tahfidz, dan kebersihan sarana ibadah 24 jam.',
            ],
            [
                'icon' => 'menu_book',
                'title' => 'Pendidikan Generasi Muda',
                'description' => "Memberdayakan pendidikan Al-Qur'an (TPA/TPQ), tahsin bersanad, dan ruang kreatif bagi Remaja Islam Masjid Al-Muhajirin (RISMA).",
            ],
            [
                'icon' => 'handshake',
                'title' => 'Kepedulian Sosial & Dhuafa',
                'description' => 'Mengoptimalkan santunan rutin anak yatim, distribusi beras dhuafa berkala, serta ambulans jenazah gratis untuk warga sekitar Cakung.',
            ],
            [
                'icon' => 'account_balance_wallet',
                'title' => 'Amanah & Transparansi',
                'description' => 'Mengelola perwakafan, infaq shadaqah, dan zakat secara akuntabel dengan pelaporan keuangan mingguan terbuka di papan digital dan website.',
            ],
        ];
    }

    /**
     * @return array<int, array{
     *     id: string,
     *     number: int,
     *     title: string,
     *     subtitle: string,
     *     summary: string,
     *     points: array<int, string>
     * }>
     */
    private function adArtArticles(): array
    {
        return [
            [
                'id' => 'acc-item-1',
                'number' => 1,
                'title' => 'Pilar Akidah & Asas Organisasi',
                'subtitle' => 'Bab I & II: Landasan Filosofis, Visi Kebangsaan & Manhaj Keagamaan',
                'summary' => "Masjid Jami' Al-Muhajirin berazaskan Islam yang berpedoman kepada Al-Qur'an dan As-Sunnah ash-Shahihah sesuai pemahaman Ahlus Sunnah wal Jama'ah. Dalam kehidupan berbangsa dan bernegara, DKM berpegang teguh pada Pancasila dan Undang-Undang Dasar Republik Indonesia 1945.",
                'points' => [
                    'Menjaga netralitas dari afiliasi partai politik praktis maupun golongan eksklusif.',
                    'Mewujudkan toleransi intra-umat Islam serta ukhuwah wathaniyah (persaudaraan kebangsaan).',
                    'Semua kegiatan masjid dilarang memuat unsur ujaran kebencian, perpecahan, dan radikalisme.',
                ],
            ],
            [
                'id' => 'acc-item-2',
                'number' => 2,
                'title' => 'Syarat & Masa Bakti Kepengurusan DKM (3 Tahun)',
                'subtitle' => 'Bab IV: Kriteria Integritas, Pemilihan Takmir, dan Regenerasi Berkala',
                'summary' => 'Kepengurusan DKM Al-Muhajirin dipilih melalui Musyawarah Jamaah Terbuka yang diselenggarakan setiap 3 (tiga) tahun sekali dengan ketentuan:',
                'points' => [
                    'Ketua DKM hanya dapat menjabat maksimal 2 (dua) periode berturut-turut untuk menjaga sirkulasi kepemimpinan.',
                    'Kandidat pengurus berdomisili tetap di wilayah Komplek RGTC dan sekitarnya minimal 2 tahun serta aktif sholat berjamaah di masjid.',
                    'Memiliki rekam jejak amanah, kapabilitas manajerial, dan tidak tersangkut masalah hukum.',
                    'Pengurus bersedia menandatangani Pakta Integritas Khidmat Umat di depan Dewan Penasehat.',
                ],
            ],
            [
                'id' => 'acc-item-3',
                'number' => 3,
                'title' => 'Pengelolaan Aset Wakaf & Dana Umat',
                'subtitle' => 'Bab VII: Audit Finansial, Pemeliharaan Aset, dan Transparansi Infaq',
                'summary' => 'Seluruh dana umat (infaq, shadaqah, fidyah, zakat mal/fitrah, dan donasi pembangunan) dipisahkan ke dalam rekening tersendiri di Bank Syariah rekanan resmi:',
                'points' => [
                    'Penarikan dan pengeluaran kas operasional di atas Rp 2.000.000 wajib diverifikasi oleh Bendahara dan disetujui Ketua DKM.',
                    'Aset wakaf tanah dan bangunan masjid tidak dapat diperjualbelikan, dihibahkan, ataupun dialihfungsikan di luar kemaslahatan ibadah.',
                    "Laporan kas masjid wajib diumumkan setiap hari Jum'at sebelum khutbah berlangsung dan diunggah ke website resmi.",
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{
     *     image: string,
     *     alt: string,
     *     specialty: string,
     *     name: string,
     *     role: string,
     *     bio: string,
     *     scheduleDay: string,
     *     scheduleTime: string
     * }>
     */
    private function asatidz(): array
    {
        return [
            [
                'image' => 'images/ustadz-1.jpg',
                'alt' => 'Potret Ustadz Dr. H. Ahmad Fauzan, Lc., M.A.',
                'specialty' => 'Fiqih Muamalah',
                'name' => 'Ustadz Dr. H. Ahmad Fauzan, Lc., M.A.',
                'role' => 'Alumnus Universitas Al-Azhar Kairo',
                'bio' => 'Membahas problematika ibadah harian dan ekonomi syariah kontemporer.',
                'scheduleDay' => 'Ahad Pertama & Ketiga',
                'scheduleTime' => "Ba'da Subuh - 07.00 WIB",
            ],
            [
                'image' => 'images/ustadz-2.jpg',
                'alt' => 'Potret Ustadz H. Abdul Malik, S.Th.I., M.Ag.',
                'specialty' => 'Tafsir Tematik',
                'name' => 'Ustadz H. Abdul Malik, S.Th.I., M.Ag.',
                'role' => "Pengasuh Ma'had Tahfidz Qur'an",
                'bio' => "Mengkaji ayat-ayat Al-Qur'an dengan pendekatan kontekstual kehidupan keluarga.",
                'scheduleDay' => 'Setiap Malam Kamis',
                'scheduleTime' => "Ba'da Maghrib - Isya",
            ],
            [
                'image' => 'images/ustadz-3.jpg',
                'alt' => 'Potret Ustadz Muhammad Syukron, S.Pd.I.',
                'specialty' => 'Aqidah & Akhlak',
                'name' => 'Ustadz Muhammad Syukron, S.Pd.I.',
                'role' => 'Pembina Pemuda & Remaja Masjid',
                'bio' => 'Fokus pada pembinaan aqidah salimah dan penanaman budi pekerti generasi muda.',
                'scheduleDay' => 'Sabtu Pekan II & IV',
                'scheduleTime' => "Ba'da Isya - 21.00 WIB",
            ],
            [
                'image' => 'images/ustadz-4.jpg',
                'alt' => 'Potret Ustadzah Hj. Nurul Hidayati, M.Pd.',
                'specialty' => 'Majelis Taklim Akhwat',
                'name' => 'Ustadzah Hj. Nurul Hidayati, M.Pd.',
                'role' => 'Dosen Ilmu Tarbiyah & Parenting Islam',
                'bio' => 'Kajian fiqih nisa, pendidikan anak berbasis sunnah, dan ketahanan sakinah mawaddah.',
                'scheduleDay' => 'Setiap Selasa Pagi',
                'scheduleTime' => '09.00 - 11.00 WIB',
            ],
        ];
    }

    /**
     * @return array{
     *     advisors: array<int, array{initials: string, name: string, role: string, color: string}>,
     *     chairperson: array{initials: string, name: string, role: string, color: string},
     *     executives: array<int, array{
     *         lead: array{initials: string, name: string, role: string, color: string},
     *         deputy: array{initials: string, name: string, role: string, color: string}
     *     }>,
     *     divisions: array<int, array{
     *         title: string,
     *         wide: bool,
     *         coordinator: array{initials: string, name: string, role: string, color: string, vacant?: bool},
     *         members: array<int, array{initials: string, name: string, role: string, color: string}>
     *     }>
     * }
     */
    private function dkmStructure(): array
    {
        return [
            'advisors' => [
                [
                    'initials' => 'MD',
                    'name' => 'Mochamad Daroni, SM',
                    'role' => 'Penasehat / Pembina',
                    'color' => 'amber',
                ],
                [
                    'initials' => 'MA',
                    'name' => 'Muhammad Al Hardi',
                    'role' => 'Penasehat / Pembina',
                    'color' => 'purple',
                ],
            ],
            'chairperson' => [
                'initials' => 'MI',
                'name' => 'Muhammad Idris',
                'role' => 'Ketua Umum DKM',
                'color' => 'teal',
            ],
            'executives' => [
                [
                    'lead' => [
                        'initials' => 'RF',
                        'name' => 'Ricky Felani',
                        'role' => 'Sekretaris Umum DKM',
                        'color' => 'blue',
                    ],
                    'deputy' => [
                        'initials' => 'FK',
                        'name' => 'Fazle Kresna Nugraha',
                        'role' => 'Sekretaris II',
                        'color' => 'purple',
                    ],
                ],
                [
                    'lead' => [
                        'initials' => 'OS',
                        'name' => 'Obay Sobari',
                        'role' => 'Bendahara Umum DKM',
                        'color' => 'blue',
                    ],
                    'deputy' => [
                        'initials' => 'R',
                        'name' => 'Rahmat',
                        'role' => 'Bendahara II',
                        'color' => 'blue',
                    ],
                ],
            ],
            'divisions' => [
                [
                    'title' => 'Bidang Ibadah',
                    'wide' => true,
                    'coordinator' => [
                        'initials' => 'MQ',
                        'name' => 'Muhammad Qisom',
                        'role' => 'Koordinator Bidang Ibadah',
                        'color' => 'rose',
                    ],
                    'members' => [
                        ['initials' => 'AS', 'name' => 'Abdul Salim', 'role' => 'Bidang Ibadah', 'color' => 'purple'],
                        ['initials' => 'A', 'name' => 'Ambyah', 'role' => 'Bidang Ibadah', 'color' => 'teal'],
                        ['initials' => 'I', 'name' => 'Iskandar', 'role' => 'Bidang Ibadah', 'color' => 'purple'],
                        ['initials' => 'N', 'name' => 'Nasihin', 'role' => 'Bidang Ibadah', 'color' => 'purple'],
                        ['initials' => 'S', 'name' => 'Sarmento', 'role' => 'Bidang Ibadah', 'color' => 'amber'],
                    ],
                ],
                [
                    'title' => 'Bidang Sarana dan Prasarana',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => 'AT',
                        'name' => 'Ahmad Tosari',
                        'role' => 'Koordinator Bidang Sarana dan Prasarana',
                        'color' => 'purple',
                    ],
                    'members' => [
                        ['initials' => 'M', 'name' => 'Mashudi', 'role' => 'Bidang Sarana dan Prasarana', 'color' => 'amber'],
                        ['initials' => 'S', 'name' => 'Suratman', 'role' => 'Bidang Sarana dan Prasarana', 'color' => 'amber'],
                    ],
                ],
                [
                    'title' => 'Bidang Pendidikan',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => 'FS',
                        'name' => 'Farida S,Pd',
                        'role' => 'Koordinator Bidang Pendidikan',
                        'color' => 'purple',
                    ],
                    'members' => [
                        ['initials' => 'M', 'name' => 'Mutiah', 'role' => 'Bidang Pendidikan', 'color' => 'rose'],
                        ['initials' => 'A', 'name' => 'Alfiah', 'role' => 'Bidang Pendidikan', 'color' => 'green'],
                    ],
                ],
                [
                    'title' => 'Bidang Sosial & Kemasyarakatan',
                    'wide' => true,
                    'coordinator' => [
                        'initials' => 'S',
                        'name' => 'Suratno',
                        'role' => 'Koordinator Bidang Sosial & Kemasyarakatan',
                        'color' => 'purple',
                    ],
                    'members' => [
                        ['initials' => 'N', 'name' => 'Nurdin', 'role' => 'Bidang Sosial & Kemasyarakatan', 'color' => 'green'],
                        ['initials' => 'S', 'name' => 'Sofyan', 'role' => 'Bidang Sosial & Kemasyarakatan', 'color' => 'crimson'],
                        ['initials' => 'JP', 'name' => 'Jakaria P', 'role' => 'Bidang Sosial & Kemasyarakatan', 'color' => 'teal'],
                        ['initials' => 'W', 'name' => 'Widoyo', 'role' => 'Bidang Sosial & Kemasyarakatan', 'color' => 'amber'],
                        ['initials' => 'AK', 'name' => 'Adi Koswara', 'role' => 'Bidang Sosial & Kemasyarakatan', 'color' => 'amber'],
                    ],
                ],
                [
                    'title' => 'Bidang Pemuda & Remaja Masjid',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => 'SR',
                        'name' => 'Sugeng Riadi',
                        'role' => 'Koordinator Bidang Pemuda & Remaja Masjid',
                        'color' => 'crimson',
                    ],
                    'members' => [
                        ['initials' => 'F', 'name' => 'Fikri', 'role' => 'Koordinator Bidang Pemuda & Remaja Masjid', 'color' => 'purple'],
                        ['initials' => 'D', 'name' => 'Dafi', 'role' => 'Koordinator Bidang Pemuda & Remaja Masjid', 'color' => 'teal'],
                    ],
                ],
                [
                    'title' => 'Bidang Keuangan & Usaha',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => '?',
                        'name' => 'Belum Ditentukan',
                        'role' => 'Koordinator Bidang Keuangan & Usaha',
                        'color' => 'green',
                        'vacant' => true,
                    ],
                    'members' => [],
                ],
                [
                    'title' => 'Bidang Keamanan',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => 'S',
                        'name' => 'Sutrisno',
                        'role' => 'Koordinator Bidang Keamanan',
                        'color' => 'blue',
                    ],
                    'members' => [
                        ['initials' => 'T', 'name' => 'Tanyuri', 'role' => 'Bidang Keamanan', 'color' => 'rose'],
                    ],
                ],
                [
                    'title' => 'Bidang Dakwah dan PHBI',
                    'wide' => false,
                    'coordinator' => [
                        'initials' => 'S',
                        'name' => 'Sukono',
                        'role' => 'Koordinator Bidang Dakwah dan PHBI',
                        'color' => 'green',
                    ],
                    'members' => [
                        ['initials' => 'S', 'name' => 'Sumono', 'role' => 'Koordinator Dakwah dan PHBI', 'color' => 'amber'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{
     *     icon: string,
     *     iconBoxClass: string,
     *     title: string,
     *     status: string,
     *     badgeClass: string,
     *     dotClass: string,
     *     description: string,
     *     meta: array<int, string>,
     *     progressLabel: string,
     *     progressValueText: string,
     *     progressValueClass: string,
     *     progressBarClass: string,
     *     progressWidth: int
     * }>
     */
    private function workPrograms(): array
    {
        return [
            [
                'icon' => 'water_drop',
                'iconBoxClass' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                'title' => 'Renovasi Tempat Wudhu & Toilet Akhwat',
                'status' => 'Berjalan',
                'badgeClass' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                'dotClass' => 'bg-tertiary',
                'description' => 'Peningkatan kapasitas kran wudhu menjadi 24 titik, pemasangan keramik anti-slip, dan partisi ramah lansia & disabilitas di lantai dasar.',
                'meta' => ['Target: September 2024', 'Progres Realisasi: 65%', 'Seksi Sarana & Prasarana'],
                'progressLabel' => 'Progres Fisik',
                'progressValueText' => '65%',
                'progressValueClass' => 'text-primary',
                'progressBarClass' => 'bg-tertiary-container',
                'progressWidth' => 65,
            ],
            [
                'icon' => 'phonelink',
                'iconBoxClass' => 'bg-secondary-container text-on-secondary-container',
                'title' => 'Digitalisasi Absensi & Raport Santri TPA Al-Muhajirin',
                'status' => 'Selesai',
                'badgeClass' => 'bg-secondary-container text-on-secondary-container',
                'dotClass' => 'bg-secondary',
                'description' => 'Integrasi sistem absensi kartu RFID dan pelaporan perkembangan hafalan santri melalui portal wali santri secara daring.',
                'meta' => ['Selesai: Juni 2024', 'Penerima Manfaat: 180 Santri', 'Seksi Pendidikan & TPA'],
                'progressLabel' => 'Status Sistem',
                'progressValueText' => '100% Aktif',
                'progressValueClass' => 'text-secondary',
                'progressBarClass' => 'bg-secondary',
                'progressWidth' => 100,
            ],
            [
                'icon' => 'airport_shuttle',
                'iconBoxClass' => 'bg-surface-container-high text-on-surface-variant',
                'title' => 'Pengadaan Mobil Layanan Jenazah Gratis Umat',
                'status' => 'Direncanakan',
                'badgeClass' => 'bg-surface-container-high text-on-surface-variant',
                'dotClass' => 'bg-outline',
                'description' => 'Penggalangan wakaf armada ambulans multifungsi untuk pengantaran jenazah dan tanggap darurat kesehatan warga Komplek RGTC tanpa dipungut biaya.',
                'meta' => ['Target Eksekusi: November 2024', 'Estimasi Anggaran: Rp 220 Juta', 'Seksi Sosial & Ziswaf'],
                'progressLabel' => 'Wakaf Terkumpul',
                'progressValueText' => '35%',
                'progressValueClass' => 'text-tertiary',
                'progressBarClass' => 'bg-tertiary-fixed-dim',
                'progressWidth' => 35,
            ],
            [
                'icon' => 'nightlight',
                'iconBoxClass' => 'bg-surface-container-high text-on-surface-variant',
                'title' => 'Pesantren Kilat Ramadhan & Pembagian Takjil 30 Hari Penuh',
                'status' => 'Direncanakan',
                'badgeClass' => 'bg-surface-container-high text-on-surface-variant',
                'dotClass' => 'bg-outline',
                'description' => "Program intensif tadabbur Al-Qur'an untuk remaja masjid serta penyediaan 300 paket takjil berbuka setiap sore bagi kaum musafir dan dhuafa.",
                'meta' => ['Target: Ramadhan 1446 H', 'Fase: Perumusan Panitia Amaliyah', 'Seksi Dakwah & RISMA'],
                'progressLabel' => 'Kesiapan Konsep',
                'progressValueText' => 'Tahap Awal',
                'progressValueClass' => 'text-on-surface-variant',
                'progressBarClass' => 'bg-outline',
                'progressWidth' => 15,
            ],
        ];
    }
}
