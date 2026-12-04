<?php

namespace App\Http\Controllers;

use App\Models\Penarikan;
use App\Models\Setoran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $setorans = Setoran::with(['nasabah', 'petugas'])
            ->whereBetween('tanggal_setor', [$dari, $sampai])
            ->latest('tanggal_setor')
            ->get();

        $penarikans = Penarikan::with(['nasabah', 'petugas'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal_diproses', [$dari, $sampai])
            ->latest('tanggal_diproses')
            ->get();

        $totalBerat = $setorans->sum('total_berat');
        $totalSetoran = $setorans->sum('total_harga');
        $totalPenarikan = $penarikans->sum('jumlah_tarik');

        return view('laporan.index', compact(
            'dari',
            'sampai',
            'setorans',
            'penarikans',
            'totalBerat',
            'totalSetoran',
            'totalPenarikan'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $setorans = Setoran::with(['nasabah', 'petugas'])
            ->whereBetween('tanggal_setor', [$dari, $sampai])
            ->latest('tanggal_setor')
            ->get();

        $penarikans = Penarikan::with(['nasabah', 'petugas'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal_diproses', [$dari, $sampai])
            ->latest('tanggal_diproses')
            ->get();

        $totalBerat = $setorans->sum('total_berat');
        $totalSetoran = $setorans->sum('total_harga');
        $totalPenarikan = $penarikans->sum('jumlah_tarik');

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'dari',
            'sampai',
            'setorans',
            'penarikans',
            'totalBerat',
            'totalSetoran',
            'totalPenarikan'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan-Bank-Sampah-{$dari}-sd-{$sampai}.pdf");
    }
}