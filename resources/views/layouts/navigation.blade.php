<nav x-data="{ open: false }" class="bg-emerald-700 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 font-bold text-lg tracking-tight">
                    <span class="bg-white text-emerald-700 px-2 py-0.5 rounded font-extrabold text-sm">BS</span>
                    <span>Bank Sampah</span>
                </a>

                <div class="hidden md:flex items-center space-x-1 text-sm font-medium">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-md {{ request()->routeIs('dashboard') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        Dashboard
                    </a>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('jenis-sampah.index') }}"
                           class="px-3 py-2 rounded-md {{ request()->routeIs('jenis-sampah.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                            Jenis Sampah
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-2 rounded-md {{ request()->routeIs('users.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                            Data Pengguna
                        </a>
                    @endif

                    <a href="{{ route('setoran.index') }}"
                       class="px-3 py-2 rounded-md {{ request()->routeIs('setoran.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        {{ Auth::user()->role === 'nasabah' ? 'Riwayat Setoran' : 'Setoran Sampah' }}
                    </a>

                    <a href="{{ route('penarikan.index') }}"
                       class="px-3 py-2 rounded-md {{ request()->routeIs('penarikan.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        Penarikan Saldo
                    </a>

                    @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                        <a href="{{ route('laporan.index') }}"
                           class="px-3 py-2 rounded-md {{ request()->routeIs('laporan.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-600' }}">
                            Laporan PDF
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <span class="text-xs uppercase tracking-wider bg-emerald-900/60 px-2.5 py-1 rounded-full font-semibold">
                    {{ Auth::user()->role }}
                </span>

                <div class="relative" x-data="{ dropdown: false }">
                    <button @click="dropdown = !dropdown" class="flex items-center space-x-1 text-sm font-medium hover:text-emerald-200">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="dropdown" @click.away="dropdown = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 text-slate-700 z-50 border border-slate-200">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-slate-100">
                            Profil Akun
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-slate-100">
                                Keluar (Logout)
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="open = !open" class="p-2 rounded-md text-emerald-100 hover:bg-emerald-600">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" class="md:hidden bg-emerald-800 px-4 pt-2 pb-4 space-y-1 text-sm">
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Dashboard</a>
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('jenis-sampah.index') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Jenis Sampah</a>
            <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Data Pengguna</a>
        @endif
        <a href="{{ route('setoran.index') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Setoran Sampah</a>
        <a href="{{ route('penarikan.index') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Penarikan Saldo</a>
        @if (in_array(Auth::user()->role, ['admin', 'petugas']))
            <a href="{{ route('laporan.index') }}" class="block px-3 py-2 rounded hover:bg-emerald-700">Laporan PDF</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-emerald-700">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 text-rose-200 font-semibold">Keluar (Logout)</button>
        </form>
    </div>
</nav>