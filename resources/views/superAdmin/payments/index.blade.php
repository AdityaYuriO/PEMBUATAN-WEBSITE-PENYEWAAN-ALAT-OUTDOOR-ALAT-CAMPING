<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Payments Midtrans — Super Admin RimbaRent</title>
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
                <h1 class="text-xl font-extrabold text-alpine-navy tracking-tight">Payments Midtrans</h1>
                <p class="text-xs text-slate-400 mt-0.5">Pantau seluruh status pembayaran gateway Midtrans</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SU', 0, 2)) }}
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-6">
            <div>
                <h2 class="text-xl font-extrabold text-alpine-navy tracking-tight lg:hidden">Payments Midtrans</h2>
                <p class="text-xs text-slate-500 mt-0.5 lg:hidden">Pantau seluruh status pembayaran gateway Midtrans</p>
            </div>

            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-gradient-to-br from-alpine-navy to-alpine-blueDark text-white rounded-3xl p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sky-200">Total Settlement</p>
                    <p class="text-2xl font-extrabold mt-2">Rp {{ number_format($totalSettlement ?? 0, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-sky-200 mt-1">{{ $countSettlement ?? 0 }} transaksi lunas</p>
                </div>
                <div class="bg-white rounded-3xl border border-alpine-line p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Semua Pembayaran</p>
                    <p class="text-2xl font-extrabold text-alpine-navy mt-2">{{ $countAll ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Total record Midtrans</p>
                </div>
                <div class="bg-white rounded-3xl border border-alpine-line p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pending</p>
                    <p class="text-2xl font-extrabold text-amber-500 mt-2">{{ $countPending ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Menunggu pembayaran</p>
                </div>
                <div class="bg-white rounded-3xl border border-alpine-line p-5 shadow-card">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Gagal / Kedaluwarsa</p>
                    <p class="text-2xl font-extrabold text-rose-500 mt-2">{{ $countFailed ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Expire / Cancel / Deny</p>
                </div>
            </div>

            <!-- Filter & Tabel -->
            <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
                <form method="GET" action="{{ route('superadmin.payments') }}" class="p-4 sm:p-5 border-b border-alpine-line flex flex-col sm:flex-row gap-3">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari order ID, metode, atau status..."
                           class="flex-1 px-4 py-2.5 rounded-2xl bg-alpine-iceSoft border border-alpine-iceBorder text-sm focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 outline-none">
                    <select name="status" class="px-4 py-2.5 rounded-2xl bg-alpine-iceSoft border border-alpine-iceBorder text-sm outline-none focus:border-alpine-blue">
                        <option value="">Semua Status</option>
                        <option value="settlement" {{ $status === 'settlement' ? 'selected' : '' }}>Settlement</option>
                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="capture" {{ $status === 'capture' ? 'selected' : '' }}>Capture</option>
                        <option value="expire" {{ $status === 'expire' ? 'selected' : '' }}>Expire</option>
                        <option value="cancel" {{ $status === 'cancel' ? 'selected' : '' }}>Cancel</option>
                    </select>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold transition">
                        Filter
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-alpine-iceSoft text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                            <tr>
                                <th class="px-5 py-3.5">Order ID</th>
                                <th class="px-5 py-3.5">Metode</th>
                                <th class="px-5 py-3.5">Nominal</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-alpine-line">
                            @forelse ($payments as $p)
                                @php
                                    $st = strtolower((string) ($p->transaction_status ?? 'pending'));
                                    $badge = match(true) {
                                        in_array($st, ['settlement', 'capture']) => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        $st === 'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-rose-50 text-rose-700 border-rose-200',
                                    };
                                @endphp
                                <tr class="hover:bg-alpine-iceSoft/60 transition">
                                    <td class="px-5 py-4 font-bold text-alpine-navy whitespace-nowrap">{{ $p->order_id ?? '-' }}</td>
                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ strtoupper($p->payment_type ?? '-') }}</td>
                                    <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format((float) ($p->gross_amount ?? 0), 0, ',', '.') }}</td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full border text-[11px] font-bold uppercase {{ $badge }}">{{ $st }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $p->created_at ? \Carbon\Carbon::parse($p->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">
                                        Belum ada data pembayaran Midtrans.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($payments->hasPages())
                    <div class="p-4 border-t border-alpine-line">
                        {{ $payments->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

</body>
</html>
