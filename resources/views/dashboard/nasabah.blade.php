<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">
            Dashboard Nasabah &mdash; {{ $user->name }}
        </h2>
        <a href="{{ route('penarikan.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
            + Ajukan Tarik Saldo
        </a>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-emerald-600 text-white p-5 rounded-xl shadow-sm">
            <p class="text-xs font-semibold text-emerald-100 uppercase">Saldo Aktif Anda</p>
            <p class="text-2xl font-bold mt-1">Rp {{ number_format($user->saldo, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Sampah Disetor</p>
            <p class="text-2xl font-bold text-sky-600 mt-1">{{ number_format($totalBerat, 2, ',', '.') }} kg</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Jumlah Transaksi Setor</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalSetoran }} Kali</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Penarikan Diproses</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $penarikanPending }} Pengajuan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Daftar Harga Sampah Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-3">Jenis Sampah</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3 text-right">Harga / kg</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($katalogSampah as $sampah)
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $sampah->nama_sampah }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $sampah->kategori }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-700">
                                    Rp {{ number_format($sampah->harga_per_kg, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Setoran Terakhir Anda</h3>
                <a href="{{ route('setoran.index') }}" class="text-sm text-emerald-600 hover:underline">Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Berat</th>
                            <th class="px-5 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($riwayatSetoran as $setoran)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="font-medium">{{ $setoran->tanggal_setor->format('d/m/Y') }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $setoran->kode_transaksi }}</div>
                                </td>
                                <td class="px-5 py-3 text-right">{{ number_format($setoran->total_berat, 2, ',', '.') }} kg</td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-700">
                                    + Rp {{ number_format($setoran->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada riwayat setoran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>