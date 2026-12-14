<?php

namespace App\Services;

class KominfoData
{
    public static function agency(): array
    {
        return [
            'short_name' => 'DISKOMINFOSANTIK',
            'full_name' => 'Dinas Komunikasi, Informatika, Persandian, dan Statistik Kabupaten Katingan',
            'regency' => 'Kabupaten Katingan',
            'province' => 'Kalimantan Tengah',
            'tagline' => 'Transformasi digital dan keterbukaan informasi publik untuk masyarakat Katingan.',
            'address' => 'Kasongan Lama, Katingan Hilir, Kabupaten Katingan, Kalimantan Tengah 74413',
            'coordinates' => [
                'lat' => -1.8732723,
                'lng' => 113.4184596,
                'plus_code' => '4CG9+M9, Kasongan Lama',
            ],
            'phone' => '+62 536 4043 574',
            'whatsapp_url' => 'https://wa.me/625364043574',
            'email' => 'diskominfopersantik@katingankab.go.id',
            'hours' => [
                'Senin – Kamis: 07.30 – 16.00 WIB',
                'Jumat: 07.30 – 16.30 WIB',
            ],
            'youtube_profile_id' => 'db32p4TBCqw',
            'youtube_profile_url' => 'https://www.youtube.com/watch?v=db32p4TBCqw',
            'pandu_apk_url' => 'https://www.katingankab.go.id/apk/pandu_1.2.apk',
            'socials' => [
                ['name' => 'Facebook', 'handle' => '@diskominfo.kabupatenkatingan', 'url' => 'https://www.facebook.com/diskominfo.kabupatenkatingan/'],
                ['name' => 'Instagram', 'handle' => '@kominfo_katingan', 'url' => 'https://www.instagram.com/kominfo_katingan/'],
                ['name' => 'YouTube', 'handle' => 'DISKOMINFOSANTIK Katingan', 'url' => 'https://www.youtube.com/watch?v=db32p4TBCqw'],
            ],
            'ecosystem' => [
                ['name' => 'Portal Katingan', 'desc' => 'Portal Resmi Pemerintah Kab. Katingan', 'url' => 'https://portal.katingankab.go.id/'],
                ['name' => 'PPID Katingan', 'desc' => 'Pejabat Pengelola Informasi & Dokumentasi', 'url' => 'https://ppid.katingankab.go.id/'],
                ['name' => 'SP4N-LAPOR!', 'desc' => 'Layanan Aspirasi & Pengaduan Online Rakyat', 'url' => 'https://www.lapor.go.id/'],
                ['name' => 'Webmail Resmi', 'desc' => 'Surel Kedinasan @katingankab.go.id', 'url' => 'https://mail.katingankab.go.id/mail/'],
            ],
            'visitors' => [
                'today' => 440,
                'total' => 872074,
            ],
        ];
    }

    public static function leaders(): array
    {
        return [
            [
                'name' => 'Hotden Manto Manalu, S.Si., Apt., M.Si',
                'role' => 'Kepala Dinas',
                'tier' => 'kepala',
                'nip' => '19711119 200012 1 001',
                'bidang_id' => null,
                'initials' => 'HM',
                'summary' => 'Memimpin perumusan kebijakan, pembinaan, dan pelaksanaan urusan komunikasi, informatika, persandian, serta statistik sektoral di Kabupaten Katingan.',
            ],
            [
                'name' => 'Siti Mariati, S.Sos',
                'role' => 'Sekretaris Dinas',
                'tier' => 'sekretaris',
                'nip' => '19711109 199103 2 005',
                'bidang_id' => 4,
                'initials' => 'SM',
                'summary' => 'Mengkoordinasikan kesekretariatan, perencanaan program, pengelolaan keuangan, kepegawaian, serta administrasi umum perangkat dinas.',
            ],
        ];
    }

    public static function bidangs(): array
    {
        return [
            4 => [
                'id' => 4,
                'code' => 'BID-01',
                'name' => 'Bagian Sekretariat',
                'short' => 'Sekretariat',
                'description' => 'Unsur pendukung administrasi dan operasional dinas yang mengelola perencanaan program, keuangan, kepegawaian, aset, serta urusan umum dan tata usaha.',
                'duties' => [
                    'Penyusunan rencana strategis (RENSTRA), rencana kerja (RENJA), dan evaluasi kinerja dinas.',
                    'Pengelolaan anggaran, perbendaharaan, akuntansi, dan pelaporan keuangan daerah (RKA, LRA, CALK, Neraca).',
                    'Pembinaan administrasi kepegawaian, tata naskah dinas, kearsipan, serta inventarisasi aset.',
                ],
                'staff' => [
                    [
                        'name' => 'Siti Mariati, S.Sos',
                        'role' => 'Sekretaris Dinas',
                        'nip' => '19711109 199103 2 005',
                        'initials' => 'SM',
                    ],
                ],
            ],
            5 => [
                'id' => 5,
                'code' => 'BID-02',
                'name' => 'Bidang Teknologi dan Informatika',
                'short' => 'Teknologi & Informatika',
                'description' => 'Menangani pengembangan dan pengelolaan teknologi informasi, infrastruktur jaringan intranet/internet, sistem informasi pemerintahan, keamanan jaringan, serta tata kelola SPBE.',
                'duties' => [
                    'Pembangunan, integrasi, dan pemeliharaan aplikasi layanan publik serta sistem pemerintahan berbasis elektronik (SPBE).',
                    'Pengelolaan pusat data daerah, layanan hosting, subdomain katingankab.go.id, dan email resmi kedinasan.',
                    'Penyediaan, pemeliharaan, dan penanganan gangguan jaringan intranet/internet perangkat daerah serta titik Smart City CCTV.',
                ],
                'staff' => [],
            ],
            6 => [
                'id' => 6,
                'code' => 'BID-03',
                'name' => 'Bidang Persandian dan Statistik',
                'short' => 'Persandian & Statistik',
                'description' => 'Menyelenggarakan pengamanan informasi pemerintah daerah melalui layanan persandian, tanda tangan elektronik (TTE), serta penyediaan data statistik sektoral yang akurat dan terpercaya.',
                'duties' => [
                    'Fasilitasi pendaftaran dan pemanfaatan Sertifikat Elektronik / Tanda Tangan Elektronik (TTE) BSrE.',
                    'Audit keamanan informasi, manajemen risiko keamanan SPBE, dan perlindungan data strategis daerah.',
                    'Pembinaan, pengumpulan, kompilasi, dan publikasi statistik sektoral mendukung Satu Data Indonesia Kabupaten Katingan.',
                ],
                'staff' => [],
            ],
            7 => [
                'id' => 7,
                'code' => 'BID-04',
                'name' => 'Bidang Pengelolaan Informasi Publik',
                'short' => 'Informasi Publik',
                'description' => 'Mengelola penyediaan, kurasi, distribusi, dan dokumentasi informasi publik sesuai prinsip keterbukaan informasi publik dan layanan PPID Kabupaten Katingan.',
                'duties' => [
                    'Pengelolaan layanan Pejabat Pengelola Informasi dan Dokumentasi (PPID) serta daftar informasi publik daerah.',
                    'Penyediaan layanan fasilitasi konferensi video (Zoom Meeting) dan dukungan infrastruktur diseminasi publik.',
                    'Dokumentasi, pengarsipan, dan pelayanan permintaan informasi maupun rekaman publik sesuai ketentuan.',
                ],
                'staff' => [],
            ],
            8 => [
                'id' => 8,
                'code' => 'BID-05',
                'name' => 'Bidang Pengelolaan Komunikasi Publik',
                'short' => 'Komunikasi Publik',
                'description' => 'Merumuskan strategi komunikasi pemerintah daerah, penyebarluasan kebijakan pembangunan, produksi konten multimedia, peliputan kegiatan, serta kemitraan dengan media massa.',
                'duties' => [
                    'Peliputan kegiatan resmi Pemerintah Kabupaten Katingan, produksi berita, foto, dan video publikasi.',
                    'Pengelolaan kanal media resmi pemerintah daerah, media sosial, serta edukasi literasi digital masyarakat.',
                    'Pembinaan kemitraan media massa dan pemantauan isu publik secara akurat dan berimbang.',
                ],
                'staff' => [],
            ],
        ];
    }

    public static function services(): array
    {
        return [
            [
                'number' => '01',
                'slug' => 'jaringan-intranet-internet',
                'title' => 'Pengajuan Jaringan Intranet & Internet',
                'short_desc' => 'Fasilitasi sambungan jaringan intranet dan internet bagi Perangkat Daerah, kecamatan, serta unit layanan publik di Kabupaten Katingan.',
                'fee' => 'Gratis',
                'sla' => 'Verifikasi maks. 3 hari kerja · Instalasi ±2 hari kerja',
                'helpdesk_category' => 'Fasilitasi Jaringan/Internet',
                'icon' => 'wifi',
                'requirements' => [
                    'Surat pengantar resmi dari Kepala Perangkat Daerah / Unit Kerja.',
                    'Lokasi titik pemasangan dan penanggung jawab teknis lapangan.',
                    'Ketersediaan jalur listrik dan perangkat penerima standar.',
                ],
                'steps' => [
                    'Ajukan permohonan melalui Help Desk Pengajuan dengan melampirkan surat pengantar.',
                    'Tim Bidang Teknologi & Informatika melakukan verifikasi dan survei lokasi.',
                    'Instalasi, pengujian konektivitas, dan penandatanganan berita acara serah terima.',
                ],
            ],
            [
                'number' => '02',
                'slug' => 'integrasi-sistem-informasi',
                'title' => 'Integrasi Sistem Informasi Daerah',
                'short_desc' => 'Interoperabilitas dan pertukaran data antar-aplikasi perangkat daerah menuju arsitektur Satu Data dan SPBE terpadu.',
                'fee' => 'Gratis',
                'sla' => '30 – 45 hari kerja sesuai kompleksitas API',
                'helpdesk_category' => 'Pembangunan/Pengembangan Aplikasi',
                'icon' => 'layers',
                'requirements' => [
                    'Surat permohonan resmi integrasi sistem informasi.',
                    'Dokumentasi teknis API / skema data kedua sistem.',
                    'Persetujuan pemilik data terkait keamanan dan privasi.',
                ],
                'steps' => [
                    'Kirim permohonan integrasi beserta dokumen spesifikasi teknis.',
                    'Rapat analisis kebutuhan, keamanan data, dan pemetaan endpoint.',
                    'Pengembangan konektor, uji coba sandbox, dan aktivasi produksi.',
                ],
            ],
            [
                'number' => '03',
                'slug' => 'subdomain-dan-hosting',
                'title' => 'Pengajuan Subdomain atau Hosting',
                'short_desc' => 'Pemberian nama subdomain resmi *.katingankab.go.id serta alokasi server hosting pada pusat data pemerintah daerah.',
                'fee' => 'Gratis',
                'sla' => 'Verifikasi 15 menit – 1 hari · Setup 1 – 3 hari kerja',
                'helpdesk_category' => 'Mendapatkan Sub Domain',
                'icon' => 'globe',
                'requirements' => [
                    'Surat permohonan resmi dari Perangkat Daerah atau Pemerintah Desa.',
                    'Nama subdomain yang diajukan dan tujuan pemanfaatan aplikasi/website.',
                    'Data penanggung jawab pengelola teknis (nama, NIP, email, nomor WhatsApp).',
                ],
                'steps' => [
                    'Isi formulir Help Desk kategori Sub Domain atau Hosting Aplikasi.',
                    'Verifikasi kelayakan nama domain dan pemeriksaan keamanan dasar aplikasi.',
                    'Konfigurasi DNS, sertifikat SSL HTTPS, dan penyerahan kredensial akses.',
                ],
            ],
            [
                'number' => '04',
                'slug' => 'manajemen-risiko-spbe',
                'title' => 'Pendampingan & Manajemen Risiko SPBE',
                'short_desc' => 'Konsultasi tata kelola, evaluasi indeks, serta penyusunan dokumen manajemen risiko Sistem Pemerintahan Berbasis Elektronik (SPBE).',
                'fee' => 'Gratis',
                'sla' => 'Terjadwal sesuai SOP pendampingan perangkat daerah',
                'helpdesk_category' => 'Pembangunan/Pengembangan Aplikasi',
                'icon' => 'shield',
                'requirements' => [
                    'Surat permintaan pendampingan dari Perangkat Daerah.',
                    'Daftar proses bisnis, aset TIK, dan layanan digital yang dikelola.',
                    'Penunjukan tim operator SPBE di unit kerja terkait.',
                ],
                'steps' => [
                    'Pengajuan jadwal pendampingan melalui Help Desk atau surat dinas.',
                    'Sesi pemetaan aset, identifikasi risiko, dan rencana mitigasi.',
                    'Finalisasi matriks risiko SPBE untuk pelaporan evaluasi tahunan.',
                ],
            ],
            [
                'number' => '05',
                'slug' => 'penambahan-bandwidth',
                'title' => 'Penambahan Bandwidth Perangkat Daerah',
                'short_desc' => 'Penyesuaian kapasitas jalur internet sementara maupun permanen untuk kegiatan prioritas, rapat daring, atau peningkatan trafik layanan.',
                'fee' => 'Gratis',
                'sla' => 'Maksimal 2 hari kerja',
                'helpdesk_category' => 'Fasilitasi Jaringan/Internet',
                'icon' => 'gauge',
                'requirements' => [
                    'Surat permohonan penambahan bandwidth beserta alasan kebutuhan.',
                    'Informasi jenis kegiatan dan durasi penggunaan (bila bersifat sementara).',
                ],
                'steps' => [
                    'Kirim permohonan melalui Help Desk dengan mencantumkan kapasitas target.',
                    'Evaluasi beban jaringan dan ketersediaan alokasi bandwidth pusat.',
                    'Konfigurasi profil bandwidth dan konfirmasi ke penanggung jawab unit.',
                ],
            ],
            [
                'number' => '06',
                'slug' => 'penanganan-gangguan-tik',
                'title' => 'Penanganan Gangguan TIK & Jaringan',
                'short_desc' => 'Respons teknis cepat atas kendala koneksi internet, akses aplikasi daerah, maupun infrastruktur TIK di lingkungan Pemerintah Kabupaten Katingan.',
                'fee' => 'Gratis',
                'sla' => 'Maksimal 3 hari kerja (prioritas untuk gangguan kritis)',
                'helpdesk_category' => 'Gangguan Jaringan/Internet',
                'is_complaint' => true,
                'icon' => 'wrench',
                'requirements' => [
                    'Uraian gejala gangguan dan lokasi perangkat/ruangan terdampak.',
                    'Tangkapan layar pesan galat (jika gangguan terjadi pada aplikasi).',
                ],
                'steps' => [
                    'Laporkan gangguan melalui menu Help Desk Keluhan untuk mendapatkan nomor tiket.',
                    'Tim teknis melakukan diagnosa jarak jauh atau kunjungan lapangan.',
                    'Pemulihan layanan, pengujian ulang, dan penutupan tiket laporan.',
                ],
            ],
            [
                'number' => '07',
                'slug' => 'email-kedinasan',
                'title' => 'Pembuatan atau Reset Akun Email Kedinasan',
                'short_desc' => 'Penerbitan akun surel resmi pemerintah daerah (@katingankab.go.id) serta pemulihan kata sandi untuk ASN dan unit kerja.',
                'fee' => 'Gratis',
                'sla' => 'Maksimal 2 hari kerja',
                'helpdesk_category' => 'Mendapatkan Email Resmi Katingan',
                'icon' => 'mail',
                'requirements' => [
                    'Surat pengantar dari unit kerja atau kartu identitas ASN/SK penugasan.',
                    'Nama lengkap, NIP, jabatan, dan nomor WhatsApp aktif untuk pengiriman kredensial.',
                ],
                'steps' => [
                    'Pilih kategori Mendapatkan Email Resmi Katingan pada Help Desk Pengajuan.',
                    'Verifikasi identitas pemohon dan kesesuaian penamaan akun.',
                    'Aktivasi akun melalui server mail.katingankab.go.id dan pengiriman panduan login.',
                ],
            ],
            [
                'number' => '08',
                'slug' => 'pembangunan-aplikasi',
                'title' => 'Pembangunan & Pengembangan Aplikasi',
                'short_desc' => 'Perancangan, pengembangan, serta pembaruan aplikasi web/layanan digital khusus guna mempercepat pelayanan publik perangkat daerah.',
                'fee' => 'Gratis',
                'sla' => 'Verifikasi maks. 3 hari kerja · Pengembangan ±30 – 45 hari kerja',
                'helpdesk_category' => 'Pembangunan/Pengembangan Aplikasi',
                'icon' => 'code',
                'requirements' => [
                    'Surat permohonan resmi dan Kerangka Acuan Kerja (KAK) / proses bisnis.',
                    'Rancangan alur layanan dan contoh format laporan yang dibutuhkan.',
                    'Penunjukan narahubung (product owner) dari perangkat daerah pengusul.',
                ],
                'steps' => [
                    'Ajukan proposal kebutuhan aplikasi melalui Help Desk Pengajuan.',
                    'Diskusi analisis kebutuhan, keselarasan arsitektur SPBE, dan jadwal pengerjaan.',
                    'Pengembangan iteratif, uji terima pengguna (UAT), pelatihan operator, dan rilis.',
                ],
            ],
        ];
    }

    public static function faqs(): array
    {
        return [
            [
                'q' => 'Apakah seluruh layanan TIK di DISKOMINFOSANTIK Kabupaten Katingan dikenakan biaya?',
                'a' => 'Tidak. Seluruh layanan publik dan fasilitasi TIK yang tercantum pada Katalog Layanan DISKOMINFOSANTIK Kabupaten Katingan diselenggarakan secara gratis (Rp 0) sesuai standar pelayanan publik.',
            ],
            [
                'q' => 'Siapa yang berhak mengajukan akun email resmi @katingankab.go.id?',
                'a' => 'Aparatur Sipil Negara (ASN), Pejabat Struktural/Fungsional, Perangkat Daerah, Kecamatan, Kelurahan, serta unit layanan resmi di lingkungan Pemerintah Kabupaten Katingan.',
            ],
            [
                'q' => 'Bagaimana cara mengajukan pembuatan akun email kedinasan baru?',
                'a' => 'Buka halaman Help Desk Pengajuan, pilih kategori "Mendapatkan Email Resmi Katingan", lengkapi data pemohon, unggah surat pengantar resmi dalam format PDF/JPG (maks. 5 MB), lalu kirim untuk memperoleh kode tiket pelacakan.',
            ],
            [
                'q' => 'Bagaimana jika saya lupa kata sandi email resmi katingankab.go.id?',
                'a' => 'Anda dapat mengajukan permintaan reset kata sandi melalui Help Desk Pengajuan dengan menyertakan alamat email terdaftar dan verifikasi identitas ASN. Proses pemulihan memerlukan waktu maksimal 2 hari kerja.',
            ],
            [
                'q' => 'Di mana alamat resmi untuk mengakses webmail Pemerintah Kabupaten Katingan?',
                'a' => 'Surel kedinasan dapat diakses melalui peramban web pada alamat https://mail.katingankab.go.id/mail/ menggunakan akun dan kata sandi yang telah diaktifkan.',
            ],
            [
                'q' => 'Apakah email resmi @katingankab.go.id dapat digunakan untuk pendaftaran Tanda Tangan Elektronik (TTE)?',
                'a' => 'Ya. Alamat email resmi domain pemerintah (.go.id) merupakan salah satu persyaratan utama dalam fasilitasi pendaftaran sertifikat elektronik / TTE melalui Balai Sertifikasi Elektronik (BSrE).',
            ],
            [
                'q' => 'Dokumen apa saja yang wajib dilampirkan saat mengajukan layanan di Help Desk?',
                'a' => 'Setiap pengajuan layanan wajib melampirkan Surat Pengantar resmi dari pimpinan unit kerja/perangkat daerah dalam format PDF atau gambar (maksimal 5 MB), serta lampiran pendukung jika diperlukan.',
            ],
            [
                'q' => 'Bagaimana cara melacak progres permohonan atau keluhan yang sudah dikirim?',
                'a' => 'Gunakan tab "Lacak Status Tiket" pada halaman Pengajuan atau Keluhan dengan memasukkan kode tiket unik (contoh: KTG-PGJ-2026-0247) atau alamat email pemohon.',
            ],
            [
                'q' => 'Berapa lama proses verifikasi pengajuan subdomain dan hosting website desa atau OPD?',
                'a' => 'Verifikasi administratif memerlukan waktu 15 menit hingga 1 hari kerja, sedangkan penyiapan DNS, SSL, dan ruang hosting diselesaikan dalam 1 sampai 3 hari kerja.',
            ],
            [
                'q' => 'Bagaimana jika terjadi gangguan jaringan mendadak di kantor perangkat daerah?',
                'a' => 'Segera buat tiket pada menu Help Desk Keluhan kategori "Gangguan Jaringan/Internet" dan hubungi kanal WhatsApp layanan kami (+62 536 4043 574) dengan menyertakan kode tiket agar tim teknis dapat langsung menindaklanjuti.',
            ],
        ];
    }

    public static function pengajuanCategories(): array
    {
        return [
            ['name' => 'Mendapatkan Email Resmi Katingan', 'baseline' => 105],
            ['name' => 'Fasilitasi Zoom Meeting', 'baseline' => 58],
            ['name' => 'Fasilitasi Jaringan/Internet', 'baseline' => 32],
            ['name' => 'Fasilitasi Pendaftaran Tanda Tangan Elektronik', 'baseline' => 17],
            ['name' => 'Pembangunan/Pengembangan Aplikasi', 'baseline' => 11],
            ['name' => 'Hosting Aplikasi', 'baseline' => 7],
            ['name' => 'Mendapatkan Sub Domain', 'baseline' => 6],
            ['name' => 'Data Rekaman CCTV', 'baseline' => 4],
            ['name' => 'Pembuatan Video', 'baseline' => 3],
            ['name' => 'Peliputan', 'baseline' => 3],
            ['name' => 'Pembuatan Konten', 'baseline' => 1],
        ];
    }

    public static function keluhanCategories(): array
    {
        return [
            ['name' => 'Gangguan Jaringan/Internet', 'baseline' => 19],
            ['name' => 'Error Aplikasi Khusus (yang dibangun Diskominfo Katingan)', 'baseline' => 8],
        ];
    }

    public static function sops(): array
    {
        return [
            [
                'code' => 'SOP-TIK-01',
                'title' => 'SOP Pengajuan & Reset Email Resmi @katingankab.go.id',
                'sla' => 'Maks. 2 Hari Kerja',
                'summary' => 'Verifikasi surat pengantar → pembuatan akun di server mail → pengiriman kredensial terenkripsi kepada pemohon.',
            ],
            [
                'code' => 'SOP-TIK-02',
                'title' => 'SOP Fasilitasi Subdomain & Hosting Pusat Data Daerah',
                'sla' => '1 – 3 Hari Kerja',
                'summary' => 'Pemeriksaan kelayakan subdomain → pemindaian keamanan dasar → konfigurasi DNS + SSL → serah terima akses.',
            ],
            [
                'code' => 'SOP-TIK-03',
                'title' => 'SOP Penanganan Gangguan Jaringan & Aplikasi Daerah',
                'sla' => 'Maks. 3 Hari Kerja',
                'summary' => 'Penerimaan tiket keluhan → triase jarak jauh → penanganan lapangan → verifikasi stabilitas & penutupan tiket.',
            ],
            [
                'code' => 'SOP-SANDI-04',
                'title' => 'SOP Fasilitasi Pendaftaran Tanda Tangan Elektronik (TTE)',
                'sla' => '2 – 3 Hari Kerja',
                'summary' => 'Validasi data ASN & email .go.id → pengajuan ke BSrE → aktivasi passphrase dan pendampingan penggunaan.',
            ],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'id' => 324,
                'title' => 'DISKOMINFOSANTIK Katingan Perkuat Tata Kelola SPBE dan Integrasi Layanan Digital Daerah Tahun 2026',
                'category' => 'Transformasi Digital',
                'author' => 'Bidang PKP',
                'date' => '2026-12-10',
                'views' => 284,
                'image' => '/images/katingan-office.jpg',
                'excerpt' => 'Penguatan arsitektur Sistem Pemerintahan Berbasis Elektronik (SPBE) menjadi prioritas utama untuk menyatukan layanan lintas perangkat daerah di Kabupaten Katingan.',
                'body' => [
                    'Dinas Komunikasi, Informatika, Persandian, dan Statistik (DISKOMINFOSANTIK) Kabupaten Katingan terus mendorong percepatan transformasi digital melalui penguatan tata kelola Sistem Pemerintahan Berbasis Elektronik (SPBE) di seluruh perangkat daerah.',
                    'Kepala Dinas menekankan bahwa integrasi sistem informasi bukan semata membangun aplikasi baru, melainkan menyederhanakan alur pelayanan agar masyarakat dan aparatur dapat mengakses layanan dari satu pintu secara transparan dan akuntabel.',
                    'Melalui Katalog Layanan dan sistem Help Desk berbasis tiket, setiap permohonan jaringan, subdomain, email kedinasan, hingga fasilitasi Tanda Tangan Elektronik (TTE) kini dapat dipantau progresnya secara terbuka dengan standar waktu layanan yang terukur.',
                    'Ke depan, kolaborasi dengan seluruh perangkat daerah dan pemerintah desa akan diperluas melalui pendampingan manajemen risiko SPBE serta pemanfaatan Aplikasi Pandu sebagai kanal akses cepat dari perangkat bergerak.',
                ],
            ],
            [
                'id' => 323,
                'title' => 'Optimalisasi Pemantauan Smart City CCTV di Titik Strategis Kota Kasongan',
                'category' => 'Smart City',
                'author' => 'Rina',
                'date' => '2026-12-06',
                'views' => 219,
                'image' => '/images/katingan-bridge.jpg',
                'excerpt' => 'Pemeliharaan berkala kamera pemantau di kawasan Jembatan Katingan, Bundaran Kasongan, dan pusat aktivitas warga memastikan akses pantauan publik tetap stabil.',
                'body' => [
                    'Tim teknis Bidang Teknologi dan Informatika melaksanakan kalibrasi serta pemeliharaan berkala pada seluruh titik kamera Smart City CCTV yang tersebar di wilayah Kasongan dan jalur utama Kabupaten Katingan.',
                    'Pemantauan visual ini membantu masyarakat mengetahui kondisi arus lalu lintas, cuaca lokal, serta situasi ruang publik secara langsung melalui halaman Smart City CCTV pada portal resmi DISKOMINFOSANTIK.',
                    'Selain keandalan jaringan serat optik, peningkatan kualitas streaming dilakukan agar warga dapat mengakses tampilan peta maupun pemantauan multi-kamera secara ringan baik dari komputer maupun ponsel.',
                ],
            ],
            [
                'id' => 322,
                'title' => 'Bimbingan Teknis Pengelolaan Website Desa dan Keamanan Informasi Publik',
                'category' => 'Literasi Digital',
                'author' => 'Bidang PIP',
                'date' => '2026-11-28',
                'views' => 178,
                'image' => '/images/smart-city-command.jpg',
                'excerpt' => 'Operator desa dari berbagai kecamatan mengikuti pelatihan pembaruan konten keterbukaan informasi dan praktik keamanan akun kedinasan.',
                'body' => [
                    'Sebanyak puluhan operator teknologi informasi tingkat desa mengikuti Bimbingan Teknis Pengelolaan Website Desa yang diselenggarakan oleh DISKOMINFOSANTIK Kabupaten Katingan di Kasongan.',
                    'Materi pelatihan mencakup penyusunan informasi publik berkala sesuai prinsip PPID, pemanfaatan buku panduan (Manual Book Website Desa), serta langkah pencegahan insiden keamanan informasi.',
                    'Peserta juga dibekali tata cara pengajuan dukungan teknis melalui Help Desk DISKOMINFOSANTIK apabila membutuhkan pemulihan akun, pelatihan lanjutan, maupun konsultasi infrastruktur jaringan.',
                ],
            ],
            [
                'id' => 321,
                'title' => 'Percepatan Implementasi Tanda Tangan Elektronik (TTE) bagi Perangkat Daerah',
                'category' => 'Persandian',
                'author' => 'Bidang Sandi',
                'date' => '2026-11-20',
                'views' => 165,
                'image' => '/images/katingan-office.jpg',
                'excerpt' => 'Layanan fasilitasi pendaftaran sertifikat elektronik BSrE mempercepat persuratan dinas yang sah secara hukum dan ramah lingkungan.',
                'body' => [
                    'Bidang Persandian dan Statistik memperluas fasilitasi penerbitan Tanda Tangan Elektronik (TTE) bagi pejabat struktural dan fungsional di lingkungan Pemerintah Kabupaten Katingan.',
                    'Dengan pemanfaatan TTE, dokumen kedinasan dapat ditandatangani secara digital kapan saja dengan jaminan keaslian dan integritas data, mengurangi ketergantungan pada dokumen kertas.',
                    'Perangkat daerah yang belum mengaktifkan akun TTE diimbau terlebih dahulu memastikan kepemilikan email resmi @katingankab.go.id melalui Help Desk Pengajuan.',
                ],
            ],
            [
                'id' => 320,
                'title' => 'Sinergi Satu Data Katingan: Konsolidasi Statistik Sektoral Akhir Tahun',
                'category' => 'Statistik',
                'author' => 'Bidang Sandi',
                'date' => '2026-11-12',
                'views' => 142,
                'image' => '/images/smart-city-command.jpg',
                'excerpt' => 'Forum walidata daerah menyelaraskan metadata statistik sektoral guna mendukung perencanaan pembangunan berbasis bukti di Kabupaten Katingan.',
                'body' => [
                    'DISKOMINFOSANTIK bersama Bappedalitbang dan BPS Kabupaten Katingan menggelar rapat konsolidasi Satu Data Katingan untuk menyelaraskan daftar data prioritas tahun berjalan.',
                    'Validasi metadata dan standar data memastikan setiap indikator pembangunan dapat dipertanggungjawabkan serta mudah diakses oleh pemangku kepentingan maupun masyarakat luas.',
                ],
            ],
            [
                'id' => 319,
                'title' => 'Publikasi Laporan Kinerja & Dokumen Anggaran Terbuka untuk Masyarakat',
                'category' => 'Informasi Publik',
                'author' => 'Bidang PIP',
                'date' => '2026-11-04',
                'views' => 196,
                'image' => '/images/katingan-bridge.jpg',
                'excerpt' => 'Dokumen RKA, LRA, Neraca, Aset, dan RENSTRA tersedia pada kanal Unduhan sebagai wujud komitmen transparansi badan publik.',
                'body' => [
                    'Sebagai bentuk komitmen terhadap Undang-Undang Keterbukaan Informasi Publik, DISKOMINFOSANTIK memperbarui arsip dokumen publik pada kanal Unduhan yang kini memuat 48 berkas resmi.',
                    'Masyarakat dapat mencari dokumen berdasarkan kategori keuangan, perencanaan, SOP layanan, hingga panduan teknis tanpa perlu login, dengan pencatatan statistik unduhan secara transparan.',
                ],
            ],
        ];
    }

    public static function gallery(): array
    {
        return [
            ['id' => 1, 'title' => 'Gedung Kantor DISKOMINFOSANTIK Kabupaten Katingan di Kasongan Lama', 'category' => 'Fasilitas', 'date' => '2026-12-08', 'image' => '/images/katingan-office.jpg'],
            ['id' => 2, 'title' => 'Kawasan Jembatan Katingan — Titik Pantau Smart City CCTV', 'category' => 'Smart City', 'date' => '2026-12-05', 'image' => '/images/katingan-bridge.jpg'],
            ['id' => 3, 'title' => 'Ruang Pemantauan & Koordinasi Layanan SPBE Kabupaten Katingan', 'category' => 'Infrastruktur', 'date' => '2026-12-01', 'image' => '/images/smart-city-command.jpg'],
            ['id' => 4, 'title' => 'Lanskap Pagi Katingan Hilir — Pendukung Infrastruktur Jaringan Terpadu', 'category' => 'Daerah', 'date' => '2026-11-26', 'image' => '/images/hero-sky.jpg'],
            ['id' => 5, 'title' => 'Dokumentasi Alam & Lingkungan Sekitar Kasongan, Kalimantan Tengah', 'category' => 'Daerah', 'date' => '2026-11-19', 'image' => '/images/bento-nature.jpg'],
            ['id' => 6, 'title' => 'Rapat Koordinasi Pengelolaan Informasi dan Komunikasi Publik 2026', 'category' => 'Kegiatan', 'date' => '2026-11-14', 'image' => '/images/smart-city-command.jpg'],
            ['id' => 7, 'title' => 'Peninjauan Konektivitas Jaringan Intranet Perangkat Daerah', 'category' => 'Infrastruktur', 'date' => '2026-11-08', 'image' => '/images/katingan-office.jpg'],
            ['id' => 8, 'title' => 'Monitoring Arus Lalu Lintas Pagi Jalur Trans Kalimantan Kasongan', 'category' => 'Smart City', 'date' => '2026-11-02', 'image' => '/images/katingan-bridge.jpg'],
            ['id' => 9, 'title' => 'Pelatihan Operator Website Desa dan Keterbukaan Informasi Publik', 'category' => 'Kegiatan', 'date' => '2026-10-25', 'image' => '/images/smart-city-command.jpg'],
        ];
    }

    public static function cctvCameras(): array
    {
        return [
            [
                'id' => 'cam-01',
                'name' => 'Jembatan Katingan (Arah Kasongan)',
                'area' => 'Katingan Hilir',
                'lat' => -1.8942,
                'lng' => 113.3886,
                'status' => 'online',
                'resolution' => '1080p · 24fps',
                'preview' => '/images/katingan-bridge.jpg',
                'description' => 'Pantauan arus kendaraan lintas Sungai Katingan menuju pusat Kota Kasongan.',
            ],
            [
                'id' => 'cam-02',
                'name' => 'Bundaran Kasongan / Simpang Utama',
                'area' => 'Kasongan Baru',
                'lat' => -1.8835,
                'lng' => 113.3964,
                'status' => 'online',
                'resolution' => '1080p · 24fps',
                'preview' => '/images/katingan-office.jpg',
                'description' => 'Titik pertemuan jalur utama Trans Kalimantan dan akses perkantoran Pemkab.',
            ],
            [
                'id' => 'cam-03',
                'name' => 'Kompleks Perkantoran Kasongan Lama',
                'area' => 'Kasongan Lama',
                'lat' => -1.8733,
                'lng' => 113.4185,
                'status' => 'online',
                'resolution' => '1080p · 24fps',
                'preview' => '/images/katingan-office.jpg',
                'description' => 'Area layanan publik dan akses menuju Kantor DISKOMINFOSANTIK Kabupaten Katingan.',
            ],
            [
                'id' => 'cam-04',
                'name' => 'Taman Hijau & Ruang Terbuka Kasongan',
                'area' => 'Katingan Hilir',
                'lat' => -1.8879,
                'lng' => 113.4052,
                'status' => 'online',
                'resolution' => '720p · 24fps',
                'preview' => '/images/bento-nature.jpg',
                'description' => 'Pemantauan ruang publik, aktivitas warga, dan kondisi cuaca kawasan kota.',
            ],
            [
                'id' => 'cam-05',
                'name' => 'Simpang Kereng Pangi',
                'area' => 'Katingan Hilir',
                'lat' => -1.8998,
                'lng' => 113.3562,
                'status' => 'online',
                'resolution' => '1080p · 24fps',
                'preview' => '/images/katingan-bridge.jpg',
                'description' => 'Pantauan lalu lintas antar-kecamatan dan jalur logistik menuju Sampit.',
            ],
            [
                'id' => 'cam-06',
                'name' => 'Pasar Kasongan & Dermaga Sungai',
                'area' => 'Kasongan Lama',
                'lat' => -1.8901,
                'lng' => 113.3915,
                'status' => 'maintenance',
                'resolution' => 'Pemeliharaan Berkala',
                'preview' => '/images/smart-city-command.jpg',
                'description' => 'Sedang dalam jadwal kalibrasi optik dan peningkatan kestabilan jaringan.',
            ],
        ];
    }

    public static function agendas(): array
    {
        return [
            [
                'date' => '18 Des 2026',
                'time' => '09.00 WIB',
                'title' => 'Evaluasi Indeks SPBE & Keamanan Informasi Perangkat Daerah',
                'location' => 'Aula DISKOMINFOSANTIK, Kasongan Lama',
            ],
            [
                'date' => '22 Des 2026',
                'time' => '10.00 WIB',
                'title' => 'Pendampingan Aktivasi TTE BSrE Gelombang IV',
                'location' => 'Ruang Command Center Katingan',
            ],
        ];
    }

    public static function searchIndex(): array
    {
        $items = [];

        foreach (self::services() as $s) {
            $items[] = [
                'type' => 'Layanan',
                'title' => $s['title'],
                'subtitle' => $s['sla'],
                'url' => '/katalog-layanan#' . $s['slug'],
            ];
        }

        foreach (self::bidangs() as $b) {
            $items[] = [
                'type' => 'Bidang',
                'title' => $b['name'],
                'subtitle' => $b['description'],
                'url' => '/bidang/' . $b['id'],
            ];
        }

        foreach (self::news() as $n) {
            $items[] = [
                'type' => 'Berita',
                'title' => $n['title'],
                'subtitle' => $n['category'] . ' · ' . $n['date'],
                'url' => '/berita/' . $n['id'],
            ];
        }

        foreach (self::cctvCameras() as $c) {
            $items[] = [
                'type' => 'CCTV',
                'title' => $c['name'],
                'subtitle' => $c['area'] . ' · ' . ucfirst($c['status']),
                'url' => '/cctv#' . $c['id'],
            ];
        }

        $pages = [
            ['type' => 'Halaman', 'title' => 'Help Desk Pengajuan Layanan', 'subtitle' => 'Ajukan & lacak tiket 11 kategori layanan TIK', 'url' => '/pengajuan'],
            ['type' => 'Halaman', 'title' => 'Help Desk Keluhan Gangguan', 'subtitle' => 'Laporkan gangguan jaringan atau error aplikasi', 'url' => '/keluhan'],
            ['type' => 'Halaman', 'title' => 'Dokumen & Unduhan Publik', 'subtitle' => 'Arsip RKA, LRA, RENSTRA, SOP, dan Manual Book', 'url' => '/unduhan'],
            ['type' => 'Halaman', 'title' => 'Struktur Organisasi', 'subtitle' => 'Pimpinan, Sekretaris Dinas, dan 5 Bidang', 'url' => '/struktur-organisasi'],
            ['type' => 'Halaman', 'title' => 'Profil, Visi & Misi Instansi', 'subtitle' => 'Video profil dan tugas pokok DISKOMINFOSANTIK', 'url' => '/profil'],
            ['type' => 'Halaman', 'title' => 'Jajak Pendapat Publik', 'subtitle' => 'Survei kepuasan layanan digital Katingan', 'url' => '/jajak-pendapat'],
            ['type' => 'Halaman', 'title' => 'Hubungi Kami', 'subtitle' => 'Formulir kontak, peta kantor & jam operasional', 'url' => '/hubungi-kami'],
        ];

        return array_merge($pages, $items);
    }
}
