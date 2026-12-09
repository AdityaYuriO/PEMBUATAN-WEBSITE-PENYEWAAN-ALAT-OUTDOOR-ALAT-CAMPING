<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna — RimbaRent</title>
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
                    <a href="{{ route('superadmin.pengguna') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/15 text-white shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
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
                    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Pengguna</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola akun penyewa, verifikasi identitas e-KTP, dan status akses pengguna</p>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ route('superadmin.pengguna') }}" method="GET">
                        <input type="hidden" name="status" value="{{ request('status', 'Semua') }}">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama, email, atau kota..."
                               class="w-60 h-10 pl-4 pr-4 rounded-full bg-white border border-slate-200/80 text-xs font-medium focus:outline-none focus:border-[#143D29]">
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
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Pengguna</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($totalPengguna, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Pengguna Aktif</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($penggunaAktif, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Non-Aktif</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($nonAktif, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Blokir</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($blokir, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Tabel Data Seluruh Pengguna -->
            <div class="bg-white rounded-3xl border border-slate-200/70 shadow-2xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Data Seluruh Pengguna</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Menampilkan pengguna terdaftar beserta status dokumen dan aktivitas sewa terakhir</p>
                    </div>

                    @php $activeStatus = request('status', 'Semua'); @endphp
                    <div class="inline-flex items-center bg-[#F6F5ED] p-1 rounded-2xl text-xs font-bold">
                        @foreach(['Semua', 'Aktif', 'Non-Aktif', 'Blokir'] as $tab)
                            <a href="{{ route('superadmin.pengguna', ['status' => $tab, 'search' => request('search')]) }}"
                               class="px-3.5 py-1.5 rounded-xl transition {{ $activeStatus === $tab ? 'bg-[#143D29] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                {{ $tab }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Nama Pengguna</th>
                                <th class="px-6 py-4">Kontak &amp; Domisili</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Tanggal Gabung</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($users as $user)
                                @php
                                    $roleLabel = ucfirst($user->role->nama_role ?? $user->role->name ?? 'Customer');
                                    $statusRaw = strtolower(trim((string) ($user->status ?? 'aktif')));
                                    $statusLabel = match($statusRaw) {
                                        'blokir' => 'Blokir',
                                        'non-aktif' => 'Non-Aktif',
                                        default => 'Aktif',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3.5">
                                            <div class="w-10 h-10 rounded-full bg-[#143D29] text-white flex items-center justify-center font-extrabold text-xs uppercase shrink-0">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900 text-sm">{{ $user->name }}</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5">ID: USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-800">{{ $user->email }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $user->domisili ?? '-' }}</p>
                                    </td>

                                    <td class="px-6 py-4 font-extrabold text-slate-800">
                                        {{ $roleLabel }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-slate-600">
                                        {{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($statusRaw === 'aktif')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-[#0D8A4E] font-extrabold text-[11px]">
                                                Aktif
                                            </span>
                                        @elseif($statusRaw === 'non-aktif')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-[#D97706] font-extrabold text-[11px]">
                                                Non-Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-600 font-extrabold text-[11px]">
                                                Blokir
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <!-- Tombol Detail -->
                                            <button type="button"
                                                onclick="bukaModalDetailPengguna({
                                                    id: '{{ $user->id }}',
                                                    kode: 'USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}',
                                                    name: @js($user->name),
                                                    email: @js($user->email),
                                                    no_tel: @js($user->no_tel ?? '-'),
                                                    domisili: @js($user->domisili ?? '-'),
                                                    role: @js($roleLabel),
                                                    status: @js($statusLabel),
                                                    status_raw: @js($statusRaw),
                                                    gabung: @js($user->created_at ? $user->created_at->translatedFormat('d M Y, H:i') : '-'),
                                                    foto: '{{ $user->foto ? asset('storage/' . $user->foto) : '' }}'
                                                })"
                                                class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold cursor-pointer transition">
                                                Detail
                                            </button>

                                            <!-- Tombol Blokir / Ajukan Kembali -->
                                            @if($statusRaw !== 'blokir')
                                                <form action="{{ route('superadmin.pengguna.status', $user->id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin memblokir akun pengguna {{ $user->name }}?')">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Blokir">
                                                    <button type="submit"
                                                            class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold cursor-pointer transition">
                                                        Blokir
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('superadmin.pengguna.status', $user->id) }}" method="POST"
                                                      onsubmit="return confirm('Ajukan kembali dan aktifkan akun pengguna {{ $user->name }}?')">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Aktif">
                                                    <button type="submit"
                                                            class="px-3.5 py-1.5 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white font-extrabold cursor-pointer transition">
                                                        Ajukan Kembali
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        Belum ada data pengguna yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                    <span>Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ number_format($users->total(), 0, ',', '.') }} pengguna</span>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Detail Pengguna -->
    <div id="modalDetailPengguna" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div id="mp_avatar_initial" class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center font-extrabold text-sm uppercase">
                        US
                    </div>
                    <div>
                        <h3 id="mp_name" class="text-base font-extrabold">Detail Pengguna</h3>
                        <p id="mp_kode_role" class="text-[11px] text-emerald-200 mt-0.5">ID: USR-0000 • Customer</p>
                    </div>
                </div>
                <button type="button" onclick="tutupModalDetailPengguna()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white font-bold cursor-pointer">
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-5 text-xs">
                <div id="mp_foto_wrap" class="hidden flex justify-center">
                    <img id="mp_foto" src="" alt="Foto Profil" class="w-24 h-24 rounded-2xl object-cover border border-slate-200">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F6F5ED] p-4 rounded-2xl">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Email Terdaftar</p>
                        <p id="mp_email" class="font-extrabold text-slate-900 mt-0.5 break-all">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">No. HP / WhatsApp</p>
                        <p id="mp_no_tel" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Domisili</p>
                        <p id="mp_domisili" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Role Akun</p>
                        <p id="mp_role" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Tanggal Bergabung</p>
                        <p id="mp_gabung" class="font-bold text-slate-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">Status Akses</p>
                        <p id="mp_status" class="font-extrabold text-slate-900 mt-0.5">-</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3">
                <button type="button" onclick="tutupModalDetailPengguna()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                    Tutup
                </button>

                <div class="flex items-center gap-2">
                    <form id="formModalBlokirUser" action="" method="POST"
                          onsubmit="return confirm('Yakin ingin memblokir akun pengguna ini?')">
                        @csrf
                        <input type="hidden" name="status" value="Blokir">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-extrabold cursor-pointer">
                            Blokir Akun
                        </button>
                    </form>

                    <form id="formModalAjukanKembaliUser" action="" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="Aktif">
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D8A4E] hover:bg-[#0A6E3E] text-white text-xs font-extrabold cursor-pointer">
                            Ajukan Kembali
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function bukaModalDetailPengguna(data) {
            document.getElementById('mp_avatar_initial').textContent = (data.name || 'US').substring(0, 2).toUpperCase();
            document.getElementById('mp_name').textContent = data.name;
            document.getElementById('mp_kode_role').textContent = 'ID: ' + data.kode + ' • ' + data.role;
            document.getElementById('mp_email').textContent = data.email;
            document.getElementById('mp_no_tel').textContent = data.no_tel;
            document.getElementById('mp_domisili').textContent = data.domisili;
            document.getElementById('mp_role').textContent = data.role;
            document.getElementById('mp_gabung').textContent = data.gabung;
            document.getElementById('mp_status').textContent = data.status;

            const fotoWrap = document.getElementById('mp_foto_wrap');
            const fotoImg = document.getElementById('mp_foto');
            if (data.foto) {
                fotoImg.src = data.foto;
                fotoWrap.classList.remove('hidden');
            } else {
                fotoWrap.classList.add('hidden');
            }

            const actionUrl = `/halaman/superAdmin/pengguna/${data.id}/status`;
            const formBlokir = document.getElementById('formModalBlokirUser');
            const formAjukanKembali = document.getElementById('formModalAjukanKembaliUser');
            formBlokir.action = actionUrl;
            formAjukanKembali.action = actionUrl;

            formBlokir.classList.toggle('hidden', data.status_raw === 'blokir');
            formAjukanKembali.classList.toggle('hidden', data.status_raw !== 'blokir');

            const modal = document.getElementById('modalDetailPengguna');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalDetailPengguna() {
            const modal = document.getElementById('modalDetailPengguna');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>