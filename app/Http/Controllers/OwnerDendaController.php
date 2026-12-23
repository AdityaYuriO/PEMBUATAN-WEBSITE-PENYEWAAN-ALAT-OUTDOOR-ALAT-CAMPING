<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OwnerDendaController extends Controller
{
    private const PAYABLE_TYPE = 'App\\Models\\Denda';

    /**
     * Daftar Tagihan Denda (GET /owner/denda)
     */
    public function index(Request $request)
    {
        $rental = $this->getOwnerRental();

        $status = (string) $request->query('status', 'semua');
        $tipe   = (string) $request->query('tipe', 'semua');
        $q      = trim((string) $request->query('q', ''));

        $allRows = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->orderByDesc('denda.created_at')
            ->get([
                'denda.*',
                'transaksis.kode_booking',
                'transaksis.status as transaksi_status',
                'customers.nama_lengkap',
                'customers.no_tel',
            ]);

        // Ambil 1 record payment terbaru per denda (tanpa menduplikasi baris join)
        $latestPayments = $allRows->isEmpty()
            ? collect()
            : DB::table('payments')
                ->where('payable_type', self::PAYABLE_TYPE)
                ->whereIn('payable_id', $allRows->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->groupBy('payable_id')
                ->map->first();

        // Hitung KPI dari seluruh data toko
        $counts = [
            'semua'               => $allRows->count(),
            'menunggu_pembayaran' => $allRows->where('status', 'menunggu_pembayaran')->count(),
            'sengketa'            => $allRows->where('status', 'sengketa')->count(),
            'lunas'               => $allRows->where('status', 'lunas')->count(),
            'dibatalkan'          => $allRows->where('status', 'dibatalkan')->count(),
        ];

        $nominalMenunggu = (float) $allRows->where('status', 'menunggu_pembayaran')->sum('harga');
        $nominalLunas    = (float) $allRows->where('status', 'lunas')->sum('harga');

        $filtered = $allRows->filter(function ($row) use ($status, $tipe, $q) {
            if ($status !== 'semua' && $row->status !== $status) {
                return false;
            }
            if ($tipe !== 'semua' && $row->tipe !== $tipe) {
                return false;
            }
            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower($row->kode_booking), $needle)
                    || str_contains(mb_strtolower($row->nama_lengkap), $needle)
                    || str_contains(mb_strtolower((string) $row->deskripsi), $needle);
            }
            return true;
        })->values();

        $dendas = $filtered->map(function ($row) use ($latestPayments, $rental) {
            $payment = $latestPayments->get($row->id);
            $waNum   = $this->normalizeWaNumber($row->no_tel);
            $waText  = "Halo {$row->nama_lengkap}, kami dari {$rental->nama_usaha} mengingatkan tagihan denda untuk booking {$row->kode_booking} sebesar Rp "
                . number_format((float) $row->harga, 0, ',', '.')
                . ' (' . $this->tipeLabel($row->tipe) . ').';

            return (object) [
                'id'            => (int) $row->id,
                'transaksi_id'  => (int) $row->transaksi_id,
                'kode_booking'  => $row->kode_booking,
                'nama_lengkap'  => $row->nama_lengkap,
                'no_tel'        => $row->no_tel,
                'tipe'          => $row->tipe,
                'tipe_meta'     => $this->tipeMeta($row->tipe),
                'harga'         => (float) $row->harga,
                'deskripsi'     => $row->deskripsi,
                'foto_url'      => $this->resolveAssetUrl($row->foto),
                'status'        => $row->status,
                'status_meta'   => $this->statusMeta($row->status),
                'payment'       => $payment,
                'via_midtrans'  => $payment && $payment->transaction_status === 'settlement',
                'wa_url'        => $waNum ? 'https://wa.me/' . $waNum . '?text=' . rawurlencode($waText) : null,
                'created_fmt'   => Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i'),
                'created_human' => Carbon::parse($row->created_at)->locale('id')->diffForHumans(),
            ];
        });

        // Opsi transaksi untuk modal "Catat Denda Baru"
        $transaksiOptions = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->whereIn('transaksis.status', ['siap_diambil', 'sedang_disewa', 'terlambat', 'selesai', 'komplain'])
            ->orderByDesc('transaksis.updated_at')
            ->limit(100)
            ->get([
                'transaksis.id',
                'transaksis.kode_booking',
                'transaksis.status',
                'customers.nama_lengkap',
            ]);

        return view('owner.denda-index', array_merge($this->sidebarCounts($rental), [
            'rental'           => $rental,
            'dendas'           => $dendas,
            'counts'           => $counts,
            'nominalMenunggu'  => $nominalMenunggu,
            'nominalLunas'     => $nominalLunas,
            'status'           => $status,
            'tipe'             => $tipe,
            'q'                => $q,
            'transaksiOptions' => $transaksiOptions,
        ]));
    }

    /**
     * Catat Tagihan Denda Manual (POST /owner/denda)
     */
    public function store(Request $request)
    {
        $rental = $this->getOwnerRental();

        $validated = $request->validate([
            'transaksi_id' => ['required', 'integer'],
            'tipe'         => ['required', 'in:terlambat,rusak_ringan,rusak_berat,hilang'],
            'harga'        => ['required', 'numeric', 'min:1000', 'max:999999999'],
            'deskripsi'    => ['required', 'string', 'max:1000'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'harga.min' => 'Nominal denda minimal Rp 1.000.',
        ]);

        $trx = DB::table('transaksis')
            ->where('id', $validated['transaksi_id'])
            ->where('rental_id', $rental->id)
            ->first();

        abort_if(!$trx, 404, 'Transaksi tidak ditemukan di toko kamu.');

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('denda', 'public')
            : null;

        DB::table('denda')->insert([
            'transaksi_id' => $trx->id,
            'tipe'         => $validated['tipe'],
            'harga'        => (float) $validated['harga'],
            'deskripsi'    => trim($validated['deskripsi']),
            'foto'         => $fotoPath,
            'status'       => 'menunggu_pembayaran',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()
            ->route('owner.denda')
            ->with('sukses', "Tagihan denda untuk booking {$trx->kode_booking} berhasil dicatat.");
    }

    /**
     * Revisi Denda / Selesaikan Sengketa (PUT /owner/denda/{id})
     * Mengembalikan status ke menunggu_pembayaran & membatalkan Snap Token lama jika nominal berubah
     */
    public function update(Request $request, $id)
    {
        $rental = $this->getOwnerRental();

        $validated = $request->validate([
            'tipe'      => ['required', 'in:terlambat,rusak_ringan,rusak_berat,hilang'],
            'harga'     => ['required', 'numeric', 'min:1000', 'max:999999999'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $denda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('denda.id', $id)
            ->where('transaksis.rental_id', $rental->id)
            ->first(['denda.*']);

        abort_if(!$denda, 404, 'Data denda tidak ditemukan.');

        if (!in_array($denda->status, ['menunggu_pembayaran', 'sengketa'], true)) {
            return back()->with('error', 'Denda yang sudah lunas atau dibatalkan tidak dapat diubah.');
        }

        $fotoPath = $denda->foto;
        if ($request->hasFile('foto')) {
            // Hapus hanya jika file berada di folder denda/ (bukan pinjaman dari poto_pengembalian)
            if (!empty($denda->foto) && Str::startsWith($denda->foto, 'denda/')) {
                Storage::disk('public')->delete($denda->foto);
            }
            $fotoPath = $request->file('foto')->store('denda', 'public');
        }

        $nominalBerubah = (int) round((float) $denda->harga) !== (int) round((float) $validated['harga']);
        $pendingOrders  = collect();

        DB::transaction(function () use ($denda, $validated, $fotoPath, $nominalBerubah, &$pendingOrders) {
            DB::table('denda')->where('id', $denda->id)->update([
                'tipe'       => $validated['tipe'],
                'harga'      => (float) $validated['harga'],
                'deskripsi'  => trim($validated['deskripsi']),
                'foto'       => $fotoPath,
                'status'     => 'menunggu_pembayaran',
                'updated_at' => now(),
            ]);

            // Jika nominal berubah, batalkan pending payment lama agar Midtrans membuat order_id baru
            if ($nominalBerubah) {
                $pendingOrders = DB::table('payments')
                    ->where('payable_type', self::PAYABLE_TYPE)
                    ->where('payable_id', $denda->id)
                    ->where('transaction_status', 'pending')
                    ->get(['id', 'midtrans_order_id']);

                if ($pendingOrders->isNotEmpty()) {
                    DB::table('payments')
                        ->whereIn('id', $pendingOrders->pluck('id'))
                        ->update([
                            'transaction_status' => 'cancel',
                            'updated_at'         => now(),
                        ]);
                }
            }
        });

        foreach ($pendingOrders as $p) {
            $this->cancelMidtransBestEffort($p->midtrans_order_id);
        }

        return back()->with('sukses', 'Tagihan denda berhasil diperbarui dan siap dibayar kembali oleh penyewa.');
    }

    /**
     * Tandai Lunas Manual (Tunai / Transfer Langsung di Basecamp)
     * + Tambah 100% nominal denda ke rentals.saldo secara atomik (anti dobel hitung)
     */
    public function tandaiLunas($id)
    {
        $rental = $this->getOwnerRental();

        $pendingOrders = collect();
        $berhasil      = false;
        $nominalMasuk  = 0;

        DB::transaction(function () use ($id, $rental, &$pendingOrders, &$berhasil, &$nominalMasuk) {
            $denda = DB::table('denda')
                ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
                ->where('denda.id', $id)
                ->where('transaksis.rental_id', $rental->id)
                ->lockForUpdate()
                ->first(['denda.*']);

            abort_if(!$denda, 404, 'Data denda tidak ditemukan.');

            if (!in_array($denda->status, ['menunggu_pembayaran', 'sengketa'], true)) {
                return;
            }

            $alreadySettled = DB::table('payments')
                ->where('payable_type', self::PAYABLE_TYPE)
                ->where('payable_id', $denda->id)
                ->where('transaction_status', 'settlement')
                ->exists();

            DB::table('denda')->where('id', $denda->id)->update([
                'status'     => 'lunas',
                'updated_at' => now(),
            ]);

            $pendingOrders = DB::table('payments')
                ->where('payable_type', self::PAYABLE_TYPE)
                ->where('payable_id', $denda->id)
                ->where('transaction_status', 'pending')
                ->get(['id', 'midtrans_order_id']);

            if ($pendingOrders->isNotEmpty()) {
                DB::table('payments')
                    ->whereIn('id', $pendingOrders->pluck('id'))
                    ->update([
                        'transaction_status' => 'cancel',
                        'updated_at'         => now(),
                    ]);
            }

            // Hanya tambahkan ke saldo rental jika belum pernah settlement lewat Midtrans
            $nominalMasuk = (int) round((float) $denda->harga);
            if (!$alreadySettled && $nominalMasuk > 0) {
                DB::table('rentals')
                    ->where('id', $rental->id)
                    ->increment('saldo', $nominalMasuk);
            }

            $berhasil = true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Tagihan denda ini tidak dalam status Menunggu Pembayaran atau Sengketa.');
        }

        foreach ($pendingOrders as $p) {
            $this->cancelMidtransBestEffort($p->midtrans_order_id);
        }

        return back()->with(
            'sukses',
            'Denda ditandai lunas! Nominal Rp ' . number_format($nominalMasuk, 0, ',', '.') . ' telah ditambahkan ke Saldo Rental.'
        );
    }

    /**
     * Batalkan / Hapus Tagihan Denda (POST /owner/denda/{id}/batal)
     */
    public function batalkan($id)
    {
        $rental = $this->getOwnerRental();

        $pendingOrders = collect();
        $berhasil      = false;

        DB::transaction(function () use ($id, $rental, &$pendingOrders, &$berhasil) {
            $denda = DB::table('denda')
                ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
                ->where('denda.id', $id)
                ->where('transaksis.rental_id', $rental->id)
                ->lockForUpdate()
                ->first(['denda.*']);

            abort_if(!$denda, 404, 'Data denda tidak ditemukan.');

            if (!in_array($denda->status, ['menunggu_pembayaran', 'sengketa'], true)) {
                return;
            }

            DB::table('denda')->where('id', $denda->id)->update([
                'status'     => 'dibatalkan',
                'updated_at' => now(),
            ]);

            $pendingOrders = DB::table('payments')
                ->where('payable_type', self::PAYABLE_TYPE)
                ->where('payable_id', $denda->id)
                ->where('transaction_status', 'pending')
                ->get(['id', 'midtrans_order_id']);

            if ($pendingOrders->isNotEmpty()) {
                DB::table('payments')
                    ->whereIn('id', $pendingOrders->pluck('id'))
                    ->update([
                        'transaction_status' => 'cancel',
                        'updated_at'         => now(),
                    ]);
            }

            $berhasil = true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Denda yang sudah lunas atau dibatalkan tidak bisa dibatalkan lagi.');
        }

        foreach ($pendingOrders as $p) {
            $this->cancelMidtransBestEffort($p->midtrans_order_id);
        }

        return back()->with('sukses', 'Tagihan denda berhasil dibatalkan.');
    }

    // ==================== HELPER INTERNAL ====================

    private function getOwnerRental(): object
    {
        $owner = DB::table('owners')->where('user_id', Auth::id())->first();
        abort_if(!$owner, 403, 'Profil owner tidak ditemukan.');

        $rental = DB::table('rentals')->where('owner_id', $owner->id)->first();
        abort_if(!$rental, 404, 'Data toko rental belum terdaftar.');

        return $rental;
    }

    private function sidebarCounts(object $rental): array
    {
        $pendingTransaksi = DB::table('transaksis')
            ->where('rental_id', $rental->id)
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $pendingDenda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('transaksis.rental_id', $rental->id)
            ->whereIn('denda.status', ['menunggu_pembayaran', 'sengketa'])
            ->count();

        $totalAlat = DB::table('produks')
            ->where('rental_id', $rental->id)
            ->count();

        return [
            'pendingTransaksi' => $pendingTransaksi,
            'pendingDenda'     => $pendingDenda,
            'pendingKomplain'  => 0,
            'totalAlat'        => $totalAlat,
        ];
    }

    private function cancelMidtransBestEffort(string $orderId): void
    {
        $serverKey = config('midtrans.server_key')
            ?? config('services.midtrans.server_key')
            ?? env('MIDTRANS_SERVER_KEY');

        if (empty($serverKey)) {
            return;
        }

        $isProd = filter_var(
            config('midtrans.is_production')
                ?? config('services.midtrans.is_production')
                ?? env('MIDTRANS_IS_PRODUCTION', false),
            FILTER_VALIDATE_BOOLEAN
        );

        $url = $isProd
            ? "https://api.midtrans.com/v2/{$orderId}/cancel"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/cancel";

        try {
            Http::withBasicAuth($serverKey, '')->acceptJson()->timeout(8)->post($url);
        } catch (\Throwable $e) {
        }
    }

    private function tipeLabel(string $tipe): string
    {
        return match ($tipe) {
            'terlambat'    => 'Terlambat',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat'  => 'Rusak Berat',
            'hilang'       => 'Barang Hilang',
            default        => ucfirst(str_replace('_', ' ', $tipe)),
        };
    }

    private function tipeMeta(string $tipe): array
    {
        return match ($tipe) {
            'terlambat'    => ['label' => 'Terlambat', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'rusak_ringan' => ['label' => 'Rusak Ringan', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'rusak_berat'  => ['label' => 'Rusak Berat', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'hilang'       => ['label' => 'Hilang', 'badge' => 'bg-rose-100 text-rose-800 border-rose-300'],
            default        => ['label' => ucfirst($tipe), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
        };
    }

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'menunggu_pembayaran' => ['label' => 'Belum Dibayar', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'sengketa'            => ['label' => 'Sengketa', 'badge' => 'bg-orange-100 text-orange-800 border-orange-300'],
            'lunas'               => ['label' => 'Lunas', 'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200'],
            'dibatalkan'          => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-500 border-slate-200'],
            default               => ['label' => ucfirst($status), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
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
}
