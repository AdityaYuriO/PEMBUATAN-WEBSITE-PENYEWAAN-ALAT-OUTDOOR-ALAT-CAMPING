<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OwnerKomplainDiskusiController extends Controller
{
    /**
     * Halaman Komplain & Diskusi Owner (2 Tab: komplain | diskusi)
     */
    public function index(Request $request)
    {
        $rentalIds = $this->getOwnerRentalIds();
        $activeTab = in_array($request->query('tab'), ['komplain', 'diskusi'], true)
            ? $request->query('tab')
            : 'komplain';

        $statusKomplain = (string) $request->query('status', 'semua'); // semua | baru | proses | eskalasi | selesai | tidak-valid
        $statusDiskusi  = (string) $request->query('status_diskusi', 'semua'); // semua | belum_dibalas | sudah_dibalas
        $produkFilter   = (string) $request->query('produk_id', 'semua');
        $searchQuery    = trim((string) $request->query('q', ''));

        $komplainStats = [
            'total'    => 0,
            'baru'     => 0,
            'proses'   => 0,
            'eskalasi' => 0,
            'selesai'  => 0,
            'aktif'    => 0,
        ];

        $diskusiStats = [
            'total'         => 0,
            'belum_dibalas' => 0,
            'sudah_dibalas' => 0,
        ];

        $produkList = collect();

        if ($rentalIds->isEmpty()) {
            return view('owner.komplain-diskusi', [
                'hasRental'       => false,
                'activeTab'       => $activeTab,
                'komplainList'    => collect(),
                'diskusiList'     => collect(),
                'komplainStats'   => $komplainStats,
                'diskusiStats'    => $diskusiStats,
                'produkList'      => $produkList,
                'statusKomplain'  => $statusKomplain,
                'statusDiskusi'   => $statusDiskusi,
                'produkFilter'    => $produkFilter,
                'searchQuery'     => $searchQuery,
                'pendingKomplain' => 0,
            ]);
        }

        if (Schema::hasTable('produks')) {
            $produkList = DB::table('produks')
                ->whereIn('rental_id', $rentalIds)
                ->orderBy('nama_produk')
                ->get(['id', 'nama_produk']);
        }

        // ==================== 1. DATA KOMPLAIN ====================
        $komplainList = collect();
        $hasKomplainRentalCol = Schema::hasTable('komplains') && Schema::hasColumn('komplains', 'rental_id');

        if ($hasKomplainRentalCol) {
            $hasEskalasiCol = Schema::hasColumn('komplains', 'eskalasi_admin');

            $allKomplainMeta = DB::table('komplains')
                ->whereIn('rental_id', $rentalIds)
                ->get($hasEskalasiCol ? ['status', 'eskalasi_admin'] : ['status']);

            $komplainStats['total']    = $allKomplainMeta->count();
            $komplainStats['baru']     = $allKomplainMeta->where('status', 'baru')->count();
            $komplainStats['proses']   = $allKomplainMeta->where('status', 'proses')->count();
            $komplainStats['eskalasi'] = $hasEskalasiCol
                ? $allKomplainMeta->filter(fn ($k) => !empty($k->eskalasi_admin) && in_array($k->status, ['baru', 'proses'], true))->count()
                : 0;
            $komplainStats['selesai']  = $allKomplainMeta->whereIn('status', ['selesai', 'tidak-valid'])->count();
            $komplainStats['aktif']    = $komplainStats['baru'] + $komplainStats['proses'];

            $kQuery = DB::table('komplains')
                ->leftJoin('transaksis', 'transaksis.id', '=', 'komplains.transaksi_id')
                ->leftJoin('customers', 'customers.id', '=', 'transaksis.customer_id')
                ->leftJoin('rentals', 'rentals.id', '=', 'komplains.rental_id')
                ->whereIn('komplains.rental_id', $rentalIds);

            if ($activeTab === 'komplain') {
                if ($statusKomplain === 'eskalasi' && $hasEskalasiCol) {
                    $kQuery->where('komplains.eskalasi_admin', true)
                           ->whereIn('komplains.status', ['baru', 'proses']);
                } elseif (in_array($statusKomplain, ['baru', 'proses', 'selesai', 'tidak-valid'], true)) {
                    $kQuery->where('komplains.status', $statusKomplain);
                }

                if ($searchQuery !== '') {
                    $like = '%' . $searchQuery . '%';
                    $kQuery->where(function ($q) use ($like, $searchQuery) {
                        $cleanId = ltrim($searchQuery, '#');
                        if (is_numeric($cleanId)) {
                            $q->orWhere('komplains.id', (int) $cleanId);
                        }
                        $q->orWhere('komplains.nama_lengkap', 'like', $like)
                          ->orWhere('komplains.email', 'like', $like)
                          ->orWhere('komplains.judul', 'like', $like)
                          ->orWhere('komplains.deskripsi', 'like', $like)
                          ->orWhere('transaksis.kode_booking', 'like', $like);
                    });
                }
            }

            $komplainPaginator = $kQuery
                ->orderByRaw("CASE
                    WHEN komplains.status = 'baru' THEN 0
                    WHEN komplains.status = 'proses' THEN 1
                    WHEN komplains.status = 'selesai' THEN 2
                    ELSE 3
                END ASC")
                ->orderByDesc('komplains.created_at')
                ->paginate(8, [
                    'komplains.*',
                    'transaksis.kode_booking',
                    'transaksis.status as transaksi_status',
                    'transaksis.mulai as transaksi_mulai',
                    'transaksis.berakhir as transaksi_berakhir',
                    'transaksis.total_bayar as transaksi_total_bayar',
                    'customers.no_tel as customer_no_tel',
                    'rentals.nama_usaha',
                ], 'komplain_page')
                ->withQueryString();

            $komplainIds  = $komplainPaginator->getCollection()->pluck('id');
            $transaksiIds = $komplainPaginator->getCollection()->pluck('transaksi_id')->filter()->unique();

            $fotosByKomplain = Schema::hasTable('foto_komplain') && $komplainIds->isNotEmpty()
                ? DB::table('foto_komplain')
                    ->whereIn('komplain_id', $komplainIds)
                    ->get()
                    ->groupBy('komplain_id')
                : collect();

            $itemsByTrx = Schema::hasTable('detail_item') && Schema::hasTable('produks') && $transaksiIds->isNotEmpty()
                ? DB::table('detail_item')
                    ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
                    ->whereIn('detail_item.transaksi_id', $transaksiIds)
                    ->get(['detail_item.transaksi_id', 'detail_item.jumlah', 'produks.nama_produk'])
                    ->groupBy('transaksi_id')
                : collect();

            $komplainPaginator->getCollection()->transform(function ($k) use ($fotosByKomplain, $itemsByTrx) {
                $fotos = $fotosByKomplain->get($k->id, collect())->map(function ($f) {
                    return [
                        'nama_file' => $f->nama_file,
                        'url'       => $this->resolveAssetUrl($f->path_file),
                    ];
                })->filter(fn ($f) => !empty($f['url']))->values();

                $items = $k->transaksi_id
                    ? $itemsByTrx->get($k->transaksi_id, collect())
                    : collect();

                $waNumber = $this->normalizeWaNumber($k->customer_no_tel ?? null);
                $waText   = "Halo {$k->nama_lengkap}, kami dari {$k->nama_usaha} menindaklanjuti komplain #{$k->id}"
                    . ($k->kode_booking ? " untuk booking {$k->kode_booking}" : '') . '.';

                $k->inisial           = $this->makeInitials($k->nama_lengkap);
                $k->kategori_label    = $this->kategoriLabel($k->kategori ?? 'lainnya');
                $k->status_meta       = $this->komplainStatusMeta($k->status, !empty($k->eskalasi_admin));
                $k->fotos             = $fotos;
                $k->items             = $items;
                $k->wa_url            = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText) : null;
                $k->tanggapan_owner   = trim((string) ($k->tanggapan_owner ?? ''));
                $k->tanggapan_admin   = trim((string) ($k->tanggapan ?? ''));
                $k->created_fmt       = $k->created_at
                    ? Carbon::parse($k->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                    : '-';
                $k->waktu_relatif     = $k->created_at
                    ? Carbon::parse($k->created_at)->locale('id')->diffForHumans()
                    : '';
                $k->owner_reply_fmt   = !empty($k->tanggapan_owner_pada)
                    ? Carbon::parse($k->tanggapan_owner_pada)->locale('id')->translatedFormat('d M Y, H:i')
                    : null;
                $k->selesai_fmt       = !empty($k->tanggal_selesai)
                    ? Carbon::parse($k->tanggal_selesai)->locale('id')->translatedFormat('d M Y, H:i')
                    : null;

                return $k;
            });

            $komplainList = $komplainPaginator;
        }

        // ==================== 2. DATA DISKUSI PRODUK ====================
        $diskusiList = collect();
        $pesanCol    = $this->detectDiskusiPesanColumn();

        if ($pesanCol !== null && Schema::hasTable('produks')) {
            $ownerUserId = (int) Auth::id();

            $allRootIds = DB::table('produk_diskusi')
                ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
                ->whereIn('produks.rental_id', $rentalIds)
                ->whereNull('produk_diskusi.induk_id')
                ->pluck('produk_diskusi.id');

            $repliedRootIds = $allRootIds->isNotEmpty()
                ? DB::table('produk_diskusi')
                    ->whereIn('induk_id', $allRootIds)
                    ->where('user_id', $ownerUserId)
                    ->distinct()
                    ->pluck('induk_id')
                : collect();

            $diskusiStats['total']         = $allRootIds->count();
            $diskusiStats['sudah_dibalas'] = $repliedRootIds->count();
            $diskusiStats['belum_dibalas'] = max(0, $diskusiStats['total'] - $diskusiStats['sudah_dibalas']);

            $hasUserFoto = Schema::hasTable('users') && Schema::hasColumn('users', 'foto');

            $dQuery = DB::table('produk_diskusi')
                ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
                ->leftJoin('users', 'users.id', '=', 'produk_diskusi.user_id')
                ->leftJoin('customers', 'customers.user_id', '=', 'produk_diskusi.user_id')
                ->whereIn('produks.rental_id', $rentalIds)
                ->whereNull('produk_diskusi.induk_id');

            if ($activeTab === 'diskusi') {
                if ($statusDiskusi === 'belum_dibalas') {
                    if ($repliedRootIds->isNotEmpty()) {
                        $dQuery->whereNotIn('produk_diskusi.id', $repliedRootIds);
                    }
                } elseif ($statusDiskusi === 'sudah_dibalas') {
                    if ($repliedRootIds->isNotEmpty()) {
                        $dQuery->whereIn('produk_diskusi.id', $repliedRootIds);
                    } else {
                        $dQuery->whereRaw('1 = 0');
                    }
                }

                if ($produkFilter !== 'semua' && is_numeric($produkFilter)) {
                    $dQuery->where('produk_diskusi.produk_id', (int) $produkFilter);
                }

                if ($searchQuery !== '') {
                    $like = '%' . $searchQuery . '%';
                    $dQuery->where(function ($q) use ($like, $pesanCol) {
                        $q->where("produk_diskusi.{$pesanCol}", 'like', $like)
                          ->orWhere('produks.nama_produk', 'like', $like)
                          ->orWhere('users.name', 'like', $like)
                          ->orWhere('customers.nama_lengkap', 'like', $like);
                    });
                }
            }

            // Prioritaskan pertanyaan yang belum dibalas di urutan atas
            if ($repliedRootIds->isNotEmpty()) {
                $idList = $repliedRootIds->map(fn ($id) => (int) $id)->implode(',');
                $dQuery->orderByRaw("CASE WHEN produk_diskusi.id IN ({$idList}) THEN 1 ELSE 0 END ASC");
            }

            $diskusiPaginator = $dQuery
                ->orderByDesc('produk_diskusi.created_at')
                ->orderByDesc('produk_diskusi.id')
                ->paginate(10, [
                    'produk_diskusi.id',
                    'produk_diskusi.produk_id',
                    'produk_diskusi.user_id',
                    "produk_diskusi.{$pesanCol} as pesan_text",
                    'produk_diskusi.created_at',
                    'produks.rental_id',
                    'produks.nama_produk',
                    'produks.foto as produk_foto',
                    'users.name as user_name',
                    'customers.nama_lengkap as customer_nama',
                    $hasUserFoto ? 'users.foto as user_foto' : DB::raw('NULL as user_foto'),
                ], 'diskusi_page')
                ->withQueryString();

            $pageRootIds = $diskusiPaginator->getCollection()->pluck('id');

            $repliesByParent = $pageRootIds->isNotEmpty()
                ? DB::table('produk_diskusi')
                    ->leftJoin('users', 'users.id', '=', 'produk_diskusi.user_id')
                    ->leftJoin('customers', 'customers.user_id', '=', 'produk_diskusi.user_id')
                    ->whereIn('produk_diskusi.induk_id', $pageRootIds)
                    ->orderBy('produk_diskusi.created_at')
                    ->get([
                        'produk_diskusi.id',
                        'produk_diskusi.induk_id',
                        'produk_diskusi.user_id',
                        "produk_diskusi.{$pesanCol} as pesan_text",
                        'produk_diskusi.created_at',
                        'users.name as user_name',
                        'customers.nama_lengkap as customer_nama',
                    ])
                    ->groupBy('induk_id')
                : collect();

            $repliedLookup = $repliedRootIds->flip();

            $diskusiPaginator->getCollection()->transform(function ($d) use ($repliesByParent, $repliedLookup, $ownerUserId) {
                $namaPenanya = (string) ($d->customer_nama ?: ($d->user_name ?: 'Pengunjung'));
                $isOwnerPost = (int) $d->user_id === $ownerUserId;

                $replies = $repliesByParent->get($d->id, collect())->map(function ($r) use ($ownerUserId) {
                    $isOwner = (int) $r->user_id === $ownerUserId;
                    $nama    = $isOwner
                        ? (Auth::user()->name ?? 'Mitra Toko')
                        : (string) ($r->customer_nama ?: ($r->user_name ?: 'Pengunjung'));

                    return (object) [
                        'id'            => (int) $r->id,
                        'nama'          => $nama,
                        'inisial'       => $this->makeInitials($nama),
                        'is_owner'      => $isOwner,
                        'pesan'         => (string) $r->pesan_text,
                        'waktu_relatif' => $r->created_at
                            ? Carbon::parse($r->created_at)->locale('id')->diffForHumans()
                            : '',
                        'tanggal_fmt'   => $r->created_at
                            ? Carbon::parse($r->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                            : '-',
                    ];
                });

                $d->nama_penanya  = $namaPenanya;
                $d->inisial       = $this->makeInitials($namaPenanya);
                $d->is_owner_post = $isOwnerPost;
                $d->foto_penanya  = $this->resolveAssetUrl($d->user_foto ?? null);
                $d->foto_produk   = $this->resolveAssetUrl($d->produk_foto ?? null);
                $d->sudah_dibalas = $repliedLookup->has($d->id) || $isOwnerPost;
                $d->replies       = $replies;
                $d->produk_url    = route('mitra.produk.detail', [
                    'rentalId' => $d->rental_id,
                    'produkId' => $d->produk_id,
                ]);
                $d->tanggal_fmt   = $d->created_at
                    ? Carbon::parse($d->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                    : '-';
                $d->waktu_relatif = $d->created_at
                    ? Carbon::parse($d->created_at)->locale('id')->diffForHumans()
                    : '';

                return $d;
            });

            $diskusiList = $diskusiPaginator;
        }

        $pendingKomplain = $komplainStats['aktif'] + $diskusiStats['belum_dibalas'];

        return view('owner.komplain-diskusi', [
            'hasRental'       => true,
            'activeTab'       => $activeTab,
            'komplainList'    => $komplainList,
            'diskusiList'     => $diskusiList,
            'komplainStats'   => $komplainStats,
            'diskusiStats'    => $diskusiStats,
            'produkList'      => $produkList,
            'statusKomplain'  => $statusKomplain,
            'statusDiskusi'   => $statusDiskusi,
            'produkFilter'    => $produkFilter,
            'searchQuery'     => $searchQuery,
            'pendingKomplain' => $pendingKomplain,
        ]);
    }

    /**
     * Owner mengirim / memperbarui tanggapan atas komplain penyewa
     */
    public function tanggapiKomplain(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggapan_owner' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'tanggapan_owner.required' => 'Tulis tanggapan atau klarifikasi terlebih dahulu.',
            'tanggapan_owner.min'      => 'Tanggapan minimal 5 karakter.',
            'tanggapan_owner.max'      => 'Tanggapan maksimal 2000 karakter.',
        ]);

        $rentalIds = $this->getOwnerRentalIds();
        $komplain  = DB::table('komplains')
            ->where('id', $id)
            ->whereIn('rental_id', $rentalIds)
            ->first();

        abort_if(!$komplain, 404, 'Komplain tidak ditemukan atau bukan milik toko Anda.');

        if (in_array($komplain->status, ['selesai', 'tidak-valid'], true)) {
            return back()->with('error', 'Komplain yang sudah ditutup tidak dapat ditanggapi lagi.');
        }

        DB::table('komplains')
            ->where('id', $komplain->id)
            ->update([
                'tanggapan_owner'      => trim($validated['tanggapan_owner']),
                'tanggapan_owner_pada' => now(),
                'status'               => $komplain->status === 'baru' ? 'proses' : $komplain->status,
                'updated_at'           => now(),
            ]);

        return back()->with('sukses', "Tanggapan untuk Komplain #{$komplain->id} berhasil dikirim ke penyewa.");
    }

    /**
     * Owner menandai komplain selesai setelah ada solusi bersama
     */
    public function selesaikanKomplain(Request $request, $id)
    {
        $request->validate([
            'tanggapan_owner' => ['nullable', 'string', 'max:2000'],
        ]);

        $rentalIds = $this->getOwnerRentalIds();
        $komplain  = DB::table('komplains')
            ->where('id', $id)
            ->whereIn('rental_id', $rentalIds)
            ->first();

        abort_if(!$komplain, 404, 'Komplain tidak ditemukan atau bukan milik toko Anda.');

        if (in_array($komplain->status, ['selesai', 'tidak-valid'], true)) {
            return back()->with('error', 'Komplain ini sudah berstatus ditutup.');
        }

        $tanggapanInput = trim((string) $request->input('tanggapan_owner', ''));
        $tanggapanFinal = $tanggapanInput !== '' ? $tanggapanInput : trim((string) ($komplain->tanggapan_owner ?? ''));

        if ($tanggapanFinal === '') {
            return back()->with('error', 'Berikan tanggapan penyelesaian singkat sebelum menandai komplain selesai.');
        }

        DB::transaction(function () use ($komplain, $tanggapanFinal) {
            DB::table('komplains')
                ->where('id', $komplain->id)
                ->update([
                    'tanggapan_owner'      => $tanggapanFinal,
                    'tanggapan_owner_pada' => $komplain->tanggapan_owner_pada ?: now(),
                    'status'               => 'selesai',
                    'tanggal_selesai'      => now(),
                    'updated_at'           => now(),
                ]);

            // Kembalikan status transaksi jika sedang berada di status 'komplain'
            if (!empty($komplain->transaksi_id)) {
                $trx = DB::table('transaksis')->where('id', $komplain->transaksi_id)->first();
                if ($trx && $trx->status === 'komplain') {
                    $statusKembali = !empty($komplain->status_transaksi_sebelumnya)
                        ? $komplain->status_transaksi_sebelumnya
                        : 'selesai';

                    DB::table('transaksis')
                        ->where('id', $trx->id)
                        ->update([
                            'status'     => $statusKembali,
                            'updated_at' => now(),
                        ]);
                }
            }
        });

        return back()->with('sukses', "Komplain #{$komplain->id} berhasil ditandai selesai.");
    }

    /**
     * Owner mengajukan mediasi / eskalasi komplain ke SuperAdmin
     */
    public function eskalasiAdmin(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan_eskalasi' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan_eskalasi.required' => 'Jelaskan alasan permintaan mediasi ke SuperAdmin.',
            'alasan_eskalasi.min'      => 'Alasan eskalasi minimal 10 karakter.',
        ]);

        $rentalIds = $this->getOwnerRentalIds();
        $komplain  = DB::table('komplains')
            ->where('id', $id)
            ->whereIn('rental_id', $rentalIds)
            ->first();

        abort_if(!$komplain, 404, 'Komplain tidak ditemukan atau bukan milik toko Anda.');

        if (in_array($komplain->status, ['selesai', 'tidak-valid'], true)) {
            return back()->with('error', 'Komplain yang sudah ditutup tidak dapat dieskalasi.');
        }

        DB::table('komplains')
            ->where('id', $komplain->id)
            ->update([
                'eskalasi_admin'  => true,
                'eskalasi_pada'   => now(),
                'alasan_eskalasi' => trim($validated['alasan_eskalasi']),
                'status'          => 'proses',
                'updated_at'      => now(),
            ]);

        return back()->with('sukses', "Komplain #{$komplain->id} telah dieskalasi ke SuperAdmin untuk proses mediasi.");
    }

    /**
     * Owner membalas pertanyaan diskusi produk langsung dari dashboard
     */
    public function balasDiskusi(Request $request, $id)
    {
        $validated = $request->validate([
            'pesan' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'pesan.required' => 'Tulis balasan terlebih dahulu.',
            'pesan.min'      => 'Balasan minimal 2 karakter.',
            'pesan.max'      => 'Balasan maksimal 1000 karakter.',
        ]);

        $pesanCol  = $this->detectDiskusiPesanColumn();
        $rentalIds = $this->getOwnerRentalIds();

        abort_if($pesanCol === null, 404, 'Tabel diskusi produk belum tersedia.');

        $parent = DB::table('produk_diskusi')
            ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
            ->where('produk_diskusi.id', $id)
            ->whereNull('produk_diskusi.induk_id')
            ->whereIn('produks.rental_id', $rentalIds)
            ->first(['produk_diskusi.id', 'produk_diskusi.produk_id', 'produks.rental_id']);

        abort_if(!$parent, 404, 'Pertanyaan diskusi tidak ditemukan atau bukan milik toko Anda.');

        $insertData = [
            'produk_id'  => $parent->produk_id,
            'user_id'    => Auth::id(),
            'induk_id'   => $parent->id,
            $pesanCol    => trim($validated['pesan']),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('produk_diskusi', 'rental_id')) {
            $insertData['rental_id'] = $parent->rental_id;
        }

        DB::table('produk_diskusi')->insert($insertData);

        return redirect()
            ->route('owner.komplain', array_merge($request->only(['status_diskusi', 'produk_id', 'q']), ['tab' => 'diskusi']))
            ->with('sukses', 'Balasan diskusi berhasil dikirim dan kini tampil di halaman produk.');
    }

    /**
     * Owner menghapus pertanyaan/komentar spam dari diskusi produk tokonya
     */
    public function hapusDiskusi(Request $request, $id)
    {
        abort_if(!Schema::hasTable('produk_diskusi'), 404);

        $rentalIds = $this->getOwnerRentalIds();

        $item = DB::table('produk_diskusi')
            ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
            ->where('produk_diskusi.id', $id)
            ->whereIn('produks.rental_id', $rentalIds)
            ->first(['produk_diskusi.id', 'produk_diskusi.induk_id']);

        abort_if(!$item, 404, 'Komentar diskusi tidak ditemukan atau bukan milik toko Anda.');

        DB::transaction(function () use ($item) {
            if ($item->induk_id === null) {
                DB::table('produk_diskusi')->where('induk_id', $item->id)->delete();
            }
            DB::table('produk_diskusi')->where('id', $item->id)->delete();
        });

        return redirect()
            ->route('owner.komplain', ['tab' => 'diskusi'])
            ->with('sukses', 'Komentar diskusi berhasil dihapus.');
    }

    // ==================== HELPER INTERNAL ====================

    private function getOwnerRentalIds()
    {
        if (!Auth::check() || !Schema::hasTable('owners') || !Schema::hasTable('rentals')) {
            return collect();
        }

        $ownerId = DB::table('owners')
            ->where('user_id', Auth::id())
            ->value('id');

        if (!$ownerId) {
            return collect();
        }

        return DB::table('rentals')
            ->where('owner_id', $ownerId)
            ->pluck('id');
    }

    private function detectDiskusiPesanColumn(): ?string
    {
        if (!Schema::hasTable('produk_diskusi')) {
            return null;
        }

        foreach (['pesan', 'komentar', 'isi', 'pertanyaan'] as $col) {
            if (Schema::hasColumn('produk_diskusi', $col)) {
                return $col;
            }
        }

        return null;
    }

    private function kategoriLabel(string $kategori): string
    {
        return match ($kategori) {
            'kondisi_alat'       => 'Alat Rusak / Tidak Layak',
            'kelengkapan_kurang' => 'Kelengkapan Kurang',
            'salah_barang'       => 'Alat Tidak Sesuai Pesanan',
            'pelayanan'          => 'Kendala Pelayanan / Jadwal',
            'denda_biaya'        => 'Keberatan Denda / Biaya',
            default              => 'Kendala Lainnya',
        };
    }

    private function komplainStatusMeta(string $status, bool $eskalasi = false): array
    {
        if ($eskalasi && in_array($status, ['baru', 'proses'], true)) {
            return [
                'label' => 'Mediasi SuperAdmin',
                'badge' => 'bg-purple-50 text-purple-700 border-purple-200',
            ];
        }

        return match ($status) {
            'baru' => [
                'label' => 'Menunggu Tanggapan',
                'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'proses' => [
                'label' => 'Sedang Diproses',
                'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            'selesai' => [
                'label' => 'Selesai',
                'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200',
            ],
            'tidak-valid' => [
                'label' => 'Ditolak / Tidak Valid',
                'badge' => 'bg-slate-100 text-slate-600 border-slate-200',
            ],
            default => [
                'label' => ucfirst($status),
                'badge' => 'bg-slate-100 text-slate-600 border-slate-200',
            ],
        };
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }
        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    }

    private function normalizeWaNumber(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $phone);
        if (!$digits) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        return strlen($digits) >= 10 ? $digits : null;
    }

    private function makeInitials(?string $text): string
    {
        $words = preg_split('/\s+/', trim($text ?: 'PY'));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($text ?: 'PY', 0, 2));
    }
}
