<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['id'] ?? null;
$produk_id = $_POST['produk_id'];
$rating = $_POST['rating'];

if (!$user_id) {
  echo "<script>alert('Silakan login untuk memberi rating'); window.location='login.php';</script>";
  exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id FROM rating WHERE user_id=? AND produk_id=?");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $produk_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
  mysqli_stmt_close($stmt);
  echo "<script>alert('Anda sudah memberi rating untuk produk ini!'); window.location='index.php';</script>";
} else {
  mysqli_stmt_close($stmt);
  $stmt = mysqli_prepare($koneksi, "INSERT INTO rating (user_id, produk_id, rating) VALUES (?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "iii", $user_id, $produk_id, $rating);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  echo "<script>alert('Terima kasih atas rating Anda!'); window.location='index.php';</script>";
}
?>
