<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = (int)$_POST['id'];
  $validasi = $_POST['validasi'];

  // Ambil data pesanan
  $stmt = mysqli_prepare($koneksi, "SELECT * FROM data_pemesanan WHERE id=?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);

  if (!$data) {
    echo "<script>alert('Data pesanan tidak ditemukan!'); window.location='../dataPemesanan.php';</script>";
    exit;
  }

  $nama       = $data['nama_cust'];
  $telepon    = $data['no_telp'];
  $barang     = $data['nama_barang'];
  $lebar      = $data['lebar'];
  $tinggi     = $data['tinggi'];
  $qty        = $data['jumlah_barang'];
  $total      = $data['total_harga'];
  $ambil      = $data['tanggal_pengambilan'];
  $no_pesan   = $data['no_pesanan'];
  $pembayaran = strtoupper($data['jenis_pembayaran']);

  // Update status
  $stmt = mysqli_prepare($koneksi, "UPDATE data_pemesanan SET validasi=? WHERE id=?");
  mysqli_stmt_bind_param($stmt, "si", $validasi, $id);

  if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    $token = "GsJsEp2drBnGtEpQvb7F";
    $pesan = "";

    // ============================
    // PESAN SIAP DIAMBIL
    // ============================
    if ($validasi == "Pesanan Siap Di Ambil") {

      $pesan = "
📢 *PESANAN SIAP DIAMBIL*

Halo *$nama* 👋

No Pesanan : $no_pesan
Barang     : $barang
Jumlah     : $qty
Tanggal    : $ambil

Silakan datang ke toko 🙏
";

    // ============================
    // PESAN SUDAH DIAMBIL (INVOICE CHAT)
    // ============================
    } elseif ($validasi == "Pesanan Sudah Di Ambil") {

      $pesan = "
📄 *INVOICE PESANAN*

Nama        : $nama
No Pesanan  : $no_pesan
Barang      : $barang
Ukuran      : $lebar x $tinggi
Jumlah      : $qty pcs
Total       : Rp ".number_format($total,0,',','.')."

Metode Bayar: $pembayaran
Status      : Sudah Diambil

Terima kasih sudah berbelanja 🙏
";

    // ============================
    // VALIDASI + QRIS
    // ============================
    } elseif ($validasi == "Pesanan Sudah Di Validasi" && $pembayaran == "QRIS") {

  $pesan = "
✅ *PESANAN TERVALIDASI*

Halo *$nama* 👋
Pesanan dengan nomor *$no_pesan* telah berhasil kami *validasi*.

💳 Metode Pembayaran : *QRIS*

Pesanan Anda sedang kami proses sesuai antrean.
Kami akan menginformasikan kembali jika pesanan sudah siap diambil.

Terima kasih atas kepercayaannya 🙏
";
}


    // ============================
    // KIRIM WA
    // ============================
    if (!empty($pesan)) {

      $curl = curl_init();
      curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
          "target" => $telepon,
          "message" => trim($pesan)
        ],
        CURLOPT_HTTPHEADER => [
          "Authorization: $token"
        ],
      ]);

      curl_exec($curl);
      curl_close($curl);
    }

    echo "<script>alert('Status berhasil diperbarui!'); window.location='../dataPemesanan.php';</script>";

  } else {
    echo "<script>alert('Gagal memperbarui status!'); window.location='../dataPemesanan.php';</script>";
  }
}
?>
