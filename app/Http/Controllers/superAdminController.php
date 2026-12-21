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

class superAdminController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $jumlahUser = User::count();
    $jumlahRental = Rental::count();
    $jumlahTransaksi = Transaksi::count();

    $hargaTransaksi = Transaksi::where('status', 'selesai')->get();
    $totalTransaksiLayanan = $hargaTransaksi->sum('layanan');
    $totalTransaksikomisi = $hargaTransaksi->sum('total_komisi');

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
}


    public function pengguna()
    {
        $users = User::orderByDesc('id')->paginate(10);
        $totalPengguna = User::count();
        $penggunaAktif = User::where('status', 'Aktif')->count();
        $nonAktif      = User::where('status', 'Non-Aktif')->count();
        $blokir        = User::where('status', 'Blokir')->count();

        return view('superAdmin.pengguna.pengguna', compact(
            'users',
            'totalPengguna',
            'penggunaAktif',
            'nonAktif',
            'blokir'
        ));
    }

    public function dataRental()
    {
        return view('superAdmin.data rental.data-rental');
    }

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

    public function tambahPaket()
    {
        return view('superAdmin.paket & langganan.tambah-paket');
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

    public function editPaket($id)
    {
        $paket = PaketLangganan::findOrFail($id);

        return view('superAdmin.paket & langganan.edit-paket', compact('paket'));
    }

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

    public function pengaturanSistem()
    {
        return view('superAdmin.pengaturan sistem.pengaturan-sistem');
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
}
