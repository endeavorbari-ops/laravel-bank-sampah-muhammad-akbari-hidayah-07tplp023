<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Bukti Transaksi Setoran</h2>
        <div class="space-x-2">
            <button onclick="window.print()"
                    class="bg-slate-700 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Cetak Struk
            </button>
            <a href="{{ route('setoran.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <div class="flex justify-between items-start border-b border-slate-200 pb-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-emerald-700">BANK SAMPAH DIGITAL</h3>
                <p class="text-xs text-slate-500">Bukti Setoran Sampah & Penambahan Saldo Nasabah</p>
            </div>
            <div class="text-right">
                <span class="font-mono font-bold text-base text-slate-800">{{ $setoran->kode_transaksi }}</span>
                <p class="text-xs text-slate-500">Tanggal: {{ $setoran->tanggal_setor->format('d F Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6 bg-slate-50 p-4 rounded-lg">
            <div>
                <p class="text-xs text-slate-500">Nama Nasabah</p>
                <p class="font-semibold">{{ $setoran->nasabah->name }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $setoran->nasabah->alamat ?? '-' }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500">Petugas Penerima</p>
                <p class="font-semibold">{{ $setoran->petugas->name }}</p>
                <p class="text-xs text-slate-500 mt-1">Catatan: {{ $setoran->catatan ?? '-' }}</p>
            </div>
        </div>

        <table class="w-full text-sm text-left border border-slate-200 mb-6">
            <thead class="bg-slate-100 text-slate-700 text-xs uppercase">
                <tr>
                    <th class="px-4 py-2.5 border-b">No</th>
                    <th class="px-4 py-2.5 border-b">Jenis Sampah</th>
                    <th class="px-4 py-2.5 border-b text-right">Harga/kg</th>
                    <th class="px-4 py-2.5 border-b text-right">Berat</th>
                    <th class="px-4 py-2.5 border-b text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($setoran->details as $idx => $detail)
                    <tr>
                        <td class="px-4 py-2.5">{{ $idx + 1 }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $detail->jenisSampah->nama_sampah }}</td>
                        <td class="px-4 py-2.5 text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-4 py-2.5 text-right">{{ number_format($detail->berat, 2, ',', '.') }} kg</td>
                        <td class="px-4 py-2.5 text-right font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-emerald-50 font-bold">
                <tr>
                    <td colspan="3" class="px-4 py-3 text-right">TOTAL SETORAN:</td>
                    <td class="px-4 py-3 text-right">{{ number_format($setoran->total_berat, 2, ',', '.') }} kg</td>
                    <td class="px-4 py-3 text-right text-emerald-700 text-base">Rp {{ number_format($setoran->total_harga, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <p class="text-xs text-center text-slate-400">
            Saldo telah otomatis ditambahkan ke akun nasabah sebesar Rp {{ number_format($setoran->total_harga, 0, ',', '.') }}.
        </p>
    </div>
</x-app-layout>