<?php

namespace App\Http\Controllers;

use App\Models\PengaturanSistem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerPenarikanController extends Controller
{
    /**
     * Halaman Penarikan Dana & Riwayat Pencairan (GET /owner/penarikan)
     */
    public function index(Request $request)
    {
        $rental       = $this->getOwnerRental();
        $minPenarikan = max(10000, (int) PengaturanSistem::getValue('min_penarikan', 50000));

        $status = (string) $request->query('status', 'semua');
        $q      = trim((string) $request->query('q', ''));

        $allRows = DB::table('penarikan')
            ->where('rental_id', $rental->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $counts = [
            'semua'      => $allRows->count(),
            'diajukan'   => $allRows->where('status', 'diajukan')->count(),
            'diproses'   => $allRows->where('status', 'diproses')->count(),
            'selesai'    => $allRows->where('status', 'selesai')->count(),
            'ditolak'    => $allRows->where('status', 'ditolak')->count(),
            'dibatalkan' => $allRows->where('status', 'dibatalkan')->count(),
        ];

        $totalSedangProses = (float) $allRows->whereIn('status', ['diajukan', 'diproses'])->sum('jumlah');
        $totalDicairkan    = (float) $allRows->where('status', 'selesai')->sum('jumlah');

        $filtered = $allRows->filter(function ($row) use ($status, $q) {
            if ($status !== 'semua' && $row->status !== $status) {
                return false;
            }
            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower((string) $row->nama_bank), $needle)
                    || str_contains(mb_strtolower((string) $row->nomor_rekening), $needle)
                    || str_contains(mb_strtolower((string) $row->pemilik_akun_bank), $needle)
                    || str_contains(mb_strtolower((string) ($row->catatan ?? '')), $needle)
                    || str_contains('wd-' . $row->id, $needle);
            }
            return true;
        })->values();

        $penarikans = $filtered->map(function ($row) {
            return (object) [
                'id'            => (int) $row->id,
                'kode'          => 'WD-' . str_pad((string) $row->id, 5, '0', STR_PAD_LEFT),
                'nominal'       => (float) $row->jumlah,
                'nama_bank'     => $row->nama_bank,
                'no_rekening'   => $row->nomor_rekening,
                'nama_rekening' => $row->pemilik_akun_bank,
                'status'        => $row->status,
                'status_meta'   => $this->statusMeta($row->status),
                'catatan'       => $row->catatan ?? null,
                'catatan_admin' => $row->catatan_admin ?? null,
                'bukti_url'     => $this->resolveAssetUrl($row->bukti_transfer ?? null),
                'created_fmt'   => Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i'),
                'diproses_fmt'  => !empty($row->diproses_pada)
                    ? Carbon::parse($row->diproses_pada)->locale('id')->translatedFormat('d M Y, H:i')
                    : null,
            ];
        });

        // Pre-fill data rekening jika sudah tersimpan di tabel rentals (aman di PHP 8.4)
        $defaultBank    = $rental->nama_bank ?? $rental->bank ?? '';
        $defaultNoRek   = $rental->nomor_rekening ?? $rental->no_rekening ?? '';
        $defaultNamaRek = $rental->pemilik_akun_bank ?? $rental->nama_rekening ?? $rental->atas_nama ?? '';

        return view('owner.penarikan-index', array_merge($this->sidebarCounts($rental), [
            'rental'            => $rental,
            'minPenarikan'      => $minPenarikan,
            'penarikans'        => $penarikans,
            'counts'            => $counts,
            'totalSedangProses' => $totalSedangProses,
            'totalDicairkan'    => $totalDicairkan,
            'status'            => $status,
            'q'                 => $q,
            'defaultBank'       => $defaultBank,
            'defaultNoRek'      => $defaultNoRek,
            'defaultNamaRek'    => $defaultNamaRek,
        ]));
    }

    /**
     * Ajukan Penarikan Saldo Baru (POST /owner/penarikan)
     * Saldo langsung dipotong & ditahan sampai Super Admin memproses pengajuan.
     */
    public function store(Request $request)
    {
        $rental       = $this->getOwnerRental();
        $minPenarikan = max(10000, (int) PengaturanSistem::getValue('min_penarikan', 50000));

        $validated = $request->validate([
            'nominal'       => ['required', 'integer', 'min:' . $minPenarikan],
            'nama_bank'     => ['required', 'string', 'max:80'],
            'no_rekening'   => ['required', 'string', 'min:5', 'max:40', 'regex:/^[0-9\-\s]+$/'],
            'nama_rekening' => ['required', 'string', 'max:100'],
            'catatan'       => ['nullable', 'string', 'max:300'],
        ], [
            'nominal.min'       => 'Minimal penarikan adalah Rp ' . number_format($minPenarikan, 0, ',', '.') . '.',
            'no_rekening.regex' => 'Nomor rekening hanya boleh berisi angka, spasi, atau tanda hubung.',
        ]);

        $nominal     = (int) $validated['nominal'];
        $noRekClean  = preg_replace('/\s+/', '', $validated['no_rekening']);
        $catatan     = filled($validated['catatan'] ?? null) ? trim($validated['catatan']) : null;
        $saldoKurang = false;
        $idBaru      = null;

        DB::transaction(function () use ($rental, $validated, $nominal, $noRekClean, $catatan, &$saldoKurang, &$idBaru) {
            $lockedRental = DB::table('rentals')
                ->where('id', $rental->id)
                ->lockForUpdate()
                ->first();

            $saldoSaatIni = (int) round((float) $lockedRental->saldo);
            if ($saldoSaatIni < $nominal) {
                $saldoKurang = true;
                return;
            }

            DB::table('rentals')
                ->where('id', $lockedRental->id)
                ->update([
                    'saldo'      => $saldoSaatIni - $nominal,
                    'updated_at' => now(),
                ]);

            $idBaru = DB::table('penarikan')->insertGetId([
                'rental_id'         => $lockedRental->id,
                'jumlah'            => $nominal,
                'nama_bank'         => trim($validated['nama_bank']),
                'pemilik_akun_bank' => trim($validated['nama_rekening']),
                'nomor_rekening'    => $noRekClean,
                'status'            => 'diajukan',
                'bukti_transfer'    => null,
                'catatan'           => $catatan,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        });

        if ($saldoKurang) {
            return back()
                ->withInput()
                ->with('error', 'Saldo siap tarik tidak mencukupi untuk nominal tersebut.');
        }

        $kode = 'WD-' . str_pad((string) $idBaru, 5, '0', STR_PAD_LEFT);

        return redirect()
            ->route('owner.penarikan')
            ->with('sukses', "Pengajuan {$kode} sebesar Rp " . number_format($nominal, 0, ',', '.') . ' berhasil dikirim dan sedang menunggu proses Super Admin.');
    }

    /**
     * Batalkan Pengajuan (hanya selama status masih 'diajukan')
     * Saldo otomatis dikembalikan penuh ke rentals.saldo.
     */
    public function batalkan($id)
    {
        $rental       = $this->getOwnerRental();
        $berhasil     = false;
        $nominalBalik = 0;

        DB::transaction(function () use ($id, $rental, &$berhasil, &$nominalBalik) {
            $row = DB::table('penarikan')
                ->where('id', $id)
                ->where('rental_id', $rental->id)
                ->lockForUpdate()
                ->first();

            abort_if(!$row, 404, 'Data penarikan tidak ditemukan.');

            if ($row->status !== 'diajukan') {
                return;
            }

            $lockedRental = DB::table('rentals')
                ->where('id', $rental->id)
                ->lockForUpdate()
                ->first();

            $nominalBalik = (int) round((float) $row->jumlah);

            DB::table('penarikan')
                ->where('id', $row->id)
                ->update([
                    'status'     => 'dibatalkan',
                    'updated_at' => now(),
                ]);

            DB::table('rentals')
                ->where('id', $lockedRental->id)
                ->update([
                    'saldo'      => (int) round((float) $lockedRental->saldo) + $nominalBalik,
                    'updated_at' => now(),
                ]);

            $berhasil = true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Pengajuan ini sudah diproses atau dibatalkan sebelumnya.');
        }

        return back()->with(
            'sukses',
            'Pengajuan dibatalkan. Saldo Rp ' . number_format($nominalBalik, 0, ',', '.') . ' telah dikembalikan ke Saldo Siap Ditarik.'
        );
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

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'diajukan'   => ['label' => 'Diajukan', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'diproses'   => ['label' => 'Diproses Admin', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'selesai'    => ['label' => 'Berhasil Ditransfer', 'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200'],
            'ditolak'    => ['label' => 'Ditolak (Saldo Kembali)', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-500 border-slate-200'],
            default      => ['label' => ucfirst($status), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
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
}
