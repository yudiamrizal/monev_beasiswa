<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size: 11px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:4px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">Laporan Daftar Mahasiswa</h3>

<table>
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Jenis Kelamin</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mahasiswas as $m)
        <tr>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->prodi }}</td>
            <td>{{ $m->jeniskelamin }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
