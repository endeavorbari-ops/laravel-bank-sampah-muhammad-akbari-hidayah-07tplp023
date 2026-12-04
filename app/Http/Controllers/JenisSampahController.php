<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $jenisSampahs = JenisSampah::orderBy('kode_sampah')->paginate(10);
        return view('jenis_sampah.index', compact('jenisSampahs'));
    }

    public function create()
    {
        return view('jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_sampah' => 'required|string|max:20|unique:jenis_sampahs,kode_sampah',
            'nama_sampah' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga_per_kg' => 'required|numeric|min:100',
            'satuan' => 'required|string|max:20',
        ]);

        JenisSampah::create($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Data jenis sampah berhasil ditambahkan.');
    }

    public function edit(JenisSampah $jenisSampah)
    {
        return view('jenis_sampah.edit', compact('jenisSampah'));
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'kode_sampah' => 'required|string|max:20|unique:jenis_sampahs,kode_sampah,' . $jenisSampah->id,
            'nama_sampah' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga_per_kg' => 'required|numeric|min:100',
            'satuan' => 'required|string|max:20',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Data jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenisSampah)
    {
        if ($jenisSampah->detailSetorans()->exists()) {
            return back()->with('error', 'Jenis sampah tidak dapat dihapus karena sudah dipakai di transaksi.');
        }

        $jenisSampah->delete();

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Data jenis sampah berhasil dihapus.');
    }
}