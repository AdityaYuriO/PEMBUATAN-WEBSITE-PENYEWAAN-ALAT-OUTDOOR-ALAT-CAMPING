<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class KatalogMitraController extends Controller
{
    /**
     * Halaman Jelajahi Katalog Mitra (/mitra/{id}/katalog)
     */
    public function show($id)
    {
        $site  = $this->getSiteSettings();
        $mitra = $this->getActiveRentalOrFail($id);

        // Ambil semua produk aktif milik mitra ini beserta kategorinya
        $produksRaw = DB::table('produks')
            ->leftJoin('kategoris', function ($join) {
                $join->on('kategoris.id', '=', 'produks.kategori_id')
                     ->whereNull('kategoris.deleted_at');
            })
            ->where('produks.rental_id', $mitra->id)
            ->where('produks.status', 'aktif')
            ->orderByDesc(DB::raw("CASE WHEN produks.stok > 0 THEN 1 ELSE 0 END"))
            ->orderByDesc(DB::raw("CASE WHEN produks.paket = 'ya' THEN 1 ELSE 0 END"))
            ->orderByDesc('produks.created_at')
            ->get([
                'produks.id',
                'produks.rental_id',
                'produks.kategori_id',
                'produks.nama_produk',
                'produks.deskripsi',
                'produks.harga',
                'produks.stok',
                'produks.jeda',
                'produks.paket',
                'produks.foto',
                'produks.created_at',
                'kategoris.nama_kategori',
                'kategoris.urutan as kategori_urutan',
            ]);

        // Ambil statistik rating & daftar ulasan untuk mitra ini
        $ratingPerProduk = collect();
        $ulasanRaw       = collect();

        if (Schema::hasTable('ulasan')) {
            $ratingPerProduk = DB::table('ulasan')
                ->where('rental_id', $mitra->id)
                ->selectRaw('produk_id, AVG(rating) as avg_rating, COUNT(*) as total_ulasan')
                ->groupBy('produk_id')
                ->get()
                ->keyBy('produk_id');

            $ulasanSelect = [
                'ulasan.id',
                'ulasan.produk_id',
                'ulasan.rating',
                'ulasan.komen',
                'ulasan.balasan_owner',
                'ulasan.created_at',
                'customers.nama_lengkap',
                'users.name as user_name',
                'produks.nama_produk',
                Schema::hasColumn('users', 'foto')
                    ? 'users.foto as user_foto'
                    : DB::raw('NULL as user_foto'),
            ];

            $ulasanRaw = DB::table('ulasan')
                ->leftJoin('customers', 'customers.id', '=', 'ulasan.customer_id')
                ->leftJoin('users', 'users.id', '=', 'customers.user_id')
                ->leftJoin('produks', 'produks.id', '=', 'ulasan.produk_id')
                ->where('ulasan.rental_id', $mitra->id)
                ->orderByDesc('ulasan.created_at')
                ->orderByDesc('ulasan.id')
                ->get($ulasanSelect);
        }

        $totalUlasanToko = $ulasanRaw->count();
        $ratingAvgToko   = $totalUlasanToko > 0
            ? round((float) $ulasanRaw->avg('rating'), 1)
            : 0.0;

        $ulasanBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($ulasanRaw as $r) {
            $bintang = max(1, min(5, (int) round((float) $r->rating)));
            $ulasanBreakdown[$bintang]++;
        }

        $ulasanToko = $ulasanRaw->map(function ($r) {
            $nama    = (string) ($r->nama_lengkap ?: ($r->user_name ?: 'Penyewa'));
            $komen   = trim((string) ($r->komen ?? ''));
            $balasan = trim((string) ($r->balasan_owner ?? ''));

            return [
                'id'            => (int) $r->id,
                'produk_id'     => (int) $r->produk_id,
                'nama_produk'   => $r->nama_produk ?: 'Alat Outdoor',
                'nama_customer' => $nama,
                'inisial'       => $this->makeInitials($nama),
                'foto_url'      => $this->resolveAssetUrl($r->user_foto ?? null),
                'rating'        => max(1, min(5, (int) round((float) $r->rating))),
                'komen'         => $komen !== '' ? $komen : null,
                'balasan_owner' => $balasan !== '' ? $balasan : null,
                'tanggal_fmt'   => $r->created_at
                    ? Carbon::parse($r->created_at)->locale('id')->translatedFormat('d M Y')
                    : '-',
            ];
        })->values();

        // Ambil qty keranjang user saat ini per produk agar batas stok akurat
        $cartQtyByProduk = $this->getUserCartQtyMap();

        $produkData = $produksRaw->map(function ($p) use ($mitra, $cartQtyByProduk, $ratingPerProduk) {
            $statRating = $ratingPerProduk->get($p->id);

            return [
                'id'            => (int) $p->id,
                'kategori_id'   => (int) $p->kategori_id,
                'nama_kategori' => $p->nama_kategori ?: 'Lainnya',
                'nama_produk'   => $p->nama_produk,
                'deskripsi'     => Str::limit(strip_tags((string) $p->deskripsi), 95),
                'harga'         => (int) $p->harga,
                'stok'          => (int) $p->stok,
                'jeda'          => (int) $p->jeda,
                'is_paket'      => $p->paket === 'ya',
                'foto_url'      => $this->resolveAssetUrl($p->foto),
                'in_cart_qty'   => (int) ($cartQtyByProduk[$p->id] ?? 0),
                'rating_avg'    => $statRating ? round((float) $statRating->avg_rating, 1) : 0.0,
                'rating_count'  => $statRating ? (int) $statRating->total_ulasan : 0,
                'created_ts'    => $p->created_at ? strtotime($p->created_at) : 0,
                'detail_url'    => route('mitra.produk.detail', [
                    'rentalId' => $mitra->id,
                    'produkId' => $p->id,
                ]),
            ];
        })->values();

        // Daftar kategori yang tersedia di mitra ini
        $kategoriToko = $produksRaw
            ->filter(fn ($p) => !empty($p->kategori_id) && !empty($p->nama_kategori))
            ->groupBy('kategori_id')
            ->map(function ($items, $katId) {
                $first = $items->first();
                return [
                    'id'            => (int) $katId,
                    'nama_kategori' => $first->nama_kategori,
                    'urutan'        => (int) ($first->kategori_urutan ?? 999),
                    'jumlah_produk' => $items->count(),
                ];
            })
            ->sortBy('urutan')
            ->values();

        $mitraInfo                 = $this->formatRentalInfo($mitra, $produkData);
        $mitraInfo['rating_avg']   = $ratingAvgToko;
        $mitraInfo['total_ulasan'] = $totalUlasanToko;
        $mitraInfo['ulasan_count'] = $totalUlasanToko;
        $cartCount                 = array_sum($cartQtyByProduk);

        return view('pengunjung.katalog-mitra', array_merge($site, [
            'mitra'           => $mitraInfo,
            'produkData'      => $produkData,
            'kategoriToko'    => $kategoriToko,
            'cartCount'       => $cartCount,
            'ulasanToko'      => $ulasanToko,
            'ulasanBreakdown' => $ulasanBreakdown,
        ]));
    }

    /**
     * Halaman Detail Produk, Ulasan & Diskusi (/mitra/{rentalId}/produk/{produkId})
     */
    public function detailProduk($rentalId, $produkId)
    {
        $site  = $this->getSiteSettings();
        $mitra = $this->getActiveRentalOrFail($rentalId);

        $produkRaw = DB::table('produks')
            ->leftJoin('kategoris', function ($join) {
                $join->on('kategoris.id', '=', 'produks.kategori_id')
                     ->whereNull('kategoris.deleted_at');
            })
            ->where('produks.id', $produkId)
            ->where('produks.rental_id', $mitra->id)
            ->where('produks.status', 'aktif')
            ->first([
                'produks.*',
                'kategoris.nama_kategori',
                'kategoris.slug as kategori_slug',
            ]);

        abort_if(!$produkRaw, 404, 'Produk tidak ditemukan atau sedang tidak aktif.');

        // Total produk mitra untuk kartu ringkas mitra
        $totalProdukMitra = DB::table('produks')
            ->where('rental_id', $mitra->id)
            ->where('status', 'aktif')
            ->count();

        $mitraInfo = $this->formatRentalInfo($mitra, null, $totalProdukMitra);

        $cartQtyByProduk = $this->getUserCartQtyMap();
        $inCartQty       = (int) ($cartQtyByProduk[$produkRaw->id] ?? 0);
        $cartCount       = array_sum($cartQtyByProduk);

        $produk = [
            'id'            => (int) $produkRaw->id,
            'rental_id'     => (int) $produkRaw->rental_id,
            'kategori_id'   => (int) $produkRaw->kategori_id,
            'nama_kategori' => $produkRaw->nama_kategori ?: 'Perlengkapan Outdoor',
            'nama_produk'   => $produkRaw->nama_produk,
            'deskripsi'     => $produkRaw->deskripsi,
            'harga'         => (int) $produkRaw->harga,
            'stok'          => (int) $produkRaw->stok,
            'jeda'          => (int) $produkRaw->jeda,
            'is_paket'      => $produkRaw->paket === 'ya',
            'foto_url'      => $this->resolveAssetUrl($produkRaw->foto),
            'in_cart_qty'   => $inCartQty,
            'sisa_bisa_add' => max(0, (int) $produkRaw->stok - $inCartQty),
        ];

        // Link WhatsApp khusus menanyakan produk ini
        $waProdukUrl = null;
        if (!empty($mitraInfo['wa_number'])) {
            $pesanWa     = "Halo {$mitraInfo['nama']}, saya tertarik menyewa \"{$produk['nama_produk']}\" di {$site['judul']}. Apakah masih tersedia?";
            $waProdukUrl = 'https://wa.me/' . $mitraInfo['wa_number'] . '?text=' . rawurlencode($pesanWa);
        }

        // Ambil diskusi berutas dari tabel produk_diskusi
        $diskusiRaw = DB::table('produk_diskusi')
            ->leftJoin('users', 'users.id', '=', 'produk_diskusi.user_id')
            ->where('produk_diskusi.produk_id', $produkRaw->id)
            ->orderBy('produk_diskusi.created_at', 'asc')
            ->get([
                'produk_diskusi.id',
                'produk_diskusi.produk_id',
                'produk_diskusi.user_id',
                'produk_diskusi.induk_id',
                'produk_diskusi.pesan',
                'produk_diskusi.created_at',
                'users.name as user_name',
            ]);

        $ownerUserId   = $mitra->owner_user_id ? (int) $mitra->owner_user_id : null;
        $currentUserId = Auth::id();

        $formatKomen = function ($d) use ($ownerUserId, $currentUserId, $mitraInfo) {
            $isOwner = $ownerUserId !== null && (int) $d->user_id === $ownerUserId;
            $nama    = $isOwner ? $mitraInfo['nama'] : ($d->user_name ?: 'Pengguna');
            return [
                'id'         => (int) $d->id,
                'user_id'    => (int) $d->user_id,
                'induk_id'   => $d->induk_id ? (int) $d->induk_id : null,
                'nama'       => $nama,
                'inisial'    => $this->makeInitials($nama),
                'is_owner'   => $isOwner,
                'can_delete' => $currentUserId !== null && (
                    (int) $d->user_id === (int) $currentUserId
                    || ($ownerUserId !== null && (int) $currentUserId === $ownerUserId)
                ),
                'pesan'      => $d->pesan,
                'waktu'      => $d->created_at
                    ? Carbon::parse($d->created_at)->locale('id')->diffForHumans()
                    : '',
            ];
        };

        $balasanByInduk = $diskusiRaw
            ->whereNotNull('induk_id')
            ->groupBy('induk_id')
            ->map(fn ($group) => $group->map($formatKomen)->values()->all());

        // Pertanyaan utama diurutkan dari terbaru di atas, balasannya kronologis di bawahnya
        $diskusiThreads = $diskusiRaw
            ->whereNull('induk_id')
            ->sortByDesc('created_at')
            ->values()
            ->map(function ($parent) use ($formatKomen, $balasanByInduk) {
                $item            = $formatKomen($parent);
                $item['balasan'] = $balasanByInduk->get($parent->id, []);
                return $item;
            });

        $totalDiskusi = $diskusiRaw->count();

        // Produk lain dari mitra yang sama (prioritaskan kategori serupa)
        $produkLainnya = DB::table('produks')
            ->leftJoin('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
            ->where('produks.rental_id', $mitra->id)
            ->where('produks.status', 'aktif')
            ->where('produks.id', '!=', $produkRaw->id)
            ->orderByDesc(DB::raw('CASE WHEN produks.kategori_id = ' . (int) $produkRaw->kategori_id . ' THEN 1 ELSE 0 END'))
            ->orderByDesc(DB::raw('CASE WHEN produks.stok > 0 THEN 1 ELSE 0 END'))
            ->limit(4)
            ->get([
                'produks.id',
                'produks.nama_produk',
                'produks.harga',
                'produks.stok',
                'produks.paket',
                'produks.foto',
                'kategoris.nama_kategori',
            ])
            ->map(function ($p) use ($mitra) {
                return [
                    'id'            => (int) $p->id,
                    'nama_produk'   => $p->nama_produk,
                    'nama_kategori' => $p->nama_kategori ?: 'Outdoor',
                    'harga'         => (int) $p->harga,
                    'stok'          => (int) $p->stok,
                    'is_paket'      => $p->paket === 'ya',
                    'foto_url'      => $this->resolveAssetUrl($p->foto),
                    'rating_avg'    => 0.0,
                    'ulasan_count'  => 0,
                    'detail_url'    => route('mitra.produk.detail', [
                        'rentalId' => $mitra->id,
                        'produkId' => $p->id,
                    ]),
                ];
            });

        // ================= ULASAN & RATING PRODUK + TOKO =================
        $ulasanStats = [
            'total'           => 0,
            'rating_avg'      => 0.0,
            'dengan_komentar' => 0,
        ];
        $ulasanBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $ulasanList      = collect();

        if (Schema::hasTable('ulasan')) {
            // 1. Rating keseluruhan mitra (untuk kartu toko di kolom kiri)
            $mitraRatingRow = DB::table('ulasan')
                ->where('rental_id', $mitra->id)
                ->selectRaw('ROUND(AVG(rating), 1) as rating_avg, COUNT(*) as ulasan_count')
                ->first();

            if ($mitraRatingRow && (int) $mitraRatingRow->ulasan_count > 0) {
                $mitraInfo['rating_avg']   = round((float) $mitraRatingRow->rating_avg, 1);
                $mitraInfo['ulasan_count'] = (int) $mitraRatingRow->ulasan_count;
                $mitraInfo['total_ulasan'] = (int) $mitraRatingRow->ulasan_count;
            }

            // 2. Daftar ulasan khusus produk ini
            $hasUserFoto = Schema::hasTable('users') && Schema::hasColumn('users', 'foto');

            $ulasanRaw = DB::table('ulasan')
                ->leftJoin('customers', 'customers.id', '=', 'ulasan.customer_id')
                ->leftJoin('users', 'users.id', '=', 'customers.user_id')
                ->where('ulasan.rental_id', $mitra->id)
                ->where('ulasan.produk_id', $produk['id'])
                ->orderByDesc('ulasan.created_at')
                ->orderByDesc('ulasan.id')
                ->get([
                    'ulasan.id',
                    'ulasan.rating',
                    'ulasan.komen',
                    'ulasan.balasan_owner',
                    'ulasan.created_at',
                    'customers.nama_lengkap',
                    'users.name as user_name',
                    $hasUserFoto ? 'users.foto as user_foto' : DB::raw('NULL as user_foto'),
                ]);

            if ($ulasanRaw->isNotEmpty()) {
                $totalUlasan    = $ulasanRaw->count();
                $denganKomentar = 0;

                $ulasanList = $ulasanRaw->map(function ($u) use (&$ulasanBreakdown, &$denganKomentar) {
                    $ratingInt = max(1, min(5, (int) round((float) $u->rating)));
                    $ulasanBreakdown[$ratingInt]++;

                    $komen   = trim((string) ($u->komen ?? ''));
                    $balasan = trim((string) ($u->balasan_owner ?? ''));
                    if ($komen !== '') {
                        $denganKomentar++;
                    }

                    $nama = (string) ($u->nama_lengkap ?: ($u->user_name ?: 'Penyewa'));

                    return [
                        'id'            => (int) $u->id,
                        'nama'          => $nama,
                        'inisial'       => $this->makeInitials($nama),
                        'foto'          => $this->resolveAssetUrl($u->user_foto ?? null),
                        'rating'        => $ratingInt,
                        'komen'         => $komen !== '' ? $komen : null,
                        'balasan_owner' => $balasan !== '' ? $balasan : null,
                        'tanggal'       => $u->created_at
                            ? Carbon::parse($u->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                            : '-',
                        'waktu'         => $u->created_at
                            ? Carbon::parse($u->created_at)->locale('id')->diffForHumans()
                            : '',
                    ];
                })->values();

                $ulasanStats = [
                    'total'           => $totalUlasan,
                    'rating_avg'      => round((float) $ulasanRaw->avg('rating'), 1),
                    'dengan_komentar' => $denganKomentar,
                ];
            }

            // 3. Rating untuk kartu "Alat Lainnya"
            if ($produkLainnya->isNotEmpty()) {
                $lainnyaIds = $produkLainnya->pluck('id')->filter()->values();
                if ($lainnyaIds->isNotEmpty()) {
                    $ratingLainnya = DB::table('ulasan')
                        ->whereIn('produk_id', $lainnyaIds)
                        ->selectRaw('produk_id, ROUND(AVG(rating), 1) as rating_avg, COUNT(*) as ulasan_count')
                        ->groupBy('produk_id')
                        ->get()
                        ->keyBy('produk_id');

                    $produkLainnya = $produkLainnya->map(function ($item) use ($ratingLainnya) {
                        $meta                 = $ratingLainnya->get($item['id']);
                        $item['rating_avg']   = $meta ? round((float) $meta->rating_avg, 1) : 0.0;
                        $item['ulasan_count'] = $meta ? (int) $meta->ulasan_count : 0;
                        return $item;
                    });
                }
            }
        }

        return view('pengunjung.detail-produk', array_merge($site, [
            'mitra'           => $mitraInfo,
            'produk'          => $produk,
            'waProdukUrl'     => $waProdukUrl,
            'diskusiThreads'  => $diskusiThreads,
            'totalDiskusi'    => $totalDiskusi,
            'produkLainnya'   => $produkLainnya,
            'cartCount'       => $cartCount,
            'ulasanStats'     => $ulasanStats,
            'ulasanBreakdown' => $ulasanBreakdown,
            'ulasanList'      => $ulasanList,
        ]));
    }

    /**
     * Kirim pertanyaan atau balasan di tabel produk_diskusi
     */
    public function storeDiskusi(Request $request, $produkId)
    {
        $validated = $request->validate([
            'pesan'    => ['required', 'string', 'min:2', 'max:1000'],
            'induk_id' => ['nullable', 'integer'],
        ], [
            'pesan.required' => 'Tulis pertanyaan atau balasan terlebih dahulu.',
            'pesan.min'      => 'Pesan terlalu singkat (minimal 2 karakter).',
            'pesan.max'      => 'Pesan maksimal 1000 karakter.',
        ]);

        $produk = DB::table('produks')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->where('produks.id', $produkId)
            ->where('produks.status', 'aktif')
            ->where('rentals.status', 'aktif')
            ->first(['produks.id', 'produks.rental_id']);

        abort_if(!$produk, 404, 'Produk tidak ditemukan.');

        $indukId = null;
        if (!empty($validated['induk_id'])) {
            $parent = DB::table('produk_diskusi')
                ->where('id', $validated['induk_id'])
                ->where('produk_id', $produk->id)
                ->whereNull('induk_id')
                ->first();

            if (!$parent) {
                return back()->withErrors(['pesan' => 'Topik diskusi yang dibalas tidak ditemukan.']);
            }
            $indukId = (int) $parent->id;
        }

        DB::table('produk_diskusi')->insert([
            'produk_id'  => $produk->id,
            'user_id'    => Auth::id(),
            'induk_id'   => $indukId,
            'pesan'      => trim($validated['pesan']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('mitra.produk.detail', [
                'rentalId' => $produk->rental_id,
                'produkId' => $produk->id,
            ])
            ->withFragment('diskusi')
            ->with('diskusi_sukses', $indukId ? 'Balasan berhasil dikirim.' : 'Pertanyaan berhasil dikirim.');
    }

    /**
     * Hapus komentar diskusi milik sendiri (atau oleh pemilik toko)
     */
    public function destroyDiskusi($diskusiId)
    {
        $diskusi = DB::table('produk_diskusi')
            ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->where('produk_diskusi.id', $diskusiId)
            ->first([
                'produk_diskusi.id',
                'produk_diskusi.user_id',
                'produks.id as produk_id',
                'produks.rental_id',
                'owners.user_id as owner_user_id',
            ]);

        abort_if(!$diskusi, 404);

        $isAuthor = (int) $diskusi->user_id === (int) Auth::id();
        $isOwner  = $diskusi->owner_user_id && (int) $diskusi->owner_user_id === (int) Auth::id();

        abort_if(!$isAuthor && !$isOwner, 403, 'Kamu tidak berhak menghapus pesan ini.');

        DB::table('produk_diskusi')->where('id', $diskusi->id)->delete();

        return redirect()
            ->route('mitra.produk.detail', [
                'rentalId' => $diskusi->rental_id,
                'produkId' => $diskusi->produk_id,
            ])
            ->withFragment('diskusi')
            ->with('diskusi_sukses', 'Pesan diskusi berhasil dihapus.');
    }

    /**
     * Tambah produk ke tabel keranjang (mendukung AJAX JSON & form biasa)
     */
    public function tambahKeranjang(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'integer'],
            'jumlah'    => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $customerId = DB::table('customers')
            ->where('user_id', Auth::id())
            ->value('id');

        if (!$customerId) {
            $msg = 'Lengkapi data diri customer di halaman profil terlebih dahulu sebelum menyewa.';
            if ($request->expectsJson()) {
                return response()->json([
                    'success'      => false,
                    'message'      => $msg,
                    'redirect_url' => route('profil.datadiri', Auth::id()),
                ], 422);
            }
            return redirect()->route('profil.datadiri', Auth::id())->with('error', $msg);
        }

        $produk = DB::table('produks')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->where('produks.id', $validated['produk_id'])
            ->where('produks.status', 'aktif')
            ->where('rentals.status', 'aktif')
            ->first([
                'produks.id',
                'produks.nama_produk',
                'produks.stok',
                'rentals.is_buka',
                'rentals.catatan_tutup',
            ]);

        if (!$produk) {
            return $this->cartErrorResponse($request, 'Produk tidak ditemukan atau sudah tidak tersedia.', 404);
        }

        if (!$produk->is_buka) {
            $alasan = $produk->catatan_tutup ? " ({$produk->catatan_tutup})" : '';
            return $this->cartErrorResponse($request, "Mitra rental sedang tutup sementara{$alasan}.", 422);
        }

        if ((int) $produk->stok < 1) {
            return $this->cartErrorResponse($request, 'Maaf, stok alat ini sedang habis.', 422);
        }

        $existing = DB::table('keranjang')
            ->where('customer_id', $customerId)
            ->where('produk_id', $produk->id)
            ->first();

        $qtyLama = $existing ? (int) $existing->jumlah : 0;
        $qtyBaru = $qtyLama + (int) $validated['jumlah'];

        if ($qtyBaru > (int) $produk->stok) {
            $sisa = max(0, (int) $produk->stok - $qtyLama);
            $msg  = $sisa > 0
                ? "Jumlah melebihi stok. Sisa yang bisa ditambahkan: {$sisa} unit."
                : "Seluruh stok ({$produk->stok} unit) sudah ada di keranjangmu.";
            return $this->cartErrorResponse($request, $msg, 422);
        }

        if ($existing) {
            DB::table('keranjang')
                ->where('id', $existing->id)
                ->update([
                    'jumlah'     => $qtyBaru,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('keranjang')->insert([
                'customer_id' => $customerId,
                'produk_id'   => $produk->id,
                'jumlah'      => $qtyBaru,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        $cartCount = (int) DB::table('keranjang')
            ->where('customer_id', $customerId)
            ->sum('jumlah');

        $message = "{$produk->nama_produk} ditambahkan ke keranjang.";

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => $message,
                'cart_count' => $cartCount,
                'item_qty'   => $qtyBaru,
                'sisa_stok'  => max(0, (int) $produk->stok - $qtyBaru),
            ]);
        }

        return back()->with('cart_sukses', $message);
    }

    // ==================== HELPER INTERNAL ====================

    private function cartErrorResponse(Request $request, string $message, int $status)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->with('cart_error', $message);
    }

    private function getSiteSettings(): array
    {
        $pengaturan = Schema::hasTable('pengaturan_sistems')
            ? DB::table('pengaturan_sistems')->pluck('value', 'key')
            : collect();

        return [
            'judul'   => $pengaturan['nama_aplikasi'] ?? $pengaturan['judul'] ?? $pengaturan['site_name'] ?? 'RimbaRent',
            'tagline' => $pengaturan['tagline'] ?? $pengaturan['slogan'] ?? 'Sewa Alat Outdoor & Camping Terdekat',
            'logo'    => $pengaturan['logo'] ?? $pengaturan['logo_aplikasi'] ?? $pengaturan['site_logo'] ?? null,
        ];
    }

    private function getActiveRentalOrFail($id)
    {
        $mitra = DB::table('rentals')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->where('rentals.id', $id)
            ->where('rentals.status', 'aktif')
            ->first([
                'rentals.*',
                'owners.user_id as owner_user_id',
                'owners.no_tel as owner_no_tel',
            ]);

        abort_if(!$mitra, 404, 'Mitra rental tidak ditemukan atau belum aktif.');

        return $mitra;
    }

    private function formatRentalInfo($r, $produkData = null, ?int $overrideTotalProduk = null): array
    {
        $jamBuka  = !empty($r->jam_buka) ? substr((string) $r->jam_buka, 0, 5) : null;
        $jamTutup = !empty($r->jam_tutup) ? substr((string) $r->jam_tutup, 0, 5) : null;
        $is24Jam  = $jamBuka && $jamTutup && (
            $jamBuka === '00:00' && in_array($jamTutup, ['23:59', '24:00', '00:00'], true)
        );
        $jamOperasional = $is24Jam
            ? 'Buka 24 Jam'
            : (($jamBuka && $jamTutup) ? "{$jamBuka} – {$jamTutup}" : null);

        $hasCoords = is_numeric($r->lintang)
            && is_numeric($r->bujur)
            && abs((float) $r->lintang) <= 90
            && abs((float) $r->bujur) <= 180;

        // Normalisasi nomor WhatsApp ke format 62xxxx
        $rawWa    = $r->no_whatsapp ?: $r->owner_no_tel;
        $waNumber = $this->normalizeWaNumber($rawWa);
        $waUrl    = $waNumber
            ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode("Halo {$r->nama_usaha}, saya mau tanya ketersediaan alat camping.")
            : null;

        $totalProduk = $overrideTotalProduk ?? ($produkData ? $produkData->count() : 0);
        $totalPaket  = $produkData ? $produkData->where('is_paket', true)->count() : 0;
        $hargaMulai  = $produkData ? $produkData->where('harga', '>', 0)->min('harga') : null;

        return [
            'id'                      => (int) $r->id,
            'kode_rental'             => $r->kode_rental,
            'nama'                    => $r->nama_usaha,
            'deskripsi'               => $r->deskripsi,
            'alamat'                  => $r->alamat,
            'inisial'                 => $this->makeInitials($r->nama_usaha),
            'logo_url'                => $this->resolveAssetUrl($r->logo),
            'has_coords'              => $hasCoords,
            'lat'                     => $hasCoords ? (float) $r->lintang : null,
            'lng'                     => $hasCoords ? (float) $r->bujur : null,
            'is_buka'                 => (bool) ($r->is_buka ?? true),
            'catatan_tutup'           => $r->catatan_tutup,
            'jam_operasional'         => $jamOperasional,
            'buka_24_jam'             => $is24Jam,
            'syarat_jaminan'          => $r->syarat_jaminan,
            'toleransi_terlambat_jam' => (int) ($r->toleransi_terlambat_jam ?? 2),
            'aturan_toko'             => $r->aturan_toko,
            'wa_number'               => $waNumber,
            'wa_url'                  => $waUrl,
            'has_lencana'             => $this->hasLencanaUnggulan((int) $r->owner_id),
            'tanggal_bergabung'       => $r->tanggal_bergabung
                ? Carbon::parse($r->tanggal_bergabung)->locale('id')->translatedFormat('M Y')
                : null,
            'total_produk'            => $totalProduk,
            'total_paket'             => $totalPaket,
            'harga_mulai'             => $hargaMulai !== null ? (int) $hargaMulai : null,
            'rating_avg'              => 0.0,
            'total_ulasan'            => 0,
            'ulasan_count'            => 0,
            'katalog_url'             => route('mitra.katalog', $r->id),
        ];
    }

    private function hasLencanaUnggulan(int $ownerId): bool
    {
        if (!Schema::hasTable('owner_langganan') || !Schema::hasTable('paket_langganan')) {
            return false;
        }

        $ownerCol = Schema::hasColumn('owner_langganan', 'owner_id') ? 'owner_id' : null;
        $paketCol = Schema::hasColumn('owner_langganan', 'paket_langganan_id')
            ? 'paket_langganan_id'
            : (Schema::hasColumn('owner_langganan', 'paket_id') ? 'paket_id' : null);

        if (!$ownerCol || !$paketCol) {
            return false;
        }

        return DB::table('owner_langganan')
            ->join('paket_langganan', 'paket_langganan.id', '=', "owner_langganan.{$paketCol}")
            ->where("owner_langganan.{$ownerCol}", $ownerId)
            ->where('owner_langganan.status', 'aktif')
            ->where('paket_langganan.lencana', 'aktif')
            ->where(function ($q) {
                $q->whereNull('owner_langganan.berakhir')
                  ->orWhere('owner_langganan.berakhir', '>=', now());
            })
            ->exists();
    }

    private function getUserCartQtyMap(): array
    {
        if (!Auth::check() || !Schema::hasTable('keranjang') || !Schema::hasTable('customers')) {
            return [];
        }

        $customerId = DB::table('customers')
            ->where('user_id', Auth::id())
            ->value('id');

        if (!$customerId) {
            return [];
        }

        return DB::table('keranjang')
            ->where('customer_id', $customerId)
            ->pluck('jumlah', 'produk_id')
            ->map(fn ($v) => (int) $v)
            ->all();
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
        $words = preg_split('/\s+/', trim($text ?: 'MR'));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($text ?: 'MR', 0, 2));
    }
}
