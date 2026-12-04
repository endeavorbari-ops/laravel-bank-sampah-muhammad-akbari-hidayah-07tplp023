<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bank Sampah</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; color: #047857; font-size: 16px; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #475569; }
        .summary { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .summary td { border: 1px solid #cbd5e1; padding: 8px; background: #f8fafc; width: 33.3%; }
        .summary strong { display: block; font-size: 13px; color: #0f172a; margin-top: 3px; }
        h3 { font-size: 12px; margin: 14px 0 6px; color: #0f172a; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background: #047857; color: #ffffff; padding: 6px 8px; text-align: left; font-size: 10px; }
        table.data td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        .right { text-align: right; }
        .footer { margin-top: 24px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN REKAPITULASI BANK SAMPAH DIGITAL</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
        <p>Oleh: Muhammad Akbari Hidayah (07TPLP023) &bull; Universitas Pamulang</p>
    </div>

    <table class="summary">
        <tr>
            <td>Total Sampah Terkumpul<strong>{{ number_format($totalBerat, 2, ',', '.') }} kg</strong></td>
            <td>Total Nilai Setoran<strong>Rp {{ number_format($totalSetoran, 0, ',', '.') }}</strong></td>
            <td>Total Penarikan Cair<strong>Rp {{ number_format($totalPenarikan, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <h3>A. Daftar Transaksi Setoran Sampah</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Nama Nasabah</th>
                <th>Petugas</th>
                <th class="right">Berat (kg)</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($setorans as $s)
                <tr>
                    <td>{{ $s->kode_transaksi }}</td>
                    <td>{{ $s->tanggal_setor->format('d/m/Y') }}</td>
                    <td>{{ $s->nasabah->name }}</td>
                    <td>{{ $s->petugas->name }}</td>
                    <td class="right">{{ number_format($s->total_berat, 2, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">Tidak ada data setoran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>B. Daftar Penarikan Saldo Disetujui</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal Cair</th>
                <th>Nama Nasabah</th>
                <th>Metode</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penarikans as $p)
                <tr>
                    <td>{{ $p->kode_penarikan }}</td>
                    <td>{{ $p->tanggal_diproses?->format('d/m/Y') }}</td>
                    <td>{{ $p->nasabah->name }}</td>
                    <td>{{ strtoupper($p->metode) }}</td>
                    <td class="right">Rp {{ number_format($p->jumlah_tarik, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Tidak ada data penarikan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
        <br><br>
        <p><strong>Admin Bank Sampah</strong></p>
    </div>
</body>
</html>