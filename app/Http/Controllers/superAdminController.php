<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rental;
use App\Models\Transaksi;
use App\Models\PaketLangganan;
use App\Models\ownerLangganan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Payments;
use App\Models\Customer;
use App\Models\Owner;
use App\Models\Komplain;
use App\Models\fotoKomplain;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\PengaturanSistem;

class superAdminController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $jumlahUser = User::count();
    $jumlahRental = Rental::count();
    $jumlahTransaksi = Transaksi::count();

        //Total Transaksiiiii
        $hargaTransaksi = Transaksi::where('status', 'selesai')->get();
        $totalTransaksiLayanan = $hargaTransaksi->sum('layanan');
        $totalTransaksikomisi = $hargaTransaksi->sum('total_komisi');
        $totalTransaksi = $totalTransaksiLayanan + $totalTransaksikomisi;

        $hargaPayment = Payments::where('transaction_status', 'settlement')->sum('gross_amount');

        $keuntungan = $totalTransaksi + $hargaPayment;

    // Tambahan untuk kartu Verifikasi Mitra
    $jumlahPending = Rental::where('status', 'non-aktif')->count();

    return view('superAdmin.dashboard.index', compact(
        'user',
        'jumlahUser',
        'jumlahRental',
        'jumlahTransaksi',
        'totalTransaksiLayanan',
        'totalTransaksikomisi',
        'jumlahPending'
    ));
            return view('superAdmin.dashboard.index', compact('user', 'jumlahUser', 'jumlahRental', 'jumlahTransaksi', 'keuntungan'));
}


    //Pengguna
    public function pengguna()
    {
        $user = Auth::user();
        $totalPengguna = User::all()->count();
        $penggunaAktif = User::where('status', 'aktif')->count();
        $penggunaNonAktif = User::where('status', 'non-aktif')->count();
        $penggunaBlokir = User::where('status', 'banned')->count();
        $pengguna = User::with('customer', 'owner')->get();

        return view('superAdmin.pengguna.pengguna', compact('user', 'totalPengguna', 'penggunaAktif', 'penggunaNonAktif', 'penggunaBlokir', 'pengguna'));
    }

    public function detailCustomer(String $id) {
        $pengguna = Customer::FindOrFail($id);
        return view('superAdmin.pengguna.detail-customer', compact('pengguna'));
    }

    public function detailOwner(String $id) {
        $pengguna = Owner::with('rental')->FindOrFail($id);
        $user = User::with('role')->FindOrFail($pengguna->user_id);
        return view('superAdmin.pengguna.detail-owner', compact('pengguna', 'user'));
    }

    public function aktifPengguna(String $id) {
        $customer = Customer::FindOrFail($id);
        $user = User::FindOrFail($customer->user_id);
        $customer->update([
            'catatan' => null,
        ]);

        $user->update([
            'status' => "aktif",
        ]);
        return back()->with('success', 'status berhasil di ubah menjadi aktif');
    }

    public function nonAktifPengguna(Request $request, String $id){
        $request->validate([
            'catatan' => 'required',
        ]);

        $customer = Customer::FindOrFail($id);
        $user = User::FindOrFail($customer->user_id);
        $customer->update([
            'catatan' => $request->catatan,
        ]);
        $user->update([
            'status' => 'non-aktif'
        ]);

        return back()->with('success',  'status berhasil di ubah menjadi nonaktif');
    }

    public function bannedPengguna(Request $request, String $id) {
        $request->validate([
            'catatan' => 'required'
        ]);

        $customer = Customer::FindOrFail($id);
        $user = User::FindOrFail($customer->user_id);
        $customer->update([
            'catatan' => $request->catatan,
        ]);

        $user->update([
            'status' => 'banned',
        ]);

        return back()->with('success', 'status berhasil di ubah menjadi banned');
    }


    ///data rentall
    public function dataRental()
    {
        $rental = Rental::with('owner')->get();
        $rentalAktif = Rental::where('status', 'aktif')->count();
        $rentalNonaktif = Rental::where('status', 'non-aktif')->count();
        $rentalBan = Rental::where('status', 'banned')->count();
        return view('superAdmin.data-rental.data-rental', compact('rental', 'rentalAktif', 'rentalNonaktif', 'rentalBan'));
    }

    public function detailRental(String $id) {
        $rental = Rental::with('owner')->FindOrFail($id);
        $tahunSekarang = date('Y');
        $tanggalLahir = \Carbon\Carbon::parse($rental->owner->tanggal_lahir)->year;
        return view('superAdmin.data-rental.detail', compact('rental','tahunSekarang','tanggalLahir'));
    }

    public function nonAktif( Request $request, String $id ) {

        $request->validate([
            'catatan' => 'required',
        ]);

        $rental = Rental::FindOrFail($id);
        $owner = Owner::FindOrFail($rental->owner_id);
        $user = User::FindOrFail($owner->user_id);
        $user->update([
            'status' => 'non-aktif'
        ]);
        $rental->update([
            'status' => 'non-aktif',
        ]);

        $owner->update([
            'catatan' => $request->catatan,
        ]);
        return back()->with('success', 'data berhasil di ubah menjadi nonaktif');
    }

    public function aktif( String $id ) {
        $rental = Rental::FindOrFail($id);
        $owner = Owner::FindOrFail($rental->owner_id);
        $user = User::FindOrFail($owner->user_id);
        $user->update([
            'status' => 'aktif'
        ]);

        $rental->update([
            'status' => 'aktif',
        ]);

        $owner->update([
            'catatan' => null,
        ]);

        return back()->with('success', 'status rental di ubah menjadi aktif');
    }

    public function banned(Request $request,  String $id) {
        $request->validate([
            'catatan' => 'required',
        ]);

        $rental = Rental::FindOrFail($id);
        $owner = Owner::FindOrFail($rental->owner_id);
        $user = User::FindOrFail($owner->user_id);
        $user->update([
            'status' => 'banned'
        ]);
        $owner->update([
            'catatan' => $request->catatan,
        ]);

        $rental->update([
            'status' => 'banned',
        ]);

        return back()->with('success', 'Status berhasil diubah menjadi banned');
    }

    public function cetakRental( String $id ) {
        $rental = Rental::with('owner')->FindOrFail($id);
        return view('superAdmin.data-rental.cetak', compact('rental'));
    }

    //komplain

        public function datakomplain(Request $request)
        {
            // Data ringkasan KPI & badge sidebar (tetap sesuai nama variabel kamu)
            $komplainBaru       = Komplain::where('status', 'baru')->get();
            $komplainProses     = Komplain::where('status', 'proses')->get();
            $komplainSelesai    = Komplain::where('status', 'selesai')->get();
            $komplainTidakValid = Komplain::where('status', 'tidak-valid')->get();

            $totalKomplain   = $komplainBaru->count()
                            + $komplainProses->count()
                            + $komplainSelesai->count()
                            + $komplainTidakValid->count();
            $pendingKomplain = $komplainBaru->count() + $komplainProses->count();

            // Query utama dengan filter + pagination
            $query = Komplain::with('fotoKomplain');

            // Filter status (baru | proses | selesai | tidak-valid)
            if ($request->filled('status') && in_array($request->status, ['baru', 'proses', 'selesai', 'tidak-valid'])) {
                $query->where('status', $request->status);
            }

            // Filter pencarian
            if ($request->filled('q')) {
                $keyword = trim($request->q);
                $query->where(function ($q) use ($keyword) {
                    $cleanId = ltrim($keyword, '#');
                    if (is_numeric($cleanId)) {
                        $q->orWhere('id', (int) $cleanId);
                    }
                    $q->orWhere('nama_lengkap', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('tanggapan', 'like', "%{$keyword}%");
                });
            }

            // Filter lampiran foto
            if ($request->foto === 'ada') {
                $query->where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereNotNull('foto')->where('foto', '!=', '');
                    })->orWhereHas('fotoKomplain');
                });
            } elseif ($request->foto === 'kosong') {
                $query->where(function ($q) {
                    $q->whereNull('foto')->orWhere('foto', '');
                })->whereDoesntHave('fotoKomplain');
            }

            // Urutan terbaru / terlama
            if ($request->sort === 'terlama') {
                $query->oldest();
            } else {
                $query->latest();
            }

            // Pagination 10 data per halaman + mempertahankan query filter di URL
            $komplain = $query->paginate(10)->withQueryString();

            return view('superAdmin.komplain.komplain', compact(
                'komplain',
                'komplainBaru',
                'komplainProses',
                'komplainSelesai',
                'komplainTidakValid',
                'totalKomplain',
                'pendingKomplain'
            ));
        }

        public function updateKomplain(Request $request, $id)
        {
            $validated = $request->validate([
                'status'          => 'required|in:baru,proses,selesai,tidak-valid',
                'tanggapan'       => 'nullable|string|max:3000',
                'tanggal_selesai' => 'nullable|date',
            ]);

            $item = Komplain::findOrFail($id);
            $item->status    = $validated['status'];
            $item->tanggapan = $validated['tanggapan'] ?? '';

            if (in_array($validated['status'], ['selesai', 'tidak-valid'])) {
                $item->tanggal_selesai = !empty($validated['tanggal_selesai'])
                    ? Carbon::parse($validated['tanggal_selesai'])
                    : now();
            } else {
                $item->tanggal_selesai = null;
            }

            $item->save();

            return back()->with('success', "Komplain #{$item->id} berhasil diperbarui ke status \"{$item->status}\".");
        }

// ==================== KELOLA KATEGORI ====================

    public function dataKategori(Request $request)
    {
        $totalKategori    = Kategori::count();
        $kategoriAktif    = Kategori::where('is_active', true)->count();
        $kategoriNonaktif = Kategori::where('is_active', false)->count();

        $hasProduk = $this->hasProdukTable();

        $query = Kategori::query();

        if ($hasProduk) {
            $query->withCount('produk');
        }

        // Filter status: aktif | nonaktif
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        // Pencarian nama, slug, atau deskripsi
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kategori', 'like', "%{$keyword}%")
                  ->orWhere('slug', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        // Pengurutan (default: urutan drag & drop)
        switch ($request->sort) {
            case 'nama_asc':
                $query->orderBy('nama_kategori', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama_kategori', 'desc');
                break;
            case 'terbaru':
                $query->latest();
                break;
            case 'terbanyak':
                if ($hasProduk) {
                    $query->orderBy('produk_count', 'desc');
                } else {
                    $query->orderBy('urutan', 'asc');
                }
                break;
            default:
                $query->orderBy('urutan', 'asc')->orderBy('id', 'asc');
                break;
        }

        $kategori = $query->get();

        // Fallback jika tabel produks belum ada
        if (!$hasProduk) {
            $kategori->each(fn ($item) => $item->produk_count = 0);
        }

        $totalProduk = $hasProduk ? DB::table('produks')->count() : 0;

        // Untuk dropdown pindah produk di modal hapus
        $semuaKategori = Kategori::orderBy('urutan')->get(['id', 'nama_kategori']);

        return view('superAdmin.kategori.kategori', compact(
            'kategori',
            'semuaKategori',
            'totalKategori',
            'kategoriAktif',
            'kategoriNonaktif',
            'totalProduk'
        ));
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'slug'          => 'nullable|string|max:120',
            'deskripsi'     => 'nullable|string|max:1000',
            'ikon'          => 'nullable|string|max:50',
            'warna'         => 'nullable|string|max:30',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'     => 'nullable|boolean',
        ]);

        $slug = $this->generateUniqueSlugKategori($validated['slug'] ?: $validated['nama_kategori']);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('kategori', 'public');
        }

        $urutanBerikutnya = ((int) Kategori::max('urutan')) + 1;

        $kategori = Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
            'slug'          => $slug,
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'ikon'          => $validated['ikon'] ?? 'tent',
            'warna'         => $validated['warna'] ?? 'emerald',
            'gambar'        => $gambarPath,
            'urutan'        => $urutanBerikutnya,
            'is_active'     => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.",
                'data'    => $kategori,
            ], 201);
        }

        return back()->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.");
    }

    public function updateKategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'slug'          => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('kategoris', 'slug')->ignore($kategori->id),
            ],
            'deskripsi'     => 'nullable|string|max:1000',
            'ikon'          => 'nullable|string|max:50',
            'warna'         => 'nullable|string|max:30',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'     => 'nullable|boolean',
        ]);

        $slug = $this->generateUniqueSlugKategori(
            $validated['slug'] ?: $validated['nama_kategori'],
            $kategori->id
        );

        if ($request->hasFile('gambar')) {
            if ($kategori->gambar && Storage::disk('public')->exists($kategori->gambar)) {
                Storage::disk('public')->delete($kategori->gambar);
            }
            $kategori->gambar = $request->file('gambar')->store('kategori', 'public');
        }

        $kategori->update([
            'nama_kategori' => $validated['nama_kategori'],
            'slug'          => $slug,
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'ikon'          => $validated['ikon'] ?? $kategori->ikon,
            'warna'         => $validated['warna'] ?? $kategori->warna,
            'is_active'     => $request->has('is_active') ? $request->boolean('is_active') : $kategori->is_active,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.",
                'data'    => $kategori->fresh(),
            ]);
        }

        return back()->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.");
    }

    public function toggleStatusKategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->is_active = !$kategori->is_active;
        $kategori->save();

        $statusLabel = $kategori->is_active ? 'diaktifkan' : 'dinonaktifkan';

        if ($request->expectsJson()) {
            return response()->json([
                'message'   => "Kategori \"{$kategori->nama_kategori}\" berhasil {$statusLabel}.",
                'is_active' => $kategori->is_active,
            ]);
        }

        return back()->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil {$statusLabel}.");
    }

    public function reorderKategori(Request $request)
    {
        $validated = $request->validate([
            'order'   => 'required|array|min:1',
            'order.*' => 'integer|exists:kategoris,id',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['order'] as $index => $kategoriId) {
                Kategori::where('id', $kategoriId)->update(['urutan' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Urutan kategori berhasil disimpan.',
        ]);
    }

    public function bulkActionKategori(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:aktif,nonaktif,hapus',
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'integer|exists:kategoris,id',
        ]);

        $ids       = $validated['ids'];
        $hasProduk = $this->hasProdukTable();

        if ($validated['action'] === 'aktif') {
            $count = Kategori::whereIn('id', $ids)->update(['is_active' => true]);
            $msg   = "{$count} kategori berhasil diaktifkan.";
        } elseif ($validated['action'] === 'nonaktif') {
            $count = Kategori::whereIn('id', $ids)->update(['is_active' => false]);
            $msg   = "{$count} kategori berhasil dinonaktifkan.";
        } else {
            $deleted = 0;
            $skipped = 0;

            foreach (Kategori::whereIn('id', $ids)->get() as $item) {
                $produkCount = $hasProduk
                    ? DB::table('produks')->where('kategori_id', $item->id)->count()
                    : 0;

                if ($produkCount > 0) {
                    $skipped++;
                    continue;
                }

                $item->delete();
                $deleted++;
            }

            $msg = "{$deleted} kategori berhasil dihapus."
                 . ($skipped > 0 ? " {$skipped} kategori dilewati karena masih memiliki produk." : '');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    public function destroyKategori(Request $request, $id)
    {
        $kategori  = Kategori::findOrFail($id);
        $hasProduk = $this->hasProdukTable();

        $produkCount = $hasProduk
            ? DB::table('produks')->where('kategori_id', $kategori->id)->count()
            : 0;

        if ($produkCount > 0) {
            $validated = $request->validate([
                'target_kategori_id' => [
                    'required',
                    'integer',
                    'exists:kategoris,id',
                    Rule::notIn([$kategori->id]),
                ],
            ], [
                'target_kategori_id.required' => 'Kategori ini masih memiliki produk. Pilih kategori tujuan untuk memindahkan produk terlebih dahulu.',
                'target_kategori_id.not_in'   => 'Kategori tujuan tidak boleh sama dengan kategori yang akan dihapus.',
            ]);

            DB::transaction(function () use ($kategori, $validated) {
                DB::table('produks')
                    ->where('kategori_id', $kategori->id)
                    ->update(['kategori_id' => $validated['target_kategori_id']]);

                $kategori->delete();
            });

            $msg = "Produk dipindahkan dan kategori \"{$kategori->nama_kategori}\" berhasil dihapus.";
        } else {
            $kategori->delete();
            $msg = "Kategori \"{$kategori->nama_kategori}\" berhasil dihapus.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message'     => $msg,
                'deleted_id'  => $kategori->id,
                'can_restore' => $produkCount === 0,
            ]);
        }

        return back()->with([
            'success'           => $msg,
            'last_deleted_id'   => $produkCount === 0 ? $kategori->id : null,
            'last_deleted_name' => $kategori->nama_kategori,
        ]);
    }

    public function restoreKategori(Request $request, $id)
    {
        $kategori = Kategori::withTrashed()->findOrFail($id);
        $kategori->restore();

        $msg = "Kategori \"{$kategori->nama_kategori}\" berhasil dikembalikan.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $msg,
                'data'    => $kategori,
            ]);
        }

        return back()->with('success', $msg);
    }

    private function hasProdukTable(): bool
    {
        return Schema::hasTable('produks') && Schema::hasColumn('produks', 'kategori_id');
    }

    private function generateUniqueSlugKategori(string $source, ?int $ignoreId = null): string
    {
        $base    = Str::slug($source) ?: 'kategori';
        $slug    = $base;
        $counter = 2;

        while (
            Kategori::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }


    // paket langganan=======
    // ================= PAKET & LANGGANAN =================

    public function paketLangganan()
    {
        $pakets = PaketLangganan::withCount([
            'ownerLangganan as subscriber_aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderBy('harga_bulanan')->get();

        $ownerLangganans = ownerLangganan::with(['rental', 'owner', 'paketLangganan'])
            ->latest()
            ->get();

        $rentalsAktif = Rental::with('owner')
            ->where('status', 'aktif')
            ->orderBy('nama_usaha')
            ->get();

        $totalPaket = $pakets->count();
        $paketBerlencana = $pakets->where('lencana', 'aktif')->count();
        $totalSubscriberAktif = $ownerLangganans->where('status', 'aktif')->count();
        $totalTagihanAktif = $ownerLangganans
            ->where('status', 'aktif')
            ->sum(fn ($item) => (float) ($item->paketLangganan->harga_bulanan ?? 0));

        return view('superAdmin.paket & langganan.paket-langganan', compact(
            'pakets',
            'ownerLangganans',
            'rentalsAktif',
            'totalPaket',
            'paketBerlencana',
            'totalSubscriberAktif',
            'totalTagihanAktif'
        ));
    }


    public function storePaket(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'harga_bulanan' => 'required|numeric|min:0|max:999999.99',
            'max_produk'    => 'required|string|max:50',
            'komisi'        => 'required|numeric|min:0|max:100',
            'slot_iklan'    => 'required|string|max:50',
            'lencana'       => 'required|in:aktif,tidak',
            'fitur'         => 'required|string',
        ], [
            'harga_bulanan.max' => 'Kolom harga_bulanan migration default (8,2) maksimal 999.999,99. Perbesar decimal(12,2) jika perlu lebih tinggi.',
        ]);

        $fiturArray = collect(preg_split('/\r\n|\r|\n/', (string) $request->fitur))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        if (empty($fiturArray)) {
            return back()->withInput()->withErrors(['fitur' => 'Minimal isi 1 fitur paket.']);
        }

        PaketLangganan::create([
            'name'          => $request->name,
            'harga_bulanan' => $request->harga_bulanan,
            'max_produk'    => $request->max_produk,
            'komisi'        => $request->komisi,
            'slot_iklan'    => $request->slot_iklan,
            'lencana'       => $request->lencana,
            'fitur'         => $fiturArray,
        ]);

        return redirect()->route('superAdmin.paketLangganan')
            ->with('success', 'Paket langganan baru berhasil ditambahkan!');
    }

    // public function editPaket($id)
    // {
    //     $paket = PaketLangganan::findOrFail($id);

    //     return view('superAdmin.paket & langganan.edit-paket', compact('paket'));
    // }

    public function updatePaket(Request $request, $id)
    {
        $paket = PaketLangganan::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'harga_bulanan' => 'required|numeric|min:0|max:999999.99',
            'max_produk'    => 'required|string|max:50',
            'komisi'        => 'required|numeric|min:0|max:100',
            'slot_iklan'    => 'required|string|max:50',
            'lencana'       => 'required|in:aktif,tidak',
            'fitur'         => 'required|string',
        ], [
            'harga_bulanan.max' => 'Kolom harga_bulanan migration default (8,2) maksimal 999.999,99. Perbesar decimal(12,2) jika perlu lebih tinggi.',
        ]);

        $fiturArray = collect(preg_split('/\r\n|\r|\n/', (string) $request->fitur))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        if (empty($fiturArray)) {
            return back()->withInput()->withErrors(['fitur' => 'Minimal isi 1 fitur paket.']);
        }

        $paket->update([
            'name'          => $request->name,
            'harga_bulanan' => $request->harga_bulanan,
            'max_produk'    => $request->max_produk,
            'komisi'        => $request->komisi,
            'slot_iklan'    => $request->slot_iklan,
            'lencana'       => $request->lencana,
            'fitur'         => $fiturArray,
        ]);

        return redirect()->route('superAdmin.paketLangganan')
            ->with('success', 'Paket langganan berhasil diperbarui!');
    }

    public function destroyPaket($id)
    {
        $paket = PaketLangganan::findOrFail($id);

        if ($paket->ownerLangganan()->exists()) {
            return back()->with('error', 'Paket tidak bisa dihapus karena masih digunakan pada riwayat langganan mitra.');
        }

        $paket->delete();

        return redirect()->route('superAdmin.paketLangganan')
            ->with('success', 'Paket langganan berhasil dihapus!');
    }

    public function storeOwnerLangganan(Request $request)
    {
        $request->validate([
            'rental_id'          => 'required|exists:rentals,id',
            'paket_langganan_id' => 'required|exists:paket_langganan,id',
            'mulai'              => 'required|date',
            'durasi_bulan'       => 'required|integer|min:1|max:24',
        ]);

        $rental = Rental::findOrFail($request->rental_id);
        $mulai = Carbon::parse($request->mulai);
        $berakhir = $mulai->copy()->addMonths((int) $request->durasi_bulan);

        // Nonaktifkan paket aktif sebelumnya milik rental ini agar tidak bentrok
        ownerLangganan::where('rental_id', $rental->id)
            ->where('status', 'aktif')
            ->update(['status' => 'non-aktif']);

        ownerLangganan::create([
            'rental_id'          => $rental->id,
            'owner_id'           => $rental->owner_id,
            'paket_langganan_id' => $request->paket_langganan_id,
            'mulai'              => $mulai,
            'berakhir'           => $berakhir,
            'status'             => 'aktif',
        ]);

        return redirect()->route('superAdmin.paketLangganan')
            ->with('success', 'Langganan mitra ' . $rental->nama_usaha . ' berhasil diaktifkan!');
    }

    public function toggleOwnerLangganan($id)
    {
        $langganan = ownerLangganan::findOrFail($id);
        $statusBaru = $langganan->status === 'aktif' ? 'non-aktif' : 'aktif';

        if ($statusBaru === 'aktif') {
            ownerLangganan::where('rental_id', $langganan->rental_id)
                ->where('id', '!=', $langganan->id)
                ->where('status', 'aktif')
                ->update(['status' => 'non-aktif']);
        }

        $langganan->update(['status' => $statusBaru]);

        return back()->with('success', 'Status langganan berhasil diubah menjadi ' . $statusBaru . '.');
    }

    // ================= VERIFIKASI MITRA =================

    public function verifikasiMitra()
    {
        $rentals = Rental::with('owner')->latest()->get();

        $jumlahPending  = Rental::where('status', 'non-aktif')->count();
        $jumlahAktif    = Rental::where('status', 'aktif')->count();
        $jumlahDiblokir = Rental::where('status', 'banned')->count();

        return view('superAdmin.verifikasi mitra.verifikasi-mitra', compact(
            'rentals',
            'jumlahPending',
            'jumlahAktif',
            'jumlahDiblokir'
        ));
    }

    public function detailMitra($id)
    {
        $rental = Rental::with('owner')->findOrFail($id);

        return view('superAdmin.verifikasi mitra.detail-mitra', compact('rental'));
    }

    public function accMitra($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'aktif']);

        $sudahAda = ownerLangganan::where('rental_id', $rental->id)
            ->where('status', 'aktif')
            ->exists();

        $paketDefault = PaketLangganan::orderBy('harga_bulanan')->first();

        if (!$sudahAda && $paketDefault) {
            ownerLangganan::create([
                'rental_id'          => $rental->id,
                'owner_id'           => $rental->owner_id,
                'paket_langganan_id' => $paketDefault->id,
                'mulai'              => now(),
                'berakhir'           => now()->addMonth(),
                'status'             => 'aktif',
            ]);
        }

        $pesan = (!$sudahAda && $paketDefault)
            ? 'Mitra rental berhasil di-ACC (Aktif) dan paket ' . $paketDefault->name . ' langsung diaktifkan!'
            : 'Mitra rental berhasil di-ACC (Aktif)!';

        return redirect()->route('superAdmin.verifikasiMitra')
            ->with('success', $pesan);
    }

    public function blokirMitra($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'banned']);

        return redirect()->route('superAdmin.verifikasiMitra')
            ->with('success', 'Mitra rental berhasil diblokir!');
    }

    // =====================================================

    public function laporan()
    {
        return view('superAdmin.laporan.laporan');
    }

    public function auditLog()
    {
        return view('superAdmin.audit log.audit-log');
    }


    public function storePengguna(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->domisili = $request->domisili ?? 'Kota Bandung';
        $user->status = $request->status ?? 'Aktif';
        $user->save();

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updatePengguna(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->domisili = $request->domisili;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroyPengguna($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Data pengguna berhasil dihapus!');
    }

    public function tambahPaket()
    {
        return view('superAdmin.paket & langganan.tambah-paket');
    }

    public function editPaket($slug = 'pro-rimba')
    {
        // Data simulasi berdasarkan paket yang diklik agar form otomatis terisi
        $daftarPaket = [
            'starter-camp' => (object)[
                'nama' => 'Starter Camp',
                'harga_bulanan' => '199000',
                'harga_tahunan' => '1910000',
                'maks_unit' => '50',
                'maks_cabang' => '1',
                'komisi' => '5',
                'populer' => false,
                'status' => 'aktif',
                'fitur' => "Maks. 50 Unit Alat\n1 Cabang Lokasi\nKomisi Transaksi 5%\nLaporan Penjualan Dasar"
            ],
            'pro-rimba' => (object)[
                'nama' => 'Pro Rimba',
                'harga_bulanan' => '449000',
                'harga_tahunan' => '4310000',
                'maks_unit' => '250',
                'maks_cabang' => '3',
                'komisi' => '2.5',
                'populer' => true,
                'status' => 'aktif',
                'fitur' => "Maks. 250 Unit Alat\n3 Cabang Lokasi\nKomisi Transaksi 2,5%\nPrioritas Pencarian"
            ],
            'enterprise-basecamp' => (object)[
                'nama' => 'Enterprise Basecamp',
                'harga_bulanan' => '899000',
                'harga_tahunan' => '8630000',
                'maks_unit' => 'Unlimited',
                'maks_cabang' => 'Unlimited',
                'komisi' => '1',
                'populer' => false,
                'status' => 'aktif',
                'fitur' => "Unit Alat Tanpa Batas\nMulti-Cabang & API\nKomisi Transaksi 1%\nDedicated Account Manager"
            ],
        ];

        $paket = $daftarPaket[$slug] ?? $daftarPaket['pro-rimba'];

        return view('superAdmin.paket & langganan.edit-paket', compact('paket', 'slug'));
    }

// ==================== PENGATURAN SISTEM ====================

    public function pengaturanSistem(Request $request)
    {
        $rows = PengaturanSistem::with('updatedBy:id,name')
            ->orderBy('id')
            ->get();

        // Ubah menjadi array key => value (otomatis ter-cast sesuai kolom `type`)
        $settings = $rows->mapWithKeys(fn (PengaturanSistem $item) => [
            $item->key => $item->typed_value,
        ])->toArray();

        // Informasi update terakhir untuk header halaman
        $lastRow       = $rows->sortByDesc('updated_at')->first();
        $lastUpdated   = $lastRow?->updated_at;
        $lastUpdatedBy = $lastRow?->updatedBy?->name;

        // Status kredensial Midtrans dari config (tetap aman di .env, tidak disimpan di DB)
        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        $midtransInfo = [
            'configured'        => filled($serverKey) && filled($clientKey),
            'server_key_masked' => $this->maskSecret($serverKey),
            'client_key_masked' => $this->maskSecret($clientKey),
        ];

        $validTabs = ['umum', 'transaksi', 'pembayaran', 'operasional'];
        $activeTab = in_array($request->query('tab'), $validTabs, true)
            ? $request->query('tab')
            : 'umum';

        return view('superAdmin.pengaturan.index', compact(
            'settings',
            'lastUpdated',
            'lastUpdatedBy',
            'midtransInfo',
            'activeTab'
        ));
    }

    public function updatePengaturanSistem(Request $request)
    {
        $group = $request->validate([
            'group' => ['required', Rule::in(['umum', 'transaksi', 'pembayaran', 'operasional'])],
        ])['group'];

        $rules = match ($group) {
            'umum' => [
                'nama_platform'   => 'required|string|max:100',
                'tagline'         => 'nullable|string|max:200',
                'logo'            => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'favicon'         => 'nullable|file|mimes:png,ico,webp|max:1024',
                'hapus_logo'      => 'nullable|boolean',
                'hapus_favicon'   => 'nullable|boolean',
                'email_support'   => 'nullable|email|max:150',
                'no_whatsapp'     => 'nullable|string|max:25',
                'alamat'          => 'nullable|string|max:500',
                'jam_operasional' => 'nullable|string|max:100',
                'link_instagram'  => 'nullable|url|max:255',
                'link_tiktok'     => 'nullable|url|max:255',
            ],
            'transaksi' => [
                'tipe_biaya_layanan'     => ['required', Rule::in(['nominal', 'persen'])],
                'biaya_layanan'          => [
                    'required',
                    'numeric',
                    'min:0',
                    Rule::when($request->input('tipe_biaya_layanan') === 'persen', ['max:100']),
                ],
                'komisi_default'         => 'required|numeric|min:0|max:100',
                'batas_bayar_jam'        => 'required|integer|min:1|max:168',
                'min_withdraw'           => 'required|integer|min:0',
                'biaya_admin_withdraw'   => 'required|integer|min:0',
                'batas_komplain_jam'     => 'required|integer|min:1|max:168',
                'denda_terlambat_persen' => 'required|numeric|min:0|max:100',
            ],
            'pembayaran' => [
                'payment_mode'              => ['required', Rule::in(['sandbox', 'production'])],
                'metode_pembayaran_aktif'   => 'required|array|min:1',
                'metode_pembayaran_aktif.*' => [
                    'string',
                    Rule::in(['qris', 'bca_va', 'bri_va', 'mandiri_va', 'bni_va', 'gopay', 'ovo', 'dana']),
                ],
            ],
            'operasional' => [
                'wajib_verifikasi_mitra' => 'nullable|boolean',
                'maintenance_mode'       => 'nullable|boolean',
                'maintenance_pesan'      => 'nullable|string|max:500',
                'notif_email'            => 'nullable|boolean',
                'notif_whatsapp'         => 'nullable|boolean',
                'max_upload_mb'          => 'required|integer|min:1|max:20',
            ],
        };

        $messages = [
            'nama_platform.required'           => 'Nama platform wajib diisi.',
            'logo.image'                       => 'Logo harus berupa file gambar (PNG, JPG, JPEG, atau WebP).',
            'logo.max'                         => 'Ukuran logo maksimal 2 MB.',
            'favicon.mimes'                    => 'Favicon harus berformat PNG, ICO, atau WebP.',
            'favicon.max'                      => 'Ukuran favicon maksimal 1 MB.',
            'email_support.email'              => 'Format email support tidak valid.',
            'link_instagram.url'               => 'Link Instagram harus diawali http:// atau https://.',
            'link_tiktok.url'                  => 'Link TikTok harus diawali http:// atau https://.',
            'biaya_layanan.max'                => 'Jika tipe biaya layanan persen, nilainya tidak boleh lebih dari 100%.',
            'komisi_default.max'               => 'Komisi default tidak boleh lebih dari 100%.',
            'denda_terlambat_persen.max'       => 'Denda keterlambatan tidak boleh lebih dari 100%.',
            'metode_pembayaran_aktif.required' => 'Pilih minimal 1 metode pembayaran yang aktif.',
            'metode_pembayaran_aktif.min'      => 'Pilih minimal 1 metode pembayaran yang aktif.',
            'max_upload_mb.max'                => 'Batas maksimal upload file adalah 20 MB.',
        ];

        $validated = $request->validate($rules, $messages);

        $items = PengaturanSistem::where('group', $group)->get();

        // Pengaman jika seeder belum dijalankan
        if ($items->isEmpty()) {
            $msg = "Data pengaturan untuk tab \"{$group}\" belum tersedia. Jalankan seeder terlebih dahulu.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $changedCount = 0;

        DB::transaction(function () use ($items, $request, $validated, &$changedCount) {
            foreach ($items as $item) {
                $key      = $item->key;
                $newValue = $item->value;

                switch ($item->type) {
                    case 'image':
                        if ($request->hasFile($key)) {
                            if ($item->value && Storage::disk('public')->exists($item->value)) {
                                Storage::disk('public')->delete($item->value);
                            }
                            $newValue = $request->file($key)->store('pengaturan', 'public');
                        } elseif ($request->boolean("hapus_{$key}")) {
                            if ($item->value && Storage::disk('public')->exists($item->value)) {
                                Storage::disk('public')->delete($item->value);
                            }
                            $newValue = null;
                        }
                        break;

                    case 'boolean':
                        $newValue = $request->boolean($key) ? '1' : '0';
                        break;

                    case 'json':
                        $selected = array_values(array_unique($validated[$key] ?? []));
                        $newValue = json_encode($selected);
                        break;

                    case 'integer':
                        $newValue = (string) (int) ($validated[$key] ?? 0);
                        break;

                    case 'decimal':
                        $newValue = (string) (float) ($validated[$key] ?? 0);
                        break;

                    default: // string | text
                        $newValue = $validated[$key] ?? null;

                        // Rapikan nomor WA ke format 628xxx supaya aman untuk link wa.me
                        if ($key === 'no_whatsapp' && filled($newValue)) {
                            $digits   = preg_replace('/\D+/', '', (string) $newValue);
                            $newValue = str_starts_with($digits, '0')
                                ? '62' . substr($digits, 1)
                                : $digits;
                        }
                        break;
                }

                if ((string) $newValue !== (string) $item->value || ($newValue === null) !== ($item->value === null)) {
                    $item->update([
                        'value'      => $newValue,
                        'updated_by' => Auth::id(),
                    ]);
                    $changedCount++;
                }
            }
        });

        PengaturanSistem::clearCache();

        $labelTab = match ($group) {
            'umum'        => 'Umum & Identitas',
            'transaksi'   => 'Transaksi & Biaya',
            'pembayaran'  => 'Pembayaran',
            'operasional' => 'Operasional & Maintenance',
        };

        $msg = $changedCount > 0
            ? "Pengaturan tab {$labelTab} berhasil disimpan ({$changedCount} perubahan)."
            : "Tidak ada perubahan pada tab {$labelTab}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $msg,
                'changed' => $changedCount,
                'group'   => $group,
            ]);
        }

        return redirect()
            ->route('pengaturan.sistem', ['tab' => $group])
            ->with('success', $msg);
    }

    public function cekKoneksiPembayaran(Request $request)
    {
        $validated = $request->validate([
            'payment_mode' => ['nullable', Rule::in(['sandbox', 'production'])],
        ]);

        $mode      = $validated['payment_mode'] ?? PengaturanSistem::getValue('payment_mode', 'sandbox');
        $serverKey = (string) config('services.midtrans.server_key', '');
        $clientKey = (string) config('services.midtrans.client_key', '');

        if (blank($serverKey) || blank($clientKey)) {
            return response()->json([
                'ok'      => false,
                'mode'    => $mode,
                'message' => 'Kredensial Midtrans belum lengkap di file .env / config/services.php.',
            ], 422);
        }

        $isSandboxKey = str_starts_with($serverKey, 'SB-Mid-');

        if ($mode === 'production' && $isSandboxKey) {
            return response()->json([
                'ok'      => false,
                'mode'    => $mode,
                'message' => 'Mode diatur ke Production, tetapi Server Key masih memakai kunci Sandbox (SB-Mid-...).',
            ], 422);
        }

        if ($mode === 'sandbox' && !$isSandboxKey) {
            return response()->json([
                'ok'      => false,
                'mode'    => $mode,
                'message' => 'Mode diatur ke Sandbox, tetapi Server Key bukan format kunci Sandbox (SB-Mid-...).',
            ], 422);
        }

        return response()->json([
            'ok'                => true,
            'mode'              => $mode,
            'server_key_masked' => $this->maskSecret($serverKey),
            'client_key_masked' => $this->maskSecret($clientKey),
            'message'           => 'Konfigurasi Midtrans untuk mode ' . ucfirst($mode) . ' terdeteksi valid di .env.',
        ]);
    }

    private function maskSecret(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $length = strlen($value);

        if ($length <= 8) {
            return str_repeat('*', $length);
        }

        return substr($value, 0, 6)
            . str_repeat('*', max(4, $length - 10))
            . substr($value, -4);
    }


// 1. Tandai penarikan sedang diproses (diajukan -> diproses)
    public function prosesPenarikan($id)
    {
        $updated = DB::table('penarikan')
            ->where('id', $id)
            ->where('status', 'diajukan')
            ->update([
                'status'        => 'diproses',
                'diproses_pada' => now(),
                'updated_at'    => now(),
            ]);

        return back()->with(
            $updated ? 'sukses' : 'error',
            $updated
                ? 'Pengajuan ditandai sedang diproses.'
                : 'Pengajuan tidak ditemukan atau sudah diproses sebelumnya.'
        );
    }

    // 2. Selesaikan transfer & upload bukti_transfer
    public function selesaiPenarikan(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'catatan_admin'  => ['nullable', 'string', 'max:300'],
        ]);

        $row = DB::table('penarikan')->where('id', $id)->first();
        if (!$row || !in_array($row->status, ['diajukan', 'diproses'], true)) {
            return back()->with('error', 'Pengajuan sudah selesai atau dibatalkan sebelumnya.');
        }

        $path = $request->file('bukti_transfer')->store('penarikan/bukti', 'public');

        $updated = DB::table('penarikan')
            ->where('id', $id)
            ->whereIn('status', ['diajukan', 'diproses'])
            ->update([
                'status'         => 'selesai',
                'bukti_transfer' => $path,
                'catatan_admin'  => $request->input('catatan_admin'),
                'diproses_pada'  => now(),
                'updated_at'     => now(),
            ]);

        return back()->with(
            $updated ? 'sukses' : 'error',
            $updated
                ? 'Transfer selesai & bukti transfer sudah terunggah.'
                : 'Pengajuan sudah selesai atau dibatalkan sebelumnya.'
        );
    }

    // 3. Tolak pengajuan & otomatis kembalikan saldo ke rental
    public function tolakPenarikan(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        $berhasil = false;

        DB::transaction(function () use ($request, $id, &$berhasil) {
            $row = DB::table('penarikan')->where('id', $id)->lockForUpdate()->first();
            if (!$row || !in_array($row->status, ['diajukan', 'diproses'], true)) {
                return;
            }

            $rental  = DB::table('rentals')->where('id', $row->rental_id)->lockForUpdate()->first();
            $nominal = (int) round((float) $row->jumlah);

            DB::table('penarikan')->where('id', $row->id)->update([
                'status'        => 'ditolak',
                'catatan_admin' => trim($request->input('catatan_admin')),
                'diproses_pada' => now(),
                'updated_at'    => now(),
            ]);

            if ($rental) {
                DB::table('rentals')->where('id', $rental->id)->update([
                    'saldo'      => (int) round((float) $rental->saldo) + $nominal,
                    'updated_at' => now(),
                ]);
            }

            $berhasil = true;
        });

        return back()->with(
            $berhasil ? 'sukses' : 'error',
            $berhasil
                ? 'Pengajuan ditolak dan saldo telah dikembalikan ke toko.'
                : 'Pengajuan tidak dapat ditolak pada status saat ini.'
        );
    }

    /**
     * Halaman Daftar & Kelola Penarikan Dana Mitra
     */
    public function penarikan(Request $request)
    {
        $status = (string)$request->query('status', 'semua');
        $q      = trim((string)$request->query('q', ''));

        $allRows = DB::table('penarikan')
            ->join('rentals', 'rentals.id', '=', 'penarikan.rental_id')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->orderByRaw("CASE
                WHEN penarikan.status = 'diajukan' THEN 0
                WHEN penarikan.status = 'diproses' THEN 1
                WHEN penarikan.status = 'selesai' THEN 2
                WHEN penarikan.status = 'ditolak' THEN 3
                ELSE 4
            END")
            ->orderByDesc('penarikan.created_at')
            ->orderByDesc('penarikan.id')
            ->get([
                'penarikan.*',
                'rentals.nama_usaha',
                'rentals.saldo as rental_saldo',
                'rentals.no_whatsapp',
                'owners.no_tel as owner_no_tel',
            ]);

        $counts = [
            'semua'      => $allRows->count(),
            'diajukan'   => $allRows->where('status', 'diajukan')->count(),
            'diproses'   => $allRows->where('status', 'diproses')->count(),
            'selesai'    => $allRows->where('status', 'selesai')->count(),
            'ditolak'    => $allRows->where('status', 'ditolak')->count(),
            'dibatalkan' => $allRows->where('status', 'dibatalkan')->count(),
        ];

        $totalDiajukan  = (float)$allRows->where('status', 'diajukan')->sum('jumlah');
        $totalDiproses  = (float)$allRows->where('status', 'diproses')->sum('jumlah');
        $totalDicairkan = (float)$allRows->where('status', 'selesai')->sum('jumlah');

        $filtered = $allRows->filter(function ($row) use ($status,$q) {
            if ($status !== 'semua' && $row->status !==$status) {
                return false;
            }

            if ($q !== '') {
                $needle = mb_strtolower($q);
                $kode   = 'wd-' . str_pad((string) $row->id, 5, '0', STR_PAD_LEFT);

                return str_contains($kode,$needle)
                    || str_contains('wd-' . $row->id,$needle)
                    || str_contains(mb_strtolower((string) $row->nama_usaha),$needle)
                    || str_contains(mb_strtolower((string) $row->nama_bank),$needle)
                    || str_contains(mb_strtolower((string) $row->nomor_rekening),$needle)
                    || str_contains(mb_strtolower((string) $row->pemilik_akun_bank),$needle);
            }

            return true;
        })->values();

        $penarikans = $filtered->map(function ($row) {
            $kode = 'WD-' . str_pad((string) $row->id, 5, '0', STR_PAD_LEFT);

            $statusMeta = match ($row->status) {
                'diajukan'   => ['label' => 'Perlu Diproses', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'diproses'   => ['label' => 'Sedang Diproses', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
                'selesai'    => ['label' => 'Selesai Ditransfer', 'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200'],
                'ditolak'    => ['label' => 'Ditolak (Refund)', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
                'dibatalkan' => ['label' => 'Dibatalkan Owner', 'badge' => 'bg-slate-100 text-slate-500 border-slate-200'],
                default      => ['label' => ucfirst((string) $row->status), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
            };

            $rawPhone = $row->no_whatsapp ?: $row->owner_no_tel;
            $digits   = $rawPhone ? preg_replace('/\D+/', '', $rawPhone) : '';
            if ($digits !== '') {
                if (str_starts_with($digits, '0')) {$digits = '62' . substr($digits, 1); } elseif (!str_starts_with($digits, '62')) {
                    $digits = '62' .$digits;
                }
            }
            $waText = "Halo {$row->nama_usaha}, kami dari Admin RimbaRent mengonfirmasi pengajuan penarikan {$kode} sebesar Rp "
                . number_format((float) $row->jumlah, 0, ',', '.') . '.';

            $buktiPath =$row->bukti_transfer ?? null;
            $buktiUrl  = !empty($buktiPath)
                ? (Str::startsWith($buktiPath, ['http://', 'https://']) ? $buktiPath : asset('storage/' . ltrim($buktiPath, '/')))
                : null;

            return (object) [
                'id'                => (int) $row->id,
                'kode'              => $kode,
                'nama_usaha'        => $row->nama_usaha,
                'rental_saldo'      => (float) $row->rental_saldo,
                'jumlah'            => (float) $row->jumlah,
                'nama_bank'         => $row->nama_bank,
                'pemilik_akun_bank' => $row->pemilik_akun_bank,
                'nomor_rekening'    => $row->nomor_rekening,
                'status'            => $row->status,
                'status_meta'       => $statusMeta,
                'catatan'           => $row->catatan ?? null,
                'catatan_admin'     => $row->catatan_admin ?? null,
                'bukti_url'         => $buktiUrl,
                'wa_url'            => strlen($digits) >= 10 ? 'https://wa.me/' . $digits . '?text=' . rawurlencode($waText) : null,
                'created_fmt'       => Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i'),
                'diproses_fmt'      => !empty($row->diproses_pada)
                    ? Carbon::parse($row->diproses_pada)->locale('id')->translatedFormat('d M Y, H:i')
                    : null,
            ];
        });

        // Badge untuk sidebar Super Admin
        // (Jika di SuperAdminController sudah ada helper counter verifikasi & komplain, tinggal panggil di sini)
        $pendingPenarikan  = $counts['diajukan'];$pendingVerifikasi = 0;
        $pendingKomplain   = 0;

        return view('superadmin.penarikan-index', [
            'penarikans'        => $penarikans,
            'counts'            => $counts,
            'totalDiajukan'     => $totalDiajukan,
            'totalDiproses'     => $totalDiproses,
            'totalDicairkan'    => $totalDicairkan,
            'status'            => $status,
            'q'                 => $q,
            'pendingPenarikan'  => $pendingPenarikan,
            'pendingVerifikasi' => $pendingVerifikasi,
            'pendingKomplain'   => $pendingKomplain,
        ]);
    }

    public function payments(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Payments::query()->latest();

        if ($status !== '') {
            $query->where('transaction_status', $status);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_id', 'like', '%' . $q . '%')
                    ->orWhere('payment_type', 'like', '%' . $q . '%')
                    ->orWhere('transaction_status', 'like', '%' . $q . '%');
            });
        }

        $payments        = $query->paginate(15)->withQueryString();
        $totalSettlement = Payments::whereIn('transaction_status', ['settlement', 'capture'])->sum('gross_amount');
        $countAll        = Payments::count();
        $countSettlement = Payments::whereIn('transaction_status', ['settlement', 'capture'])->count();
        $countPending    = Payments::where('transaction_status', 'pending')->count();
        $countFailed     = Payments::whereIn('transaction_status', ['expire', 'cancel', 'deny', 'failure'])->count();

        $pendingVerifikasi = Rental::where('status', 'non-aktif')->count();

        return view('superAdmin.payments.index', compact(
            'payments',
            'totalSettlement',
            'countAll',
            'countSettlement',
            'countPending',
            'countFailed',
            'q',
            'status',
            'pendingVerifikasi'
        ));
    }

    public function transaksi(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $tab    = trim((string) $request->query('tab', 'transaksi'));

        $trxQuery = Transaksi::query()->latest();
        if ($status !== '' && $tab === 'transaksi') {
            $trxQuery->where('status', $status);
        }
        if ($q !== '' && $tab === 'transaksi') {
            $trxQuery->where(function ($sub) use ($q) {
                $sub->where('kode_transaksi', 'like', '%' . $q . '%')
                    ->orWhere('status', 'like', '%' . $q . '%');
            });
        }
        $transaksis = $trxQuery->paginate(15, ['*'], 'trx_page')->withQueryString();

        $dendas = collect();
        $totalDenda = 0;
        if (Schema::hasTable('dendas')) {
            $dendaQuery = DB::table('dendas')->orderByDesc('created_at');
            $dendas = $dendaQuery->limit(50)->get();
            if (Schema::hasColumn('dendas', 'nominal')) {
                $totalDenda = DB::table('dendas')->sum('nominal');
            } elseif (Schema::hasColumn('dendas', 'jumlah')) {
                $totalDenda = DB::table('dendas')->sum('jumlah');
            }
        }

        $countTrx     = Transaksi::count();
        $countSelesai = Transaksi::where('status', 'selesai')->count();
        $countDenda   = Schema::hasTable('dendas') ? DB::table('dendas')->count() : 0;

        $pendingVerifikasi = Rental::where('status', 'non-aktif')->count();

        return view('superAdmin.transaksi.index', compact(
            'transaksis',
            'dendas',
            'totalDenda',
            'countTrx',
            'countSelesai',
            'countDenda',
            'q',
            'status',
            'tab',
            'pendingVerifikasi'
        ));
    }
}
