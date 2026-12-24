<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Transaksi &amp; Denda — Super Admin RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        alpine: {
                            navy: '#0B2347',
                            dark: '#0F172A',
                            blue: '#1565D8',
                            blueDark: '#0B4AB8',
                            blueHover: '#0F4FB5',
                            ice: '#EEF2F7',
                            iceSoft: '#F4F6FA',
                            iceBorder: '#CBD5E1',
                            line: '#E2E8F0',
                        }
                    },
                    boxShadow: { card: '0 10px 30px rgba(11, 35, 71, 0.05)' }
                }
            }
        }
    </script>
</head>
<body class="bg-alpine-iceSoft text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden selection:bg-alpine-blue selection:text-white">

    @include('layouts.superadmin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 w-full">
        <header class="hidden lg:flex bg-white/95 backdrop-blur-md border-b border-alpine-line px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-xl font-extrabold text-alpine-navy tracking-tight">Transaksi &amp; Denda</h1>
                <p class="text-xs text-slate-400 mt-0.5">Ringkasan seluruh transaksi sewa dan catatan denda platform</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center">
                {{ strtoupper(substr(Auth::user()->name ?? 'SU', 0, 2)) }}
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-6">
            <div>
                <h2 class="text-xl font-extrabold text-alpine-navy tracking-tight lg:hidden">Transaksi &amp; Denda</h2>
                <p class="text-xs text-slate-500 mt-0.5 lg:hidden">Ringkasan seluruh transaksi sewa dan catatan denda platform</p>
            </div>

            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-3xl border border-alpine-line p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Transaksi</p>
                    <p class="text-2xl font-extrabold text-alpine-navy mt-2">{{ $countTrx ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600 font-bold mt-1">{{ $countSelesai ?? 0 }} selesai</p>
                </div>
                <div class="bg-white rounded-3xl border border-alpine-line p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Record Denda</p>
                    <p class="text-2xl font-extrabold text-amber-500 mt-2">{{ $countDenda ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Catatan keterlambatan / kerusakan</p>
                </div>
                <div class="bg-gradient-to-br from-alpine-navy to-alpine-blueDark text-white rounded-3xl p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sky-200">Total Nominal Denda</p>
                    <p class="text-2xl font-extrabold mt-2">Rp {{ number_format((float) ($totalDenda ?? 0), 0, ',', '.') }}</p>
                    <p class="text-[11px] text-sky-200 mt-1">Akumulasi denda platform</p>
                </div>
            </div>

            <!-- Tab Switcher -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('superadmin.transaksi', ['tab' => 'transaksi']) }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold transition {{ ($tab ?? 'transaksi') === 'transaksi' ? 'bg-alpine-blue text-white shadow-md shadow-alpine-blue/25' : 'bg-white text-slate-600 border border-alpine-line hover:bg-alpine-ice' }}">
                    Daftar Transaksi ({{ $countTrx ?? 0 }})
                </a>
                <a href="{{ route('superadmin.transaksi', ['tab' => 'denda']) }}"
                   class="px-5 py-2.5 rounded-full text-xs font-bold transition {{ ($tab ?? 'transaksi') === 'denda' ? 'bg-alpine-blue text-white shadow-md shadow-alpine-blue/25' : 'bg-white text-slate-600 border border-alpine-line hover:bg-alpine-ice' }}">
                    Daftar Denda ({{ $countDenda ?? 0 }})
                </a>
            </div>

            @if (($tab ?? 'transaksi') === 'transaksi')
                <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
                    <form method="GET" action="{{ route('superadmin.transaksi') }}" class="p-4 sm:p-5 border-b border-alpine-line flex flex-col sm:flex-row gap-3">
                        <input type="hidden" name="tab" value="transaksi">
                        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode transaksi atau status..."
                               class="flex-1 px-4 py-2.5 rounded-2xl bg-alpine-iceSoft border border-alpine-iceBorder text-sm focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 outline-none">
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold transition">
                            Cari
                        </button>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-alpine-iceSoft text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <tr>
                                    <th class="px-5 py-3.5">Kode</th>
                                    <th class="px-5 py-3.5">Total</th>
                                    <th class="px-5 py-3.5">Komisi</th>
                                    <th class="px-5 py-3.5">Status</th>
                                    <th class="px-5 py-3.5">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-alpine-line">
                                @forelse ($transaksis as $t)
                                    <tr class="hover:bg-alpine-iceSoft/60 transition">
                                        <td class="px-5 py-4 font-bold text-alpine-navy whitespace-nowrap">{{ $t->kode_transaksi ?? ('TRX-' . $t->id) }}</td>
                                        <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format((float) ($t->total_harga ?? $t->total ?? 0), 0, ',', '.') }}</td>
                                        <td class="px-5 py-4 text-slate-600 whitespace-nowrap">Rp {{ number_format((float) ($t->total_komisi ?? 0), 0, ',', '.') }}</td>
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 rounded-full bg-alpine-ice text-alpine-navy text-[11px] font-bold uppercase">{{ $t->status ?? '-' }}</span>
                                        </td>
                                        <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                            {{ $t->created_at ? \Carbon\Carbon::parse($t->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">
                                            Belum ada data transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($transaksis->hasPages())
                        <div class="p-4 border-t border-alpine-line">
                            {{ $transaksis->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-alpine-iceSoft text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <tr>
                                    <th class="px-5 py-3.5">ID</th>
                                    <th class="px-5 py-3.5">Jenis / Keterangan</th>
                                    <th class="px-5 py-3.5">Nominal</th>
                                    <th class="px-5 py-3.5">Status</th>
                                    <th class="px-5 py-3.5">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-alpine-line">
                                @forelse ($dendas as $d)
                                    <tr class="hover:bg-alpine-iceSoft/60 transition">
                                        <td class="px-5 py-4 font-bold text-alpine-navy whitespace-nowrap">#{{ $d->id ?? '-' }}</td>
                                        <td class="px-5 py-4 text-slate-700">{{ $d->alasan ?? $d->jenis ?? $d->keterangan ?? '-' }}</td>
                                        <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format((float) ($d->nominal ?? $d->jumlah ?? 0), 0, ',', '.') }}</td>
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold uppercase">{{ $d->status ?? '-' }}</span>
                                        </td>
                                        <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                            {{ !empty($d->created_at) ? \Carbon\Carbon::parse($d->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">
                                            Belum ada data denda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </main>
    </div>

</body>
</html>
