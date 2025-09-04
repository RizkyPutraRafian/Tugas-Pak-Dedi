<?php
require '../functions.php'; // koneksi db ada di sini

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id_barang'];
    $aksi = $_POST['aksi'];

    // default jumlah = 1 (bisa kamu ganti kalau butuh input jumlah)
    $jumlah = 1;

    // masukkan log, trigger yang akan update stok otomatis
    $query = "INSERT INTO stok_log (id_barang, aksi, jumlah) 
              VALUES ($id, '$aksi', $jumlah)";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Stok berhasil diperbarui!');
                document.location.href='detail_barang.php?id=$id';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui stok!');
                document.location.href='detail_barang.php?id=$id';
              </script>";
    }
}
?>
