<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat Keluar</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 12px; }
        .meta { font-size: 11px; color: #555; text-align: right; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Laporan Surat Keluar</h3>
    </div>
    <div class="meta">Dicetak: {{ $generatedAt->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Surat</th>
                <th>No. Surat</th>
                <th>Penerima</th>
                <th>Alamat</th>
                <th>Perihal</th>
                <th>Klasifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($outgoingLetters as $i => $l)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($l->letter_date)->format('d/m/Y') }}</td>
                    <td>{{ $l->letter_number }}</td>
                    <td>{{ $l->recipient_name }}</td>
                    <td>{{ $l->recipient_address }}</td>
                    <td>{{ $l->subject }}</td>
                    <td>{{ optional($l->classification)->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
