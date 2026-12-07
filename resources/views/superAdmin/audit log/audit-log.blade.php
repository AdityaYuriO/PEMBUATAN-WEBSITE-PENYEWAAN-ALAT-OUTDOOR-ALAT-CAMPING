<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log Aktivitas Sistem — RimbaRent</title>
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
                    <a href="{{ route('superadmin.data.rental') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 transition">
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
                    <a href="{{ route('superadmin.audit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/15 text-white shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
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
                    <h1 class="text-2xl font-extrabold text-slate-900">Audit Log Aktivitas Sistem</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau seluruh rekam jejak aktivitas administratif dan keamanan platform</p>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ route('superadmin.audit') }}" method="GET" class="flex items-center gap-2">
                        @if(request('tanggal'))
                            <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
                        @endif
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari aktivitas..."
                               class="w-64 h-10 pl-4 pr-4 rounded-full bg-white border border-slate-200/80 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                    </form>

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

            <!-- Sub-header & Filter Tanggal -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Riwayat Log Keamanan &amp; Aktivitas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan kronologis tindakan yang dilakukan oleh admin, operator, dan mitra.</p>
                </div>

                <form action="{{ route('superadmin.audit') }}" method="GET" class="flex items-center gap-2">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           onchange="this.form.submit()"
                           class="h-10 px-4 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:border-[#143D29]">
                    @if(request('tanggal') || request('search'))
                        <a href="{{ route('superadmin.audit') }}" class="h-10 px-3.5 rounded-xl bg-slate-200/70 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Tabel Log Aktivitas Terbaru -->
            <div class="bg-white rounded-3xl border border-slate-200/70 shadow-2xs overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-base font-extrabold text-slate-900">Log Aktivitas Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Menampilkan rekaman sistem secara real-time</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Waktu (WIB)</th>
                                <th class="px-6 py-4">Pengguna / Role</th>
                                <th class="px-6 py-4">Aktivitas / Deskripsi</th>
                                <th class="px-6 py-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($logs as $log)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <!-- Waktu -->
                                    <td class="px-6 py-4 text-slate-500 font-medium whitespace-nowrap">
                                        {{ $log->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                    </td>

                                    <!-- Pengguna / Role -->
                                    <td class="px-6 py-4">
                                        <p class="font-extrabold text-slate-900">{{ $log->pengguna }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $log->email ?? '-' }}</p>
                                    </td>

                                    <!-- Aktivitas / Deskripsi -->
                                    <td class="px-6 py-4 font-bold text-slate-800">
                                        {{ $log->aktivitas }}
                                    </td>

                                    <!-- Badge Status -->
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if($log->status === 'Sukses')
                                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-[#0D8A4E] font-extrabold text-[11px]">
                                                Sukses
                                            </span>
                                        @elseif($log->status === 'Peringatan')
                                            <span class="px-3 py-1 rounded-full bg-amber-50 text-[#D97706] font-extrabold text-[11px]">
                                                Peringatan
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 font-extrabold text-[11px]">
                                                Gagal
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        Belum ada riwayat aktivitas sistem yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                    <span>
                        Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }} dari total {{ number_format($logs->total(), 0, ',', '.') }} data log
                    </span>
                    <div>
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>