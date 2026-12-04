<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Input Transaksi Setoran Sampah</h2>
        <a href="{{ route('setoran.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali</a>
    </x-slot>

    @php
        $daftarHarga = $jenisSampahs->pluck('harga_per_kg', 'id');
    @endphp

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200"
         x-data="{
             hargaMap: {{ $daftarHarga->toJson() }},
             items: [{ jenis_sampah_id: '', berat: '' }],
             tambahBaris() {
                 this.items.push({ jenis_sampah_id: '', berat: '' });
             },
             hapusBaris(index) {
                 if (this.items.length > 1) {
                     this.items.splice(index, 1);
                 }
             },
             subtotal(item) {
                 const harga = parseFloat(this.hargaMap[item.jenis_sampah_id] || 0);
                 const berat = parseFloat(item.berat || 0);
                 return harga * berat;
             },
             totalBerat() {
                 return this.items.reduce((sum, item) => sum + parseFloat(item.berat || 0), 0);
             },
             totalHarga() {
                 return this.items.reduce((sum, item) => sum + this.subtotal(item), 0);
             },
             formatRupiah(angka) {
                 return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
             }
         }">

        <form action="{{ route('setoran.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Nasabah</label>
                    <select name="nasabah_id" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Pilih Nasabah --</option>
                        @foreach ($nasabahs as $nasabah)
                            <option value="{{ $nasabah->id }}" {{ old('nasabah_id') == $nasabah->id ? 'selected' : '' }}>
                                {{ $nasabah->name }} ({{ $nasabah->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Setor</label>
                    <input type="date" name="tanggal_setor" value="{{ old('tanggal_setor', date('Y-m-d')) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Sampah sudah dipilah"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-slate-800 text-sm">Rincian Sampah yang Disetor</h3>
                    <button type="button" @click="tambahBaris()"
                            class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold">
                        + Tambah Baris Sampah
                    </button>
                </div>

                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-2.5">Jenis Sampah</th>
                                <th class="px-4 py-2.5 w-40">Berat (kg)</th>
                                <th class="px-4 py-2.5 text-right w-44">Estimasi Subtotal</th>
                                <th class="px-4 py-2.5 text-center w-20">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="px-4 py-2.5">
                                        <select :name="`items[${index}][jenis_sampah_id]`" x-model="item.jenis_sampah_id" required
                                                class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            <option value="">-- Pilih Jenis Sampah --</option>
                                            @foreach ($jenisSampahs as $js)
                                                <option value="{{ $js->id }}">
                                                    {{ $js->kode_sampah }} - {{ $js->nama_sampah }} (Rp {{ number_format($js->harga_per_kg, 0, ',', '.') }}/kg)
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <input type="number" :name="`items[${index}][berat]`" x-model="item.berat"
                                               step="0.1" min="0.1" placeholder="0.0" required
                                               class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-slate-700" x-text="formatRupiah(subtotal(item))"></td>
                                    <td class="px-4 py-2.5 text-center">
                                        <button type="button" @click="hapusBaris(index)" x-show="items.length > 1"
                                                class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-semibold hover:bg-rose-200">
                                            X
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="bg-emerald-50 font-bold text-slate-800">
                            <tr>
                                <td class="px-4 py-3 text-right">TOTAL KESELURUHAN:</td>
                                <td class="px-4 py-3" x-text="totalBerat().toFixed(2) + ' kg'"></td>
                                <td class="px-4 py-3 text-right text-emerald-700 text-base" x-text="formatRupiah(totalHarga())"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('setoran.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm">
                    Simpan Transaksi & Tambah Saldo
                </button>
            </div>
        </form>
    </div>
</x-app-layout>