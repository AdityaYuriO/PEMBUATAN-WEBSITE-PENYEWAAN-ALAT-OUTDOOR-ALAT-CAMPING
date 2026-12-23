<?php

namespace App\Http\Controllers;

use App\Models\OwnerLangganan;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OwnerPengaturanController extends Controller
{
    public function index()
    {
        $rental = $this->resolveRental();

        $langgananAktif = OwnerLangganan::with('paket')
            ->where('rental_id', $rental->id)
            ->where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('berakhir')->orWhere('berakhir', '>=', now());
            })
            ->latest('berakhir')
            ->first();

        return view('owner.pengaturan.index', compact('rental', 'langgananAktif'));
    }

    /**
     * Tab 1: Identitas toko, kontak, logo, status buka/tutup & jam operasional.
     */
    public function updateIdentitas(Request $request)
    {
        $rental = $this->resolveRental();

        $validated = $request->validate([
            'nama_usaha'    => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255'],
            'no_whatsapp'   => ['nullable', 'string', 'max:30'],
            'deskripsi'     => ['nullable', 'string', 'max:1500'],
            'is_buka'       => ['nullable', 'boolean'],
            'catatan_tutup' => ['nullable', 'string', 'max:255'],
            'jam_buka'      => ['nullable', 'date_format:H:i'],
            'jam_tutup'     => ['nullable', 'date_format:H:i'],
            'logo'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_usaha.required'   => 'Nama usaha / toko wajib diisi.',
            'email.required'        => 'Email toko wajib diisi.',
            'email.email'           => 'Format email toko tidak valid.',
            'jam_buka.date_format'  => 'Format jam buka tidak valid.',
            'jam_tutup.date_format' => 'Format jam tutup tidak valid.',
            'logo.image'            => 'Logo harus berupa file gambar (JPG, PNG, WebP).',
            'logo.max'              => 'Ukuran logo maksimal 2 MB.',
        ]);

        $logoPath = $rental->logo;
        if ($request->hasFile('logo')) {
            $this->deleteLocalFile($rental->logo);
            $logoPath = $request->file('logo')->store('rental-logo', 'public');
        }

        $isBuka = $request->boolean('is_buka');

        $rental->update([
            'nama_usaha'    => $validated['nama_usaha'],
            'email'         => $validated['email'],
            'no_whatsapp'   => $validated['no_whatsapp'] ?? null,
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'is_buka'       => $isBuka,
            'catatan_tutup' => $isBuka ? null : ($validated['catatan_tutup'] ?? null),
            'jam_buka'      => $validated['jam_buka'] ?? null,
            'jam_tutup'     => $validated['jam_tutup'] ?? null,
            'logo'          => $logoPath,
        ]);

        return redirect()
            ->route('owner.pengaturan')
            ->with('active_tab', 'identitas')
            ->with('success', 'Identitas & operasional toko berhasil diperbarui.');
    }

    /**
     * Tab 2: Alamat basecamp, wilayah & koordinat lintang/bujur.
     */
    public function updateLokasi(Request $request)
    {
        $rental = $this->resolveRental();

        $validated = $request->validate([
            'alamat'   => ['required', 'string', 'max:1000'],
            'province' => ['required', 'string', 'max:150'],
            'regency'  => ['required', 'string', 'max:150'],
            'district' => ['required', 'string', 'max:150'],
            'village'  => ['required', 'string', 'max:150'],
            'lintang'  => ['required', 'string', 'max:50'],
            'bujur'    => ['required', 'string', 'max:50'],
        ], [
            'alamat.required'   => 'Alamat lengkap basecamp wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'regency.required'  => 'Kota / Kabupaten wajib diisi.',
            'district.required' => 'Kecamatan wajib diisi.',
            'village.required'  => 'Kelurahan / Desa wajib diisi.',
            'lintang.required'  => 'Koordinat lintang (latitude) wajib diisi.',
            'bujur.required'    => 'Koordinat bujur (longitude) wajib diisi.',
        ]);

        $rental->update($validated);

        return redirect()
            ->route('owner.pengaturan')
            ->with('active_tab', 'lokasi')
            ->with('success', 'Alamat & titik koordinat basecamp berhasil diperbarui.');
    }

    /**
     * Tab 3: Syarat jaminan, toleransi keterlambatan & aturan tersendiri toko.
     */
    public function updateAturan(Request $request)
    {
        $rental = $this->resolveRental();

        $validated = $request->validate([
            'syarat_jaminan'          => ['nullable', 'string', 'max:255'],
            'toleransi_terlambat_jam' => ['required', 'integer', 'min:0', 'max:72'],
            'aturan_toko'             => ['nullable', 'string', 'max:10000'],
        ], [
            'toleransi_terlambat_jam.required' => 'Toleransi keterlambatan wajib diisi (isi 0 jika tanpa toleransi).',
            'toleransi_terlambat_jam.integer'  => 'Toleransi keterlambatan harus berupa angka jam.',
            'aturan_toko.max'                  => 'Aturan toko terlalu panjang (maksimal 10.000 karakter).',
        ]);

        $rental->update([
            'syarat_jaminan'          => $validated['syarat_jaminan'] ?? null,
            'toleransi_terlambat_jam' => (int) $validated['toleransi_terlambat_jam'],
            'aturan_toko'             => $validated['aturan_toko'] ?? null,
        ]);

        return redirect()
            ->route('owner.pengaturan')
            ->with('active_tab', 'aturan')
            ->with('success', 'Aturan sewa & kebijakan toko berhasil disimpan.');
    }

    /**
     * Tab 4: Rekening pencairan dana (wajib konfirmasi kata sandi akun Owner).
     */
    public function updateRekening(Request $request)
    {
        $rental = $this->resolveRental();

        $validated = $request->validate([
            'nama_bank'           => ['required', 'string', 'max:100'],
            'nomor_rekening'      => ['required', 'string', 'max:50'],
            'pemilik_akun_bank'   => ['required', 'string', 'max:150'],
            'password_konfirmasi' => ['required', 'current_password'],
        ], [
            'nama_bank.required'                   => 'Nama bank wajib diisi.',
            'nomor_rekening.required'              => 'Nomor rekening wajib diisi.',
            'pemilik_akun_bank.required'           => 'Nama pemilik rekening wajib diisi.',
            'password_konfirmasi.required'         => 'Masukkan kata sandi akun untuk mengubah rekening.',
            'password_konfirmasi.current_password' => 'Kata sandi konfirmasi tidak sesuai.',
        ]);

        $rental->update([
            'nama_bank'         => $validated['nama_bank'],
            'nomor_rekening'    => $validated['nomor_rekening'],
            'pemilik_akun_bank' => $validated['pemilik_akun_bank'],
        ]);

        return redirect()
            ->route('owner.pengaturan')
            ->with('active_tab', 'rekening')
            ->with('success', 'Rekening bank pencairan dana berhasil diperbarui.');
    }

    private function resolveRental(): Rental
    {
        $user    = Auth::user();
        $owner   = $user->owner ?? null;
        $ownerId = $owner?->id ?? $user->id;

        return Rental::where('owner_id', $ownerId)->firstOrFail();
    }

    private function deleteLocalFile(?string $path): void
    {
        if (!$path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
