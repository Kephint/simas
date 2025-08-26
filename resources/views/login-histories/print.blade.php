<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Riwayat Login</title>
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
        <h3>Laporan Riwayat Login</h3>
    </div>
    <div class="meta">Dicetak: {{ $generatedAt->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Login</th>
                <th>Waktu Logout</th>
                <th>Pengguna</th>
                <th>IP</th>
                <th>User Agent</th>
            </tr>
        </thead>
        <tbody>
            @foreach($histories as $i => $h)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($h->login_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ optional($h->logout_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ optional($h->user)->name }} ({{ optional($h->user)->role }})</td>
                    <td>{{ $h->ip_address }}</td>
                    <td>{{ $h->user_agent }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
