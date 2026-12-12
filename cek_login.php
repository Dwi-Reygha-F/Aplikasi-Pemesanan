<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($email === '' || $password === '') {
    echo "<script>alert('Email dan password wajib diisi'); window.location.href = 'login.php';</script>";
    exit;
}

$query = "SELECT id, nama, email, password, sebagai FROM akun WHERE email = ? LIMIT 1";
if ($stmt = mysqli_prepare($koneksi, $query)) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['sebagai'] = $user['sebagai'];

            if ($user['sebagai'] === 'cust') {
                echo "<script>window.location.href = 'index.php';</script>";
                exit;
            } elseif ($user['sebagai'] === 'user') {
                echo "<script>window.location.href = 'admin/index.php';</script>";
                exit;
            } else {
                echo "<script>alert('Role tidak dikenali'); window.location.href = 'login.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Email atau password salah'); window.location.href = 'login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Email tidak ditemukan'); window.location.href = 'login.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Terjadi kesalahan server'); window.location.href = 'login.php';</script>";
    exit;
}
?>
