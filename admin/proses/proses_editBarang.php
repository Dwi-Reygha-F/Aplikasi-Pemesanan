<?php
include "../../koneksi.php";
include "../../helpers.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang = (int)$_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jenis_barang = $_POST['jenis_barang'];
    $harga_barang = (int)$_POST['harga_barang'];
    $satuan = $_POST['satuan'];

    // Ambil data lama
    $stmt = mysqli_prepare($koneksi, "SELECT gambar_produk FROM data_barang WHERE id_barang=?");
    mysqli_stmt_bind_param($stmt, "i", $id_barang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $dataLama = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    $gambar_lama = $dataLama['gambar_produk'];

    // Cek jika user upload gambar baru
    if (!empty($_FILES['gambar_produk']['name'])) {
        $valid = validateFile($_FILES['gambar_produk']);
        if (!$valid['valid']) {
            echo "<script>alert('{$valid['msg']}'); window.location='../dataProduct.php';</script>";
            exit;
        }

        $target_dir = "../../img/";
        $ext = pathinfo($_FILES['gambar_produk']['name'], PATHINFO_EXTENSION);
        $gambar_produk = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

        // Hapus gambar lama jika ada
        if ($gambar_lama && file_exists($target_dir . $gambar_lama)) {
            unlink($target_dir . $gambar_lama);
        }
        move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target_dir . $gambar_produk);
    } else {
        $gambar_produk = $gambar_lama;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE data_barang SET nama_barang=?, jenis_barang=?, harga_barang=?, satuan=?, gambar_produk=? WHERE id_barang=?");
    mysqli_stmt_bind_param($stmt, "ssissi", $nama_barang, $jenis_barang, $harga_barang, $satuan, $gambar_produk, $id_barang);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data barang berhasil diupdate!'); window.location='../dataProduct.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data!'); window.location='../dataProduct.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>
