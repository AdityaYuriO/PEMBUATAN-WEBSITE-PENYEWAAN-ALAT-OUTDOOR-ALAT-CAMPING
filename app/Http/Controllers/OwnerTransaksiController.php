<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerTransaksiController extends Controller
{
    private const PAYABLE_TYPE = 'App\\Models\\Transaksi';

    /**
     * Daftar Transaksi / Sewa (GET /owner/transaksi)
     */
    public function index(Request $request)
    {
        $rental = $this->getOwnerRental();
        $this->syncLateTransactions($rental);

        $status = $request->query('status', 'semua');
        $q      = trim((string) $request->query('q', ''));

        $baseQuery = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->leftJoin('payments', function ($join) {
                $join->on('payments.payable_id', '=', 'transaksis.id')
                     ->where('payments.payable_type', '=', self::PAYABLE_TYPE);
            })
            ->where('transaksis.rental_id', $rental->id);

        $allRows = (clone $baseQuery)
            ->orderByDesc('transaksis.created_at')
            ->get([
                'transaksis.*',
                'customers.nama_lengkap',
                'customers.no_tel',
                'payments.transaction_status',
                'payments.payment_type',
                'payments.paid_at',
            ]);

        $counts = [
            'semua'               => $allRows->count(),
            'menunggu_pembayaran' => $allRows->where('status', 'menunggu_pembayaran')->count(),
            'menunggu_konfirmasi' => $allRows->where('status', 'menunggu_konfirmasi')->count(),
            'siap_diambil'        => $allRows->where('status', 'siap_diambil')->count(),
            'sedang_disewa'       => $allRows->whereIn('status', ['sedang_disewa', 'terlambat'])->count(),
            'selesai'             => $allRows->where('status', 'selesai')->count(),
            'dibatalkan'          => $allRows->whereIn('status', ['dibatalkan', 'komplain'])->count(),
        ];

        $filtered = $allRows->filter(function ($row) use ($status, $q) {
            $matchStatus = match ($status) {
                'menunggu_pembayaran' => $row->status === 'menunggu_pembayaran',
                'menunggu_konfirmasi' => $row->status === 'menunggu_konfirmasi',
                'siap_diambil'        => $row->status === 'siap_diambil',
                'sedang_disewa'       => in_array($row->status, ['sedang_disewa', 'terlambat'], true),
                'selesai'             => $row->status === 'selesai',
                'dibatalkan'          => in_array($row->status, ['dibatalkan', 'komplain'], true),
                default               => true,
            };

            if (!$matchStatus) {
                return false;
            }

            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower($row->kode_booking), $needle)
                    || str_contains(mb_strtolower($row->nama_lengkap), $needle)
                    || str_contains(mb_strtolower((string) $row->no_tel), $needle);
            }

            return true;
        })->values();

        $itemsByTrx = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->whereIn('detail_item.transaksi_id', $filtered->pluck('id'))
            ->get([
                'detail_item.transaksi_id',
                'detail_item.jumlah',
                'produks.nama_produk',
            ])
            ->groupBy('transaksi_id');

        $transaksis = $filtered->map(function ($row) use ($itemsByTrx) {
            $items     = $itemsByTrx->get($row->id, collect());
            $firstItem = $items->first();

            return (object) [
                'id'                 => $row->id,
                'kode_booking'       => $row->kode_booking,
                'nama_lengkap'       => $row->nama_lengkap,
                'no_tel'             => $row->no_tel,
                'mulai'              => Carbon::parse($row->mulai)->locale('id')->translatedFormat('d M Y, H:i'),
                'berakhir'           => Carbon::parse($row->berakhir)->locale('id')->translatedFormat('d M Y, H:i'),
                'total_hari'         => (int) $row->total_hari,
                'total_bayar'        => (float) $row->total_bayar,
                'owner_pemasukan'    => (float) $row->owner_pemasukan,
                'status'             => $row->status,
                'status_meta'        => $this->statusMeta($row->status),
                'transaction_status' => $row->transaction_status,
                'item_utama'         => $firstItem ? $firstItem->nama_produk : '-',
                'item_lainnya'       => max(0, $items->count() - 1),
                'total_unit'         => (int) $items->sum('jumlah'),
                'created_human'      => Carbon::parse($row->created_at)->locale('id')->diffForHumans(),
            ];
        });

        return view('owner.transaksi-index', array_merge($this->sidebarCounts($rental), [
            'rental'     => $rental,
            'transaksis' => $transaksis,
            'counts'     => $counts,
            'status'     => $status,
            'q'          => $q,
        ]));
    }

    /**
     * Detail Transaksi Owner (GET /owner/transaksi/{id})
     */
    public function show($id)
    {
        $rental = $this->getOwnerRental();
        $this->syncLateTransactions($rental);

        $transaksi = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.id', $id)
            ->where('transaksis.rental_id', $rental->id)
            ->first([
                'transaksis.*',
                'customers.nama_lengkap',
                'customers.no_tel',
                'customers.email as customer_email',
                'customers.alamat as customer_alamat',
                'customers.identitas',
                'customers.nomor_identitas',
                'customers.foto_identitas',
                'customers.foto_diri',
                'customers.nama_kontak_darurat',
                'customers.hub_kontak_darurat',
                'customers.no_tel_kontak_darurat',
            ]);

        abort_if(!$transaksi, 404, 'Transaksi tidak ditemukan.');

        $items = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->where('detail_item.transaksi_id', $transaksi->id)
            ->get([
                'detail_item.*',
                'produks.nama_produk',
                'produks.foto as produk_foto',
            ]);

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->first();

        $dendas = DB::table('denda')
            ->where('transaksi_id', $transaksi->id)
            ->orderByDesc('id')
            ->get();

        $waNumber = $this->normalizeWaNumber($transaksi->no_tel);
        $waUrl    = $waNumber
            ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode("Halo {$transaksi->nama_lengkap}, kami dari {$rental->nama_usaha} mengonfirmasi booking kode {$transaksi->kode_booking}.")
            : null;

        return view('owner.transaksi-detail', array_merge($this->sidebarCounts($rental), [
            'rental'      => $rental,
            'transaksi'   => $transaksi,
            'statusMeta'  => $this->statusMeta($transaksi->status),
            'items'       => $items,
            'payment'     => $payment,
            'dendas'      => $dendas,
            'waUrl'       => $waUrl,
            'fotoKtpUrl'  => $this->resolveAssetUrl($transaksi->foto_identitas),
            'fotoDiriUrl' => $this->resolveAssetUrl($transaksi->foto_diri),
            'fotoAmbil'   => $this->resolveAssetUrl($transaksi->poto_pengambilan),
            'fotoKembali' => $this->resolveAssetUrl($transaksi->poto_pengembalian),
        ]));
    }

    /**
     * Konfirmasi pesanan yang sudah dibayar: menunggu_konfirmasi -> siap_diambil
     */
    public function konfirmasi($id)
    {
        $rental = $this->getOwnerRental();

        $trx = DB::table('transaksis')
            ->where('id', $id)
            ->where('rental_id', $rental->id)
            ->first();

        abort_if(!$trx, 404);

        if ($trx->status !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Hanya transaksi berstatus Menunggu Konfirmasi yang bisa dikonfirmasi.');
        }

        $qrCode = $trx->qr_pengambilan ?: ('QR-' . $trx->kode_booking . '-' . strtoupper(Str::random(6)));

        DB::table('transaksis')->where('id', $trx->id)->update([
            'status'         => 'siap_diambil',
            'qr_pengambilan' => $qrCode,
            'updated_at'     => now(),
        ]);

        return back()->with('sukses', "Booking {$trx->kode_booking} dikonfirmasi! Status sekarang Siap Diambil di Basecamp.");
    }

    /**
     * Halaman Ambil & Kembali + Scan QR (GET /owner/serah-terima)
     */
    public function serahTerima(Request $request)
    {
        $rental = $this->getOwnerRental();
        $this->syncLateTransactions($rental);

        $kodeInput = trim((string) $request->query('kode', ''));
        $selected  = null;
        $selectedItems = collect();
        $notFoundMsg   = null;

        if ($kodeInput !== '') {
            $selected = DB::table('transaksis')
                ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
                ->where('transaksis.rental_id', $rental->id)
                ->where(function ($q) use ($kodeInput) {
                    $q->where('transaksis.qr_pengambilan', $kodeInput)
                      ->orWhere('transaksis.kode_booking', $kodeInput);
                })
                ->first([
                    'transaksis.*',
                    'customers.nama_lengkap',
                    'customers.no_tel',
                    'customers.identitas',
                    'customers.nomor_identitas',
                    'customers.foto_identitas',
                    'customers.nama_kontak_darurat',
                    'customers.no_tel_kontak_darurat',
                ]);

            if ($selected) {
                $selectedItems = DB::table('detail_item')
                    ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
                    ->where('detail_item.transaksi_id', $selected->id)
                    ->get([
                        'detail_item.*',
                        'produks.nama_produk',
                        'produks.foto as produk_foto',
                    ]);
            } else {
                $notFoundMsg = "Kode \"{$kodeInput}\" tidak ditemukan di transaksi toko kamu.";
            }
        }

        // Antrian Siap Diambil
        $siapDiambil = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->where('transaksis.status', 'siap_diambil')
            ->orderBy('transaksis.mulai')
            ->get([
                'transaksis.*',
                'customers.nama_lengkap',
                'customers.no_tel',
            ]);

        // Antrian Sedang Disewa / Terlambat (menunggu dikembalikan)
        $sedangDisewa = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->whereIn('transaksis.status', ['sedang_disewa', 'terlambat'])
            ->orderBy('transaksis.berakhir')
            ->get([
                'transaksis.*',
                'customers.nama_lengkap',
                'customers.no_tel',
            ]);

        $allIds = $siapDiambil->pluck('id')->merge($sedangDisewa->pluck('id'))->unique();
        $unitCounts = DB::table('detail_item')
            ->whereIn('transaksi_id', $allIds)
            ->selectRaw('transaksi_id, SUM(jumlah) as total_unit, COUNT(*) as total_jenis')
            ->groupBy('transaksi_id')
            ->get()
            ->keyBy('transaksi_id');

        return view('owner.serah-terima', array_merge($this->sidebarCounts($rental), [
            'rental'        => $rental,
            'kodeInput'     => $kodeInput,
            'selected'      => $selected,
            'selectedMeta'  => $selected ? $this->statusMeta($selected->status) : null,
            'selectedItems' => $selectedItems,
            'notFoundMsg'   => $notFoundMsg,
            'siapDiambil'   => $siapDiambil,
            'sedangDisewa'  => $sedangDisewa,
            'unitCounts'    => $unitCounts,
        ]));
    }

    /**
     * Proses Check-out / Serahkan Alat: siap_diambil -> sedang_disewa
     */
    public function prosesAmbil(Request $request, $id)
    {
        $rental = $this->getOwnerRental();

        $validated = $request->validate([
            'poto_pengambilan' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cek_jaminan'      => ['accepted'],
        ], [
            'poto_pengambilan.required' => 'Upload foto bukti serah terima alat terlebih dahulu.',
            'cek_jaminan.accepted'      => 'Pastikan jaminan fisik & kelengkapan alat sudah diperiksa.',
        ]);

        $trx = DB::table('transaksis')
            ->where('id', $id)
            ->where('rental_id', $rental->id)
            ->first();

        abort_if(!$trx, 404);

        if ($trx->status !== 'siap_diambil') {
            return back()->with('error', 'Transaksi ini tidak berada di status Siap Diambil.');
        }

        $path = $request->file('poto_pengambilan')->store('serah-terima/pengambilan', 'public');

        DB::table('transaksis')->where('id', $trx->id)->update([
            'status'            => 'sedang_disewa',
            'waktu_pengambilan' => now(),
            'poto_pengambilan'  => $path,
            'updated_at'        => now(),
        ]);

        return redirect()
            ->route('owner.serah-terima', ['kode' => $trx->kode_booking])
            ->with('sukses', "Alat untuk {$trx->kode_booking} resmi diserahkan! Status sekarang Sedang Disewa.");
    }

    /**
     * Proses Check-in / Pengembalian Alat: sedang_disewa/terlambat -> selesai
     * + Memindahkan owner_pemasukan dari pembayaran_tertunda ke saldo rental
     * + Opsional mencatat denda langsung bila ada keterlambatan / kerusakan
     */
    public function prosesKembali(Request $request, $id)
    {
        $rental = $this->getOwnerRental();

        $adaDenda = $request->boolean('ada_denda');

        $rules = [
            'poto_pengembalian' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];

        if ($adaDenda) {
            $rules['denda_tipe']      = ['required', 'in:terlambat,rusak_ringan,rusak_berat,hilang'];
            $rules['denda_harga']     = ['required', 'numeric', 'min:1000', 'max:999999'];
            $rules['denda_deskripsi'] = ['required', 'string', 'max:500'];
            $rules['denda_foto']      = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        }

        $validated = $request->validate($rules, [
            'poto_pengembalian.required' => 'Upload foto kondisi alat saat dikembalikan.',
            'denda_harga.max'            => 'Nominal denda maksimal Rp 999.999 pada skema saat ini.',
        ]);

        $trx = DB::table('transaksis')
            ->where('id', $id)
            ->where('rental_id', $rental->id)
            ->first();

        abort_if(!$trx, 404);

        if (!in_array($trx->status, ['sedang_disewa', 'terlambat'], true)) {
            return back()->with('error', 'Transaksi ini tidak dalam status Sedang Disewa atau Terlambat.');
        }

        $fotoKembaliPath = $request->file('poto_pengembalian')->store('serah-terima/pengembalian', 'public');
        $fotoDendaPath   = $adaDenda && $request->hasFile('denda_foto')
            ? $request->file('denda_foto')->store('denda', 'public')
            : $fotoKembaliPath;

        DB::transaction(function () use ($trx, $rental, $fotoKembaliPath, $adaDenda, $validated, $fotoDendaPath) {
            $lockedTrx    = DB::table('transaksis')->where('id', $trx->id)->lockForUpdate()->first();
            $lockedRental = DB::table('rentals')->where('id', $rental->id)->lockForUpdate()->first();

            if (!in_array($lockedTrx->status, ['sedang_disewa', 'terlambat'], true)) {
                return;
            }

            // 1. Selesaikan transaksi
            DB::table('transaksis')->where('id', $lockedTrx->id)->update([
                'status'             => 'selesai',
                'waktu_pengembalian' => now(),
                'poto_pengembalian'  => $fotoKembaliPath,
                'updated_at'         => now(),
            ]);

            // 2. Lepas dana escrow: pembayaran_tertunda -> saldo rental
            $pemasukan = (int) round((float) $lockedTrx->owner_pemasukan);
            if ($pemasukan > 0) {
                $tertundaBaru = max(0, (int) $lockedRental->pembayaran_tertunda - $pemasukan);
                $saldoBaru    = (int) $lockedRental->saldo + $pemasukan;

                DB::table('rentals')->where('id', $lockedRental->id)->update([
                    'pembayaran_tertunda' => $tertundaBaru,
                    'saldo'               => $saldoBaru,
                    'updated_at'          => now(),
                ]);
            }

            // 3. Catat denda jika owner mencentang ada denda
            if ($adaDenda) {
                DB::table('denda')->insert([
                    'transaksi_id' => $lockedTrx->id,
                    'tipe'         => $validated['denda_tipe'],
                    'harga'        => (float) $validated['denda_harga'],
                    'deskripsi'    => $validated['denda_deskripsi'],
                    'foto'         => $fotoDendaPath,
                    'status'       => 'menunggu_pembayaran',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        });

        $msg = "Pengembalian {$trx->kode_booking} selesai! Pemasukan bersih Rp "
             . number_format((float) $trx->owner_pemasukan, 0, ',', '.')
             . ' telah masuk ke Saldo Rental.';
        if ($adaDenda) {
            $msg .= ' Tagihan denda juga berhasil dicatat.';
        }

        return redirect()
            ->route('owner.transaksi.detail', $trx->id)
            ->with('sukses', $msg);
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

    /**
     * Ubah otomatis status sedang_disewa -> terlambat jika melewati berakhir + toleransi jam
     */
    private function syncLateTransactions(object $rental): void
    {
        $toleransiJam = (int) ($rental->toleransi_terlambat_jam ?? 2);
        $cutoff       = now()->subHours($toleransiJam);

        DB::table('transaksis')
            ->where('rental_id', $rental->id)
            ->where('status', 'sedang_disewa')
            ->where('berakhir', '<', $cutoff)
            ->update([
                'status'     => 'terlambat',
                'updated_at' => now(),
            ]);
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

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'menunggu_konfirmasi' => ['label' => 'Perlu Konfirmasi', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'siap_diambil'        => ['label' => 'Siap Diambil', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'sedang_disewa'       => ['label' => 'Sedang Disewa', 'badge' => 'bg-rimba-primary text-white border-rimba-primary'],
            'terlambat'           => ['label' => 'Terlambat', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'selesai'             => ['label' => 'Selesai', 'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200'],
            'komplain'            => ['label' => 'Komplain', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'dibatalkan'          => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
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
