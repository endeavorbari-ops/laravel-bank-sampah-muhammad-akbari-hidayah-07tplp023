<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Laporan Transaksi Bank Sampah</h2>
        <a href="{{ route('laporan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}"
           class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
            Download Laporan PDF
        </a>
    </x-slot>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">
        <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" required
                       class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" required
                       class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <button type="submit"
                    class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Sampah Masuk</p>
            <p class="text-2xl font-bold text-sky-600 mt-1">{{ number_format($totalBerat, 2, ',', '.') }} kg</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Nilai Setoran</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Penarikan Disetujui</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">Rp {{ number_format($totalPenarikan, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-800">
            Rincian Setoran Sampah ({{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }})
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Nasabah</th>
                        <th class="px-6 py-3 text-right">Berat (kg)</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($setorans as $s)
                        <tr>
                            <td class="px-6 py-3 font-mono">{{ $s->kode_transaksi }}</td>
                            <td class="px-6 py-3">{{ $s->tanggal_setor->format('d/m/Y') }}</td>
                            <td class="px-6 py-3">{{ $s->nasabah->name }}</td>
                            <td class="px-6 py-3 text-right">{{ number_format($s->total_berat, 2, ',', '.') }}</td>
                            <td class="px-6 py-3 text-right font-semibold">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-5 text-center text-slate-500">Tidak ada transaksi setoran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 font-bold text-slate-800">
            Rincian Penarikan Saldo Disetujui
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Tanggal Cair</th>
                        <th class="px-6 py-3">Nasabah</th>
                        <th class="px-6 py-3">Metode</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($penarikans as $p)
                        <tr>
                            <td class="px-6 py-3 font-mono">{{ $p->kode_penarikan }}</td>
                            <td class="px-6 py-3">{{ $p->tanggal_diproses?->format('d/m/Y') }}</td>
                            <td class="px-6 py-3">{{ $p->nasabah->name }}</td>
                            <td class="px-6 py-3 uppercase">{{ $p->metode }}</td>
                            <td class="px-6 py-3 text-right font-semibold">Rp {{ number_format($p->jumlah_tarik, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-5 text-center text-slate-500">Tidak ada penarikan saldo pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>