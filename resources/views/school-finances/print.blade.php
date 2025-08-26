<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Keuangan Sekolah</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 12px; }
        .meta { font-size: 11px; color: #555; text-align: right; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        .right { text-align: right; }
        .summary { margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Laporan Keuangan Sekolah</h3>
    </div>
    <div class="meta">Dicetak: {{ $generatedAt->format('d/m/Y H:i') }}</div>

    <div class="summary">
        <strong>Total Pemasukan:</strong> Rp {{ number_format((float) $totalIncome, 0, ',', '.') }}<br>
        <strong>Total Pengeluaran:</strong> Rp {{ number_format((float) $totalExpense, 0, ',', '.') }}<br>
        <strong>Saldo:</strong> Rp {{ number_format((float) $balance, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th class="right">Jumlah</th>
                <th>No. Bukti</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($finances as $i => $f)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($f->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $f->transaction_type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td>{{ $f->category }}</td>
                    <td class="right">{{ number_format((float) $f->amount, 0, ',', '.') }}</td>
                    <td>{{ $f->receipt_number }}</td>
                    <td>{{ $f->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
