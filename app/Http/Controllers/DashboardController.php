<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'nasabah') {
            $totalBerat = Setoran::where('nasabah_id', $user->id)->sum('total_berat');
            $totalSetoran = Setoran::where('nasabah_id', $user->id)->count();
            $penarikanPending = Penarikan::where('nasabah_id', $user->id)
                ->where('status', 'pending')
                ->count();
            $katalogSampah = JenisSampah::orderBy('kategori')->get();
            $riwayatSetoran = Setoran::with('petugas')
                ->where('nasabah_id', $user->id)
                ->latest('tanggal_setor')
                ->take(5)
                ->get();

            return view('dashboard.nasabah', compact(
                'user',
                'totalBerat',
                'totalSetoran',
                'penarikanPending',
                'katalogSampah',
                'riwayatSetoran'
            ));
        }

        // Data Dashboard untuk Admin & Petugas
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalSaldoNasabah = User::where('role', 'nasabah')->sum('saldo');
        $totalBeratTerkumpul = Setoran::sum('total_berat');
        $penarikanPending = Penarikan::where('status', 'pending')->count();
        $setoranTerbaru = Setoran::with(['nasabah', 'petugas'])
            ->latest('tanggal_setor')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'user',
            'totalNasabah',
            'totalSaldoNasabah',
            'totalBeratTerkumpul',
            'penarikanPending',
            'setoranTerbaru'
        ));
    }
}