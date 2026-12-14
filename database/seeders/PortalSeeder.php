<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\PollOption;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        if (Ticket::count() === 0) {
            $tickets = [
                [
                    'ticket_code' => 'KTG-PGJ-2026-0247',
                    'type' => 'pengajuan',
                    'category' => 'Mendapatkan Email Resmi Katingan',
                    'applicant_name' => 'Andi Pratama, S.Kom',
                    'agency_unit' => 'Kecamatan Katingan Hilir',
                    'email' => 'andi.pratama@katingankab.go.id',
                    'phone' => '081251200247',
                    'subject' => 'Pembuatan Akun Email Kedinasan Operator Pelayanan',
                    'description' => 'Permohonan pembuatan 2 akun email resmi @katingankab.go.id untuk kebutuhan pendaftaran TTE dan korespondensi dinas.',
                    'target_date' => '2026-12-16',
                    'status' => 'selesai',
                    'admin_note' => 'Akun telah aktif di mail.katingankab.go.id dan panduan login telah dikirim via WhatsApp.',
                ],
                [
                    'ticket_code' => 'KTG-PGJ-2026-0246',
                    'type' => 'pengajuan',
                    'category' => 'Fasilitasi Zoom Meeting',
                    'applicant_name' => 'Dewi Lestari, S.E',
                    'agency_unit' => 'Bappedalitbang Kab. Katingan',
                    'email' => 'dewi.lestari@katingankab.go.id',
                    'phone' => '081349000246',
                    'subject' => 'Fasilitasi Ruang Zoom Rapat Evaluasi Akhir Tahun',
                    'description' => 'Kebutuhan ruang Zoom kapasitas 300 peserta beserta dukungan co-host teknis pada tanggal 19 Desember 2026.',
                    'target_date' => '2026-12-19',
                    'status' => 'diproses',
                    'admin_note' => 'Jadwal telah terverifikasi. Tautan rapat akan dikirim H-1 pelaksanaan.',
                ],
                [
                    'ticket_code' => 'KTG-PGJ-2026-0245',
                    'type' => 'pengajuan',
                    'category' => 'Fasilitasi Jaringan/Internet',
                    'applicant_name' => 'Rahmat Hidayat',
                    'agency_unit' => 'Dinas Kesehatan Kab. Katingan',
                    'email' => 'rahmat.h@katingankab.go.id',
                    'phone' => '085249110245',
                    'subject' => 'Penambahan Bandwidth Sementara Kegiatan Vaksinasi & Pelaporan',
                    'description' => 'Mohon penambahan alokasi bandwidth selama 5 hari kerja untuk sinkronisasi data puskesmas se-Kabupaten Katingan.',
                    'target_date' => '2026-12-18',
                    'status' => 'diproses',
                    'admin_note' => 'Tim Bidang Teknologi & Informatika sedang melakukan penyesuaian profil jalur.',
                ],
                [
                    'ticket_code' => 'KTG-PGJ-2026-0244',
                    'type' => 'pengajuan',
                    'category' => 'Fasilitasi Pendaftaran Tanda Tangan Elektronik',
                    'applicant_name' => 'Yuliana Sari, S.IP',
                    'agency_unit' => 'Sekretariat Daerah Kab. Katingan',
                    'email' => 'yuliana.sari@katingankab.go.id',
                    'phone' => '081255440244',
                    'subject' => 'Pendaftaran Sertifikat Elektronik BSrE Kepala Bagian',
                    'description' => 'Pengajuan aktivasi TTE untuk penandatanganan naskah dinas elektronik pada aplikasi Srikandi.',
                    'target_date' => '2026-12-17',
                    'status' => 'menunggu',
                    'admin_note' => 'Menunggu pemeriksaan kelengkapan surat pengantar oleh Bidang Persandian.',
                ],
                [
                    'ticket_code' => 'KTG-PGJ-2026-0243',
                    'type' => 'pengajuan',
                    'category' => 'Mendapatkan Sub Domain',
                    'applicant_name' => 'Hendra Wijaya',
                    'agency_unit' => 'Pemerintah Desa Tumbang Liting',
                    'email' => 'desa.tumbangliting@katingankab.go.id',
                    'phone' => '082155000243',
                    'subject' => 'Permohonan Subdomain tumbangliting.katingankab.go.id',
                    'description' => 'Pengajuan subdomain dan sertifikat SSL HTTPS untuk portal informasi publik desa.',
                    'target_date' => '2026-12-20',
                    'status' => 'selesai',
                    'admin_note' => 'Subdomain dan SSL aktif. Silakan unggah konten awal sesuai Manual Book Website Desa.',
                ],
                [
                    'ticket_code' => 'KTG-KLH-2026-0027',
                    'type' => 'keluhan',
                    'category' => 'Gangguan Jaringan/Internet',
                    'applicant_name' => 'Budi Santoso',
                    'agency_unit' => 'Dinas Kependudukan dan Pencatatan Sipil',
                    'email' => 'budi.santoso@katingankab.go.id',
                    'phone' => '081351880027',
                    'subject' => 'Koneksi Intranet Loket Pelayanan Terputus Berkala',
                    'description' => 'Sejak pukul 08.30 WIB koneksi intranet di lantai 1 mengalami putus-sambung setiap 10 menit.',
                    'target_date' => '2026-12-14',
                    'status' => 'diproses',
                    'admin_note' => 'Teknisi jaringan menuju lokasi untuk pemeriksaan switch distribusi dan kabel FO.',
                ],
                [
                    'ticket_code' => 'KTG-KLH-2026-0026',
                    'type' => 'keluhan',
                    'category' => 'Error Aplikasi Khusus (yang dibangun Diskominfo Katingan)',
                    'applicant_name' => 'Nadia Kusuma',
                    'agency_unit' => 'Inspektorat Kabupaten Katingan',
                    'email' => 'nadia.kusuma@katingankab.go.id',
                    'phone' => '081251770026',
                    'subject' => 'Gagal Ekspor Laporan PDF pada Portal Monitoring',
                    'description' => 'Saat menekan tombol cetak laporan triwulan IV muncul pesan kesalahan server 500.',
                    'target_date' => '2026-12-15',
                    'status' => 'selesai',
                    'admin_note' => 'Perbaikan template PDF telah diterapkan pada server produksi dan diuji normal.',
                ],
            ];

            foreach ($tickets as $ticket) {
                Ticket::create($ticket);
            }
        }

        if (PollOption::count() === 0) {
            PollOption::insert([
                [
                    'label' => 'Sangat Memuaskan',
                    'description' => 'Informasi mudah ditemukan, tampilan tenang, dan layanan Help Desk responsif.',
                    'votes' => 782,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'label' => 'Memuaskan',
                    'description' => 'Layanan berjalan baik dan jelas, masih ada ruang penyempurnaan fitur.',
                    'votes' => 544,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'label' => 'Cukup / Perlu Ditingkatkan',
                    'description' => 'Perlu penambahan informasi layanan dan percepatan waktu respons teknis.',
                    'votes' => 145,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Download::count() === 0) {
            $docs = [
                [
                    'title' => 'Pengumuman Hasil Seleksi Tenaga Teknis & Layanan Informasi Publik 2026',
                    'category' => 'Pengumuman',
                    'file_type' => 'PDF',
                    'file_size' => '1.4 MB',
                    'published_at' => '2026-12-10',
                    'download_count' => 512,
                    'summary' => 'Dokumen resmi hasil seleksi penerimaan tenaga pendukung layanan digital di lingkungan DISKOMINFOSANTIK Kabupaten Katingan.',
                ],
                [
                    'title' => 'Manual Book Pengelolaan Website Desa Kabupaten Katingan',
                    'category' => 'Manual Book',
                    'file_type' => 'PDF',
                    'file_size' => '3.8 MB',
                    'published_at' => '2026-08-19',
                    'download_count' => 428,
                    'summary' => 'Panduan langkah demi langkah bagi operator desa dalam mengelola berita, transparansi APBDes, dan keamanan akun website desa.',
                ],
                [
                    'title' => 'RKA DISKOMINFOSANTIK Kabupaten Katingan Tahun Anggaran 2026',
                    'category' => 'Keuangan',
                    'file_type' => 'PDF',
                    'file_size' => '2.6 MB',
                    'published_at' => '2026-08-17',
                    'download_count' => 319,
                    'summary' => 'Rencana Kerja dan Anggaran (RKA) resmi sebagai wujud keterbukaan informasi pengelolaan anggaran daerah.',
                ],
                [
                    'title' => 'Daftar Aset dan Inventaris DISKOMINFOSANTIK Kabupaten Katingan 2026',
                    'category' => 'Keuangan',
                    'file_type' => 'PDF',
                    'file_size' => '1.9 MB',
                    'published_at' => '2026-08-04',
                    'download_count' => 245,
                    'summary' => 'Rekapitulasi aset barang milik daerah dan inventaris perangkat infrastruktur TIK.',
                ],
                [
                    'title' => 'SOP Pengajuan Layanan Email Resmi, Subdomain, Hosting & Jaringan',
                    'category' => 'SOP',
                    'file_type' => 'PDF',
                    'file_size' => '980 KB',
                    'published_at' => '2026-07-22',
                    'download_count' => 614,
                    'summary' => 'Standar Operasional Prosedur lengkap persyaratan, alur verifikasi, dan janji layanan (SLA) Help Desk DISKOMINFOSANTIK.',
                ],
                [
                    'title' => 'SOP Fasilitasi Pendaftaran Tanda Tangan Elektronik (TTE) BSrE',
                    'category' => 'SOP',
                    'file_type' => 'PDF',
                    'file_size' => '840 KB',
                    'published_at' => '2026-07-15',
                    'download_count' => 387,
                    'summary' => 'Prosedur resmi pengajuan, validasi identitas ASN, dan aktivasi sertifikat elektronik daerah.',
                ],
                [
                    'title' => 'Laporan Realisasi Anggaran (LRA) & CALK Semester I 2026',
                    'category' => 'Keuangan',
                    'file_type' => 'PDF',
                    'file_size' => '3.1 MB',
                    'published_at' => '2026-07-08',
                    'download_count' => 274,
                    'summary' => 'Laporan Realisasi Anggaran beserta Catatan atas Laporan Keuangan untuk publikasi keterbukaan informasi.',
                ],
                [
                    'title' => 'Rencana Strategis (RENSTRA) & RENJA DISKOMINFOSANTIK 2025–2029',
                    'category' => 'Perencanaan',
                    'file_type' => 'PDF',
                    'file_size' => '4.5 MB',
                    'published_at' => '2026-05-12',
                    'download_count' => 461,
                    'summary' => 'Dokumen arah kebijakan, sasaran strategis transformasi digital, dan indikator kinerja utama 5 tahunan.',
                ],
                [
                    'title' => 'SOP Penanganan Gangguan Jaringan & Pemeliharaan Smart City CCTV',
                    'category' => 'SOP',
                    'file_type' => 'PDF',
                    'file_size' => '760 KB',
                    'published_at' => '2026-04-29',
                    'download_count' => 298,
                    'summary' => 'Alur pelaporan insiden, eskalasi tim lapangan, dan target waktu pemulihan infrastruktur TIK daerah.',
                ],
                [
                    'title' => 'Neraca Keuangan & Laporan Kinerja Instansi Pemerintah (LKjIP)',
                    'category' => 'Keuangan',
                    'file_type' => 'PDF',
                    'file_size' => '2.2 MB',
                    'published_at' => '2026-03-18',
                    'download_count' => 332,
                    'summary' => 'Laporan capaian kinerja dan posisi keuangan perangkat daerah Kabupaten Katingan.',
                ],
            ];

            foreach ($docs as $doc) {
                Download::create($doc);
            }
        }
    }
}
