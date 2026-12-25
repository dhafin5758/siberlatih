<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Challenge (RPT-02)</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18181b; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        p { font-size: 10px; color: #52525b; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d4d4d8; padding: 6px 8px; text-align: left; }
        th { background-color: #f4f4f5; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Rekap Challenge (RPT-02) — SiberLatih SMKN 4</h1>
    <p>Dicetak pada: {{ now()->format('Y-m-d H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Judul Challenge</th>
                <th>Kategori</th>
                <th>Kesulitan</th>
                <th>Poin</th>
                <th>Status</th>
                <th>Author</th>
                <th>Total Solve</th><th>Siswa berhasil (%)</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($challenges as $row)
                <tr>
                    <td>{{ $row['title'] }}</td>
                    <td>{{ $row['category'] }}</td>
                    <td>{{ $row['difficulty'] }}</td>
                    <td>{{ $row['points'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['author'] }}</td>
                    <td>{{ $row['solves_count'] }}</td><td>{{ $row['success_rate'] }}</td>
                    <td>{{ $row['created_at'] }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
