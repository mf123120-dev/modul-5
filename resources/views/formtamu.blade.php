<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Input data tamu</h2>

    <form action="/simpantamu" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>

        <label>No Kamar:</label><br>
        <input type="text" name="nokamar"><br><br>

        <label>Tanggal Masuk:</label><br>
        <input type="date" name="tglin"><br><br>

        <label>Tanggal Keluar:</label><br>
        <input type="date" name="tglo"><br><br>

        <label>Status Pembayaran:</label><br>
        <select name="statuspembayaran">
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>