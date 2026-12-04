<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Data Penarikan Saldo</h2>
        @if (Auth::user()->role === 'nasabah')
            <a href="{{ route('penarikan.create') }}"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
                + Ajukan Tarik Saldo
            </a>
        @endif
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Nasabah</th>
                        <th class="px-5 py-3 text-right">Nominal Tarik</th>
                        <th class="px-5 py-3">Metode</th>
                        <th class="px-5 py-3">Status</th>
                        @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                            <th class="px-5 py-3 text-center">Verifikasi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($penarikans as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono font-semibold text-slate-700">{{ $item->kode_penarikan }}</td>
                            <td class="px-5 py-3">{{ $item->tanggal_pengajuan->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-medium">{{ $item->nasabah->name }}</td>
                            <td class="px-5 py-3 text-right font-bold text-slate-800">
                                Rp {{ number_format($item->jumlah_tarik, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="uppercase text-xs font-semibold">{{ $item->metode }}</span>
                                @if ($item->no_rekening)
                                    <div class="text-xs text-slate-500">{{ $item->no_rekening }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                @if ($item->status === 'pending')
                                    <span class="px-2.5 py-0.5 text-xs rounded-full bg-amber-100 text-amber-800 font-semibold">Pending</span>
                                @elseif ($item->status === 'disetujui')
                                    <span class="px-2.5 py-0.5 text-xs rounded-full bg-emerald-100 text-emerald-800 font-semibold">Disetujui</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-xs rounded-full bg-rose-100 text-rose-800 font-semibold">Ditolak</span>
                                @endif
                                @if ($item->keterangan)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $item->keterangan }}</div>
                                @endif
                            </td>

                            @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                                <td class="px-5 py-3 text-center">
                                    @if ($item->status === 'pending')
                                        <div class="flex justify-center space-x-1">
                                            <form action="{{ route('penarikan.verifikasi', $item) }}" method="POST"
                                                  onsubmit="return confirm('Setujui penarikan saldo ini? Saldo nasabah akan otomatis berkurang.')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="disetujui">
                                                <input type="hidden" name="keterangan" value="Dana telah dicairkan petugas">
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form action="{{ route('penarikan.verifikasi', $item) }}" method="POST"
                                                  onsubmit="return confirm('Tolak pengajuan penarikan ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <input type="hidden" name="keterangan" value="Pengajuan ditolak petugas">
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Oleh {{ $item->petugas->name ?? '-' }}</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-6 text-center text-slate-500">Belum ada data penarikan saldo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-slate-200">
            {{ $penarikans->links() }}
        </div>
    </div>
</x-app-layout>