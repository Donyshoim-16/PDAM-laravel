<?php
session_start();

// Data pelanggan dummy
$pelangganData = [
  "701240068" => ["nama" => "Dony Shoim", "alamat" => "Mestong Muaro Jambi", "tagihan" => 75000],
  "701240067" => ["nama" => "Farhan Mardhotillah", "alamat" => "Muaro Jambi", "tagihan" => 120000],
  "701240069" => ["nama" => "Layasi Attaqi Fillah", "alamat" => "Pall 10", "tagihan" => 9000],
];

// Login sederhana
if (isset($_POST['login'])) {
  $id = $_POST['id_pelanggan'];
  if (isset($pelangganData[$id])) {
    $_SESSION['id_pelanggan'] = $id;
  } else {
    $error = "ID Pelanggan tidak ditemukan!";
  }
}

// Logout
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: index.php");
  exit;
}

// Simpan pembayaran ke session
if (isset($_POST['bayar'])) {
  $nominal = intval($_POST['nominal']);
  $id = $_SESSION['id_pelanggan'];
  $tagihan = $pelangganData[$id]['tagihan'];

  if ($nominal < $tagihan) {
    $pesan = "❌ Nominal kurang! Pembayaran gagal.";
  } else {
    $kembalian = $nominal - $tagihan;
    $_SESSION['riwayat'][] = [
      'tanggal' => date('d-m-Y H:i:s'),
      'nama' => $pelangganData[$id]['nama'],
      'tagihan' => $tagihan,
      'nominal' => $nominal,
      'kembalian' => $kembalian
    ];
    $pesan = "✅ Pembayaran berhasil!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PDAM Online</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #e3f2fd;
      margin: 0;
      padding: 0;
    }
    header {
      background: #0288d1;
      color: white;
      padding: 15px;
      text-align: center;
    }
    .container {
      margin: 20px auto;
      width: 90%;
      max-width: 600px;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    input, button {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      background: #0288d1;
      color: white;
      cursor: pointer;
    }
    button:hover {
      background: #0277bd;
    }
    .result {
      margin-top: 15px;
    }
    .riwayat {
      background: #f5f5f5;
      padding: 10px;
      border-radius: 8px;
    }
    a.logout {
      color: red;
      text-decoration: none;
      font-size: 14px;
    }
  </style>
</head>
<body>
<header>
  <h1>💧 PDAM Online</h1>
  <?php if (isset($_SESSION['id_pelanggan'])): ?>
    <p>Selamat datang, <?= $pelangganData[$_SESSION['id_pelanggan']]['nama'] ?> |
      <a class="logout" href="?logout=1">Logout</a></p>
  <?php endif; ?>
</header>

<div class="container">
<?php if (!isset($_SESSION['id_pelanggan'])): ?>
  <h2>Login Pelanggan</h2>
  <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="post">
    <input type="text" name="id_pelanggan" placeholder="Masukkan ID Pelanggan" required>
    <button type="submit" name="login">Masuk</button>
  </form>

<?php else: 
  $id = $_SESSION['id_pelanggan'];
  $data = $pelangganData[$id];
?>
  <h2>Informasi Tagihan</h2>
  <p><b>Nama:</b> <?= $data['nama'] ?></p>
  <p><b>Alamat:</b> <?= $data['alamat'] ?></p>
  <p><b>Total Tagihan:</b> Rp <?= number_format($data['tagihan'], 0, ',', '.') ?></p>

  <hr>
  <h3>Pembayaran</h3>
  <?php if (isset($pesan)) echo "<p>$pesan</p>"; ?>
  <form method="post">
    <input type="number" name="nominal" placeholder="Masukkan nominal pembayaran" required>
    <button type="submit" name="bayar">Bayar Sekarang</button>
  </form>

  <?php if (!empty($_SESSION['riwayat'])): ?>
  <hr>
  <h3>Riwayat Pembayaran</h3>
  <div class="riwayat">
    <?php foreach ($_SESSION['riwayat'] as $r): ?>
      <p>
        <b><?= $r['tanggal'] ?></b><br>
        Nama: <?= $r['nama'] ?><br>
        Tagihan: Rp <?= number_format($r['tagihan'], 0, ',', '.') ?><br>
        Dibayar: Rp <?= number_format($r['nominal'], 0, ',', '.') ?><br>
        Kembalian: Rp <?= number_format($r['kembalian'], 0, ',', '.') ?><br>
        <hr>
      </p>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

<?php endif; ?>
</div>
</body>
</html>
