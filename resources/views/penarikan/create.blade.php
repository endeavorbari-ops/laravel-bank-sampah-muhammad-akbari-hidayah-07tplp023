<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Ajukan Penarikan Saldo</h2>
        <a href="{{ route('penarikan.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali</a>
    </x-slot>

    <div class="max-w-xl bg-white p-6 rounded-xl shadow-sm border border-slate-200"
         x-data="{ metode: '{{ old('metode', 'tunai') }}' }">

        <div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 flex justify-between items-center">
            <span class="text-sm text-emerald-900 font-medium">Saldo Aktif Tersedia:</span>
            <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($user->saldo, 0, ',', '.') }}</span>
        </div>

        <form action="{{ route('penarikan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Penarikan (Rp)</label>
                <input type="number" name="jumlah_tarik" value="{{ old('jumlah_tarik') }}"
                       min="5000" max="{{ (int) $user->saldo }}" step="1000" placeholder="Minimal Rp 5.000" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <p class="text-xs text-slate-400 mt-1">Minimal penarikan Rp 5.000 dan maksimal sebesar saldo aktif Anda.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Metode Pencairan</label>
                <select name="metode" x-model="metode" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="tunai">Tunai di Pos Bank Sampah</option>
                    <option value="transfer">Transfer Bank / E-Wallet</option>
                </select>
            </div>

            <div x-show="metode === 'transfer'">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Rekening / E-Wallet (Dana/GoPay/OVO/Bank)</label>
                <input type="text" name="no_rekening" value="{{ old('no_rekening') }}"
                       placeholder="Contoh: BCA 1234567890 a.n. Muhammad Akbari"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="pt-2 flex justify-end space-x-2">
                <a href="{{ route('penarikan.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>