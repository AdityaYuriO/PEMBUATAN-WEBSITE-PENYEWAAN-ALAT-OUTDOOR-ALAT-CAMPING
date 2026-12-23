<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    /**
     * Halaman Keranjang Sewa — dipisahkan per mitra rental
     */
    public function index(Request $request)
    {
        $site       = $this->getSiteSettings();
        $customerId = $this->getCustomerId();

        if (!$customerId) {
            return view('pengunjung.keranjang', array_merge($site, [
                'profileIncomplete' => true,
                'rentalCarts'       => collect(),
                'activeRentalId'    => null,
                'totalCartCount'    => 0,
            ]));
        }

        $rows = DB::table('keranjang')
            ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->leftJoin('kategoris', function ($join) {
                $join->on('kategoris.id', '=', 'produks.kategori_id')
                     ->whereNull('kategoris.deleted_at');
            })
            ->where('keranjang.customer_id', $customerId)
            ->orderByDesc('keranjang.updated_at')
            ->get([
                'keranjang.id as keranjang_id',
                'keranjang.produk_id',
                'keranjang.jumlah',
                'keranjang.updated_at as keranjang_updated_at',

                'produks.rental_id',
                'produks.nama_produk',
                'produks.harga',
                'produks.stok',
                'produks.jeda',
                'produks.paket',
                'produks.status as produk_status',
                'produks.foto as produk_foto',

                'kategoris.nama_kategori',

                'rentals.nama_usaha',
                'rentals.logo as rental_logo',
                'rentals.status as rental_status',
                'rentals.is_buka',
                'rentals.catatan_tutup',
                'rentals.jam_buka',
                'rentals.jam_tutup',
                'rentals.syarat_jaminan',
                'rentals.toleransi_terlambat_jam',
                'rentals.lintang',
                'rentals.bujur',
            ]);

        // Kelompokkan per rental_id — tidak pernah menyatukan lintas rental
        $rentalCarts = $rows->groupBy('rental_id')->map(function ($group, $rentalId) {
            $r = $group->first();

            $isRentalAktif = $r->rental_status === 'aktif';
            $isBuka        = (bool) ($r->is_buka ?? true);
            $jamBuka       = !empty($r->jam_buka) ? substr((string) $r->jam_buka, 0, 5) : null;
            $jamTutup      = !empty($r->jam_tutup) ? substr((string) $r->jam_tutup, 0, 5) : null;
            $is24Jam       = $jamBuka && $jamTutup && (
                $jamBuka === '00:00' && in_array($jamTutup, ['23:59', '24:00', '00:00'], true)
            );
            $jamOperasional = $is24Jam
                ? 'Buka 24 Jam'
                : (($jamBuka && $jamTutup) ? "{$jamBuka} – {$jamTutup}" : null);

            $hasCoords = is_numeric($r->lintang)
                && is_numeric($r->bujur)
                && abs((float) $r->lintang) <= 90
                && abs((float) $r->bujur) <= 180;

            $items = $group->map(function ($row) use ($rentalId, $isRentalAktif, $isBuka) {
                $stok          = (int) $row->stok;
                $jumlah        = (int) $row->jumlah;
                $isProdukAktif = $row->produk_status === 'aktif';
                $melebihiStok  = $stok > 0 && $jumlah > $stok;

                $alasanInvalid = null;
                if (!$isRentalAktif) {
                    $alasanInvalid = 'Mitra sedang tidak aktif.';
                } elseif (!$isBuka) {
                    $alasanInvalid = 'Mitra sedang tutup sementara.';
                } elseif (!$isProdukAktif) {
                    $alasanInvalid = 'Alat ini sedang dinonaktifkan oleh mitra.';
                } elseif ($stok < 1) {
                    $alasanInvalid = 'Stok alat sedang habis.';
                } elseif ($melebihiStok) {
                    $alasanInvalid = "Jumlah melebihi stok tersedia (sisa {$stok} unit).";
                }

                $isValid = $alasanInvalid === null;

                return [
                    'keranjang_id'   => (int) $row->keranjang_id,
                    'produk_id'      => (int) $row->produk_id,
                    'nama_produk'    => $row->nama_produk,
                    'nama_kategori'  => $row->nama_kategori ?: 'Outdoor',
                    'harga'          => (int) $row->harga,
                    'stok'           => $stok,
                    'jumlah'         => $jumlah,
                    'jeda'           => (int) $row->jeda,
                    'is_paket'       => $row->paket === 'ya',
                    'is_produk_aktif'=> $isProdukAktif,
                    'melebihi_stok'  => $melebihiStok,
                    'is_valid'       => $isValid,
                    'alasan_invalid' => $alasanInvalid,
                    'foto_url'       => $this->resolveAssetUrl($row->produk_foto),
                    'detail_url'     => route('mitra.produk.detail', [
                        'rentalId' => $rentalId,
                        'produkId' => $row->produk_id,
                    ]),
                    'update_url'     => route('keranjang.update', $row->keranjang_id),
                    'delete_url'     => route('keranjang.destroy', $row->keranjang_id),
                ];
            })->values();

            return [
                'rental_id'               => (int) $rentalId,
                'nama_usaha'              => $r->nama_usaha,
                'inisial'                 => $this->makeInitials($r->nama_usaha),
                'logo_url'                => $this->resolveAssetUrl($r->rental_logo),
                'is_rental_aktif'         => $isRentalAktif,
                'is_buka'                 => $isBuka,
                'catatan_tutup'           => $r->catatan_tutup,
                'jam_operasional'         => $jamOperasional,
                'syarat_jaminan'          => $r->syarat_jaminan ?: 'Identitas asli (KTP/SIM)',
                'toleransi_terlambat_jam' => (int) ($r->toleransi_terlambat_jam ?? 2),
                'has_coords'              => $hasCoords,
                'lat'                     => $hasCoords ? (float) $r->lintang : null,
                'lng'                     => $hasCoords ? (float) $r->bujur : null,
                'katalog_url'             => route('mitra.katalog', $rentalId),
                'clear_url'               => route('keranjang.destroy.rental', $rentalId),
                'total_qty'               => (int) $items->sum('jumlah'),
                'items'                   => $items->all(),
            ];
        })->values();

        // Tentukan rental yang langsung dibuka (dukung ?rental={id})
        $requestedRentalId = $request->query('rental') ? (int) $request->query('rental') : null;
        $activeRentalId    = null;

        if ($requestedRentalId && $rentalCarts->contains(fn ($rc) => $rc['rental_id'] === $requestedRentalId)) {
            $activeRentalId = $requestedRentalId;
        } elseif ($rentalCarts->isNotEmpty()) {
            $activeRentalId = $rentalCarts->first()['rental_id'];
        }

        $totalCartCount = (int) $rows->sum('jumlah');

        return view('pengunjung.keranjang', array_merge($site, [
            'profileIncomplete' => false,
            'rentalCarts'       => $rentalCarts,
            'activeRentalId'    => $activeRentalId,
            'totalCartCount'    => $totalCartCount,
        ]));
    }

    /**
     * Ubah jumlah unit 1 item di keranjang (PATCH /keranjang/{id})
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $customerId = $this->getCustomerId();
        if (!$customerId) {
            return $this->jsonOrBack($request, false, 'Profil customer belum lengkap.', 422);
        }

        $item = DB::table('keranjang')
            ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->where('keranjang.id', $id)
            ->where('keranjang.customer_id', $customerId)
            ->first([
                'keranjang.id',
                'produks.rental_id',
                'produks.nama_produk',
                'produks.stok',
                'produks.status as produk_status',
                'rentals.status as rental_status',
                'rentals.is_buka',
            ]);

        if (!$item) {
            return $this->jsonOrBack($request, false, 'Item keranjang tidak ditemukan.', 404);
        }

        if ($item->produk_status !== 'aktif' || (int) $item->stok < 1) {
            return $this->jsonOrBack($request, false, 'Produk sedang tidak aktif atau stok habis.', 422);
        }

        $jumlahBaru = (int) $validated['jumlah'];
        if ($jumlahBaru > (int) $item->stok) {
            return response()->json([
                'success'  => false,
                'message'  => "Maksimal {$item->stok} unit sesuai stok tersedia.",
                'max_stok' => (int) $item->stok,
            ], 422);
        }

        DB::table('keranjang')
            ->where('id', $item->id)
            ->update([
                'jumlah'     => $jumlahBaru,
                'updated_at' => now(),
            ]);

        $counts = $this->recalculateCounts($customerId, (int) $item->rental_id);
        $isValid = ($item->rental_status === 'aktif')
            && (bool) $item->is_buka
            && ($item->produk_status === 'aktif')
            && ($jumlahBaru <= (int) $item->stok);

        if ($request->expectsJson()) {
            return response()->json([
                'success'          => true,
                'message'          => 'Jumlah diperbarui.',
                'jumlah'           => $jumlahBaru,
                'is_valid'         => $isValid,
                'rental_total_qty' => $counts['rental_qty'],
                'total_cart_count' => $counts['total_qty'],
            ]);
        }

        return back()->with('sukses', 'Jumlah item diperbarui.');
    }

    /**
     * Hapus 1 item dari keranjang (DELETE /keranjang/{id})
     */
    public function destroy(Request $request, $id)
    {
        $customerId = $this->getCustomerId();
        if (!$customerId) {
            return $this->jsonOrBack($request, false, 'Profil customer belum lengkap.', 422);
        }

        $item = DB::table('keranjang')
            ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
            ->where('keranjang.id', $id)
            ->where('keranjang.customer_id', $customerId)
            ->first(['keranjang.id', 'produks.rental_id']);

        if (!$item) {
            return $this->jsonOrBack($request, false, 'Item keranjang tidak ditemukan.', 404);
        }

        DB::table('keranjang')->where('id', $item->id)->delete();

        $counts = $this->recalculateCounts($customerId, (int) $item->rental_id);

        if ($request->expectsJson()) {
            return response()->json([
                'success'          => true,
                'message'          => 'Alat dihapus dari keranjang.',
                'rental_total_qty' => $counts['rental_qty'],
                'total_cart_count' => $counts['total_qty'],
            ]);
        }

        return back()->with('sukses', 'Alat dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh keranjang milik 1 rental saja (DELETE /keranjang/rental/{rentalId})
     */
    public function destroyRental(Request $request, $rentalId)
    {
        $customerId = $this->getCustomerId();
        if (!$customerId) {
            return $this->jsonOrBack($request, false, 'Profil customer belum lengkap.', 422);
        }

        $produkIds = DB::table('produks')
            ->where('rental_id', $rentalId)
            ->pluck('id');

        if ($produkIds->isNotEmpty()) {
            DB::table('keranjang')
                ->where('customer_id', $customerId)
                ->whereIn('produk_id', $produkIds)
                ->delete();
        }

        $totalCartCount = (int) DB::table('keranjang')
            ->where('customer_id', $customerId)
            ->sum('jumlah');

        if ($request->expectsJson()) {
            return response()->json([
                'success'          => true,
                'message'          => 'Keranjang untuk mitra ini dikosongkan.',
                'total_cart_count' => $totalCartCount,
            ]);
        }

        return redirect()->route('halaman.keranjang')->with('sukses', 'Keranjang untuk mitra ini dikosongkan.');
    }

    // ==================== HELPER INTERNAL ====================

    private function getCustomerId(): ?int
    {
        if (!Auth::check() || !Schema::hasTable('customers')) {
            return null;
        }
        $id = DB::table('customers')->where('user_id', Auth::id())->value('id');
        return $id ? (int) $id : null;
    }

    private function recalculateCounts(int $customerId, int $rentalId): array
    {
        $totalQty = (int) DB::table('keranjang')
            ->where('customer_id', $customerId)
            ->sum('jumlah');

        $rentalQty = (int) DB::table('keranjang')
            ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
            ->where('keranjang.customer_id', $customerId)
            ->where('produks.rental_id', $rentalId)
            ->sum('keranjang.jumlah');

        return [
            'total_qty'  => $totalQty,
            'rental_qty' => $rentalQty,
        ];
    }

    private function jsonOrBack(Request $request, bool $success, string $message, int $status)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => $success, 'message' => $message], $status);
        }
        return back()->with($success ? 'sukses' : 'error', $message);
    }

    private function getSiteSettings(): array
    {
        $pengaturan = Schema::hasTable('pengaturan_sistems')
            ? DB::table('pengaturan_sistems')->pluck('value', 'key')
            : collect();

        return [
            'judul' => $pengaturan['nama_aplikasi'] ?? $pengaturan['judul'] ?? $pengaturan['site_name'] ?? 'RimbaRent',
            'logo'  => $pengaturan['logo'] ?? $pengaturan['logo_aplikasi'] ?? $pengaturan['site_logo'] ?? null,
        ];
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
        $words = preg_split('/\s+/', trim($text ?: 'MR'));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($text ?: 'MR', 0, 2));
    }
}
