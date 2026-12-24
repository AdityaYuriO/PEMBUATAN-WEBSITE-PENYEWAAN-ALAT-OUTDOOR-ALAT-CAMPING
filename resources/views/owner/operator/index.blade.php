@extends('layouts.owner')

@section('title', 'Data Operator')
@section('header-title', 'Data Operator')

@section('content')

    @if(session('success'))
        <div class="px-5 py-3.5 rounded-2xl bg-rimba-soft border border-rimba-primary/30 text-rimba-primary text-xs font-extrabold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rimba-primary/70 hover:text-rimba-primary cursor-pointer">✕</button>
        </div>
    @endif

    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Database Operator Rental</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola akun staf operasional, hak akses admin, dan status keaktifan operator.</p>
    </div>

    <!-- Baris Kartu Statistik & Pencarian + Tombol Tambah -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-wrap items-center gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 shadow-2xs min-w-[165px]">
                <p class="text-[10px] font-bold text-slate-400 tracking-wider">Total Operator</p>
                <p class="text-xl sm:text-2xl font-extrabold text-rimba-primary mt-1">{{ $operators->count() }} Orang</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 shadow-2xs min-w-[165px]">
                <p class="text-[10px] font-bold text-slate-400 tracking-wider">Operator Aktif</p>
                <p class="text-xl sm:text-2xl font-extrabold text-rimba-coral mt-1">{{ $operators->where('status_akun', 'Aktif')->count() }} Orang</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                    </svg>
                </span>
                <input type="text" id="searchOperator" onkeyup="filterOperator()" placeholder="Cari nama operator..."
                       class="w-full h-10 pl-10 pr-4 rounded-xl bg-white border border-slate-200/90 text-xs font-medium text-slate-700 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
            </div>

            <a href="{{ route('owner.operator.tambah') }}"
               class="h-10 px-5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-1.5">
                <span>+</span>
                <span>Tambah Operator</span>
            </a>
        </div>
    </div>

    <!-- Tabel Database Operator -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between min-h-[420px]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/40">
                        <th class="py-4 px-6">NAMA OPERATOR</th>
                        <th class="py-4 px-4">KONTAK (WHATSAPP)</th>
                        <th class="py-4 px-4 normal-case text-[11px]">Jabatan & Shift</th>
                        <th class="py-4 px-4">STATUS AKUN</th>
                        <th class="py-4 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">

                    @forelse($operators as $op)
                        @php
                            $parts = explode(' ', trim($op->nama_lengkap));
                            $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
                        @endphp
                        <tr class="baris-op hover:bg-slate-50/70 transition" data-nama="{{ strtolower($op->nama_lengkap . ' ' . $op->email . ' ' . $op->jabatan) }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3.5">
                                    @if($op->foto)
                                        <img src="{{ asset('storage/' . $op->foto) }}" alt="{{ $op->nama_lengkap }}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-slate-200">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisial }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-extrabold text-slate-900 text-xs">{{ $op->nama_lengkap }}</p>
                                        <p class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $op->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700">+62 {{ ltrim($op->no_wa, '+62 ') }}</td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-800">{{ $op->jabatan }}</p>
                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $op->shift }}</p>
                            </td>
                            <td class="py-4 px-4">
                                @if($op->status_akun === 'Aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100/80 text-rose-600 text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('owner.operator.detail', $op->id) }}" class="px-3 py-1.5 rounded-2xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-extrabold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('owner.operator.ubah', $op->id) }}" class="px-3 py-1.5 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold transition">
                                        Ubah
                                    </a>
                                    <button type="button"
                                            onclick="bukaModalHapusOp('{{ route('owner.operator.destroy', $op->id) }}', '{{ addslashes($op->nama_lengkap) }}')"
                                            class="px-3 py-1.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rimba-coral text-[11px] font-extrabold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-slate-400">
                                <p class="font-extrabold text-sm text-slate-600">Belum ada akun operator terdaftar</p>
                                <p class="text-xs mt-1">Klik tombol <strong>+ Tambah Operator</strong> untuk menambahkan staf pertama.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs">
            <p class="text-slate-400 font-medium">Menampilkan total {{ $operators->count() }} operator terdaftar</p>
        </div>
    </section>

    <!-- MODAL POP-UP HAPUS OPERATOR -->
    <div id="modalHapusOp" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-coral w-full"></div>
            <div class="px-8 pt-10 pb-8 text-center">
                <div class="w-16 h-16 rounded-full bg-rose-50/80 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rose-100/80 text-rimba-coral flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Hapus Akun Operator?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Akun <strong id="namaOpHapus" class="text-slate-800"></strong> akan dihapus secara permanen dari portal:
                </p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalHapusOp()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form id="formHapusOp" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            Ya, Hapus Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function filterOperator() {
        const keyword = document.getElementById('searchOperator').value.toLowerCase();
        document.querySelectorAll('.baris-op').forEach(row => {
            row.style.display = row.dataset.nama.includes(keyword) ? '' : 'none';
        });
    }

    const modalHapusOp = document.getElementById('modalHapusOp');
    function bukaModalHapusOp(url, nama) {
        document.getElementById('formHapusOp').action = url;
        document.getElementById('namaOpHapus').textContent = nama;
        modalHapusOp.classList.remove('hidden');
        modalHapusOp.classList.add('flex');
    }
    function tutupModalHapusOp() {
        modalHapusOp.classList.add('hidden');
        modalHapusOp.classList.remove('flex');
    }
    modalHapusOp.addEventListener('click', e => { if (e.target === modalHapusOp) tutupModalHapusOp(); });
</script>
@endpush