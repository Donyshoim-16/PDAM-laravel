<!DOCTYPE html>
<html>
<head>
    <title>Hitung Tagihan PDAM</title>
</head>
<body>
    <h2>Form Pembayaran PDAM</h2>

    <form action="/pembayaran/pdam/hitung" method="POST">
        @csrf
        <label>Nama</label><br>
        <input type="text" name="nama"><br><br>

        <label>Meter Pemakaian</label><br>
        <input type="number" name="meter"><br><br>

        <label>Bulan</label><br>
        <input type="text" name="bulan"><br><br>

        <button type="submit">Hitung</button>
    </form>
</body>
</html>