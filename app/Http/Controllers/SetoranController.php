<?php

namespace App\Http\Controllers;

use App\Models\DetailSetoran;
use App\Models\JenisSampah;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SetoranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Setoran::with(['nasabah', 'petugas'])->latest('tanggal_setor');

        if ($user->role === 'nasabah') {
            $query->where('nasabah_id', $user->id);
        }

        $setorans = $query->paginate(10);

        return view('setoran.index', compact('setorans'));
    }

    public function create()
    {
        $nasabahs = User::where('role', 'nasabah')->orderBy('name')->get();
        $jenisSampahs = JenisSampah::orderBy('nama_sampah')->get();

        return view('setoran.create', compact('nasabahs', 'jenisSampahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id' => 'required|exists:users,id',
            'tanggal_setor' => 'required|date',
            'catatan' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.jenis_sampah_id' => 'required|exists:jenis_sampahs,id',
            'items.*.berat' => 'required|numeric|min:0.1',
        ]);

        DB::transaction(function () use ($validated) {
            $kodeTransaksi = 'STR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $setoran = Setoran::create([
                'kode_transaksi' => $kodeTransaksi,
                'nasabah_id' => $validated['nasabah_id'],
                'petugas_id' => Auth::id(),
                'tanggal_setor' => $validated['tanggal_setor'],
                'total_berat' => 0,
                'total_harga' => 0,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $totalBerat = 0;
            $totalHarga = 0;

            foreach ($validated['items'] as $item) {
                $jenis = JenisSampah::findOrFail($item['jenis_sampah_id']);
                $berat = (float) $item['berat'];
                $subtotal = $berat * (float) $jenis->harga_per_kg;

                DetailSetoran::create([
                    'setoran_id' => $setoran->id,
                    'jenis_sampah_id' => $jenis->id,
                    'berat' => $berat,
                    'harga_satuan' => $jenis->harga_per_kg,
                    'subtotal' => $subtotal,
                ]);

                $totalBerat += $berat;
                $totalHarga += $subtotal;
            }

            $setoran->update([
                'total_berat' => $totalBerat,
                'total_harga' => $totalHarga,
            ]);

            User::where('id', $validated['nasabah_id'])->increment('saldo', $totalHarga);
        });

        return redirect()->route('setoran.index')
            ->with('success', 'Setoran sampah berhasil dicatat dan saldo nasabah otomatis bertambah.');
    }

    public function show(Setoran $setoran)
    {
        $user = Auth::user();
        if ($user->role === 'nasabah' && $setoran->nasabah_id !== $user->id) {
            abort(403, 'Anda tidak berhak melihat transaksi nasabah lain.');
        }

        $setoran->load(['nasabah', 'petugas', 'details.jenisSampah']);

        return view('setoran.show', compact('setoran'));
    }
}