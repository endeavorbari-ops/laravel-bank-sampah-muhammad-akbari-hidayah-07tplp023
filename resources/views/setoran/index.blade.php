<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">
            {{ Auth::user()->role === 'nasabah' ? 'Riwayat Setoran Sampah Saya' : 'Data Transaksi Setoran Sampah' }}
        </h2>
        @if (in_array(Auth::user()->role, ['admin', 'petugas']))
            <a href="{{ route('setoran.create') }}"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
                + Input Setoran Baru
            </a>
        @endif
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode Transaksi</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Nasabah</th>
                        <th class="px-6 py-3">Petugas</th>
                        <th class="px-6 py-3 text-right">Total Berat</th>
                        <th class="px-6 py-3 text-right">Total Nominal</th>
                        <th class="px-6 py-3 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($setorans as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-mono font-semibold text-emerald-700">{{ $item->kode_transaksi }}</td>
                            <td class="px-6 py-3">{{ $item->tanggal_setor->format('d/m/Y') }}</td>
                            <td class="px-6 py-3 font-medium">{{ $item->nasabah->name }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $item->petugas->name }}</td>
                            <td class="px-6 py-3 text-right">{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                            <td class="px-6 py-3 text-right font-semibold text-emerald-700">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-center">
                                <a href="{{ route('setoran.show', $item) }}"
                                   class="inline-block px-3 py-1 text-xs font-semibold rounded bg-sky-100 text-sky-800 hover:bg-sky-200">
                                    Struk / Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-slate-500">Belum ada transaksi setoran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-slate-200">
            {{ $setorans->links() }}
        </div>
    </div>
</x-app-layout>