<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $sebagai = trim($_POST['sebagai']);

  echo "<!doctype html><html><head>
        <meta charset='utf-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head><body>";

  $stmt = mysqli_prepare($koneksi, "SELECT id FROM akun WHERE email = ?");
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);

  if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    echo "<script>
      Swal.fire({
        title: 'Email Sudah Terdaftar!',
        text: 'Silakan gunakan email lain atau login.',
        icon: 'warning',
        confirmButtonColor: '#b71c1c'
      }).then(() => {
        window.location.href = 'register.php';
      });
    </script>";
  } else {
    mysqli_stmt_close($stmt);

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO akun (nama, email, password, sebagai) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashedPassword, $sebagai);

    if (mysqli_stmt_execute($stmt)) {
      echo "<script>
        Swal.fire({
          title: 'Berhasil!',
          text: 'Pendaftaran berhasil. Silakan login sekarang.',
          icon: 'success',
          confirmButtonColor: '#b71c1c'
        }).then(() => {
          window.location.href = 'login.php';
        });
      </script>";
    } else {
      echo "<script>
        Swal.fire({
          title: 'Gagal!',
          text: 'Terjadi kesalahan saat menyimpan data.',
          icon: 'error',
          confirmButtonColor: '#b71c1c'
        }).then(() => {
          window.location.href = 'register.php';
        });
      </script>";
    }
    mysqli_stmt_close($stmt);
  }

  echo "</body></html>";
} else {
  header("Location: register.php");
  exit;
}
?>
