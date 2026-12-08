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
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#D96B43] flex items-center justify-center font-extrabold text-white text-base">
                        R
                    </div>
                    <div>
                        <p class="font-extrabold text-base leading-none">RimbaRent</p>
                        <p class="text-[10px] tracking-wider uppercase text-emerald-200/70 mt-1">Super Admin Portal</p>
                    </div>
                </div>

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
                               class="w-60 h-10 pl-4 pr-4 rounded-full bg-white border border-slate-200/80 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                    </form>

                    <button type="button" onclick="bukaModalTambahRental()"
                            class="px-4 py-2.5 rounded-xl bg-[#143D29] hover:bg-[#0F2F20] text-white text-xs font-extrabold cursor-pointer transition">
                        + Tambah Rental
                    </button>

                    <div class="flex items-center gap-2.5 pl-2">
                        <div class="w-9 h-9 rounded-full bg-[#143D29] text-white flex items-center justify-center text-xs font-extrabold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'SA', 0, 2)) }}
                        </div>
                        <div class="text-xs leading-tight">
                            <p class="font-extrabold text-slate-900">{{ auth()->user()->name ?? 'Super Admin' }}</p>
                            <p class="text-[11px] text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi -->
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                    ⚠️ {{ $errors->first() }}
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
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Data Mitra &amp; Inventaris Alat</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Periksa berkas pendaftaran dan ubah status mitra secara langsung</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @php $activeStatus = request('status', 'Semua'); @endphp
                        <div class="inline-flex items-center bg-[#F6F5ED] p-1 rounded-2xl text-xs font-bold">
                            @foreach(['Semua', 'ACC (Aktif)', 'Pending', 'Ditolak', 'Diblokir'] as $tab)
                                <a href="{{ route('superadmin.data.rental', ['status' => $tab, 'search' => request('search')]) }}"
                                   class="px-3.5 py-1.5 rounded-xl transition {{ $activeStatus === $tab ? 'bg-[#143D29] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                    {{ $tab === 'ACC (Aktif)' ? 'ACC (Aktif)' : ($tab === 'Diblokir' ? 'Blokir' : $tab) }}
                                </a>
                            @endforeach
                        </div>

                        <form action="{{ route('superadmin.data.rental') }}" method="GET">
                            <input type="hidden" name="status" value="{{ $activeStatus }}">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari nama mitra atau kota..."
                                   class="h-9 px-4 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                        </form>
                    </div>
                </div>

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
                                @php
                                    $jkRaw = strtolower((string) ($rental->owner->jenis_kelamin ?? ''));
                                    $jkLabel = in_array($jkRaw, ['l', 'pria', 'laki-laki']) ? 'Laki-laki' : (in_array($jkRaw, ['p', 'wanita', 'perempuan']) ? 'Perempuan' : '-');
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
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

                                    <td class="px-6 py-4 font-semibold text-slate-700">
                                        {{ $rental->alamat_usaha ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-extrabold text-slate-800">{{ $rental->no_tel ?? '-' }}</p>
                                        <p class="text-[11px] text-slate-400">
                                            Gabung: {{ $rental->tanggal_bergabung ?? $rental->created_at?->format('d M Y') }}
                                        </p>
                                    </td>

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

                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <button type="button"
                                                onclick="bukaModalDetail({
                                                    id: '{{ $rental->id }}',
                                                    nama_usaha: @js($rental->nama_usaha),
                                                    alamat_usaha: @js($rental->alamat_usaha ?? '-'),
                                                    no_tel: @js($rental->no_tel ?? '-'),
                                                    email_usaha: @js($rental->email ?? '-'),
                                                    tanggal_bergabung: @js($rental->tanggal_bergabung ?? $rental->created_at?->format('d M Y') ?? '-'),
                                                    alasan: @js($rental->alasan ?? ''),
                                                    logo: '{{ $rental->logo ? asset('storage/' . $rental->logo) : '' }}',
                                                    nama_owner: @js($rental->owner->nama_lengkap ?? $rental->owner->name ?? '-'),
                                                    kode_owner: @js($rental->owner->kode_owner ?? '-'),
                                                    email_owner: @js($rental->owner->email ?? '-'),
                                                    no_hp_owner: @js($rental->owner->no_tel ?? '-'),
                                                    tempat_lahir: @js($rental->owner->tempat_lahir ?? '-'),
                                                    tanggal_lahir: @js($rental->owner->tanggal_lahir ?? '-'),
                                                    jenis_kelamin: @js($jkLabel),
                                                    jenis_identitas: @js(strtoupper($rental->owner->jenis_identitas ?? 'KTP')),
                                                    alamat_owner: @js($rental->owner->alamat ?? '-'),
                                                    province: @js($rental->owner->province ?? '-'),
                                                    regency: @js($rental->owner->regency ?? '-'),
                                                    district: @js($rental->owner->district ?? '-'),
                                                    village: @js($rental->owner->village ?? '-'),
                                                    kode_pos: @js($rental->owner->kode_pos ?? '-'),
                                                    foto_ktp: '{{ !empty($rental->owner?->foto_identitas) ? asset('storage/' . $rental->owner->foto_identitas) : '' }}',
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

    <!-- Modal Tambah Mitra Rental Baru -->
    <div id="modalTambahRental" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold">Tambah Mitra Rental Baru</h3>
                    <p class="text-[11px] text-emerald-200">Akun login Owner &amp; profil toko rental akan dibuat sekaligus</p>
                </div>
                <button type="button" onclick="tutupModalTambahRental()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white font-bold cursor-pointer">
                    ✕
                </button>
            </div>

            <form action="{{ route('superadmin.data.rental.store') }}" method="POST" enctype="multipart/form-data" class="p-6 overflow-y-auto space-y-4 text-xs">
                @csrf
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#143D29]">1. Data Akun &amp; Identitas Pemilik (Owner)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Nama Lengkap Owner *</label>
                        <input type="text" name="nama_lengkap" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                        <input type="text" name="no_tel" required placeholder="08..." class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Email Login Owner *</label>
                        <input type="email" name="email" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Password Login *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Tempat Lahir *</label>
                        <input type="text" name="tempat_lahir" required placeholder="Contoh: Bandung" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Tanggal Lahir *</label>
                        <input type="date" name="tanggal_lahir" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" required class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Kode Pos *</label>
                        <input type="text" name="kode_pos" required placeholder="40111" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Provinsi *</label>
                        <input type="text" name="province" required placeholder="Jawa Barat" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Kota / Kabupaten *</label>
                        <input type="text" name="regency" required placeholder="Kota Bandung" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Kecamatan *</label>
                        <input type="text" name="district" required placeholder="Sukajadi" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Kelurahan / Desa *</label>
                        <input type="text" name="village" required placeholder="Pasteur" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Alamat Domisili Owner *</label>
                    <input type="text" name="alamat" required placeholder="Alamat lengkap pemilik" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Foto Profil Owner <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input type="file" name="foto_profil" accept="image/png,image/jpeg" class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-[#F6F5ED] file:text-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Foto KTP Owner <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input type="file" name="foto_identitas" accept="image/png,image/jpeg" class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-[#F6F5ED] file:text-[#143D29]">
                    </div>
                </div>

                <hr class="border-slate-100">

                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#143D29]">2. Profil Usaha Rental</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Nama Usaha Rental *</label>
                        <input type="text" name="nama_usaha" required placeholder="Contoh: Rimba Camp Bandung" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">No. Telepon Usaha *</label>
                        <input type="text" name="no_tel_usaha" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Email Usaha *</label>
                        <input type="email" name="email_usaha" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Status Awal *</label>
                        <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white font-bold">
                            <option value="ACC (Aktif)">ACC (Aktif) — Langsung Tayang</option>
                            <option value="Pending">Pending — Menunggu Verifikasi</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Alamat Lengkap Usaha *</label>
                    <input type="text" name="alamat_usaha" required placeholder="Contoh: Jl. Setiabudi No. 45, Kota Bandung" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                </div>

                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Logo Usaha <span class="font-normal text-slate-400">(opsional, JPG/PNG maks. 2MB)</span></label>
                    <input type="file" name="logo" accept="image/png,image/jpeg" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-[#F6F5ED] file:text-[#143D29]">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="tutupModalTambahRental()" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white font-extrabold cursor-pointer">Simpan Mitra Rental</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail & Verifikasi Berkas Mitra Lengkap -->
    <div id="modalDetailMitra" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <div>
                    <h3 id="md_nama_usaha" class="text-base font-extrabold">Detail Berkas Mitra</h3>
                    <p id="md_status_badge" class="text-[11px] text-emerald-200 mt-0.5">Status saat ini: Pending</p>
                </div>
                <button type="button" onclick="tutupModalDetail()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white font-bold cursor-pointer">
                    ✕
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-6 text-xs">
                <!-- Alert Alasan Penolakan / Blokir jika ada -->
                <div id="md_alasan_box" class="hidden p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 font-bold">
                    Alasan Status: <span id="md_alasan_text">-</span>
                </div>

                <!-- Bagian 1: Identitas Lengkap Pemilik (Owner) -->
                <div class="space-y-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#143D29]">1. Data Lengkap Pemilik (Owner)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#F6F5ED] p-4 rounded-2xl">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Nama Lengkap Owner</p>
                            <p id="md_nama_owner" class="font-extrabold text-slate-900 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Kode Owner &amp; Identitas</p>
                            <p id="md_kode_owner" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Jenis Kelamin</p>
                            <p id="md_jenis_kelamin" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Email Login Owner</p>
                            <p id="md_email_owner" class="font-bold text-slate-800 mt-0.5 break-all">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">No. HP / WhatsApp Owner</p>
                            <p id="md_no_hp_owner" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Tempat, Tanggal Lahir</p>
                            <p id="md_ttl_owner" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Provinsi</p>
                            <p id="md_province" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Kota / Kabupaten</p>
                            <p id="md_regency" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Kecamatan &amp; Kelurahan</p>
                            <p id="md_district_village" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Alamat Domisili Owner</p>
                            <p id="md_alamat_owner" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Kode Pos</p>
                            <p id="md_kode_pos" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Profil Usaha Rental -->
                <div class="space-y-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#143D29]">2. Profil Usaha Rental</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#F6F5ED] p-4 rounded-2xl">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Nama Usaha Rental</p>
                            <p id="md_nama_usaha_box" class="font-extrabold text-slate-900 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Email Usaha</p>
                            <p id="md_email_usaha" class="font-bold text-slate-800 mt-0.5 break-all">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">No. Telepon Usaha</p>
                            <p id="md_no_tel_usaha" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Alamat Lengkap Usaha</p>
                            <p id="md_alamat_usaha" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase text-slate-400">Tanggal Bergabung</p>
                            <p id="md_tanggal_bergabung" class="font-bold text-slate-800 mt-0.5">-</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Lampiran Berkas & Foto -->
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#143D29] mb-3">3. Lampiran Berkas Pendaftaran</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Foto KTP Owner</p>
                            <img id="md_img_ktp" src="" alt="Foto KTP" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_ktp" class="py-12 text-[11px] text-slate-400">Tidak ada file KTP</p>
                        </div>

                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Foto Profil Owner</p>
                            <img id="md_img_profil" src="" alt="Foto Profil" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_profil" class="py-12 text-[11px] text-slate-400">Tidak ada foto profil</p>
                        </div>

                        <div class="border border-slate-200 rounded-2xl p-3 text-center">
                            <p class="text-[11px] font-extrabold text-slate-700 mb-2">Logo Usaha Rental</p>
                            <img id="md_img_logo" src="" alt="Logo Usaha" class="w-full h-36 object-cover rounded-xl bg-slate-100 hidden">
                            <p id="md_no_logo" class="py-12 text-[11px] text-slate-400">Tidak ada logo usaha</p>
                        </div>
                    </div>
                </div>
            </div>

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
        function bukaModalTambahRental() {
            const modal = document.getElementById('modalTambahRental');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalTambahRental() {
            const modal = document.getElementById('modalTambahRental');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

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

            // Alasan penolakan/blokir
            const alasanBox = document.getElementById('md_alasan_box');
            if (data.alasan) {
                document.getElementById('md_alasan_text').textContent = data.alasan;
                alasanBox.classList.remove('hidden');
            } else {
                alasanBox.classList.add('hidden');
            }

            // Data Owner Lengkap
            document.getElementById('md_nama_owner').textContent = data.nama_owner;
            document.getElementById('md_kode_owner').textContent = data.kode_owner + ' (' + data.jenis_identitas + ')';
            document.getElementById('md_jenis_kelamin').textContent = data.jenis_kelamin;
            document.getElementById('md_email_owner').textContent = data.email_owner;
            document.getElementById('md_no_hp_owner').textContent = data.no_hp_owner;
            document.getElementById('md_ttl_owner').textContent = data.tempat_lahir + ', ' + data.tanggal_lahir;
            document.getElementById('md_province').textContent = data.province;
            document.getElementById('md_regency').textContent = data.regency;
            document.getElementById('md_district_village').textContent = data.district + ' / ' + data.village;
            document.getElementById('md_alamat_owner').textContent = data.alamat_owner;
            document.getElementById('md_kode_pos').textContent = data.kode_pos;

            // Data Usaha Rental Lengkap
            document.getElementById('md_nama_usaha_box').textContent = data.nama_usaha;
            document.getElementById('md_email_usaha').textContent = data.email_usaha;
            document.getElementById('md_no_tel_usaha').textContent = data.no_tel;
            document.getElementById('md_alamat_usaha').textContent = data.alamat_usaha;
            document.getElementById('md_tanggal_bergabung').textContent = data.tanggal_bergabung;

            // Lampiran Foto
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