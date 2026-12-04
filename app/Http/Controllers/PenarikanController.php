<?php

namespace App\Http\Controllers;

use App\Models\Penarikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenarikanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Penarikan::with(['nasabah', 'petugas'])->latest('tanggal_pengajuan');

        if ($user->role === 'nasabah') {
            $query->where('nasabah_id', $user->id);
        }

        $penarikans = $query->paginate(10);

        return view('penarikan.index', compact('penarikans'));
    }

    public function create()
    {
        $user = Auth::user();
        return view('penarikan.create', compact('user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'jumlah_tarik' => 'required|numeric|min:5000|max:' . $user->saldo,
            'metode' => 'required|in:tunai,transfer',
            'no_rekening' => 'required_if:metode,transfer|nullable|string|max:100',
        ], [
            'jumlah_tarik.min' => 'Minimal penarikan saldo adalah Rp 5.000.',
            'jumlah_tarik.max' => 'Nominal penarikan melebihi saldo aktif Anda.',
            'no_rekening.required_if' => 'Nomor rekening / e-wallet wajib diisi jika memilih transfer.',
        ]);

        Penarikan::create([
            'kode_penarikan' => 'TRK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'nasabah_id' => $user->id,
            'tanggal_pengajuan' => now()->toDateString(),
            'jumlah_tarik' => $validated['jumlah_tarik'],
            'metode' => $validated['metode'],
            'no_rekening' => $validated['no_rekening'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('penarikan.index')
            ->with('success', 'Pengajuan penarikan berhasil dikirim dan menunggu persetujuan petugas.');
    }

    public function verifikasi(Request $request, Penarikan $penarikan)
    {
        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $penarikan) {
            $lockedPenarikan = Penarikan::where('id', $penarikan->id)->lockForUpdate()->firstOrFail();

            if ($lockedPenarikan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan penarikan ini sudah diproses sebelumnya.',
                ]);
            }

            if ($validated['status'] === 'disetujui') {
                $nasabah = User::where('id', $lockedPenarikan->nasabah_id)->lockForUpdate()->firstOrFail();

                if ($nasabah->saldo < $lockedPenarikan->jumlah_tarik) {
                    throw ValidationException::withMessages([
                        'status' => 'Saldo nasabah tidak mencukupi untuk disetujui.',
                    ]);
                }

                $nasabah->decrement('saldo', $lockedPenarikan->jumlah_tarik);
            }

            $lockedPenarikan->update([
                'status' => $validated['status'],
                'petugas_id' => Auth::id(),
                'tanggal_diproses' => now()->toDateString(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return back()->with('success', 'Status penarikan saldo berhasil diperbarui.');
    }
}