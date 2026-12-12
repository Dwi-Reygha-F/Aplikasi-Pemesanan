<?php
include "../../koneksi.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$sebagai = $_POST['sebagai'];

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = mysqli_prepare($koneksi, "INSERT INTO akun (nama, email, password, sebagai) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashedPassword, $sebagai);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: ../akun.php");
?>
