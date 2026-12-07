<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rental & Mitra — RimbaRent</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F6F5ED] text-slate-800 font-['Plus_Jakarta_Sans'] antialiased">

    <div class="min-h-screen flex">
        <!-- Sidebar Super Admin -->
        <aside class="w-64 bg-[#143D29] text-white flex flex-col justify-between shrink-0">
            <div class="p-6 space-y-8">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#D96B43] flex items-center justify-center font-extrabold text-white text-base">
                        R
                    </div>
                    <div>
                        <p class="font-extrabold text-base leading-none">RimbaRent</p>
                        <p class="text-[10px] tracking-wider uppercase text-emerald-200/70 mt-1">Super Admin Portal</p>
                    </div>
                </div>

                <!-- Menu Utama -->
                <nav class="space-y-1.5 text-xs font-bold">
                    <p class="px-3 text-[10px] font-extrabold tracking-wider uppercase text-emerald-200/50 mb-2">Menu Utama</p>
                    <a href="{{ url('/halaman/utama/superAdmin') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('superadmin.pengguna') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Pengguna</span>
                    </a>
                    <a href="{{ route('superadmin.data.rental') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/15 text-white shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        <span>Data Rental</span>
                    </a>
                    <a href="{{ route('superadmin.paket') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Paket &amp; Langganan</span>
                    </a>
                    <a href="{{ route('superadmin.verifikasi') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Verifikasi Mitra</span>
                    </a>
                    <a href="{{ route('superadmin.laporan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('superadmin.audit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Audit Log</span>
                    </a>
                    <a href="{{ route('superadmin.pengaturan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
                        <span>Pengaturan Sistem</span>
                    </a>
                </nav>
            </div>

            <!-- Logout -->
            <div class="p-6">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-extrabold text-amber-200 flex items-center justify-center gap-2 cursor-pointer transition">
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-8 space-y-6 overflow-x-hidden">
            <!-- Header Top -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Data Rental &amp; Mitra</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola persetujuan pendaftaran mitra baru, inventaris unit, dan status operasional toko</p>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ route('superadmin.data.rental') }}" method="GET" class="relative">
                        <input type="hidden" name="status" value="{{ request('status', 'Semua') }}">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari mitra atau lokasi..."
                               class="w-64 h-10 pl-4 pr-4 rounded-full bg-white border border-slate-200/80 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                    </form>
                    <div class="flex items-center gap-2.5 pl-2">
                        <div class="w-9 h-9 rounded-full bg-[#143D29] text-white flex items-center justify-center text-xs font-extrabold">
                            SA
                        </div>
                        <div class="text-xs leading-tight">
                            <p class="font-extrabold text-slate-900">Super Admin</p>
                            <p class="text-[11px] text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi Berhasil -->
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
                    <span>✅ {{ session('success') }}</span>
                </div>
            @endif

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Mitra Aktif (Di-ACC)</p>
                    <p class="text-3xl font-extrabold text-[#0D8A4E] mt-2">{{ $totalAktif }}</p>
                    <p class="text-xs font-semibold text-[#0D8A4E] mt-2">Tayang di katalog pengunjung</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Pending (Menunggu)</p>
                    <p class="text-3xl font-extrabold text-[#D97706] mt-2">{{ $totalPending }}</p>
                    <p class="text-xs font-semibold text-[#D97706] mt-2">Perlu ditinjau &amp; diverifikasi</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Pendaftaran Ditolak</p>
                    <p class="text-3xl font-extrabold text-slate-700 mt-2">{{ $totalDitolak }}</p>
                    <p class="text-xs font-medium text-slate-400 mt-2">Dokumen / syarat tidak valid</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Mitra Diblokir</p>
                    <p class="text-3xl font-extrabold text-rose-600 mt-2">{{ $totalBlokir }}</p>
                    <p class="text-xs font-semibold text-rose-500 mt-2">Akses toko dibekukan</p>
                </div>
            </div>

            <!-- Tabel Data Mitra & Inventaris -->
            <div class="bg-white rounded-3xl border border-slate-200/70 shadow-2xs overflow-hidden">
                <!-- Header Tabel & Filter Tabs -->
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Data Mitra &amp; Inventaris Alat</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Periksa berkas pendaftaran dan ubah status mitra secara langsung</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Tab Filter Status -->
                        @php $activeStatus = request('status', 'Semua'); @endphp
                        <div class="inline-flex items-center bg-[#F6F5ED] p-1 rounded-2xl text-xs font-bold">
                            @foreach(['Semua', 'ACC (Aktif)', 'Pending', 'Ditolak', 'Diblokir'] as $tab)
                                <a href="{{ route('superadmin.data.rental', ['status' => $tab, 'search' => request('search')]) }}"
                                   class="px-3.5 py-1.5 rounded-xl transition {{ $activeStatus === $tab ? 'bg-[#143D29] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                    {{ $tab === 'ACC (Aktif)' ? 'ACC (Aktif)' : ($tab === 'Diblokir' ? 'Blokir' : $tab) }}
                                </a>
                            @endforeach
                        </div>

                        <!-- Pencarian Dalam Tabel -->
                        <form action="{{ route('superadmin.data.rental') }}" method="GET">
                            <input type="hidden" name="status" value="{{ $activeStatus }}">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari nama mitra atau kota..."
                                   class="h-9 px-4 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                        </form>
                    </div>
                </div>

                <!-- Isi Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Nama Mitra Rental</th>
                                <th class="px-6 py-4">Kota &amp; Lokasi</th>
                                <th class="px-6 py-4">Kontak &amp; Bergabung</th>
                                <th class="px-6 py-4">Status Saat Ini</th>
                                <th class="px-6 py-4 text-right">Aksi Kontrol Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($rentals as $rental)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <!-- Nama Mitra -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3.5">
                                            <div class="w-10 h-10 rounded-full bg-[#143D29] text-white flex items-center justify-center font-extrabold text-xs uppercase shrink-0">
                                                {{ strtoupper(substr($rental->nama_usaha, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900 text-sm">{{ $rental->nama_usaha }}</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">
                                                    ID: MTR-{{ str_pad($rental->id, 4, '0', STR_PAD_LEFT) }} • Pemilik: {{ $rental->owner->nama_lengkap ?? $rental->owner->name ?? $rental->email }}
                                                </p>
                                                @if($rental->alasan && in_array($rental->status, ['Ditolak', 'Diblokir']))
                                                    <p class="text-[11px] font-bold text-rose-500 mt-0.5">
                                                        Alasan: {{ $rental->alasan }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Lokasi -->
                                    <td class="px-6 py-4 font-semibold text-slate-700">
                                        {{ $rental->alamat_usaha ?? '-' }}
                                    </td>

                                    <!-- Kontak & Tanggal Bergabung -->
                                    <td class="px-6 py-4">
                                        <p class="font-extrabold text-slate-800">{{ $rental->no_tel ?? '-' }}</p>
                                        <p class="text-[11px] text-slate-400">
                                            Gabung: {{ $rental->tanggal_bergabung ?? $rental->created_at?->format('d M Y') }}
                                        </p>
                                    </td>

                                    <!-- Badge Status -->
                                    <td class="px-6 py-4">
                                        @if($rental->status === 'ACC (Aktif)')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#0D8A4E] font-extrabold text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#0D8A4E]"></span> ACC (Aktif)
                                            </span>
                                        @elseif($rental->status === 'Pending')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-[#D97706] font-extrabold text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#D97706]"></span> Pending
                                            </span>
                                        @elseif($rental->status === 'Ditolak')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-extrabold text-[11px]">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-600 font-extrabold text-[11px]">
                                                Diblokir
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tombol Kontrol Status + Detail Berkas -->
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <!-- Tombol Lihat Detail & Berkas -->
                                            <button type="button"
                                                onclick="bukaModalDetail({
                                                    id: '{{ $rental->id }}',
                                                    nama_usaha: @js($rental->nama_usaha),
                                                    alamat_usaha: @js($rental->alamat_usaha ?? '-'),
                                                    no_tel: @js($rental->no_tel ?? '-'),
                                                    email_usaha: @js($rental->email ?? '-'),
                                                    logo: '{{ $rental->logo ? asset('storage/' . $rental->logo) : '' }}',
                                                    nama_owner: @js($rental->owner->nama_lengkap ?? $rental->owner->name ?? '-'),
                                                    nik_owner: @js($rental->owner->nik ?? '-'),
                                                    no_hp_owner: @js($rental->owner->no_hp ?? $rental->owner->no_telp ?? '-'),
                                                    foto_ktp: '{{ !empty($rental->owner?->foto_ktp) ? asset('storage/' . $rental->owner->foto_ktp) : '' }}',
                                                    foto_profil: '{{ !empty($rental->owner?->foto_profil) ? asset('storage/' . $rental->owner->foto_profil) : '' }}',
                                                    status: '{{ $rental->status }}'
                                                })"
                                                class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer transition">
                                                Detail Berkas
                                            </button>

                                            @if($rental->status === 'Pending')
                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ACC (Aktif)">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white font-extrabold cursor-pointer transition">
                                                        ✓ ACC
                                                    </button>
                                                </form>

                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST"
                                                      onsubmit="let r = prompt('Masukkan alasan penolakan mitra:'); if(!r) return false; this.alasan.value = r;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Ditolak">
                                                    <input type="hidden" name="alasan" value="">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold cursor-pointer transition">
                                                        ✕ Tolak
                                                    </button>
                                                </form>

                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST"
                                                      onsubmit="let r = prompt('Masukkan alasan pemblokiran mitra:'); if(!r) return false; this.alasan.value = r;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Diblokir">
                                                    <input type="hidden" name="alasan" value="">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold cursor-pointer transition">
                                                        Blokir
                                                    </button>
                                                </form>

                                            @elseif($rental->status === 'ACC (Aktif)')
                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Pending">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold cursor-pointer transition">
                                                        Set Pending
                                                    </button>
                                                </form>

                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST"
                                                      onsubmit="let r = prompt('Masukkan alasan pemblokiran mitra:'); if(!r) return false; this.alasan.value = r;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Diblokir">
                                                    <input type="hidden" name="alasan" value="">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold cursor-pointer transition">
                                                        Blokir
                                                    </button>
                                                </form>

                                            @elseif($rental->status === 'Ditolak')
                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ACC (Aktif)">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white font-extrabold cursor-pointer transition">
                                                        ✓ ACC Ulang
                                                    </button>
                                                </form>

                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Pending">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold cursor-pointer transition">
                                                        Pending
                                                    </button>
                                                </form>

                                            @else
                                                <form action="{{ route('superadmin.mitra.status', $rental->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ACC (Aktif)">
                                                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white font-extrabold cursor-pointer transition">
                                                        Buka Blokir (ACC)
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        Belum ada data mitra rental yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                    <span>Menampilkan {{ $rentals->count() }} dari {{ $rentals->total() }} data mitra terdaftar</span>
                    <div>
                        {{ $rentals->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Detail & Verifikasi Berkas Mitra -->
    <div id="modalDetailMitra" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col">
            <!-- Header Modal -->
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <div>
                    <h3 id="md_nama_usaha" class="text-base font-extrabold">Detail Berkas Mitra</h3>
                    <p id="md_status_badge" class="text-[11px] text-emerald-200 mt-0.5">Status: Pending</p>
                </div>
                <button type="button" onclick="tutupModalDetail()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white font-bold cursor-pointer">
                    ✕
                </button>
            </div>

            <!-- Isi Scrollable -->
            <div class="p-6 overflow-y-auto space-y-6 text-xs">
                <!-- Informasi Usaha & Owner -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F6F5ED] p-4 rounded-2xl">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Nama Pemilik (Owner)</p>
                        <p id="md_nama_owner" class="font-extrabold text-slate-900 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">NIK / No. HP Owner</p>
                        <p id="md_kontak_owner" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Email &amp; Telepon Usaha</p>
                        <p id="md_kontak_usaha" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Alamat Usaha</p>
                        <p id="md_alamat_usaha" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                </div>

                <!-- Preview Berkas Foto -->
                <div>
                    <p class="text-xs font-extrabold text-slate-900 mb-3">Lampiran Berkas Pendaftaran</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Foto KTP -->
                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Foto KTP Owner</p>
                            <img id="md_img_ktp" src="" alt="Foto KTP" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_ktp" class="py-12 text-[11px] text-slate-400">Tidak ada file KTP</p>
                        </div>

                        <!-- Foto Profil Owner -->
                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Foto Profil Owner</p>
                            <img id="md_img_profil" src="" alt="Foto Profil" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_profil" class="py-12 text-[11px] text-slate-400">Tidak ada foto profil</p>
                        </div>

                        <!-- Logo Usaha -->
                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Logo Usaha Rental</p>
                            <img id="md_img_logo" src="" alt="Logo Usaha" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_logo" class="py-12 text-[11px] text-slate-400">Tidak ada logo usaha</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Aksi Langsung dari Modal -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3">
                <button type="button" onclick="tutupModalDetail()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                    Tutup
                </button>

                <div class="flex items-center gap-2">
                    <form id="formModalTolak" action="" method="POST"
                          onsubmit="let r = prompt('Masukkan alasan penolakan berkas:'); if(!r) return false; this.alasan.value = r;">
                        @csrf
                        <input type="hidden" name="status" value="Ditolak">
                        <input type="hidden" name="alasan" value="">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-extrabold cursor-pointer">
                            ✕ Tolak Berkas
                        </button>
                    </form>

                    <form id="formModalAcc" action="" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="ACC (Aktif)">
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white text-xs font-extrabold cursor-pointer">
                            ✓ Setujui &amp; ACC Mitra
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setPreviewImg(imgId, emptyId, url) {
            const img = document.getElementById(imgId);
            const empty = document.getElementById(emptyId);
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                empty.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                empty.classList.remove('hidden');
            }
        }

        function bukaModalDetail(data) {
            document.getElementById('md_nama_usaha').textContent = data.nama_usaha;
            document.getElementById('md_status_badge').textContent = 'Status saat ini: ' + data.status;
            document.getElementById('md_nama_owner').textContent = data.nama_owner;
            document.getElementById('md_kontak_owner').textContent = data.nik_owner + ' • ' + data.no_hp_owner;
            document.getElementById('md_kontak_usaha').textContent = data.email_usaha + ' • ' + data.no_tel;
            document.getElementById('md_alamat_usaha').textContent = data.alamat_usaha;

            setPreviewImg('md_img_ktp', 'md_no_ktp', data.foto_ktp);
            setPreviewImg('md_img_profil', 'md_no_profil', data.foto_profil);
            setPreviewImg('md_img_logo', 'md_no_logo', data.logo);

            const actionUrl = `/halaman/superAdmin/data-rental/${data.id}/status`;
            document.getElementById('formModalAcc').action = actionUrl;
            document.getElementById('formModalTolak').action = actionUrl;

            const modal = document.getElementById('modalDetailMitra');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalDetail() {
            const modal = document.getElementById('modalDetailMitra');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>