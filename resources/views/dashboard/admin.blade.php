<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">
            Dashboard {{ ucfirst($user->role) }}
        </h2>
        <a href="{{ route('setoran.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
            + Input Setoran Baru
        </a>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Nasabah</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalNasabah }} Orang</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Saldo Nasabah</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalSaldoNasabah, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Sampah Terkumpul</p>
            <p class="text-2xl font-bold text-sky-600 mt-1">{{ number_format($totalBeratTerkumpul, 2, ',', '.') }} kg</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Penarikan Pending</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $penarikanPending }} Pengajuan</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">5 Transaksi Setoran Terbaru</h3>
            <a href="{{ route('setoran.index') }}" class="text-sm text-emerald-600 hover:underline font-medium">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Nasabah</th>
                        <th class="px-6 py-3">Petugas</th>
                        <th class="px-6 py-3 text-right">Total Berat</th>
                        <th class="px-6 py-3 text-right">Total Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($setoranTerbaru as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-mono font-semibold text-emerald-700">{{ $item->kode_transaksi }}</td>
                            <td class="px-6 py-3">{{ $item->tanggal_setor->format('d/m/Y') }}</td>
                            <td class="px-6 py-3 font-medium">{{ $item->nasabah->name }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $item->petugas->name }}</td>
                            <td class="px-6 py-3 text-right">{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                            <td class="px-6 py-3 text-right font-semibold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-slate-500">Belum ada data setoran sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>