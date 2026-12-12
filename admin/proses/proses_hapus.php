<?php
include "../../koneksi.php";

$id = $_POST['id'];

$stmt = mysqli_prepare($koneksi, "DELETE FROM akun WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: ../akun.php");
?>
