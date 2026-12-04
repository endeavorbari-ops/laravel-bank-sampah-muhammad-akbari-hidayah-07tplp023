<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Master Data Jenis Sampah</h2>
        <a href="{{ route('jenis-sampah.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
            + Tambah Jenis Sampah
        </a>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Nama Jenis Sampah</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3 text-right">Harga Beli</th>
                        <th class="px-6 py-3 text-center">Satuan</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($jenisSampahs as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-mono font-semibold text-emerald-700">{{ $item->kode_sampah }}</td>
                            <td class="px-6 py-3 font-medium">{{ $item->nama_sampah }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-full bg-slate-100 text-slate-700 font-medium">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right font-semibold">
                                Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 text-center">{{ $item->satuan }}</td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('jenis-sampah.edit', $item) }}"
                                   class="inline-block px-3 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800 hover:bg-amber-200">
                                    Edit
                                </a>
                                <form action="{{ route('jenis-sampah.destroy', $item) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus jenis sampah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs font-semibold rounded bg-rose-100 text-rose-700 hover:bg-rose-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-slate-500">Belum ada data jenis sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-slate-200">
            {{ $jenisSampahs->links() }}
        </div>
    </div>
</x-app-layout>