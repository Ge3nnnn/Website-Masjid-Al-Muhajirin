<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Http::preventStrayRequests();
    }

    public function test_home_page_displays_today_indonesian_hijri_date_prayer_times_and_rgtc_maps_link(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-29 13:48:56', 'Asia/Jakarta'));

        Http::fake([
            'api.myquran.com/v2/sholat/jadwal/1301/2026/11/29' => Http::response([
                'status' => true,
                'data' => [
                    'jadwal' => [
                        'subuh' => '04:06',
                        'dzuhur' => '11:44',
                        'ashar' => '15:09',
                        'maghrib' => '17:58',
                        'isya' => '19:12',
                    ],
                ],
            ]),
            'api.myquran.com/v2/cal/hijr/2026-11-29/0' => Http::response([
                'status' => true,
                'data' => [
                    'date' => ['Ahad', '19 Jumadil Akhir 1448 H', '29-11-2026'],
                ],
            ]),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewIs('home');
        $response->assertSeeText('Minggu, 19 Jumadil Akhir 1448 H • 29 November 2026');
        $response->assertSeeText('04:06');
        $response->assertSeeText('11:44');
        $response->assertSeeText('Ashar (Berikutnya)');
        $response->assertSeeText('15:09');
        $response->assertSeeText('Iqamah 15:21');
        $response->assertSeeText('Menuju Ashar :');
        $response->assertSeeText('01:20:04');
        $response->assertSeeText('17:58');
        $response->assertSeeText('19:12');
        $response->assertSee('https://www.google.com/maps/search/?api=1&query=Masjid+Al-Muhajirin+RGTC', false);
        $response->assertSeeText('QRIS Infaq Masjid');
        $response->assertSeeText('Salurkan Infaq & Shadaqah via QRIS');
        $response->assertSeeText('NMID: ID102025000001234');
        $response->assertSeeText('Konfirmasi Infaq via WhatsApp');
        $response->assertSee('https://wa.me/6281318380167?text=Assalamu%27alaikum%2C%20saya%20ingin%20konfirmasi%20infaq%20masjid%20via%20QRIS', false);
        $response->assertDontSeeText('Buka Rekening & Panduan Infaq');
        $response->assertDontSeeText('Program Wakaf Fisik');
        $response->assertDontSeeText('Renovasi Kanopi & Keramik Area Wudhu Jamaah');
        $response->assertDontSeeText('Kajian Akbar Bulanan');
        $response->assertDontSee('lh3.googleusercontent.com', false);
    }

    public function test_home_page_falls_back_offline_and_targets_tomorrow_subuh_after_isya(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-29 21:00:00', 'Asia/Jakarta'));

        Http::fake([
            'api.myquran.com/*' => Http::failedConnection(),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSeeText('Minggu, 19 Jumadil Akhir 1448 H • 29 November 2026');
        $response->assertSeeText('Subuh (Berikutnya)');
        $response->assertSeeText('Menuju Subuh :');
    }
}
