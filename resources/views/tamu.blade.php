<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Daftar Tamu</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>No Kamar</th>
            <th>Tanggal Masuk</th>
            <th>Tanggal Keluar</th>
            <th>Status Pembayaran</th>
        </tr>

        @foreach ($tamu as $tm)
        <tr>
            <td>{{ $tm->nama }}</td>
            <td>{{ $tm->nokamar }}</td>
            <td>{{ $tm->tglin }}</td>
            <td>{{ $tm->tglo }}</td>
            <td>{{ $tm->statuspembayaran }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>