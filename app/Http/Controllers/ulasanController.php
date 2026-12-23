<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UlasanController extends Controller
{
    /**
     * Halaman Beri Ulasan Alat & Toko (GET /profil/ulasan)
     */
    public function index(Request $request)
    {
        $customer = $this->getCustomer();
        $tab      = $request->query('tab', 'belum') === 'selesai' ? 'selesai' : 'belum';

        // 1. Daftar alat dari transaksi berstatus 'selesai' yang belum diulas
        $belumUlas = DB::table('detail_item')
            ->join('transaksis', 'transaksis.id', '=', 'detail_item.transaksi_id')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->join('rentals', 'rentals.id', '=', 'produks.rental_id')
            ->leftJoin('ulasan', function ($join) use ($customer) {
                $join->on('ulasan.transaksi_id', '=', 'detail_item.transaksi_id')
                    ->on('ulasan.produk_id', '=', 'detail_item.produk_id')
                    ->where('ulasan.customer_id', '=', $customer->id);
            })
            ->where('transaksis.customer_id', $customer->id)
            ->where('transaksis.status', 'selesai')
            ->whereNull('ulasan.id')
            ->orderByRaw('COALESCE(transaksis.waktu_pengembalian, transaksis.updated_at) DESC')
            ->orderByDesc('detail_item.transaksi_id')
            ->orderByDesc('detail_item.produk_id')
            ->get([
                'detail_item.transaksi_id',
                'detail_item.produk_id',
                'detail_item.jumlah',
                'transaksis.kode_booking',
                'transaksis.waktu_pengembalian',
                'transaksis.updated_at as trx_updated_at',
                'produks.nama_produk',
                'produks.foto as produk_foto',
                'rentals.id as rental_id',
                'rentals.nama_usaha',
            ])
            ->unique(fn ($row) => $row->transaksi_id . '-' . $row->produk_id)
            ->values()
            ->map(function ($row) {
                $tgl = $row->waktu_pengembalian ?: $row->trx_updated_at;

                return (object) [
                    'transaksi_id' => (int) $row->transaksi_id,
                    'produk_id'    => (int) $row->produk_id,
                    'rental_id'    => (int) $row->rental_id,
                    'jumlah'       => (int) $row->jumlah,
                    'kode_booking' => $row->kode_booking,
                    'nama_produk'  => $row->nama_produk,
                    'nama_usaha'   => $row->nama_usaha,
                    'foto_url'     => $this->resolveAssetUrl($row->produk_foto),
                    'selesai_fmt'  => $tgl
                        ? Carbon::parse($tgl)->locale('id')->translatedFormat('d M Y')
                        : '-',
                ];
            });

        // 2. Riwayat ulasan yang sudah pernah dikirim customer
        $riwayatUlas = DB::table('ulasan')
            ->join('produks', 'produks.id', '=', 'ulasan.produk_id')
            ->join('rentals', 'rentals.id', '=', 'ulasan.rental_id')
            ->join('transaksis', 'transaksis.id', '=', 'ulasan.transaksi_id')
            ->where('ulasan.customer_id', $customer->id)
            ->orderByDesc('ulasan.created_at')
            ->orderByDesc('ulasan.id')
            ->get([
                'ulasan.*',
                'produks.nama_produk',
                'produks.foto as produk_foto',
                'rentals.nama_usaha',
                'transaksis.kode_booking',
            ])
            ->map(function ($row) {
                $komen   = trim((string) ($row->komen ?? ''));
                $balasan = trim((string) ($row->balasan_owner ?? ''));

                return (object) [
                    'id'            => (int) $row->id,
                    'transaksi_id'  => (int) $row->transaksi_id,
                    'produk_id'     => (int) $row->produk_id,
                    'kode_booking'  => $row->kode_booking,
                    'nama_produk'   => $row->nama_produk,
                    'nama_usaha'    => $row->nama_usaha,
                    'foto_url'      => $this->resolveAssetUrl($row->produk_foto),
                    'rating'        => (int) round((float) $row->rating),
                    'komen'         => $komen !== '' ? $komen : null,
                    'balasan_owner' => $balasan !== '' ? $balasan : null,
                    'created_fmt'   => Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i'),
                    'is_edited'     => $row->updated_at && $row->created_at && $row->updated_at > $row->created_at,
                ];
            });

        return view('pengunjung.profil.ulasan', [
            'tab'         => $tab,
            'belumUlas'   => $belumUlas,
            'riwayatUlas' => $riwayatUlas,
        ]);
    }

    /**
     * Simpan Ulasan Baru (POST /profil/ulasan)
     */
    public function store(Request $request)
    {
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'transaksi_id' => ['required', 'integer'],
            'produk_id'    => ['required', 'integer'],
            'rating'       => ['required', 'integer', 'min:1', 'max:5'],
            'komen'        => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu (1–5).',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'komen.max'       => 'Komentar maksimal 1.000 karakter.',
        ]);

        $transaksiId = (int) $validated['transaksi_id'];
        $produkId    = (int) $validated['produk_id'];
        $rating      = (int) $validated['rating'];
        $komen       = filled($validated['komen'] ?? null) ? trim((string) $validated['komen']) : null;

        $hasil = DB::transaction(function () use ($customer, $transaksiId, $produkId, $rating, $komen) {
            $trx = DB::table('transaksis')
                ->where('id', $transaksiId)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$trx || $trx->status !== 'selesai') {
                return ['ok' => false, 'msg' => 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.'];
            }

            $adaItem = DB::table('detail_item')
                ->where('transaksi_id', $transaksiId)
                ->where('produk_id', $produkId)
                ->exists();

            if (!$adaItem) {
                return ['ok' => false, 'msg' => 'Alat tidak ditemukan pada transaksi tersebut.'];
            }

            $sudahAda = DB::table('ulasan')
                ->where('transaksi_id', $transaksiId)
                ->where('produk_id', $produkId)
                ->where('customer_id', $customer->id)
                ->lockForUpdate()
                ->exists();

            if ($sudahAda) {
                return ['ok' => false, 'msg' => 'Kamu sudah mengulas alat ini untuk pesanan tersebut.'];
            }

            DB::table('ulasan')->insert([
                'transaksi_id'  => $trx->id,
                'customer_id'   => $customer->id,
                'rental_id'     => $trx->rental_id,
                'produk_id'     => $produkId,
                'rating'        => $rating,
                'komen'         => $komen,
                'balasan_owner' => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            return ['ok' => true, 'msg' => 'Terima kasih! Ulasan kamu berhasil dikirim dan tampil di katalog toko.'];
        });

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['msg']);
        }

        return redirect()
            ->route('ulasan.index', ['tab' => 'belum'])
            ->with('sukses', $hasil['msg']);
    }

    /**
     * Edit Ulasan Milik Sendiri (PUT /profil/ulasan/{id})
     */
    public function update(Request $request, $id)
    {
        $customer = $this->getCustomer();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komen'  => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu (1–5).',
        ]);

        $row = DB::table('ulasan')
            ->where('id', $id)
            ->where('customer_id', $customer->id)
            ->first();

        abort_if(!$row, 404, 'Ulasan tidak ditemukan.');

        DB::table('ulasan')
            ->where('id', $row->id)
            ->update([
                'rating'     => (int) $validated['rating'],
                'komen'      => filled($validated['komen'] ?? null) ? trim((string) $validated['komen']) : null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('ulasan.index', ['tab' => 'selesai'])
            ->with('sukses', 'Ulasan kamu berhasil diperbarui.');
    }

    // ==================== HELPER ====================

    private function getCustomer(): object
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        abort_if(!$customer, 403, 'Profil penyewa tidak ditemukan.');

        return $customer;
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
}
