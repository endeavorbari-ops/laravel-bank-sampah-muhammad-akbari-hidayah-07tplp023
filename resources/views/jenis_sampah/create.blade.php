<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Tambah Jenis Sampah</h2>
        <a href="{{ route('jenis-sampah.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali</a>
    </x-slot>

    <div class="max-w-2xl bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <form action="{{ route('jenis-sampah.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Sampah</label>
                    <input type="text" name="kode_sampah" value="{{ old('kode_sampah') }}" placeholder="Contoh: SMP-006" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="kategori" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="Plastik" {{ old('kategori') == 'Plastik' ? 'selected' : '' }}>Plastik</option>
                        <option value="Kertas" {{ old('kategori') == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                        <option value="Logam" {{ old('kategori') == 'Logam' ? 'selected' : '' }}>Logam</option>
                        <option value="Kaca" {{ old('kategori') == 'Kaca' ? 'selected' : '' }}>Kaca</option>
                        <option value="Elektronik" {{ old('kategori') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Jenis Sampah</label>
                <input type="text" name="nama_sampah" value="{{ old('nama_sampah') }}" placeholder="Contoh: Botol Kaca Bening" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli (Rp)</label>
                    <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg') }}" min="100" step="100" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan', 'kg') }}" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end space-x-2">
                <a href="{{ route('jenis-sampah.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Data</button>
            </div>
        </form>
    </div>
</x-app-layout>
