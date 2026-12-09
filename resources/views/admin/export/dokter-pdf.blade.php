<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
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
    <h2>Data Dokter</h2>
    <p class="sub">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Email</th><th>No. KTP</th>
                <th>No. HP</th><th>Alamat</th><th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dokters as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->email }}</td>
                <td>{{ $d->no_ktp }}</td>
                <td>{{ $d->no_hp }}</td>
                <td>{{ $d->alamat }}</td>
                <td>{{ $d->poli->nama_poli ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>