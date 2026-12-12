<?php
include '../koneksi.php';

// Hitung jumlah pesanan per jenis barang (bukan jumlah_barang)
$query = "
    SELECT b.jenis_barang, COUNT(p.id_cust) AS total_pesanan
    FROM data_pemesanan p
    JOIN data_barang b ON p.nama_barang = b.nama_barang
    WHERE p.validasi = 'Pesanan Sudah Di Ambil'
    GROUP BY b.jenis_barang
";

$result = $koneksi->query($query);

if (!$result) {
    echo json_encode([]);
    exit;
}

if ($result->num_rows == 0) {
    echo json_encode([]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

// Tutup koneksi
$koneksi->close();
?>
