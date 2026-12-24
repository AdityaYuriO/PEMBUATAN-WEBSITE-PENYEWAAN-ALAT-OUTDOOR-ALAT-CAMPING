@extends('layouts.navprof')

@section('title', 'Beri Ulasan Alat & Toko — RimbaRent')
@section('page_title', 'Beri Ulasan Alat & Toko')
@section('page_subtitle', 'Bagikan pengalaman sewa kamu untuk membantu penyewa lain dan meningkatkan kualitas mitra.')

@section('content')
    <div class="space-y-6">

        {{-- Alert Flash --}}
        @if (session('sukses'))
            <div class="px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-bold text-emerald-700">
                ✓ {{ session('sukses') }}
            </div>
        @endif
        @if (session('error'))
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-bold text-rose-700">
                ⚠ {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach ($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        {{-- Tab Navigasi --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('ulasan.index', ['tab' => 'belum']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-extrabold transition {{ $tab === 'belum' ? 'bg-alpine-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-alpine-line hover:bg-alpine-iceSoft hover:text-alpine-blue' }}">
                <span>Menunggu Ulasan</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] tabular {{ $tab === 'belum' ? 'bg-amber-400 text-slate-900' : 'bg-amber-100 text-amber-800' }}">
                    {{ $belumUlas->count() }}
                </span>
            </a>

            <a href="{{ route('ulasan.index', ['tab' => 'selesai']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-extrabold transition {{ $tab === 'selesai' ? 'bg-alpine-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-alpine-line hover:bg-alpine-iceSoft hover:text-alpine-blue' }}">
                <span>Riwayat Ulasan Saya</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] tabular {{ $tab === 'selesai' ? 'bg-white/20 text-white' : 'bg-alpine-ice text-slate-600' }}">
                    {{ $riwayatUlas->count() }}
                </span>
            </a>
        </div>

        {{-- ================= TAB: MENUNGGU ULASAN ================= --}}
        @if ($tab === 'belum')
            @if ($belumUlas->isEmpty())
                <div class="bg-white rounded-3xl border border-alpine-line p-10 text-center shadow-card">
                    <div class="w-14 h-14 mx-auto rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-alpine-dark">Semua pesanan selesai sudah kamu ulas</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                        Alat dari transaksi baru yang berstatus <strong>Selesai</strong> akan otomatis muncul di sini untuk diberi rating dan ulasan.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    @foreach ($belumUlas as $item)
                        <div class="bg-white rounded-3xl border border-alpine-line p-4 sm:p-5 shadow-card flex flex-col justify-between gap-4 hover:border-blue-200 transition">
                            <div class="flex items-start gap-4">
                                <div class="w-20 h-20 rounded-2xl bg-alpine-iceSoft overflow-hidden shrink-0 border border-slate-100 flex items-center justify-center">
                                    @if ($item->foto_url)
                                        <img src="{{ $item->foto_url }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-alpine-blue/40" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/>
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2.5 py-0.5 rounded-full bg-alpine-ice text-alpine-blue text-[10px] font-extrabold tabular">
                                            {{ $item->kode_booking }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">Selesai {{ $item->selesai_fmt }}</span>
                                    </div>
                                    <h3 class="text-sm font-extrabold text-alpine-dark mt-1.5 line-clamp-2">
                                        {{ $item->nama_produk }}
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Toko: <strong class="text-slate-700">{{ $item->nama_usaha }}</strong> • {{ $item->jumlah }} unit
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                <span class="text-[11px] font-semibold text-amber-600">★ Belum diberi rating</span>
                                <button type="button"
                                        data-mode="create"
                                        data-action="{{ route('ulasan.store') }}"
                                        data-transaksi="{{ $item->transaksi_id }}"
                                        data-produk="{{ $item->produk_id }}"
                                        data-nama="{{ $item->nama_produk }}"
                                        data-toko="{{ $item->nama_usaha }}"
                                        data-kode="{{ $item->kode_booking }}"
                                        data-rating="5"
                                        data-komen=""
                                        onclick="bukaModalUlasan(this)"
                                        class="px-4 py-2 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                    Tulis Ulasan
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        {{-- ================= TAB: RIWAYAT ULASAN SAYA ================= --}}
        @if ($tab === 'selesai')
            @if ($riwayatUlas->isEmpty())
                <div class="bg-white rounded-3xl border border-alpine-line p-10 text-center shadow-card">
                    <h3 class="text-base font-extrabold text-alpine-dark">Belum ada riwayat ulasan</h3>
                    <p class="text-xs text-slate-500 mt-1">Ulasan yang sudah kamu kirim akan tersimpan dan bisa diedit dari tab ini.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($riwayatUlas as $u)
                        <article class="bg-white rounded-3xl border border-alpine-line p-4 sm:p-5 shadow-card space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-16 h-16 rounded-2xl bg-alpine-iceSoft overflow-hidden shrink-0 border border-slate-100 flex items-center justify-center">
                                        @if ($u->foto_url)
                                            <img src="{{ $u->foto_url }}" alt="{{ $u->nama_produk }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-7 h-7 text-alpine-blue/40" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2.5 py-0.5 rounded-full bg-alpine-iceSoft text-slate-600 text-[10px] font-bold tabular">
                                                {{ $u->kode_booking }}
                                            </span>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $u->created_fmt }}{{ $u->is_edited ? ' (diedit)' : '' }}
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-extrabold text-alpine-dark mt-1">{{ $u->nama_produk }}</h3>
                                        <p class="text-xs text-slate-500">Toko: <strong class="text-slate-700">{{ $u->nama_usaha }}</strong></p>

                                        {{-- Bintang Rating --}}
                                        <div class="mt-2 flex items-center gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $u->rating ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                            <span class="ml-1 text-xs font-extrabold text-slate-700 tabular">{{ $u->rating }}.0 / 5</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                        data-mode="edit"
                                        data-action="{{ route('ulasan.update', $u->id) }}"
                                        data-transaksi="{{ $u->transaksi_id }}"
                                        data-produk="{{ $u->produk_id }}"
                                        data-nama="{{ $u->nama_produk }}"
                                        data-toko="{{ $u->nama_usaha }}"
                                        data-kode="{{ $u->kode_booking }}"
                                        data-rating="{{ $u->rating }}"
                                        data-komen="{{ $u->komen ?? '' }}"
                                        onclick="bukaModalUlasan(this)"
                                        class="self-start px-4 py-2 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-alpine-navy hover:text-alpine-blue text-xs font-bold transition cursor-pointer shrink-0">
                                    Edit Ulasan
                                </button>
                            </div>

                            @if ($u->komen)
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-alpine-iceSoft border border-slate-100 rounded-2xl px-4 py-3">{{ $u->komen }}</p>
                            @else
                                <p class="text-xs text-slate-400 italic">Tidak ada komentar tambahan.</p>
                            @endif

                            @if ($u->balasan_owner)
                                <div class="ml-4 sm:ml-8 p-3.5 rounded-2xl bg-alpine-ice border border-blue-200/70 text-xs">
                                    <p class="font-extrabold text-alpine-blue">Balasan {{ $u->nama_usaha }}</p>
                                    <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $u->balasan_owner }}</p>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        @endif
    </div>

    {{-- ================= MODAL TULIS / EDIT ULASAN ================= --}}
    <div id="modalUlasan" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-[#06182F] via-alpine-navy to-alpine-blue text-white flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 id="modalUlasanTitle" class="text-sm sm:text-base font-extrabold">Beri Ulasan</h3>
                    <p id="modalUlasanSub" class="text-[11px] text-blue-200 truncate"></p>
                </div>
                <button type="button" onclick="tutupModalUlasan()"
                        class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white text-sm font-bold cursor-pointer shrink-0">✕</button>
            </div>

            <form id="formUlasan" action="{{ route('ulasan.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="_method" id="ulasanMethod" value="POST">
                <input type="hidden" name="transaksi_id" id="ulasanTransaksiId">
                <input type="hidden" name="produk_id" id="ulasanProdukId">
                <input type="hidden" name="rating" id="ulasanRatingInput" value="5">

                <div class="p-3.5 rounded-2xl bg-alpine-iceSoft border border-alpine-line">
                    <p id="modalUlasanNamaProduk" class="font-extrabold text-alpine-dark text-sm"></p>
                    <p id="modalUlasanNamaToko" class="text-[11px] text-slate-500 mt-0.5"></p>
                </div>

                <div class="text-center py-2">
                    <p class="font-bold text-slate-700 mb-2">Seberapa puas kamu dengan alat &amp; layanan toko?</p>
                    <div id="starPicker" class="inline-flex items-center gap-1.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    data-star="{{ $i }}"
                                    onclick="pilihBintang({{ $i }})"
                                    onmouseenter="previewBintang({{ $i }})"
                                    onmouseleave="renderBintang(currentRating)"
                                    class="p-1 transition-transform hover:scale-110 cursor-pointer"
                                    aria-label="Rating {{ $i }} bintang">
                                <svg class="w-9 h-9 text-amber-400 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <p id="ratingLabel" class="text-xs font-extrabold text-amber-600 mt-1.5">Sangat Memuaskan (5/5)</p>
                </div>

                <div>
                    <label for="ulasanKomen" class="block font-bold text-slate-700 mb-1.5">
                        Komentar / Pengalaman Sewa <span class="text-slate-400 font-medium">(opsional)</span>
                    </label>
                    <textarea id="ulasanKomen" name="komen" rows="4" maxlength="1000"
                              placeholder="Ceritakan kondisi alat, kebersihan, kelengkapan, dan keramahan pelayanan toko..."
                              class="w-full p-3.5 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" onclick="tutupModalUlasan()"
                            class="h-11 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-slate-700 font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btnSubmitUlasan"
                            class="h-11 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white font-extrabold shadow-sm cursor-pointer">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const RATING_LABELS = {
            1: 'Sangat Kurang (1/5)',
            2: 'Kurang Memuaskan (2/5)',
            3: 'Cukup Baik (3/5)',
            4: 'Bagus & Memuaskan (4/5)',
            5: 'Sangat Memuaskan (5/5)',
        };
        let currentRating = 5;

        function renderBintang(val) {
            document.querySelectorAll('#starPicker button').forEach((btn) => {
                const star = Number(btn.dataset.star);
                const svg  = btn.querySelector('svg');
                if (star <= val) {
                    svg.classList.add('text-amber-400');
                    svg.classList.remove('text-slate-200');
                } else {
                    svg.classList.remove('text-amber-400');
                    svg.classList.add('text-slate-200');
                }
            });
            const lbl = document.getElementById('ratingLabel');
            if (lbl) lbl.textContent = RATING_LABELS[val] || '';
        }

        function previewBintang(val) {
            renderBintang(val);
        }

        function pilihBintang(val) {
            currentRating = val;
            document.getElementById('ulasanRatingInput').value = val;
            renderBintang(val);
        }

        function bukaModalUlasan(btn) {
            const isEdit = btn.dataset.mode === 'edit';
            document.getElementById('formUlasan').action = btn.dataset.action;
            document.getElementById('ulasanMethod').value = isEdit ? 'PUT' : 'POST';
            document.getElementById('ulasanTransaksiId').value = btn.dataset.transaksi || '';
            document.getElementById('ulasanProdukId').value = btn.dataset.produk || '';
            document.getElementById('modalUlasanTitle').textContent = isEdit ? 'Edit Ulasan' : 'Beri Ulasan Alat & Toko';
            document.getElementById('modalUlasanSub').textContent = btn.dataset.kode || '';
            document.getElementById('modalUlasanNamaProduk').textContent = btn.dataset.nama || '';
            document.getElementById('modalUlasanNamaToko').textContent = 'Toko: ' + (btn.dataset.toko || '');
            document.getElementById('ulasanKomen').value = btn.dataset.komen || '';
            document.getElementById('btnSubmitUlasan').textContent = isEdit ? 'Simpan Perubahan' : 'Kirim Ulasan';

            pilihBintang(Number(btn.dataset.rating) || 5);

            const modal = document.getElementById('modalUlasan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalUlasan() {
            const modal = document.getElementById('modalUlasan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('modalUlasan')?.addEventListener('click', (e) => {
            if (e.target.id === 'modalUlasan') tutupModalUlasan();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupModalUlasan();
        });
    </script>
@endpush
