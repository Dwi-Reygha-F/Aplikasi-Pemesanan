<?php
include "../../koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

if (!empty($password)) {
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $stmt = mysqli_prepare($koneksi, "UPDATE akun SET nama=?, email=?, password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $hashedPassword, $id);
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE akun SET nama=?, email=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $email, $id);
}
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: ../akun.php");
?>
