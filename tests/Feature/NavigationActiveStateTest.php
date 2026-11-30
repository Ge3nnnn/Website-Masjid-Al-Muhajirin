<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NavigationActiveStateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Http::preventStrayRequests();
        Http::fake([
            'api.myquran.com/*' => Http::failedConnection(),
        ]);
    }

    /**
     * @return array<string, array{routeName: string, expectedView: string, expectedNavKey: string, expectedHeading: string}>
     */
    public static function navigationPagesProvider(): array
    {
        return [
            'beranda' => [
                'routeName' => 'home',
                'expectedView' => 'home',
                'expectedNavKey' => 'home',
                'expectedHeading' => "Selamat Datang di Masjid Jami' Al-Muhajirin",
            ],
            'profil' => [
                'routeName' => 'profil',
                'expectedView' => 'profil',
                'expectedNavKey' => 'profil',
                'expectedHeading' => "Mengenal Khidmat Masjid Jami' Al-Muhajirin",
            ],
            'fasilitas' => [
                'routeName' => 'fasilitas',
                'expectedView' => 'fasilitas',
                'expectedNavKey' => 'fasilitas',
                'expectedHeading' => "Fasilitas Masjid Jami' Al-Muhajirin",
            ],
            'kegiatan' => [
                'routeName' => 'kegiatan',
                'expectedView' => 'kegiatan',
                'expectedNavKey' => 'kegiatan',
                'expectedHeading' => 'Jadwal Kegiatan & Kajian Islam',
            ],
            'infaq' => [
                'routeName' => 'infaq',
                'expectedView' => 'infaq',
                'expectedNavKey' => 'infaq',
                'expectedHeading' => 'Salurkan Infaq & Wakaf Terbaik Anda',
            ],
            'laporan' => [
                'routeName' => 'laporan',
                'expectedView' => 'laporan-keuangan',
                'expectedNavKey' => 'laporan',
                'expectedHeading' => 'Laporan Keuangan Kas Masjid',
            ],
        ];
    }

    #[DataProvider('navigationPagesProvider')]
    public function test_active_green_background_follows_current_page_across_navigation(
        string $routeName,
        string $expectedView,
        string $expectedNavKey,
        string $expectedHeading,
    ): void {
        $response = $this->get(route($routeName));

        $response->assertOk();
        $response->assertViewIs($expectedView);
        $response->assertSeeText($expectedHeading);
        $response->assertDontSeeText('Kajian Akbar Bulanan');
        $response->assertDontSee('Portal Jamaah', false);
        $response->assertDontSee('lh3.googleusercontent.com', false);

        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($response->getContent());
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $navLinks = $xpath->query('//header//nav//a[@data-nav-key]');

        $this->assertNotFalse($navLinks);
        $this->assertSame(12, $navLinks->length);

        $activeCount = 0;

        foreach ($navLinks as $link) {
            $navKey = $link->attributes?->getNamedItem('data-nav-key')?->nodeValue;
            $className = $link->attributes?->getNamedItem('class')?->nodeValue ?? '';
            $ariaCurrent = $link->attributes?->getNamedItem('aria-current')?->nodeValue;

            if ($navKey === $expectedNavKey) {
                $activeCount++;
                $this->assertStringContainsString('bg-primary-container', $className);
                $this->assertStringContainsString('text-on-primary', $className);
                $this->assertSame('page', $ariaCurrent);
            } else {
                $this->assertStringNotContainsString('bg-primary-container', $className);
                $this->assertNull($ariaCurrent);
            }
        }

        $this->assertSame(2, $activeCount);
    }

    public function test_profil_page_points_google_maps_links_to_masjid_al_muhajirin_rgtc(): void
    {
        $response = $this->get(route('profil'));

        $response->assertOk();
        $response->assertSee('https://www.google.com/maps/search/?api=1&query=Masjid+Al-Muhajirin+RGTC', false);
        $response->assertSee('https://maps.google.com/maps?q=Masjid+Al-Muhajirin+RGTC&t=&z=17&ie=UTF8&iwloc=&output=embed', false);
    }

    public function test_profil_page_renders_actual_dkm_organization_structure(): void
    {
        $response = $this->get(route('profil'));

        $response->assertOk();
        $response->assertSeeText('Mochamad Daroni, SM');
        $response->assertSeeText('Muhammad Al Hardi');
        $response->assertSeeText('Muhammad Idris');
        $response->assertSeeText('Ricky Felani');
        $response->assertSeeText('Fazle Kresna Nugraha');
        $response->assertSeeText('Obay Sobari');
        $response->assertSeeText('Rahmat');
        $response->assertSeeText('Muhammad Qisom');
        $response->assertSeeText('Ahmad Tosari');
        $response->assertSeeText('Farida S,Pd');
        $response->assertSeeText('Suratno');
        $response->assertSeeText('Adi Koswara');
        $response->assertSeeText('Koordinator Bidang Keuangan & Usaha');
        $response->assertSeeText('Sugeng Riadi');
        $response->assertSeeText('Sutrisno');
        $response->assertSeeText('Tanyuri');
        $response->assertSeeText('Sukono');
        $response->assertSeeText('Sumono');
        $response->assertDontSeeText('H. Muhammad Ridwan, S.E.');
    }

    public function test_infaq_page_displays_dummy_qris_without_wakaf_highlight_card(): void
    {
        $response = $this->get(route('infaq'));

        $response->assertOk();
        $response->assertDontSeeText('Program Wakaf Fisik');
        $response->assertDontSeeText('Renovasi Kanopi & Keramik Area Wudhu Jamaah');
        $response->assertDontSeeText('Konfirmasi Wakaf via WhatsApp');
        $response->assertSeeText('QRIS Infaq Masjid');
        $response->assertSeeText('Infaq & Shadaqah Praktis via QRIS');
        $response->assertSeeText('NMID: ID102025000001234');
        $response->assertSeeText('Nomor Rekening Resmi DKM Al-Muhajirin');
    }
}
