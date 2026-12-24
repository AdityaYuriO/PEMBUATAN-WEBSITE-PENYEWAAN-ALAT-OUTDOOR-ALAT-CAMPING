<?php

namespace App\Http\Controllers;

use App\Models\PengaturanSistem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomerKomplainController extends Controller
{
    /**
     * Customer mengajukan komplain atas transaksi (POST /pesanan/{kode}/komplain)
     */
    public function store(Request $request, $kode)
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        abort_if(!$customer, 403, 'Profil customer tidak ditemukan.');

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customer->id)
            ->first();

        abort_if(!$transaksi, 404, 'Transaksi tidak ditemukan.');

        $allowedStatuses = ['siap_diambil', 'sedang_disewa', 'terlambat', 'selesai', 'komplain'];
        if (!in_array($transaksi->status, $allowedStatuses, true)) {
            return back()->with('error', 'Komplain hanya dapat diajukan untuk pesanan yang sudah dikonfirmasi mitra.');
        }

        // Cek apakah masih ada komplain aktif pada transaksi ini
        $adaAktif = DB::table('komplains')
            ->where('transaksi_id', $transaksi->id)
            ->whereIn('status', ['baru', 'proses'])
            ->exists();

        if ($adaAktif) {
            return back()->with('error', 'Masih ada komplain aktif pada pesanan ini. Tunggu penyelesaian terlebih dahulu.');
        }

        // Cek batas waktu pengajuan komplain jika pesanan sudah berstatus selesai
        if ($transaksi->status === 'selesai') {
            $batasJam = (int) PengaturanSistem::getValue('batas_komplain_jam', 48);
            if ($batasJam > 0) {
                $waktuRef = $transaksi->waktu_pengembalian ?: $transaksi->updated_at;
                if ($waktuRef && Carbon::parse($waktuRef)->addHours($batasJam)->isPast()) {
                    return back()->with('error', "Batas pengajuan komplain ({$batasJam} jam setelah selesai) telah berakhir.");
                }
            }
        }

        $validated = $request->validate([
            'kategori'  => ['required', 'in:kondisi_alat,kelengkapan_kurang,salah_barang,pelayanan,denda_biaya,lainnya'],
            'judul'     => ['required', 'string', 'min:5', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:15', 'max:2000'],
            'foto'      => ['nullable', 'array', 'max:4'],
            'foto.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'kategori.required'  => 'Pilih kategori kendala terlebih dahulu.',
            'judul.required'     => 'Judul komplain wajib diisi.',
            'judul.min'          => 'Judul komplain minimal 5 karakter.',
            'deskripsi.required' => 'Kronologi kendala wajib dijelaskan.',
            'deskripsi.min'      => 'Jelaskan kronologi kendala minimal 15 karakter.',
            'foto.max'           => 'Maksimal 4 foto bukti yang dapat diunggah.',
            'foto.*.image'       => 'Lampiran harus berupa file gambar (JPG, PNG, atau WebP).',
            'foto.*.max'         => 'Ukuran tiap foto bukti maksimal 4 MB.',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                if ($file && $file->isValid()) {
                    $uploadedFiles[] = [
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $file->store('komplain', 'public'),
                    ];
                }
            }
        }

        $user = Auth::user();

        DB::transaction(function () use ($transaksi, $customer, $user, $validated, $uploadedFiles) {
            $komplainId = DB::table('komplains')->insertGetId([
                'user_id'                     => Auth::id(),
                'transaksi_id'                => $transaksi->id,
                'rental_id'                   => $transaksi->rental_id,
                'nama_lengkap'                => $customer->nama_lengkap ?: ($user->name ?? 'Customer'),
                'email'                       => $customer->email ?: ($user->email ?? '-'),
                'kategori'                    => $validated['kategori'],
                'judul'                       => trim($validated['judul']),
                'deskripsi'                   => trim($validated['deskripsi']),
                'status'                      => 'baru',
                'tanggapan'                   => null,
                'tanggapan_owner'             => null,
                'tanggapan_owner_pada'        => null,
                'eskalasi_admin'              => false,
                'eskalasi_pada'               => null,
                'alasan_eskalasi'             => null,
                'status_transaksi_sebelumnya' => $transaksi->status !== 'komplain' ? $transaksi->status : 'selesai',
                'tanggal_selesai'             => null,
                'created_at'                  => now(),
                'updated_at'                  => now(),
            ]);

            if (!empty($uploadedFiles) && Schema::hasTable('foto_komplain')) {
                $rows = array_map(fn ($f) => [
                    'komplain_id' => $komplainId,
                    'nama_file'   => $f['nama_file'],
                    'path_file'   => $f['path_file'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ], $uploadedFiles);

                DB::table('foto_komplain')->insert($rows);
            }

            if ($transaksi->status !== 'komplain') {
                DB::table('transaksis')
                    ->where('id', $transaksi->id)
                    ->update([
                        'status'     => 'komplain',
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('pesanan.detail', $transaksi->kode_booking)
            ->with('sukses', 'Komplain berhasil dikirim ke mitra rental. Pantau tanggapannya di bagian Komplain & Kendala.');
    }

    /**
     * Customer mengonfirmasi komplain telah selesai (POST /pesanan/{kode}/komplain/{komplainId}/selesai)
     */
    public function selesaikan($kode, $komplainId)
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        abort_if(!$customer, 403);

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customer->id)
            ->first();

        abort_if(!$transaksi, 404);

        $komplain = DB::table('komplains')
            ->where('id', $komplainId)
            ->where('transaksi_id', $transaksi->id)
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$komplain, 404, 'Komplain tidak ditemukan.');

        if (!in_array($komplain->status, ['baru', 'proses'], true)) {
            return back()->with('error', 'Komplain ini sudah ditutup sebelumnya.');
        }

        DB::transaction(function () use ($komplain, $transaksi) {
            DB::table('komplains')
                ->where('id', $komplain->id)
                ->update([
                    'status'          => 'selesai',
                    'tanggal_selesai' => now(),
                    'updated_at'      => now(),
                ]);

            if ($transaksi->status === 'komplain') {
                $statusKembali = !empty($komplain->status_transaksi_sebelumnya)
                    ? $komplain->status_transaksi_sebelumnya
                    : 'selesai';

                DB::table('transaksis')
                    ->where('id', $transaksi->id)
                    ->update([
                        'status'     => $statusKembali,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('pesanan.detail', $transaksi->kode_booking)
            ->with('sukses', "Komplain #{$komplain->id} telah ditandai selesai. Terima kasih atas konfirmasinya.");
    }

    /**
     * Customer mengajukan eskalasi mediasi ke SuperAdmin (POST /pesanan/{kode}/komplain/{komplainId}/eskalasi)
     */
    public function eskalasi(Request $request, $kode, $komplainId)
    {
        $validated = $request->validate([
            'alasan_eskalasi' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan_eskalasi.required' => 'Jelaskan alasan permintaan mediasi ke SuperAdmin.',
            'alasan_eskalasi.min'      => 'Alasan eskalasi minimal 10 karakter.',
        ]);

        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        abort_if(!$customer, 403);

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customer->id)
            ->first();

        abort_if(!$transaksi, 404);

        $komplain = DB::table('komplains')
            ->where('id', $komplainId)
            ->where('transaksi_id', $transaksi->id)
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$komplain, 404, 'Komplain tidak ditemukan.');

        if (!in_array($komplain->status, ['baru', 'proses'], true)) {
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

        return redirect()
            ->route('pesanan.detail', $transaksi->kode_booking)
            ->with('sukses', "Komplain #{$komplain->id} berhasil dieskalasi ke SuperAdmin untuk proses mediasi.");
    }
}
