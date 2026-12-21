@extends('layouts.owner')

@section('title', 'Kelola Operator')

@section('content')
<div class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Daftar Operator</h1>
            <p class="text-sm text-stone-500 mt-1">
                    Kelola akun staf operator untuk usaha <span class="font-semibold text-stone-700">{{ $rental?->nama_usaha ?? 'Belum ada data rental' }}</span>.
            </p>
        </div>

        <a href="{{ route('owner.operator.tambah') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-sm font-semibold shadow-sm transition shrink-0">
            <span>+ Tambah Operator</span>
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Singkat --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Total Operator</p>
            <p class="text-2xl font-bold text-stone-900 mt-1">{{ $operators->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Usaha Rental</p>
            <p class="text-base font-bold text-stone-900 mt-2 truncate">{{ $rental?->nama_usaha ?? 'Belum ada data rental' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-2xs">
            <p class="text-xs font-medium text-stone-500">Status</p>
            <p class="text-sm font-semibold text-emerald-700 mt-2">Siap Menerima Operator</p>
        </div>
    </div>

    {{-- Tabel Daftar Operator --}}
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200/80 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <th class="px-5 py-3.5">Operator</th>
                        <th class="px-5 py-3.5">Kontak &amp; Akun</th>
                        <th class="px-5 py-3.5">Domisili</th>
                        <th class="px-5 py-3.5">Identitas</th>
                        <th class="px-5 py-3.5">Kontak Darurat</th>
                        <th class="px-5 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-sm">
                    @forelse ($operators as $op)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($op->foto_diri)
                                        <img src="{{ asset('storage/' . $op->foto_diri) }}"
                                             alt="{{ $op->nama_lengkap }}"
                                             class="w-10 h-10 rounded-full object-cover border border-stone-200">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                                            {{ strtoupper(substr($op->nama_lengkap, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $op->nama_lengkap }}</p>
                                        <p class="text-xs text-stone-500">{{ $op->nama_panggilan }} • {{ $op->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-stone-900 font-medium">{{ $op->email }}</p>
                                <p class="text-xs text-stone-500">{{ $op->no_tel }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-stone-800">{{ $op->regency }}</p>
                                <p class="text-xs text-stone-500">{{ $op->province }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-stone-800 font-medium">{{ $op->identitas }}</p>
                                <p class="text-xs text-stone-500">{{ $op->nomor_identitas }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-stone-800">{{ $op->nama_kontak_darurat }} ({{ $op->hub_kontak_darurat }})</p>
                                <p class="text-xs text-stone-500">{{ $op->no_tel_kontak_darurat }}</p>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('owner.operator.ubah', $op->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold transition">
                                    Edit
                                </a>
                                <form action="{{ route('owner.operator.destroy', $op->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus operator ini beserta akun loginnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <p class="text-base font-bold text-stone-800">Belum ada operator</p>
                                <p class="text-sm text-stone-500 mt-1">Klik tombol <span class="font-semibold text-stone-700">+ Tambah Operator</span> untuk membuat akun staf pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
