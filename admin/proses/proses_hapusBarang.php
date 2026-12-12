<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang = (int)$_POST['id_barang'];

    // Hapus gambar dari folder
    $stmt = mysqli_prepare($koneksi, "SELECT gambar_produk FROM data_barang WHERE id_barang=?");
    mysqli_stmt_bind_param($stmt, "i", $id_barang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $gambar = $data['gambar_produk'];
    if ($gambar && file_exists("../../img/" . $gambar)) {
        unlink("../../img/" . $gambar);
    }

    $stmt = mysqli_prepare($koneksi, "DELETE FROM data_barang WHERE id_barang=?");
    mysqli_stmt_bind_param($stmt, "i", $id_barang);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='../dataProduct.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus barang!'); window.location='../dataProduct.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>
