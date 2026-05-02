<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Stok Obat</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN PERSEDIAAN OBAT</h2>
        <p>Puskesmas Margahayu Selatan - Tanggal: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Jenis Obat</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $d)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $d->nama_obat }}</td>
                <td>{{ $d->jenis->nama_jenis ?? '-' }}</td>
                <td>{{ $d->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>