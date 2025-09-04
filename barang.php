<?php
require '../functions.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang</title>
  <style>
 body {
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #fde2e4, #f8bbd0);
  margin: 0;
  padding: 0;
  color: #4a2c2a;
}

.container {
  width: 95%;
  max-width: 1100px;
  margin: 40px auto;
  background: white;
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

h2 {
  margin-bottom: 25px;
  color: #4ca8deff;
  text-align: center;
  font-size: 26px;
  font-weight: 700;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
  flex-wrap: wrap;
  gap: 12px;
}

.top-bar form {
  display: flex;
  gap: 10px;
}

.top-bar form input {
  padding: 10px 14px;
  width: 250px;
  border: 1px solid #4ca8deff;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.3s;
}

.top-bar form input:focus {
  border-color: #ad1457;
  outline: none;
  box-shadow: 0 0 6px rgba(173, 20, 87, 0.4);
}

.top-bar form button {
  padding: 10px 16px;
  border: none;
  background: #ec407a;
  color: white;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

.top-bar form button:hover {
  background: #ad1457;
  transform: scale(1.05);
}

.top-bar a {
  background: #f06292;
  color: white;
  padding: 10px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  transition: 0.3s;
}

.top-bar a:hover {
  background: #ad1457;
  transform: scale(1.07);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  border-radius: 12px;
  overflow: hidden;
}

table th, table td {
  padding: 14px 12px;
  text-align: center;
  font-size: 14px;
}

table th {
  background: #4ca8deff;
  color: white;
  font-size: 15px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

table tr {
  transition: 0.2s;
}

table tr:nth-child(even) {
  background: #fde2e4;
}

table tr:nth-child(odd) {
  background: #ffffff;
}

table tr:hover {
  background: #f8bbd0;
  transform: scale(1.01);
}

table img {
  width: 75px;
  height: 75px;
  object-fit: cover;
  border-radius: 10px;
  border: 2px solid #f48fb1;
}

.btn-detail {
  background: #ec407a;
  color: white;
  padding: 8px 14px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 600;
  transition: 0.3s;
}

.btn-detail:hover {
  background: #ad1457;
  transform: scale(1.1);
}

</style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>📦 Tabel Data Barang</h2>

  <div class="top-bar">
    <!-- Form Search -->
    <form method="GET" action="">
      <input type="text" name="cari" placeholder="🔍 Cari barang..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
      <button type="submit">Cari</button>
    </form>

    <!-- Tombol Tambah -->
    <a href="tambah_barang.php">+ Tambah Barang</a>
  </div>

  <?php

  if (isset($_GET['cari']) && $_GET['cari'] != '') {
      $cari = $_GET['cari'];
      $barang = tampil("SELECT * FROM barang WHERE nama_barang LIKE '%$cari%'");
  } else {
      $barang = tampil("SELECT * FROM barang");
  }
  ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama Barang</th>
      <th>Stok</th>
      <th>Harga</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>
    <?php if(count($barang) > 0): ?>
      <?php foreach ($barang as $row): ?>
      <tr>
        <td><?= $row['id_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
        <td><img src="../img/<?= $row['gambar']; ?>" alt="<?= $row['nama_barang']; ?>"></td>

        <td>
          <a href="detail_barang.php?id=<?= $row['id_barang']; ?>" class="btn-detail">Detail</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6">❌ Tidak ada data barang</td>
      </tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
