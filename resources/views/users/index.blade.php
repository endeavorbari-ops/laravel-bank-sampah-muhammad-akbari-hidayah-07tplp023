<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800">Kelola Data Pengguna</h2>
        <a href="{{ route('users.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">
            + Tambah Pengguna
        </a>
    </x-slot>

    <div class="mb-4 flex flex-wrap gap-2 text-xs font-semibold">
        <a href="{{ route('users.index') }}"
           class="px-3 py-1.5 rounded-lg {{ !$roleFilter ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
            Semua Role
        </a>
        <a href="{{ route('users.index', ['role' => 'admin']) }}"
           class="px-3 py-1.5 rounded-lg {{ $roleFilter === 'admin' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
            Admin
        </a>
        <a href="{{ route('users.index', ['role' => 'petugas']) }}"
           class="px-3 py-1.5 rounded-lg {{ $roleFilter === 'petugas' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
            Petugas
        </a>
        <a href="{{ route('users.index', ['role' => 'nasabah']) }}"
           class="px-3 py-1.5 rounded-lg {{ $roleFilter === 'nasabah' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
            Nasabah
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Nama Lengkap</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3 text-right">Saldo Nasabah</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($users as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-medium">{{ $item->name }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $item->email }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-full uppercase font-semibold
                                    {{ $item->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($item->role === 'petugas' ? 'bg-sky-100 text-sky-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $item->role }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-slate-500">{{ $item->no_hp ?? '-' }}</td>
                            <td class="px-6 py-3 text-right font-semibold">
                                {{ $item->role === 'nasabah' ? 'Rp ' . number_format($item->saldo, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('users.edit', $item) }}"
                                   class="inline-block px-3 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800 hover:bg-amber-200">
                                    Edit
                                </a>
                                @if ($item->id !== Auth::id())
                                    <form action="{{ route('users.destroy', $item) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 text-xs font-semibold rounded bg-rose-100 text-rose-700 hover:bg-rose-200">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-slate-200">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>