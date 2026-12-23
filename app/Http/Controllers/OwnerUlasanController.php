<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OwnerUlasanController extends Controller
{
    /**
     * Halaman Ulasan & Rating Penyewa di Portal Owner
     */
    public function index(Request $request)
    {
        $rentalIds =$this->getOwnerRentalIds();

        $statusFilter =$request->query('status', 'semua'); // semua | belum_dibalas | sudah_dibalas
        $ratingFilter =$request->query('rating', 'semua'); // semua | 1..5
        $produkFilter =$request->query('produk_id', 'semua');
        $searchQuery  = trim((string)$request->query('q', ''));

        $stats = [
            'total_ulasan'    => 0,
            'rating_avg'      => 0.0,
            'belum_dibalas'   => 0,
            'sudah_dibalas'   => 0,
            'tingkat_respons' => 0,
        ];
        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];$produkList = collect();

        if ($rentalIds->isEmpty() || !Schema::hasTable('ulasan')) {
            return view('owner.ulasan', [
                'hasRental'     => $rentalIds->isNotEmpty(),
                'ulasanList'    => collect(),
                'stats'         => $stats,
                'breakdown'     => $breakdown,
                'produkList'    => $produkList,
                'statusFilter'  => $statusFilter,
                'ratingFilter'  => $ratingFilter,
                'produkFilter'  => $produkFilter,
                'searchQuery'   => $searchQuery,
                'pendingUlasan' => 0,
            ]);
        }

        // Ambil statistik keseluruhan (tidak terpengaruh filter)
        $allMeta = DB::table('ulasan')
            ->whereIn('rental_id', $rentalIds)
            ->get(['rating', 'balasan_owner']);

        $totalUlasan =$allMeta->count();
        $belumDibalas =$allMeta->filter(fn ($u) => trim((string) ($u->balasan_owner ?? '')) === '')->count();
        $sudahDibalas = $totalUlasan -$belumDibalas;

        foreach ($allMeta as $row) {$b = max(1, min(5, (int) round((float) $row->rating)));$breakdown[$b]++;
        }

        $stats = [
            'total_ulasan'    => $totalUlasan,
            'rating_avg'      => $totalUlasan > 0 ? round((float) $allMeta->avg('rating'), 1) : 0.0, 'belum_dibalas'   =>$belumDibalas,
            'sudah_dibalas'   => $sudahDibalas,
            'tingkat_respons' => $totalUlasan > 0 ? (int) round(($sudahDibalas / $totalUlasan) * 100) : 0,
        ];

        // Daftar produk milik owner untuk dropdown filter
        if (Schema::hasTable('produks')) {
            $produkList = DB::table('produks')
                ->whereIn('rental_id', $rentalIds)
                ->orderBy('nama_produk')
                ->get(['id', 'nama_produk']);
        }

        // Deteksi nama kolom kode transaksi & foto user secara aman
        $transaksiKodeCol = null;
        if (Schema::hasTable('transaksis')) {
            foreach (['kode_transaksi', 'kode_booking', 'kode'] as $col) {
                if (Schema::hasColumn('transaksis', $col)) {
                    $transaksiKodeCol =$col;
                    break;
                }
            }
        }
        $hasUserFoto = Schema::hasTable('users') && Schema::hasColumn('users', 'foto');

        // Query daftar ulasan dengan filter
        $query = DB::table('ulasan')
            ->leftJoin('customers', 'customers.id', '=', 'ulasan.customer_id')
            ->leftJoin('users', 'users.id', '=', 'customers.user_id')
            ->leftJoin('produks', 'produks.id', '=', 'ulasan.produk_id')
            ->leftJoin('rentals', 'rentals.id', '=', 'ulasan.rental_id');

        if ($transaksiKodeCol) {$query->leftJoin('transaksis', 'transaksis.id', '=', 'ulasan.transaksi_id');
        }

        $query->whereIn('ulasan.rental_id',$rentalIds);

        if ($statusFilter === 'belum_dibalas') {$query->where(function ($q) {$q->whereNull('ulasan.balasan_owner')
                  ->orWhereRaw("TRIM(ulasan.balasan_owner) = ''");
            });
        } elseif ($statusFilter === 'sudah_dibalas') {$query->whereNotNull('ulasan.balasan_owner')
                  ->whereRaw("TRIM(ulasan.balasan_owner) != ''");
        }

        if (in_array((string) $ratingFilter, ['1', '2', '3', '4', '5'], true)) {
            $query->where('ulasan.rating', (int)$ratingFilter);
        }

        if ($produkFilter !== 'semua' && is_numeric($produkFilter)) {
            $query->where('ulasan.produk_id', (int)$produkFilter);
        }

        if ($searchQuery !== '') {
            $like = '\%' .$searchQuery . '%';
            $query->where(function ($q) use ($like,$transaksiKodeCol) {
                $q->where('customers.nama_lengkap', 'like',$like)
                  ->orWhere('users.name', 'like', $like)
                  ->orWhere('produks.nama_produk', 'like', $like)
                  ->orWhere('ulasan.komen', 'like', $like)
                  ->orWhere('ulasan.balasan_owner', 'like', $like);

                if ($transaksiKodeCol) {$q->orWhere("transaksis.{$transaksiKodeCol}", 'like', $like);
                }
            });
        }

        $selectCols = [
            'ulasan.id',
            'ulasan.transaksi_id',
            'ulasan.produk_id',
            'ulasan.rental_id',
            'ulasan.rating',
            'ulasan.komen',
            'ulasan.balasan_owner',
            'ulasan.created_at',
            'ulasan.updated_at',
            'customers.nama_lengkap',
            'users.name as user_name',
            $hasUserFoto ? 'users.foto as user_foto' : DB::raw('NULL as user_foto'),
            'produks.nama_produk',
            'produks.foto as produk_foto',
            'rentals.nama_usaha',
            $transaksiKodeCol ? "transaksis.{$transaksiKodeCol} as kode_transaksi" : DB::raw('NULL as kode_transaksi'),
        ];

        $ulasanList =$query
            ->orderByRaw("CASE WHEN ulasan.balasan_owner IS NULL OR TRIM(ulasan.balasan_owner) = '' THEN 0 ELSE 1 END ASC")
            ->orderByDesc('ulasan.created_at')
            ->orderByDesc('ulasan.id')
            ->paginate(10, $selectCols)
            ->withQueryString();

        $ulasanList->getCollection()->transform(function ($u) {$nama    = (string) ($u->nama_lengkap ?: ($u->user_name ?: 'Penyewa'));
            $komen   = trim((string) ($u->komen ?? ''));
            $balasan = trim((string) ($u->balasan_owner ?? ''));

            $u->nama_customer  =$nama;
            $u->inisial        =$this->makeInitials($nama);$u->foto_customer  = $this->resolveAssetUrl($u->user_foto ?? null);
            $u->foto_produk    = $this->resolveAssetUrl($u->produk_foto ?? null);
            $u->rating_int     = max(1, min(5, (int) round((float) $u->rating)));$u->komen_clean    = $komen !== '' ?$komen : null;
            $u->balasan_clean  = $balasan !== '' ?$balasan : null;
            $u->sudah_dibalas  =$balasan !== '';
            $u->tanggal_fmt    =$u->created_at
                ? Carbon::parse($u->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                : '-';
            $u->waktu_relatif  =$u->created_at
                ? Carbon::parse($u->created_at)->locale('id')->diffForHumans()
                : '';

            return $u;
        });

        return view('owner.ulasan', [
            'hasRental'     => true,
            'ulasanList'    => $ulasanList,
            'stats'         => $stats,
            'breakdown'     => $breakdown,
            'produkList'    => $produkList,
            'statusFilter'  => $statusFilter,
            'ratingFilter'  => $ratingFilter,
            'produkFilter'  => $produkFilter,
            'searchQuery'   => $searchQuery,
            'pendingUlasan' => $belumDibalas,
        ]);
    }

    /**
     * Simpan atau perbarui balasan owner untuk sebuah ulasan
     */
    public function balas(Request $request,$id)
    {
        $validated =$request->validate([
            'balasan_owner' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'balasan_owner.required' => 'Tulis balasan terlebih dahulu sebelum mengirim.',
            'balasan_owner.min'      => 'Balasan minimal 3 karakter.',
            'balasan_owner.max'      => 'Balasan maksimal 1000 karakter.',
        ]);

        $rentalIds =$this->getOwnerRentalIds();

        $ulasan = DB::table('ulasan')
            ->where('id', $id)
            ->whereIn('rental_id', $rentalIds)
            ->first();

        abort_if(!$ulasan, 404, 'Ulasan tidak ditemukan atau bukan milik toko Anda.');

        $sudahAdaSebelumnya = trim((string) ($ulasan->balasan_owner ?? '')) !== '';

        $updateData = [
            'balasan_owner' => trim($validated['balasan_owner']),
        ];

        if (Schema::hasColumn('ulasan', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('ulasan')
            ->where('id', $ulasan->id)
            ->update($updateData);

        return back()->with(
            'sukses',
            $sudahAdaSebelumnya
                ? 'Balasan ulasan berhasil diperbarui.'
                : 'Balasan ulasan berhasil dikirim dan kini tampil di katalog toko.'
        );
    }

    /**
     * Hapus balasan owner (mengembalikan ulasan ke status belum dibalas)
     */
    public function hapusBalasan($id)
    {
        $rentalIds =$this->getOwnerRentalIds();

        $ulasan = DB::table('ulasan')
            ->where('id', $id)
            ->whereIn('rental_id', $rentalIds)
            ->first();

        abort_if(!$ulasan, 404, 'Ulasan tidak ditemukan atau bukan milik toko Anda.');

        $updateData = [
            'balasan_owner' => null,
        ];

        if (Schema::hasColumn('ulasan', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('ulasan')
            ->where('id', $ulasan->id)
            ->update($updateData);

        return back()->with('sukses', 'Balasan ulasan berhasil dihapus.');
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

    private function resolveAssetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }
        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : asset('storage/' . ltrim($path, '/'));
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
