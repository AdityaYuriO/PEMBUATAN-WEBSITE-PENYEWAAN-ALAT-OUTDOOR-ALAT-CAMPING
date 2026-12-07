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
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Pengguna</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola akun penyewa, verifikasi identitas e-KTP, dan status akses pengguna</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" onclick="bukaModalTambah()"
                            class="px-4 py-2.5 rounded-xl bg-[#143D29] hover:bg-[#0F2F20] text-white text-xs font-extrabold cursor-pointer transition">
                        + Tambah Pengguna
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

                    <div class="flex flex-wrap items-center gap-3">
                        @php $activeStatus = request('status', 'Semua'); @endphp
                        <div class="inline-flex items-center bg-[#F6F5ED] p-1 rounded-2xl text-xs font-bold">
                            @foreach(['Semua', 'Aktif', 'Non-Aktif', 'Blokir'] as $tab)
                                <a href="{{ route('superadmin.pengguna', ['status' => $tab, 'search' => request('search')]) }}"
                                   class="px-3.5 py-1.5 rounded-xl transition {{ $activeStatus === $tab ? 'bg-[#143D29] text-white' : 'text-slate-600 hover:text-slate-900' }}">
                                    {{ $tab }}
                                </a>
                            @endforeach
                        </div>

                        <form action="{{ route('superadmin.pengguna') }}" method="GET">
                            <input type="hidden" name="status" value="{{ $activeStatus }}">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari nama atau email..."
                                   class="h-9 px-4 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:border-[#143D29]">
                        </form>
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
                            @php
                                $roleNames = [
                                    1 => 'Customer',
                                    2 => 'Operator',
                                    3 => 'Owner',
                                    4 => 'Super Admin',
                                ];
                            @endphp

                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <!-- Nama Pengguna -->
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

                                    <!-- Kontak & Domisili -->
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-800">{{ $user->email }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $user->domisili ?? 'Kota Bandung' }}</p>
                                    </td>

                                    <!-- Role -->
                                    <td class="px-6 py-4 font-extrabold text-slate-800">
                                        {{ $roleNames[$user->role_id] ?? 'Customer' }}
                                    </td>

                                    <!-- Tanggal Gabung -->
                                    <td class="px-6 py-4 text-slate-600 font-medium">
                                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </td>

                                    <!-- Status (Case-Insensitive) -->
                                    <td class="px-6 py-4">
                                        @php $st = strtolower($user->status ?? 'aktif'); @endphp
                                        @if($st === 'aktif')
                                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-[#0D8A4E] font-extrabold text-[11px]">Aktif</span>
                                        @elseif($st === 'non-aktif' || $st === 'pending')
                                            <span class="px-3 py-1 rounded-full bg-amber-50 text-[#D97706] font-extrabold text-[11px]">Non-Aktif</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 font-extrabold text-[11px]">Blokir</span>
                                        @endif
                                    </td>

                                    <!-- Tindakan: Detail / Edit & Hapus -->
                                    <td class="px-6 py-4 text-right">
                                        <button type="button"
                                            onclick="bukaModalEdit({
                                                id: '{{ $user->id }}',
                                                name: @js($user->name),
                                                email: @js($user->email),
                                                role_id: '{{ $user->role_id ?? 1 }}',
                                                domisili: @js($user->domisili ?? 'Kota Bandung'),
                                                status: @js(ucfirst(strtolower($user->status ?? 'Aktif')))
                                            })"
                                            class="font-extrabold text-slate-900 hover:text-[#0D8A4E] cursor-pointer transition">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        Belum ada data pengguna ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                    <span>Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna</span>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah Pengguna -->
    <div id="modalTambah" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold">Tambah Pengguna Baru</h3>
                <button type="button" onclick="tutupModal('modalTambah')" class="text-white/80 hover:text-white font-bold cursor-pointer">✕</button>
            </div>
            <form action="{{ route('superadmin.pengguna.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#143D29]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Role</label>
                        <select name="role_id" class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white">
                            <option value="1">Customer</option>
                            <option value="2">Operator</option>
                            <option value="3">Owner</option>
                            <option value="4">Super Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white">
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                            <option value="Blokir">Blokir</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Domisili</label>
                    <input type="text" name="domisili" value="Kota Bandung" class="w-full h-10 px-3.5 rounded-xl border border-slate-200">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="tutupModal('modalTambah')" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D8A4E] text-white font-extrabold cursor-pointer">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail / Edit / Hapus Pengguna -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#143D29] text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold">Detail &amp; Ubah Data Pengguna</h3>
                <button type="button" onclick="tutupModal('modalEdit')" class="text-white/80 hover:text-white font-bold cursor-pointer">✕</button>
            </div>
            <form id="formEditPengguna" action="" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="edit_name" name="name" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Email</label>
                    <input type="email" id="edit_email" name="email" required class="w-full h-10 px-3.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Password Baru <span class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="w-full h-10 px-3.5 rounded-xl border border-slate-200">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Role</label>
                        <select id="edit_role_id" name="role_id" class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white">
                            <option value="1">Customer</option>
                            <option value="2">Operator</option>
                            <option value="3">Owner</option>
                            <option value="4">Super Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 mb-1">Status</label>
                        <select id="edit_status" name="status" class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white">
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                            <option value="Blokir">Blokir</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-extrabold text-slate-700 mb-1">Domisili</label>
                    <input type="text" id="edit_domisili" name="domisili" class="w-full h-10 px-3.5 rounded-xl border border-slate-200">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" onclick="hapusPengguna()" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold cursor-pointer">
                        Hapus Akun
                    </button>
                    <div class="flex gap-2">
                        <button type="button" onclick="tutupModal('modalEdit')" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D8A4E] text-white font-extrabold cursor-pointer">Simpan Perubahan</button>
                    </div>
                </div>
            </form>

            <form id="formDeletePengguna" action="" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    <script>
        function bukaModalTambah() {
            const m = document.getElementById('modalTambah');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function bukaModalEdit(user) {
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_role_id').value = user.role_id;
            document.getElementById('edit_domisili').value = user.domisili;

            // Normalisasi opsi dropdown status
            const statusVal = user.status.toLowerCase();
            if (statusVal === 'aktif') {
                document.getElementById('edit_status').value = 'Aktif';
            } else if (statusVal === 'non-aktif' || statusVal === 'pending') {
                document.getElementById('edit_status').value = 'Non-Aktif';
            } else {
                document.getElementById('edit_status').value = 'Blokir';
            }

            const baseUrl = `/halaman/superAdmin/pengguna/${user.id}`;
            document.getElementById('formEditPengguna').action = baseUrl;
            document.getElementById('formDeletePengguna').action = baseUrl;

            const m = document.getElementById('modalEdit');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function tutupModal(id) {
            const m = document.getElementById(id);
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function hapusPengguna() {
            if (confirm('Yakin ingin menghapus akun pengguna ini secara permanen?')) {
                document.getElementById('formDeletePengguna').submit();
            }
        }
    </script>

</body>
</html>