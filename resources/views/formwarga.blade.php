<!DOCTYPE html>
<html>
<head>
    <title>Form Laporan Sampah</title>
</head>
<body>
    <h2>Form Laporan Sampah - GlowUp Bandung</h2>
    <form action="/simpan" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>

        <label>NIK:</label><br>
        <input type="text" name="nik"><br><br>

        <label>Alamat:</label><br>
        <input type="text" name="alamat"><br><br>

        <label>Jenis Sampah:</label><br>
        <select name="jenis_sampah">
            <option value="Organik">Organik</option>
            <option value="Anorganik">Anorganik</option>
            <option value="B3">B3 (Berbahaya & Beracun)</option>
        </select><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Kirim Laporan</button>
    </form>
</body>
</html>
