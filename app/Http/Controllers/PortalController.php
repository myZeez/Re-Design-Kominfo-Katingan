<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\PollOption;
use App\Models\Ticket;
use App\Services\KominfoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        $news = array_slice(KominfoData::news(), 0, 4);
        $gallery = array_slice(KominfoData::gallery(), 0, 6);
        $downloads = Download::orderByDesc('published_at')->limit(4)->get();
        $leaders = KominfoData::leaders();
        $bidangs = KominfoData::bidangs();
        $agendas = KominfoData::agendas();
        $agency = KominfoData::agency();
        $cameras = KominfoData::cctvCameras();
        $recentTickets = Ticket::latest()->limit(3)->get();

        $stats = [
            'services' => count(KominfoData::services()),
            'bidangs' => count($bidangs),
            'news' => 222,
            'tickets' => 240 + Ticket::count(),
            'downloads' => 38 + Download::count(),
        ];

        return view('pages.home', compact(
            'news',
            'gallery',
            'downloads',
            'leaders',
            'bidangs',
            'agendas',
            'agency',
            'cameras',
            'recentTickets',
            'stats'
        ));
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'agency' => KominfoData::agency(),
            'leaders' => KominfoData::leaders(),
            'bidangs' => KominfoData::bidangs(),
        ]);
    }

    public function struktur(): View
    {
        return view('pages.struktur', [
            'leaders' => KominfoData::leaders(),
            'bidangs' => KominfoData::bidangs(),
        ]);
    }

    public function bidang(int $id): View
    {
        $bidangs = KominfoData::bidangs();
        abort_unless(isset($bidangs[$id]), 404);

        return view('pages.bidang', [
            'bidang' => $bidangs[$id],
            'bidangs' => $bidangs,
        ]);
    }

    public function katalog(Request $request): View
    {
        $query = trim((string) $request->query('search', ''));
        $services = KominfoData::services();

        if ($query !== '') {
            $q = mb_strtolower($query);
            $services = array_values(array_filter($services, function (array $s) use ($q) {
                return str_contains(mb_strtolower($s['title']), $q)
                    || str_contains(mb_strtolower($s['short_desc']), $q)
                    || str_contains(mb_strtolower($s['sla']), $q);
            }));
        }

        return view('pages.katalog', [
            'services' => $services,
            'faqs' => KominfoData::faqs(),
            'search' => $query,
            'totalServices' => count(KominfoData::services()),
        ]);
    }

    public function pengajuan(Request $request): View
    {
        $categories = KominfoData::pengajuanCategories();
        $dbCounts = Ticket::where('type', 'pengajuan')
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryStats = array_map(function ($cat) use ($dbCounts) {
            $extra = max(0, ((int) ($dbCounts[$cat['name']] ?? 0)) - 1);
            $cat['count'] = $cat['baseline'] + $extra;
            return $cat;
        }, $categories);

        $activeTab = $request->query('tab', 'baru');
        $selectedCategory = $request->query('kategori', '');
        $trackQuery = trim((string) $request->query('kode', ''));
        $filterCategory = trim((string) $request->query('filter', ''));

        $trackedTicket = null;
        if ($trackQuery !== '') {
            $activeTab = 'lacak';
            $trackedTicket = Ticket::where('type', 'pengajuan')
                ->where(function ($q) use ($trackQuery) {
                    $q->where('ticket_code', 'like', "%{$trackQuery}%")
                      ->orWhere('email', 'like', "%{$trackQuery}%");
                })
                ->latest()
                ->first();
        }

        $ticketsQuery = Ticket::where('type', 'pengajuan')->latest();
        if ($filterCategory !== '') {
            $ticketsQuery->where('category', $filterCategory);
            if ($request->has('filter')) {
                $activeTab = 'daftar';
            }
        }
        $tickets = $ticketsQuery->limit(25)->get();

        return view('pages.pengajuan', [
            'categoryStats' => $categoryStats,
            'totalTickets' => array_sum(array_column($categoryStats, 'count')),
            'sops' => KominfoData::sops(),
            'agency' => KominfoData::agency(),
            'activeTab' => $activeTab,
            'selectedCategory' => $selectedCategory,
            'trackQuery' => $trackQuery,
            'trackedTicket' => $trackedTicket,
            'filterCategory' => $filterCategory,
            'tickets' => $tickets,
        ]);
    }

    public function storePengajuan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'agency_unit' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'category' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'target_date' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'email' => 'Masukkan alamat email yang valid.',
            'min' => 'Uraian minimal :min karakter agar tim teknis dapat menindaklanjuti.',
            'max' => 'Ukuran atau panjang isian melebihi batas maksimum.',
            'mimes' => 'Lampiran harus berformat PDF, JPG, atau PNG.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('lampiran', 'public');
        }

        $seq = 248 + Ticket::where('type', 'pengajuan')->count();
        $code = sprintf('KTG-PGJ-%s-%04d', date('Y'), $seq);

        Ticket::create([
            'ticket_code' => $code,
            'type' => 'pengajuan',
            'category' => $validated['category'],
            'applicant_name' => $validated['applicant_name'],
            'agency_unit' => $validated['agency_unit'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'target_date' => $validated['target_date'] ?? null,
            'attachment_path' => $attachmentPath,
            'status' => 'menunggu',
            'admin_note' => 'Permohonan diterima sistem dan sedang menunggu verifikasi berkas oleh petugas Help Desk.',
        ]);

        return redirect()
            ->route('pengajuan', ['tab' => 'lacak', 'kode' => $code])
            ->with('success', "Pengajuan berhasil dikirim! Simpan kode tiket Anda: {$code}");
    }

    public function keluhan(Request $request): View
    {
        $categories = KominfoData::keluhanCategories();
        $dbCounts = Ticket::where('type', 'keluhan')
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryStats = array_map(function ($cat) use ($dbCounts) {
            $extra = max(0, ((int) ($dbCounts[$cat['name']] ?? 0)) - 1);
            $cat['count'] = $cat['baseline'] + $extra;
            return $cat;
        }, $categories);

        $activeTab = $request->query('tab', 'baru');
        $trackQuery = trim((string) $request->query('kode', ''));
        $filterCategory = trim((string) $request->query('filter', ''));

        $trackedTicket = null;
        if ($trackQuery !== '') {
            $activeTab = 'lacak';
            $trackedTicket = Ticket::where('type', 'keluhan')
                ->where(function ($q) use ($trackQuery) {
                    $q->where('ticket_code', 'like', "%{$trackQuery}%")
                      ->orWhere('email', 'like', "%{$trackQuery}%");
                })
                ->latest()
                ->first();
        }

        $ticketsQuery = Ticket::where('type', 'keluhan')->latest();
        if ($filterCategory !== '') {
            $ticketsQuery->where('category', $filterCategory);
            if ($request->has('filter')) {
                $activeTab = 'daftar';
            }
        }
        $tickets = $ticketsQuery->limit(25)->get();

        return view('pages.keluhan', [
            'categoryStats' => $categoryStats,
            'agency' => KominfoData::agency(),
            'activeTab' => $activeTab,
            'trackQuery' => $trackQuery,
            'trackedTicket' => $trackedTicket,
            'filterCategory' => $filterCategory,
            'tickets' => $tickets,
        ]);
    }

    public function storeKeluhan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'agency_unit' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'category' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'target_date' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'email' => 'Masukkan alamat email yang valid.',
            'min' => 'Uraian kendala minimal :min karakter.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('lampiran', 'public');
        }

        $seq = 28 + Ticket::where('type', 'keluhan')->count();
        $code = sprintf('KTG-KLH-%s-%04d', date('Y'), $seq);

        Ticket::create([
            'ticket_code' => $code,
            'type' => 'keluhan',
            'category' => $validated['category'],
            'applicant_name' => $validated['applicant_name'],
            'agency_unit' => $validated['agency_unit'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'target_date' => $validated['target_date'] ?? null,
            'attachment_path' => $attachmentPath,
            'status' => 'menunggu',
            'admin_note' => 'Laporan gangguan telah masuk ke antrean tim teknis Bidang Teknologi & Informatika.',
        ]);

        return redirect()
            ->route('keluhan', ['tab' => 'lacak', 'kode' => $code])
            ->with('success', "Laporan keluhan berhasil tercatat! Kode tiket Anda: {$code}");
    }

    public function cctv(): View
    {
        return view('pages.cctv', [
            'cameras' => KominfoData::cctvCameras(),
            'agency' => KominfoData::agency(),
        ]);
    }

    public function berita(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('kategori', ''));
        $allNews = KominfoData::news();
        $categories = array_values(array_unique(array_column($allNews, 'category')));

        $filtered = array_values(array_filter($allNews, function (array $item) use ($search, $category) {
            if ($category !== '' && $item['category'] !== $category) {
                return false;
            }
            if ($search !== '') {
                $q = mb_strtolower($search);
                return str_contains(mb_strtolower($item['title']), $q)
                    || str_contains(mb_strtolower($item['excerpt']), $q)
                    || str_contains(mb_strtolower($item['category']), $q);
            }
            return true;
        }));

        return view('pages.berita', [
            'news' => $filtered,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function beritaDetail(int $id): View
    {
        $allNews = KominfoData::news();
        $article = collect($allNews)->firstWhere('id', $id);
        abort_if(!$article, 404);

        $related = array_values(array_filter($allNews, fn ($n) => $n['id'] !== $id));

        return view('pages.berita-detail', [
            'article' => $article,
            'recent' => array_slice($related, 0, 5),
        ]);
    }

    public function galeri(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('kategori', ''));
        $all = KominfoData::gallery();
        $categories = array_values(array_unique(array_column($all, 'category')));

        $items = array_values(array_filter($all, function (array $item) use ($search, $category) {
            if ($category !== '' && $item['category'] !== $category) {
                return false;
            }
            if ($search !== '') {
                return str_contains(mb_strtolower($item['title']), mb_strtolower($search));
            }
            return true;
        }));

        return view('pages.galeri', [
            'items' => $items,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function unduhan(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('kategori', ''));

        $categories = Download::select('category')->distinct()->orderBy('category')->pluck('category');

        $query = Download::query()->orderByDesc('published_at');
        if ($category !== '') {
            $query->where('category', $category);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $downloads = $query->get();

        return view('pages.unduhan', [
            'downloads' => $downloads,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
            'totalFiles' => Download::count(),
        ]);
    }

    public function unduhanFile(int $id): Response
    {
        $doc = Download::findOrFail($id);
        $doc->increment('download_count');

        // Build a clean minimal valid PDF 1.4 summary sheet so downloads always succeed without broken links
        $escape = fn (string $s) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\x20-\x7E]/', ' ', $s));
        $title = $escape($doc->title);
        $cat = $escape("Kategori: {$doc->category} | Tanggal: " . $doc->published_at->format('d-m-Y'));
        $summary = $escape($doc->summary ?? 'Dokumen Publik DISKOMINFOSANTIK Kabupaten Katingan.');
        $footer = $escape('DISKOMINFOSANTIK Kabupaten Katingan - https://www.katingankab.go.id/');

        $stream = "BT /F1 14 Tf 50 760 Td ({$title}) Tj 0 -24 Td /F1 10 Tf ({$cat}) Tj 0 -24 Td ({$summary}) Tj 0 -36 Td ({$footer}) Tj ET";
        $len = strlen($stream);

        $pdf = "%PDF-1.4\n"
            . "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            . "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            . "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            . "4 0 obj << /Length {$len} >> stream\n{$stream}\nendstream endobj\n"
            . "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            . "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000400 00000 n \n"
            . "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n468\n%%EOF";

        $filename = str($doc->title)->slug()->limit(64, '') . '.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function jajak(): View
    {
        $options = PollOption::orderBy('id')->get();
        $totalVotes = (int) $options->sum('votes');
        $hasVoted = session()->has('katingan_poll_voted');

        return view('pages.jajak', compact('options', 'totalVotes', 'hasVoted'));
    }

    public function storeJajak(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option_id' => ['required', 'exists:poll_options,id'],
        ], [
            'option_id.required' => 'Pilih salah satu penilaian terlebih dahulu.',
        ]);

        if (!session()->has('katingan_poll_voted')) {
            PollOption::whereKey($validated['option_id'])->increment('votes');
            session()->put('katingan_poll_voted', (int) $validated['option_id']);
        }

        return redirect()
            ->route('jajak')
            ->with('success', 'Terima kasih! Partisipasi Anda dalam survei layanan DISKOMINFOSANTIK telah tercatat.');
    }

    public function hubungi(): View
    {
        return view('pages.hubungi', [
            'agency' => KominfoData::agency(),
        ]);
    }

    public function storeHubungi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'min' => 'Pesan minimal :min karakter.',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('hubungi')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Tim DISKOMINFOSANTIK akan segera menghubungi Anda kembali.');
    }
}
