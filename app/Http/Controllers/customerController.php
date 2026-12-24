<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengaturanSistem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class customerController extends Controller
{
    public function index()
    {
        // 1. Ambil pengaturan sistem (dengan fallback aman)
        $pengaturan = Schema::hasTable('pengaturan_sistems')
            ? DB::table('pengaturan_sistems')->pluck('value', 'key')
            : collect();

        $judul   = $pengaturan['nama_aplikasi'] ?? $pengaturan['judul'] ?? $pengaturan['site_name'] ?? 'RimbaRent';
        $tagline = $pengaturan['tagline'] ?? $pengaturan['slogan'] ?? 'Sewa Alat Outdoor & Camping Terdekat Tanpa Ribet';
        $logo    = $pengaturan['logo'] ?? $pengaturan['logo_aplikasi'] ?? $pengaturan['site_logo'] ?? null;

        // 2. Ambil kategori aktif sesuai urutan
        $kategorisRaw = DB::table('kategoris')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('nama_kategori')
            ->get(['id', 'nama_kategori', 'slug', 'ikon', 'warna', 'gambar']);

        $kategoriMap = $kategorisRaw->keyBy('id');

        // 3. Ambil mitra rental yang status moderasinya aktif
        $rentalsRaw = DB::table('rentals')
            ->where('status', 'aktif')
            ->orderByDesc('is_buka')
            ->orderByDesc('created_at')
            ->get([
                'id',
                'kode_rental',
                'nama_usaha',
                'deskripsi',
                'province',
                'regency',
                'district',
                'lintang',
                'bujur',
                'is_buka',
                'catatan_tutup',
                'jam_buka',
                'jam_tutup',
                'syarat_jaminan',
                'logo',
                'created_at',
            ]);

        $rentalIds = $rentalsRaw->pluck('id');

        // 4. Ambil produk aktif milik mitra-mitra tersebut sekaligus (anti N+1)
        $produksByRental = $rentalIds->isNotEmpty()
            ? DB::table('produks')
                ->whereIn('rental_id', $rentalIds)
                ->where('status', 'aktif')
                ->get(['id', 'rental_id', 'kategori_id', 'nama_produk', 'harga', 'stok', 'paket'])
                ->groupBy('rental_id')
            : collect();

        // 4b. Ambil ringkasan rating & jumlah ulasan per mitra sekaligus (anti N+1)
        $ulasanByRental = ($rentalIds->isNotEmpty() && Schema::hasTable('ulasan'))
            ? DB::table('ulasan')
                ->whereIn('rental_id', $rentalIds)
                ->selectRaw('rental_id, ROUND(AVG(rating), 1) as rating_avg, COUNT(*) as ulasan_count')
                ->groupBy('rental_id')
                ->get()
                ->keyBy('rental_id')
            : collect();

        $bannerThemes = [
            'from-[#143122] to-[#26563B]',
            'from-[#183927] to-[#2C6143]',
            'from-[#1B3E2B] to-[#306A4A]',
            'from-[#163524] to-[#28593E]',
        ];

        $kategoriMitraCount = [];
        $totalProdukAktif   = 0;
        $totalMitraPaket    = 0;

        // 5. Bentuk payload mitra untuk frontend
        $mitraData = $rentalsRaw->values()->map(function ($r, $idx) use (
            $produksByRental,
            $ulasanByRental,
            $kategoriMap,
            $bannerThemes,
            &$kategoriMitraCount,
            &$totalProdukAktif,
            &$totalMitraPaket
        ) {
            $produkList   = $produksByRental->get($r->id, collect());
            $jumlahProduk = $produkList->count();
            $totalProdukAktif += $jumlahProduk;

            $stokTersedia = (int) $produkList->where('stok', '>', 0)->sum('stok');
            $hargaMulai   = $produkList->where('harga', '>', 0)->min('harga');
            $punyaPaket   = $produkList->contains(fn ($p) => $p->paket === 'ya');
            if ($punyaPaket) {
                $totalMitraPaket++;
            }

            $katIds = $produkList->pluck('kategori_id')
                ->filter(fn ($kid) => $kategoriMap->has($kid))
                ->unique()
                ->values();

            foreach ($katIds as $kid) {
                $kategoriMitraCount[$kid] = ($kategoriMitraCount[$kid] ?? 0) + 1;
            }

            $katNames = $katIds->map(fn ($kid) => $kategoriMap[$kid]->nama_kategori)->values()->all();

            // Rating & jumlah ulasan mitra
            $ulasanMeta  = $ulasanByRental->get($r->id);
            $ratingAvg   = $ulasanMeta ? round((float) $ulasanMeta->rating_avg, 1) : 0.0;
            $ulasanCount = $ulasanMeta ? (int) $ulasanMeta->ulasan_count : 0;

            // Format jam operasional
            $jamBuka  = !empty($r->jam_buka) ? substr((string) $r->jam_buka, 0, 5) : null;
            $jamTutup = !empty($r->jam_tutup) ? substr((string) $r->jam_tutup, 0, 5) : null;
            $is24Jam  = $jamBuka && $jamTutup && (
                $jamBuka === '00:00' && in_array($jamTutup, ['23:59', '24:00', '00:00'], true)
            );
            $jamOperasional = $is24Jam
                ? 'Buka 24 Jam'
                : (($jamBuka && $jamTutup) ? "{$jamBuka} – {$jamTutup}" : null);

            // Validasi koordinat GPS
            $hasCoords = is_numeric($r->lintang)
                && is_numeric($r->bujur)
                && abs((float) $r->lintang) <= 90
                && abs((float) $r->bujur) <= 180;

            // Resolve URL logo
            $logoUrl = null;
            if (!empty($r->logo)) {
                $logoUrl = Str::startsWith($r->logo, ['http://', 'https://'])
                    ? $r->logo
                    : asset('storage/' . ltrim($r->logo, '/'));
            }

            // Inisial 2 huruf sebagai fallback logo
            $words   = preg_split('/\s+/', trim($r->nama_usaha ?? 'MR'));
            $inisial = count($words) >= 2
                ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                : strtoupper(substr($r->nama_usaha ?? 'MR', 0, 2));

            // Keyword pencarian tersembunyi (tidak ditampilkan di kartu)
            $searchWilayah = collect([$r->district, $r->regency, $r->province])->filter()->implode(' ');

            return [
                'id'              => (int) $r->id,
                'kode_rental'     => $r->kode_rental,
                'nama'            => $r->nama_usaha,
                'deskripsi'       => $r->deskripsi ? Str::limit(strip_tags($r->deskripsi), 90) : null,
                'inisial'         => $inisial,
                'logo_url'        => $logoUrl,
                'search_wilayah'  => $searchWilayah,
                'has_coords'      => $hasCoords,
                'lat'             => $hasCoords ? (float) $r->lintang : null,
                'lng'             => $hasCoords ? (float) $r->bujur : null,
                'is_buka'         => (bool) ($r->is_buka ?? true),
                'catatan_tutup'   => $r->catatan_tutup,
                'jam_operasional' => $jamOperasional,
                'buka_24_jam'     => $is24Jam,
                'syarat_jaminan'  => $r->syarat_jaminan,
                'harga_mulai'     => $hargaMulai !== null ? (int) $hargaMulai : null,
                'jumlah_produk'   => $jumlahProduk,
                'stok_tersedia'   => $stokTersedia,
                'punya_paket'     => $punyaPaket,
                'rating_avg'      => $ratingAvg,
                'ulasan_count'    => $ulasanCount,
                'kategori_ids'    => $katIds->map(fn ($id) => (int) $id)->all(),
                'kategori_names'  => $katNames,
                'produk_keywords' => $produkList->pluck('nama_produk')->take(25)->implode(' '),
                'created_ts'      => $r->created_at ? strtotime($r->created_at) : 0,
                'banner_theme'    => $bannerThemes[$idx % count($bannerThemes)],
                'katalog_url'     => url('/mitra/' . $r->id . '/katalog'),
            ];
        })->values();

        // 6. Data kategori beserta jumlah mitra
        $kategoris = $kategorisRaw->map(function ($k) use ($kategoriMitraCount) {
            return [
                'id'            => (int) $k->id,
                'nama_kategori' => $k->nama_kategori,
                'slug'          => $k->slug,
                'ikon'          => $k->ikon ?: 'tent',
                'warna'         => $k->warna ?: 'emerald',
                'gambar_url'    => !empty($k->gambar)
                    ? (Str::startsWith($k->gambar, ['http://', 'https://']) ? $k->gambar : asset('storage/' . ltrim($k->gambar, '/')))
                    : null,
                'jumlah_mitra'  => $kategoriMitraCount[$k->id] ?? 0,
            ];
        })->values();

        // 7. Hitung isi keranjang dari database jika login
        $cartCount = 0;
        if (Auth::check() && Schema::hasTable('keranjang')) {
            if (Schema::hasTable('customers')) {
                $customerId = DB::table('customers')->where('user_id', Auth::id())->value('id');
                if ($customerId) {$cartCount = (int) DB::table('keranjang')
                        ->where('customer_id', $customerId)
                        ->sum('jumlah');
                }
            } else {
                $cartCount = (int) DB::table('keranjang')
                    ->where('customer_id', Auth::id())
                    ->sum('jumlah');
            }
        }

        $stats = [
            'total_mitra'    => $mitraData->count(),
            'total_produk'   => $totalProdukAktif,
            'total_kategori' => $kategoris->count(),
            'total_paket'    => $totalMitraPaket,
        ];

        return view('pengunjung.index', compact(
            'judul',
            'tagline',
            'logo',
            'mitraData',
            'kategoris',
            'cartCount',
            'stats'
        ));
    }
}
