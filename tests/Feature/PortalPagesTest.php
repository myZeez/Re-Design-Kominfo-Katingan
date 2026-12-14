<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\PollOption;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalSeeder::class);
    }

    public function test_all_public_get_routes_render_successfully(): void
    {
        $routes = [
            '/' => 'DISKOMINFOSANTIK',
            '/profil' => 'Tentang DISKOMINFOSANTIK',
            '/struktur-organisasi' => 'Hotden Manto Manalu',
            '/bidang/4' => 'Bagian Sekretariat',
            '/bidang/5' => 'Bidang Teknologi dan Informatika',
            '/bidang/6' => 'Bidang Persandian dan Statistik',
            '/bidang/7' => 'Bidang Pengelolaan Informasi Publik',
            '/bidang/8' => 'Bidang Pengelolaan Komunikasi Publik',
            '/katalog-layanan' => 'Katalog Layanan Digital',
            '/pengajuan' => 'Pengajuan Layanan TIK',
            '/keluhan' => 'Laporan Keluhan TIK',
            '/cctv' => 'Smart City CCTV Katingan',
            '/berita' => 'Berita & Informasi Daerah',
            '/berita/324' => 'DISKOMINFOSANTIK Katingan Perkuat Tata Kelola SPBE',
            '/galeri' => 'Galeri Kegiatan',
            '/unduhan' => 'Dokumen & Unduhan Publik',
            '/jajak-pendapat' => 'Jajak Pendapat Layanan',
            '/hubungi-kami' => 'Hubungi Kami',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee($expectedText);
        }
    }

    public function test_pengajuan_submission_persists_and_tracks_ticket(): void
    {
        $response = $this->post('/pengajuan', [
            'applicant_name' => 'Rizky Saputra',
            'agency_unit' => 'Dinas Pendidikan Kab. Katingan',
            'email' => 'rizky@katingankab.go.id',
            'phone' => '081234567890',
            'category' => 'Mendapatkan Email Resmi Katingan',
            'subject' => 'Pembuatan Email Operator Sekolah',
            'description' => 'Permohonan pembuatan akun email resmi untuk korespondensi dinas pendidikan.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'type' => 'pengajuan',
            'applicant_name' => 'Rizky Saputra',
        ]);
    }

    public function test_keluhan_submission_persists(): void
    {
        $response = $this->post('/keluhan', [
            'applicant_name' => 'Siti Rahma',
            'agency_unit' => 'Kecamatan Tewang Sangalang Garing',
            'email' => 'siti@katingankab.go.id',
            'phone' => '081234567891',
            'category' => 'Gangguan Jaringan/Internet',
            'subject' => 'Koneksi Internet Kantor Terputus',
            'description' => 'Koneksi internet di ruang pelayanan terputus sejak pukul 08.00 WIB pagi ini.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'type' => 'keluhan',
            'applicant_name' => 'Siti Rahma',
        ]);
    }

    public function test_poll_vote_increments_and_contact_persists(): void
    {
        $option = PollOption::firstOrFail();
        $before = $option->votes;

        $this->post('/jajak-pendapat', ['option_id' => $option->id])->assertRedirect('/jajak-pendapat');
        $this->assertSame($before + 1, $option->fresh()->votes);

        $this->post('/hubungi-kami', [
            'name' => 'Warga Katingan',
            'contact' => '081200001111',
            'subject' => 'Informasi Layanan Publik',
            'message' => 'Mohon informasi jadwal pelatihan operator website desa bulan depan.',
        ])->assertRedirect('/hubungi-kami');

        $this->assertDatabaseHas('contact_messages', ['name' => 'Warga Katingan']);
    }

    public function test_download_route_tracks_count_and_returns_pdf(): void
    {
        $doc = Download::firstOrFail();
        $before = $doc->download_count;

        $response = $this->get("/unduhan/file/{$doc->id}");
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame($before + 1, $doc->fresh()->download_count);
    }
}
