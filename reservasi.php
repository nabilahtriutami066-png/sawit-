<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = $_POST['kode_reservasi'];
    $tanggal = $_POST['tanggal_reservasi'];
    $nama = $_POST['nama_pemesan'];
    $id_ruang = $_POST['id_ruang'];
    $id_paket = $_POST['id_paket'];
    $durasi = $_POST['durasi_sewa'];
    $peserta = $_POST['jumlah_peserta'];

    $cek_pk = mysqli_query($koneksi, "SELECT * FROM t_reservasi WHERE kode_reservasi='$kode'");
    
    if (mysqli_num_rows($cek_pk) > 0) {
        echo "<script>alert('Kode Reservasi sudah ada di database.');</script>";
    } else {
        $q_ruang = mysqli_query($koneksi, "SELECT tarif_per_jam, kapasitas FROM m_ruang WHERE id_ruang='$id_ruang'");
        $d_ruang = mysqli_fetch_assoc($q_ruang);
        $tarif_ruang = $d_ruang['tarif_per_jam'];
        $kapasitas = $d_ruang['kapasitas'];

        $q_paket = mysqli_query($koneksi, "SELECT biaya_per_peserta FROM m_paket WHERE id_paket='$id_paket'");
        $d_paket = mysqli_fetch_assoc($q_paket);
        $biaya_peserta = $d_paket['biaya_per_peserta'];

        $biaya_ruang = $tarif_ruang * $durasi;
        $biaya_paket = $biaya_peserta * $peserta;
        $subtotal = $biaya_ruang + $biaya_paket;

        $diskon = 0;
        if ($durasi >= 6) {
            $diskon = 0.10 * $subtotal;
        } elseif ($durasi >= 3 && $durasi <= 5) {
            $diskon = 0.05 * $subtotal;
        }

        $biaya_layanan = 0.03 * ($subtotal - $diskon);

        $denda_kapasitas = 0;
        if ($peserta > $kapasitas) {
            $denda_kapasitas = ($peserta - $kapasitas) * 20000;
        }

        $total_bayar = $subtotal - $diskon + $biaya_layanan + $denda_kapasitas;

        $query = "INSERT INTO t_reservasi VALUES ('$kode', '$tanggal', '$nama', '$id_ruang', '$id_paket', $durasi, $peserta, $biaya_ruang, $biaya_paket, $diskon, $biaya_layanan, $denda_kapasitas, $total_bayar)";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Transaksi berhasil disimpan.');</script>";
        } else {
            echo "<script>alert('Transaksi gagal diproses.');</script>";
        }
    }
}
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
    <title>Transaksi Reservasi</title>
    <script>
        function validasiReservasi() {
            var kode = document.forms["formReservasi"]["kode_reservasi"].value;
            var tanggal = document.forms["formReservasi"]["tanggal_reservasi"].value;
            var nama = document.forms["formReservasi"]["nama_pemesan"].value;
            var ruang = document.forms["formReservasi"]["id_ruang"].value;
            var paket = document.forms["formReservasi"]["id_paket"].value;
            var durasi = document.forms["formReservasi"]["durasi_sewa"].value;
            var peserta = document.forms["formReservasi"]["jumlah_peserta"].value;

            if (kode == "" || tanggal == "" || nama == "" || ruang == "" || paket == "" || durasi == "" || peserta == "") {
                alert("Semua field wajib diisi.");
                return false;
            }
            if (isNaN(durasi) || isNaN(peserta)) {
                alert("Durasi Sewa dan Jumlah Peserta harus berupa angka.");
                return false;
            }
            if (durasi <= 0 || peserta <= 0) {
                alert("Durasi Sewa dan Jumlah Peserta harus lebih dari 0.");
                return false;
            }
            return true;
        }
    </script>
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
        <h2 class="mb-4">Form Transaksi Reservasi</h2>
        <form name="formReservasi" method="POST" onsubmit="return validasiReservasi()">

            <div class="mb-3">
                <label class="form-label">Kode Reservasi</label>
                <input type="text" class="form-control" name="kode_reservasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date" class="form-control" name="tanggal_reservasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" class="form-control" name="nama_pemesan">
            </div>

            <div class="mb-3">
                <label class="form-label">Ruang Kreatif</label>
                <select class="form-select" name="id_ruang">
                    <option value="">Pilih Ruang</option>
                    <?php
                    $r_ruang = mysqli_query($koneksi, "SELECT id_ruang, nama_ruang FROM m_ruang WHERE status_ruang='Aktif'");
                    while ($rowR = mysqli_fetch_assoc($r_ruang)) {
                        echo "<option value='".$rowR['id_ruang']."'>".$rowR['nama_ruang']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Paket Aktivitas</label>
                <select class="form-select" name="id_paket">
                    <option value="">Pilih Paket</option>
                    <?php
                    $r_paket = mysqli_query($koneksi, "SELECT id_paket, nama_paket FROM m_paket");
                    while ($rowP = mysqli_fetch_assoc($r_paket)) {
                        echo "<option value='".$rowP['id_paket']."'>".$rowP['nama_paket']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Durasi Sewa (Jam)</label>
                <input type="number" class="form-control" name="durasi_sewa">
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Peserta</label>
                <input type="number" class="form-control" name="jumlah_peserta">
            </div>

            <button type="submit" class="btn btn-success w-100">Proses Transaksi</button>
        </form>
    </div>
</div>
</body>
</html>
<!-- 

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Form Transaksi Reservasi</h2>
        <form name="formReservasi" method="POST" onsubmit="return validasiReservasi()">

            <div class="mb-3">
                <label class="form-label">Kode Reservasi</label>
                <input type="text" class="form-control" name="kode_reservasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date" class="form-control" name="tanggal_reservasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" class="form-control" name="nama_pemesan">
            </div>

            <div class="mb-3">
                <label class="form-label">Ruang Kreatif</label>
                <select class="form-select" name="id_ruang">
                    <option value="">Pilih Ruang</option>
                    <?php
                    $r_ruang = mysqli_query($koneksi, "SELECT id_ruang, nama_ruang FROM m_ruang WHERE status_ruang='Aktif'");
                    while ($rowR = mysqli_fetch_assoc($r_ruang)) {
                        echo "<option value='".$rowR['id_ruang']."'>".$rowR['nama_ruang']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Paket Aktivitas</label>
                <select class="form-select" name="id_paket">
                    <option value="">Pilih Paket</option>
                    <?php
                    $r_paket = mysqli_query($koneksi, "SELECT id_paket, nama_paket FROM m_paket");
                    while ($rowP = mysqli_fetch_assoc($r_paket)) {
                        echo "<option value='".$rowP['id_paket']."'>".$rowP['nama_paket']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Durasi Sewa (Jam)</label>
                <input type="number" class="form-control" name="durasi_sewa">
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Peserta</label>
                <input type="number" class="form-control" name="jumlah_peserta">
            </div>

            <button type="submit" class="btn btn-success w-100">Proses Transaksi</button>
        </form>
    </div>
</div> -->