<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

if (!isset($_SESSION['nama'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$id_cust          = $_POST['id_cust'];
$no_pesanan       = $_POST['no_pesanan'];
$nama             = $_POST['nama'];
$telepon          = $_POST['telepon'];
$tanggal_pesan    = $_POST['tanggal_pesan'];
$tanggal_ambil    = $_POST['tanggal_ambil'];
$lebar            = isset($_POST['lebar']) ? (int)$_POST['lebar'] : 0;
$tinggi           = isset($_POST['tinggi']) ? (int)$_POST['tinggi'] : 0;
$qty              = (int)$_POST['qty'];
$jenis_pembayaran = $_POST['jenis_pembayaran'];
$validasi         = $_POST['validasi'];
$nama_barang      = $_POST['nama_barang'];
$finishing        = $_POST['finishing'] ?? '';
$laminasi         = $_POST['laminasi'] ?? '';
$cutting          = $_POST['cutting'] ?? '';

if ($qty < 1) $qty = 1;

// Ambil data barang untuk harga satuan
$stmt = mysqli_prepare($koneksi, "SELECT * FROM data_barang WHERE nama_barang=?");
mysqli_stmt_bind_param($stmt, "s", $nama_barang);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$barang) {
    echo "<script>alert('Produk tidak ditemukan!'); window.history.back();</script>";
    exit;
}

$harga_satuan = $barang['harga_barang'];
$satuan       = strtolower(trim($barang['satuan']));

// Hitung total harga (server-side, jangan percaya client)
if (strpos($satuan, 'meter') !== false) {
    $total_harga = $lebar * $tinggi * $qty * $harga_satuan;
} else {
    $total_harga = $qty * $harga_satuan;
}

// Tambahan harga laminasi
if (in_array($laminasi, ['Glossy', 'Doff'])) {
    if (strpos($satuan, 'meter') !== false) {
        $total_harga += $lebar * $tinggi * $qty * 3000;
    } else {
        $total_harga += $qty * 3000;
    }
}

// Tambahan harga cutting
if (in_array($cutting, ['Kiss Cut/Potong Setengah', 'Die Cut/Potong Putus'])) {
    $total_harga += 10000;
}

// Validasi & upload gambar desain
$gambar = '';
if (!empty($_FILES['gambar']['name'])) {
    $valid = validateFile($_FILES['gambar']);
    if (!$valid['valid']) {
        echo "<script>alert('{$valid['msg']}'); window.history.back();</script>";
        exit;
    }
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $ext = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
    $gambar = $no_pesanan . "_" . time() . "." . $ext;
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $gambar);
}

// Validasi & upload bukti pembayaran (kalau qris)
$bukti = '';
if ($jenis_pembayaran == 'qris' && !empty($_FILES['bukti']['name'])) {
    $valid = validateFile($_FILES['bukti']);
    if (!$valid['valid']) {
        echo "<script>alert('{$valid['msg']}'); window.history.back();</script>";
        exit;
    }
    $target_dir = "bukti_pembayaran/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $ext = pathinfo($_FILES["bukti"]["name"], PATHINFO_EXTENSION);
    $bukti = "bukti_" . $no_pesanan . "_" . time() . "." . $ext;
    move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_dir . $bukti);
}

// Simpan ke tabel data_pemesanan
$stmt = mysqli_prepare($koneksi, "INSERT INTO data_pemesanan 
    (id_cust, no_pesanan, nama_cust, no_telp, tanggal_pemesanan, tanggal_pengambilan, nama_barang, lebar, tinggi, jumlah_barang, total_harga, finishing, laminasi, cutting, jenis_pembayaran, desain_cetak, bukti_pembayaran, validasi)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "issssssiiiisssssss",
    $id_cust, $no_pesanan, $nama, $telepon,
    $tanggal_pesan, $tanggal_ambil, $nama_barang,
    $lebar, $tinggi, $qty, $total_harga,
    $finishing, $laminasi, $cutting,
    $jenis_pembayaran, $gambar, $bukti, $validasi
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo "<script>
        alert('Pesanan berhasil dibuat!\\nNomor Pesanan: $no_pesanan');
        window.location='history.php';
    </script>";
} else {
    $err = mysqli_error($koneksi);
    mysqli_stmt_close($stmt);
    echo "<script>
        alert('Terjadi kesalahan: " . $err . "');
        window.history.back();
    </script>";
}
?>
