<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #2d4499; color: #fff; }
        tr:nth-child(even) td { background: #f3f4f8; }
    </style>
</head>
<body>
    <h2>Data Pasien</h2>
    <p class="sub">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Email</th><th>No. KTP</th>
                <th>No. HP</th><th>Alamat</th><th>No. RM</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pasiens as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->no_ktp }}</td>
                <td>{{ $p->no_hp }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->no_rm }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>