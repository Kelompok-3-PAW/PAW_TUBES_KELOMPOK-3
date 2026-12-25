<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan {{ ucfirst($period) }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h1 { font-size: 18px; margin: 0; } h2 { font-size: 14px; margin: 20px 0 6px; }
        .meta { color: #555; margin: 4px 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 8px; } th { background: #eee; text-align: left; }
        .r { text-align: right; } .total td { font-weight: bold; background: #f6f6f6; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <h1>Laporan Pendapatan {{ ucfirst($period) }} — Klinik Kecantikan uDerma</h1>
    <p class="meta">
        Cabang: {{ $branchName }} · Periode: {{ $from->translatedFormat('d F Y') }} s.d. {{ $to->translatedFormat('d F Y') }}<br>
        Dicetak: {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}
    </p>

    <h2>Rekap per periode</h2>
    <table>
        <thead><tr><th>Periode</th><th class="r">Transaksi</th><th class="r">Pendapatan</th></tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr><td>{{ $r['label'] }}</td><td class="r">{{ $r['count'] }}</td><td class="r">@rupiah($r['total'])</td></tr>
            @empty
                <tr><td colspan="3">Tidak ada data.</td></tr>
            @endforelse
            <tr class="total"><td>Total</td><td class="r">{{ $totalCount }}</td><td class="r">@rupiah($totalRevenue)</td></tr>
        </tbody>
    </table>

    <h2>Rekap per cabang</h2>
    <table>
        <thead><tr><th>Cabang</th><th class="r">Transaksi</th><th class="r">Pendapatan</th></tr></thead>
        <tbody>
            @foreach ($perBranch as $b)
                <tr><td>{{ $b['name'] }}</td><td class="r">{{ $b['count'] }}</td><td class="r">@rupiah($b['total']) </td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
