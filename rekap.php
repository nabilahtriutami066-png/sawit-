<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sisstem Pendataan Karyawan </title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <!-- CDN fallback: jika file lokal tidak ada, uncomment baris di bawah -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="css/style.css"/>
    <title>Rekap Transaksi</title>
</head>
<body>
   <nav class="navbar navbar-expand-lg bg-success shadow p-3">
  <div class="container">

    <a class="navbar-brand text-white" href="#">Creative Hub Nusantara</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active text-white" href="index.php">Beranda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white" href="ruang.php">Master Ruang</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white" href="paket.php">Master Paket</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white" href="reservasi.php">Transaksi Reservasi</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white" href="rekap.php">Rekap Transaksi</a>
        </li>

      </ul>
    </div>

  </div>
</nav>
<div class="container mt-5">
    <div class="card shadow p-4">
    <h2>Data Rekap Transaksi</h2>
    <table class="table table-bordered">
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pemesan</th>
            <th>Ruang</th>
            <th>Paket</th>
            <th>Durasi</th>
            <th>Peserta</th>
            <th>Total Bayar</th>
        </tr>
        <?php
        $query_rekap = "SELECT t.kode_reservasi, t.tanggal_reservasi, t.nama_pemesan, 
                        r.nama_ruang, p.nama_paket, t.durasi_sewa, t.jumlah_peserta, t.total_bayar 
                        FROM t_reservasi t
                        JOIN m_ruang r ON t.id_ruang = r.id_ruang
                        JOIN m_paket p ON t.id_paket = p.id_paket";
        
        $data_rekap = mysqli_query($koneksi, $query_rekap);
        
        while ($row = mysqli_fetch_array($data_rekap)) {
            echo "<tr>";
            echo "<td>".$row['kode_reservasi']."</td>";
            echo "<td>".$row['tanggal_reservasi']."</td>";
            echo "<td>".$row['nama_pemesan']."</td>";
            echo "<td>".$row['nama_ruang']."</td>";
            echo "<td>".$row['nama_paket']."</td>";
            echo "<td>".$row['durasi_sewa']."</td>";
            echo "<td>".$row['jumlah_peserta']."</td>";
            echo "<td>Rp. ".number_format($row['total_bayar'], 0, ',', '.')."</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>