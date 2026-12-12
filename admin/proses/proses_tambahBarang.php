<?php
include "../../koneksi.php";
include "../../helpers.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $jenis_barang = $_POST['jenis_barang'];
    $harga_barang = (int)$_POST['harga_barang'];
    $satuan = $_POST['satuan'];

    $gambar_produk = '';
    if (!empty($_FILES['gambar_produk']['name'])) {
        $valid = validateFile($_FILES['gambar_produk']);
        if (!$valid['valid']) {
            echo "<script>alert('{$valid['msg']}'); window.location='../dataProduct.php';</script>";
            exit;
        }
        $target_dir = "../../img/";
        $ext = pathinfo($_FILES['gambar_produk']['name'], PATHINFO_EXTENSION);
        $gambar_produk = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target_dir . $gambar_produk);
    }

    $stmt = mysqli_prepare($koneksi, "INSERT INTO data_barang (nama_barang, jenis_barang, harga_barang, satuan, gambar_produk) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssiss", $nama_barang, $jenis_barang, $harga_barang, $satuan, $gambar_produk);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='../dataProduct.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan barang!'); window.location='../dataProduct.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>
