<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Langganan — RimbaRent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden">

    @include('layouts.superadmin-sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <nav class="flex items-center gap-2 text-xs">
                <a href="{{ route('superAdmin.paketLangganan') }}" class="text-stone-500 hover:text-rimba-primary font-medium">Paket & Langganan</a>
                <svg class="w-3.5 h-3.5 text-stone-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-stone-900 font-semibold">Tambah Paket</span>
            </nav>
        </header>

        <main class="p-6 lg:p-8 max-w-3xl w-full mx-auto space-y-6">
            <div>
                <h1 class="text-xl font-bold text-stone-900 tracking-tight">Tambah Paket Langganan</h1>
                <p class="text-xs text-stone-500 mt-1">Isi detail paket sesuai kolom tabel <code>paket_langganan</code>.</p>
            </div>

            <form action="{{ route('superAdmin.storePaket') }}" method="POST" class="bg-white rounded-xl border border-stone-200/90 shadow-sm p-6 space-y-5 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="name" class="block font-semibold text-stone-700">Nama Paket</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Pro Rimba" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        @error('name') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="harga_bulanan" class="block font-semibold text-stone-700">Harga Bulanan (Rp)</label>
                        <input type="number" step="0.01" min="0" id="harga_bulanan" name="harga_bulanan" value="{{ old('harga_bulanan') }}" placeholder="449000" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        @error('harga_bulanan') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="komisi" class="block font-semibold text-stone-700">Komisi Transaksi (%)</label>
                        <input type="number" step="0.01" min="0" max="100" id="komisi" name="komisi" value="{{ old('komisi') }}" placeholder="2.5" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        @error('komisi') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="max_produk" class="block font-semibold text-stone-700">Maksimal Produk</label>
                        <input type="text" id="max_produk" name="max_produk" value="{{ old('max_produk') }}" placeholder="Contoh: 250 atau Unlimited" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        @error('max_produk') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="slot_iklan" class="block font-semibold text-stone-700">Slot Iklan</label>
                        <input type="text" id="slot_iklan" name="slot_iklan" value="{{ old('slot_iklan') }}" placeholder="Contoh: 5 atau Unlimited" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        @error('slot_iklan') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="lencana" class="block font-semibold text-stone-700">Lencana Unggulan</label>
                        <select id="lencana" name="lencana" required
                            class="w-full h-10 px-3 rounded-2xl border border-stone-200 bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                            <option value="tidak" {{ old('lencana') === 'tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="aktif" {{ old('lencana') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        </select>
                        @error('lencana') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="fitur" class="block font-semibold text-stone-700">Daftar Fitur (1 fitur per baris)</label>
                        <textarea id="fitur" name="fitur" rows="5" required placeholder="Maks. 250 Unit Alat&#10;3 Cabang Lokasi&#10;Komisi Transaksi 2,5%&#10;Prioritas Pencarian"
                            class="w-full p-3 rounded-2xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">{{ old('fitur') }}</textarea>
                        @error('fitur') <p class="text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-stone-100">
                    <a href="{{ route('superAdmin.paketLangganan') }}" class="h-9 px-4 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 inline-flex items-center font-semibold text-stone-700">
                        Batal
                    </a>
                    <button type="submit" class="h-9 px-5 rounded-2xl bg-rimba-primary hover:bg-rimba-dark font-semibold text-white cursor-pointer">
                        Simpan Paket
                    </button>
                </div>
            </form>
        </main>
    </div>

</body>
</html>
