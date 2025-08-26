<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 12px; }
        .meta { font-size: 11px; color: #555; text-align: right; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Laporan Pembayaran Siswa</h3>
    </div>
    <div class="meta">Dicetak: {{ $generatedAt->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Jenis</th>
                <th>Metode</th>
                <th>No. Kwitansi</th>
                <th class="right">Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php($total = 0)
            @foreach($payments as $i => $p)
                @php($total += (float) $p->amount)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($p->payment_date)->format('d/m/Y') }}</td>
                    <td>{{ optional($p->student)->name }}</td>
                    <td>{{ $p->payment_type }}</td>
                    <td>{{ $p->payment_method }}</td>
                    <td>{{ $p->receipt_number }}</td>
                    <td class="right">{{ number_format((float) $p->amount, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($p->status) }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="6" class="right">TOTAL</th>
                <th class="right">{{ number_format($total, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
