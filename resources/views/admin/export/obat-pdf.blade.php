<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Obat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #2d4499; color: #fff; }
        tr:nth-child(even) td { background: #f3f4f8; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>Data Obat</h2>
    <p class="sub">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Obat</th><th>Kemasan</th>
                <th class="right">Harga</th><th class="right">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($obats as $i => $o)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $o->nama_obat }}</td>
                <td>{{ $o->kemasan }}</td>
                <td class="right">Rp {{ number_format($o->harga, 0, ',', '.') }}</td>
                <td class="right">{{ $o->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>