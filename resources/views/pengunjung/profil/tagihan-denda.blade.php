@extends('layouts.navprof                                                                       ')

@section('title', 'Tagihan & Bayar Denda — RimbaRent')
@section('page_title', 'Tagihan & Bayar Denda')
@section('page_subtitle', 'Pantau, lunasi via Midtrans, atau ajukan keberatan atas tagihan denda penyewaanmu.')

@section('content')
    <div class="space-y-6">

        @if (session('sukses'))
            <div class="px-4 py-3.5 rounded-2xl bg-rimba-soft border border-rimba-primary/20 text-xs sm:text-sm font-bold text-rimba-dark">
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

        <!-- RINGKASAN TAGIHAN -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#FFF8F6] rounded-2xl border border-rimba-coral/30 p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rimba-coral">Perlu Dibayar</p>
                <p class="text-2xl font-extrabold text-rimba-coral mt-1 tabular-nums">
                    Rp {{ number_format($totalTagihanAktif, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ $counts['menunggu_pembayaran'] }} tagihan aktif</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-orange-600">Dalam Tinjauan</p>
                <p class="text-2xl font-extrabold text-orange-600 mt-1 tabular-nums">
                    Rp {{ number_format($totalSengketa, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ $counts['sengketa'] }} keberatan diajukan</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rimba-light">Total Lunas</p>
                <p class="text-2xl font-extrabold text-rimba-dark mt-1 tabular-nums">
                    Rp {{ number_format($totalLunas, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ $counts['lunas'] }} tagihan selesai</p>
            </div>
        </div>

        <!-- FILTER TAB & PENCARIAN -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            @php
                $tabs = [
                    'semua'               => ['label' => 'Semua', 'count' => $counts['semua']],
                    'menunggu_pembayaran' => ['label' => 'Belum Dibayar', 'count' => $counts['menunggu_pembayaran']],
                    'sengketa'            => ['label' => 'Dalam Tinjauan', 'count' => $counts['sengketa']],
                    'lunas'               => ['label' => 'Lunas', 'count' => $counts['lunas']],
                    'dibatalkan'          => ['label' => 'Dibatalkan', 'count' => $counts['dibatalkan']],
                ];
            @endphp

            <div class="flex items-center gap-1.5 flex-wrap">
                @foreach ($tabs as $key => $tab)
                    @php $active = $status === $key; @endphp
                    <a href="{{ route('tagihan.denda', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $q ?: null])) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $active ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-dark' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $active ? 'bg-white/20 text-white' : 'bg-white text-slate-500' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form action="{{ route('tagihan.denda') }}" method="GET" class="flex items-center gap-2">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode booking / nama toko..."
                       class="h-10 w-full sm:w-56 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-rimba-primary">
                <button type="submit"
                        class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition cursor-pointer shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- DAFTAR KARTU TAGIHAN DENDA -->
        @if ($dendas->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-10 sm:p-14 text-center shadow-sm">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-sm sm:text-base font-extrabold text-slate-800">Tidak ada tagihan denda</p>
                <p class="text-xs text-slate-500 mt-1">
                    @if ($status !== 'semua' || $q !== '')
                        Tidak ada data yang cocok dengan filter atau pencarianmu.
                    @else
                        Semua penyewaanmu bersih tanpa catatan denda. Pertahankan ya!
                    @endif
                </p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($dendas as $d)
                    <article class="bg-white rounded-2xl border {{ $d->status === 'menunggu_pembayaran' ? 'border-rimba-coral/40' : 'border-slate-200' }} shadow-sm overflow-hidden">

                        <!-- Header Kartu -->
                        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if ($d->rental_logo_url)
                                    <img src="{{ $d->rental_logo_url }}" alt="{{ $d->nama_usaha }}"
                                         class="w-7 h-7 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-lg bg-rimba-primary text-white text-[10px] font-extrabold flex items-center justify-center shrink-0">
                                        {{ $d->rental_inisial }}
                                    </span>
                                @endif
                                <span class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">{{ $d->nama_usaha }}</span>
                                <span class="text-slate-300 hidden sm:inline">•</span>
                                <a href="{{ $d->detail_url }}" class="text-[11px] font-bold text-rimba-primary hover:underline tabular-nums">
                                    {{ $d->kode_booking }}
                                </a>
                            </div>

                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-1 rounded-lg border text-[10px] font-extrabold uppercase {{ $d->tipe_meta['badge'] }}">
                                    {{ $d->tipe_meta['label'] }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $d->status_meta['badge'] }}">
                                    {{ $d->status_meta['label'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Isi Kartu -->
                        <div class="p-5 space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    @if ($d->foto_url)
                                        <a href="{{ $d->foto_url }}" target="_blank" rel="noopener" class="shrink-0 group">
                                            <img src="{{ $d->foto_url }}" alt="Foto bukti denda"
                                                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-slate-200 group-hover:opacity-90 transition">
                                        </a>
                                    @endif

                                    <div class="min-w-0 space-y-1.5">
                                        <p class="text-[11px] font-semibold text-slate-400">Dicatat pada {{ $d->created_fmt }}</p>
                                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $d->deskripsi }}</p>
                                        @if ($d->foto_url)
                                            <a href="{{ $d->foto_url }}" target="_blank" rel="noopener"
                                               class="inline-block text-[11px] font-bold text-rimba-primary hover:underline">
                                                Perbesar Foto Bukti ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="sm:text-right shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nominal Denda</p>
                                    <p class="text-xl font-extrabold {{ $d->status === 'menunggu_pembayaran' ? 'text-rimba-coral' : 'text-slate-900' }} tabular-nums">
                                        Rp {{ number_format($d->harga, 0, ',', '.') }}
                                    </p>
                                    @if ($d->status === 'lunas')
                                        <p class="text-[11px] font-bold text-rimba-light mt-0.5">
                                            @if ($d->payment && $d->payment->transaction_status === 'settlement')
                                                Via Midtrans {{ $d->payment->payment_type ? '(' . strtoupper(str_replace('_', ' ', $d->payment->payment_type)) . ')' : '' }}
                                            @else
                                                Lunas di Basecamp / Transfer
                                            @endif
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Info Khusus Status Sengketa -->
                            @if ($d->status === 'sengketa')
                                <div class="p-3.5 rounded-xl bg-orange-50/80 border border-orange-200 text-xs text-orange-800 leading-relaxed">
                                    Keberatanmu sudah diterima dan sedang ditinjau oleh <strong>{{ $d->nama_usaha }}</strong>. Jika perlu konfirmasi lebih cepat, hubungi mitra via WhatsApp.
                                </div>
                            @endif

                            <!-- Baris Tombol Aksi -->
                            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($d->status === 'menunggu_pembayaran')
                                        <button type="button"
                                                onclick="bayarDendaMidtrans(this, '{{ $d->snap_url }}', '{{ $d->cek_status_url }}')"
                                                class="px-4 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                            Bayar Sekarang via Midtrans
                                        </button>

                                        <form action="{{ $d->cek_status_url }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3.5 py-2 rounded-xl bg-rimba-soft hover:bg-[#DCECE3] border border-rimba-primary/20 text-rimba-dark text-xs font-bold transition cursor-pointer">
                                                Cek Status
                                            </button>
                                        </form>

                                        <button type="button"
                                                onclick="document.getElementById('formSengketa-{{ $d->id }}').classList.toggle('hidden')"
                                                class="px-3.5 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 border border-orange-200 text-orange-800 text-xs font-bold transition cursor-pointer">
                                            Ajukan Keberatan
                                        </button>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2">
                                    @if ($d->wa_url)
                                        <a href="{{ $d->wa_url }}" target="_blank" rel="noopener"
                                           class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold transition">
                                            Chat WA Mitra ↗
                                        </a>
                                    @endif
                                    <a href="{{ $d->detail_url }}"
                                       class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rimba-soft text-slate-700 hover:text-rimba-dark text-[11px] font-bold transition">
                                        Detail Pesanan →
                                    </a>
                                </div>
                            </div>

                            <!-- Form Keberatan (Collapsible) -->
                            @if ($d->status === 'menunggu_pembayaran')
                                <form id="formSengketa-{{ $d->id }}"
                                      action="{{ $d->sengketa_url }}"
                                      method="POST"
                                      class="hidden p-4 rounded-xl bg-orange-50/70 border border-orange-200 space-y-2.5">
                                    @csrf
                                    <label class="block text-xs font-extrabold text-orange-900">
                                        Alasan Keberatan / Sengketa
                                    </label>
                                    <textarea name="alasan" rows="3" required minlength="5"
                                              placeholder="Jelaskan alasan keberatanmu secara jelas (misal: kerusakan sudah ada sebelum serah terima, atau jam pengembalian masih dalam batas toleransi)..."
                                              class="w-full p-3 rounded-xl bg-white border border-orange-200 text-xs text-slate-800 focus:outline-none focus:border-orange-400"></textarea>
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                onclick="document.getElementById('formSengketa-{{ $d->id }}').classList.add('hidden')"
                                                class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 text-xs font-bold cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold cursor-pointer">
                                            Kirim Keberatan
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Toast -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-xl">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span id="toastText">Berhasil</span>
    </div>
@endsection

@push('scripts')
    @if ($midtransClientKey)
        <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endif
    <script>
        const CSRF_TOKEN = @json(csrf_token());
        let toastTimer = null;

        function showToast(msg) {
            const bar  = document.getElementById('toastBar');
            const text = document.getElementById('toastText');
            if (!bar || !text) return;
            text.textContent = msg;
            bar.classList.remove('opacity-0', 'translate-y-2');
            bar.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                bar.classList.remove('opacity-100', 'translate-y-0');
                bar.classList.add('opacity-0', 'translate-y-2');
            }, 2600);
        }

        async function bayarDendaMidtrans(btn, snapUrl, cekUrl) {
            if (typeof window.snap === 'undefined') {
                showToast('Midtrans Client Key belum aktif di .env');
                return;
            }

            const oldText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Membuka Pembayaran...';

            const syncAndReload = async () => {
                try {
                    await fetch(cekUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                    });
                } catch (e) {}
                window.location.reload();
            };

            try {
                const res  = await fetch(snapUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                });
                const data = await res.json();

                if (!res.ok || !data.snap_token) {
                    showToast(data.message || 'Gagal menyiapkan pembayaran denda');
                    return;
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: syncAndReload,
                    onPending: syncAndReload,
                    onError: () => showToast('Pembayaran denda gagal diproses. Coba lagi.'),
                    onClose: () => showToast('Popup pembayaran denda ditutup.'),
                });
            } catch (e) {
                showToast('Terjadi kendala koneksi. Silakan coba kembali.');
            } finally {
                btn.disabled = false;
                btn.textContent = oldText;
            }
        }
    </script>
@endpush
