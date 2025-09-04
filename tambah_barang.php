<?php
require '../functions.php';

if (isset($_POST['submit'])) {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    // Upload file
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // Folder penyimpanan
    $target = "../img/" . basename($gambar);

    if (move_uploaded_file($tmp, $target)) {
        $query = "INSERT INTO barang (nama_barang, stok, harga, gambar) 
                  VALUES ('$nama_barang', '$stok', '$harga', '$gambar')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Barang berhasil ditambahkan');window.location='data_barang.php';</script>";
        } else {
            echo "Gagal simpan ke database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload gambar.";
    }
}


// cek tombol submit
if (isset($_POST["submit"])) {
    if (tambahBarang($_POST)) {
        echo "
            <script>
                alert('✅ Data barang berhasil ditambahkan!');
                document.location.href = 'barang.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('❌ Data barang gagal ditambahkan!');
                document.location.href = 'barang.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Barang</title>
  <style>
   body {
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #fde2e4, #f8bbd0);
  margin: 0;
  padding: 0;
  color: #4a2c2a;
}

.container {
  width: 420px;
  margin: 60px auto;
  background: white;
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #ad1457;
  font-size: 22px;
  font-weight: 700;
}

form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

label {
  font-size: 14px;
  font-weight: 600;
  color: #4a2c2a;
  margin-bottom: 6px;
  display: block;
}

input {
  padding: 10px 12px;
  border: 1px solid #f48fb1;
  border-radius: 8px;
  font-size: 14px;
  transition: 0.3s;
  width: 100%;
}

input:focus {
  border-color: #ec407a;
  outline: none;
  box-shadow: 0 0 6px rgba(236, 64, 122, 0.4);
}

button {
  padding: 12px;
  background: #ec407a;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 15px;
  font-weight: bold;
  transition: 0.3s;
}

button:hover {
  background: #ad1457;
  transform: scale(1.03);
}

.back {
  display: block;
  text-align: center;
  margin-top: 18px;
  text-decoration: none;
  color: #ec407a;
  font-weight: 600;
  transition: 0.3s;
}

.back:hover {
  color: #ad1457;
  text-decoration: underline;
}

  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>➕ Tambah Barang</h2>
  <form action="" method="POST" enctype="multipart/form-data"enctype="multipart/form-data">
    <div>
      <label for="nama_barang">Nama Barang</label>
      <input type="text" name="nama_barang" id="nama_barang" required>
    </div>
    <div>
      <label for="stok">Stok</label>
      <input type="number" name="stok" id="stok" required>
    </div>
    <div>
      <label for="harga">Harga</label>
      <input type="number" name="harga" id="harga" required>
    </div>
    <div>
      <label for="gambar">Gambar</label>
      <input type="file" name="gambar" id="gambar">
    </div>
    <a href="barang.php"><button type="submit" name="submit">Tambah Barang</button></a>
  </form>
  <a href="barang.php" class="back">← Kembali ke Data Barang</a>
</div>

</body>
</html>
