<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\OwnerLangganan;
use App\Models\Produk;
use App\Models\Rental;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OwnerAlatController extends Controller
{
    // Sesuaikan jika enum di migration `produks` memakai teks berbeda
        public const STATUS_TERSEDIA = 'aktif';
        public const STATUS_NONAKTIF = 'tidak';
        public const PAKET_SATUAN    = 'tidak';
        public const PAKET_BUNDLING  = 'ya';

    /**
     * Daftar alat milik toko Owner + statistik + kuota langganan.
     */
    public function index(Request $request)
    {
        [, $rental] = $this->resolveOwnerAndRental();

        $langgananAktif = $this->getActiveLangganan($rental->id);
        $maxProdukInfo  = $this->parseMaxProduk($langgananAktif);

        // Statistik keseluruhan milik toko (tidak terpengaruh filter pencarian)
        $baseQuery    = Produk::where('rental_id', $rental->id);
        $totalAlat    = (clone $baseQuery)->count();
        $totalStok    = (int) (clone $baseQuery)->sum('stok');
        $alatTersedia = (clone $baseQuery)->where('status', self::STATUS_TERSEDIA)->count();
        $alatPaket    = (clone $baseQuery)->where('paket', self::PAKET_BUNDLING)->count();

        // Filter daftar alat
        $query = Produk::with('kategori')
            ->where('rental_id', $rental->id);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kategoriId = $request->query('kategori_id')) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($status = $request->query('status')) {
            if (in_array($status, [self::STATUS_TERSEDIA, self::STATUS_NONAKTIF], true)) {
                $query->where('status', $status);
            }
        }

        if ($paket = $request->query('paket')) {
            if (in_array($paket, [self::PAKET_SATUAN, self::PAKET_BUNDLING], true)) {
                $query->where('paket', $paket);
            }
        }

        $produks = $query->latest()->paginate(10)->withQueryString();

        $kategoris = Kategori::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('nama_kategori')
            ->get();

        $statusOptions = [
            self::STATUS_TERSEDIA => 'Aktif',
            self::STATUS_NONAKTIF => 'Nonaktif',
        ];

        $paketOptions = [
            self::PAKET_SATUAN   => 'Satuan',
            self::PAKET_BUNDLING => 'Paket (Bundling)',
        ];

        $kuotaPenuh = $maxProdukInfo['limit'] !== null && $totalAlat >= $maxProdukInfo['limit'];

        return view('owner.alat.index', compact(
            'produks',
            'kategoris',
            'rental',
            'langgananAktif',
            'maxProdukInfo',
            'kuotaPenuh',
            'totalAlat',
            'totalStok',
            'alatTersedia',
            'alatPaket',
            'statusOptions',
            'paketOptions'
        ));
    }

    /**
     * Simpan alat baru.
     */
    public function store(Request $request)
    {
        [, $rental] = $this->resolveOwnerAndRental();

        $langgananAktif = $this->getActiveLangganan($rental->id);
        $maxProdukInfo  = $this->parseMaxProduk($langgananAktif);
        $totalAlat      = Produk::where('rental_id', $rental->id)->count();

        if ($maxProdukInfo['limit'] !== null && $totalAlat >= $maxProdukInfo['limit']) {
            return redirect()
                ->route('owner.alat')
                ->with('error', "Kuota alat paket Anda sudah penuh ({$totalAlat}/{$maxProdukInfo['limit']} produk). Upgrade paket langganan untuk menambah alat baru.");
        }

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', Rule::exists('kategoris', 'id')->whereNull('deleted_at')],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'jeda'        => ['nullable', 'integer', 'min:0', 'max:365'],
            'paket'       => ['required', Rule::in([self::PAKET_SATUAN, self::PAKET_BUNDLING])],
            'status'      => ['required', Rule::in([self::STATUS_TERSEDIA, self::STATUS_NONAKTIF])],
            'deskripsi'   => ['nullable', 'string', 'max:2000'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama alat wajib diisi.',
            'kategori_id.required' => 'Pilih kategori alat.',
            'kategori_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'harga.required'       => 'Harga sewa wajib diisi.',
            'stok.required'        => 'Jumlah stok wajib diisi.',
            'foto.image'           => 'File harus berupa gambar (JPG, PNG, atau WebP).',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('produk', 'public');
        }

        Produk::create([
            'rental_id'   => $rental->id,
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'harga'       => $validated['harga'],
            'stok'        => $validated['stok'],
            'jeda'        => (int) ($validated['jeda'] ?? 0),
            'paket'       => $validated['paket'],
            'status'      => $validated['status'],
            'foto'        => $fotoPath,
        ]);

        return redirect()
            ->route('owner.alat')
            ->with('success', "Alat \"{$validated['nama_produk']}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui data alat milik toko ini.
     */
    public function update(Request $request, Produk $produk)
    {
        [, $rental] = $this->resolveOwnerAndRental();
        abort_if((int) $produk->rental_id !== (int) $rental->id, 403);

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', Rule::exists('kategoris', 'id')->whereNull('deleted_at')],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'jeda'        => ['nullable', 'integer', 'min:0', 'max:365'],
            'paket'       => ['required', Rule::in([self::PAKET_SATUAN, self::PAKET_BUNDLING])],
            'status'      => ['required', Rule::in([self::STATUS_TERSEDIA, self::STATUS_NONAKTIF])],
            'deskripsi'   => ['nullable', 'string', 'max:2000'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto'  => ['nullable', 'boolean'],
        ], [
            'nama_produk.required' => 'Nama alat wajib diisi.',
            'kategori_id.required' => 'Pilih kategori alat.',
            'foto.image'           => 'File harus berupa gambar (JPG, PNG, atau WebP).',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = $produk->foto;

        if ($request->hasFile('foto')) {
            $this->deleteLocalFoto($produk->foto);
            $fotoPath = $request->file('foto')->store('produk', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deleteLocalFoto($produk->foto);
            $fotoPath = null;
        }

        $produk->update([
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'harga'       => $validated['harga'],
            'stok'        => $validated['stok'],
            'jeda'        => (int) ($validated['jeda'] ?? 0),
            'paket'       => $validated['paket'],
            'status'      => $validated['status'],
            'foto'        => $fotoPath,
        ]);

        return redirect()
            ->route('owner.alat')
            ->with('success', "Alat \"{$produk->nama_produk}\" berhasil diperbarui.");
    }

    /**
     * Ubah cepat status tersedia <-> nonaktif.
     */
    public function toggleStatus(Produk $produk)
    {
        [, $rental] = $this->resolveOwnerAndRental();
        abort_if((int) $produk->rental_id !== (int) $rental->id, 403);

        $statusBaru = $produk->status === self::STATUS_TERSEDIA
            ? self::STATUS_NONAKTIF
            : self::STATUS_TERSEDIA;

        $produk->update(['status' => $statusBaru]);

        $label = $statusBaru === self::STATUS_TERSEDIA ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Alat \"{$produk->nama_produk}\" berhasil {$label}.");
    }

    /**
     * Hapus alat dari katalog toko.
     */
    public function destroy(Produk $produk)
    {
        [, $rental] = $this->resolveOwnerAndRental();
        abort_if((int) $produk->rental_id !== (int) $rental->id, 403);

        $nama = $produk->nama_produk;
        $foto = $produk->foto;

        try {
            $produk->delete();
            $this->deleteLocalFoto($foto);

            return redirect()
                ->route('owner.alat')
                ->with('success', "Alat \"{$nama}\" berhasil dihapus.");
        } catch (QueryException $e) {
            return redirect()
                ->route('owner.alat')
                ->with('error', "Alat \"{$nama}\" tidak dapat dihapus karena masih terhubung dengan riwayat transaksi atau keranjang. Ubah statusnya menjadi Nonaktif saja.");
        }
    }

    private function resolveOwnerAndRental(): array
    {
        $user    = Auth::user();
        $owner   = $user->owner ?? null;
        $ownerId = $owner?->id ?? $user->id;
        $rental  = Rental::where('owner_id', $ownerId)->firstOrFail();

        return [$ownerId, $rental];
    }

    private function getActiveLangganan(int $rentalId): ?OwnerLangganan
    {
        return OwnerLangganan::with('paket')
            ->where('rental_id', $rentalId)
            ->where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('berakhir')->orWhere('berakhir', '>=', now());
            })
            ->latest('berakhir')
            ->first();
    }

    private function parseMaxProduk(?OwnerLangganan $langganan): array
    {
        $raw = $langganan?->paket?->max_produk;

        if ($raw === null || trim((string) $raw) === '') {
            return ['limit' => null, 'label' => 'Belum berlangganan'];
        }

        $trimmed = trim((string) $raw);
        if (is_numeric($trimmed) && (int) $trimmed > 0) {
            return ['limit' => (int) $trimmed, 'label' => $trimmed . ' produk'];
        }

        return ['limit' => null, 'label' => $trimmed];
    }

    private function deleteLocalFoto(?string $path): void
    {
        if (!$path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
