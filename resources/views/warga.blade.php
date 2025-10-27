<!DOCTYPE html>
<html>
<head>
    <title>Daftar Laporan Sampah</title>
</head>
<body>
    <h2>Daftar Laporan Sampah - GlowUp Bandung</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(count($laporan) > 0)
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Jenis Sampah</th>
                <th>Deskripsi</th>
            </tr>

            @foreach($laporan as $lap)
            <tr>
                <td>{{ $lap->id }}</td>
                <td>{{ $lap->nama }}</td>
                <td>{{ $lap->nik }}</td>
                <td>{{ $lap->alamat }}</td>
                <td>{{ $lap->jenis_sampah }}</td>
                <td>{{ $lap->deskripsi }}</td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Belum ada data laporan.</p>
    @endif
</body>
</html>
