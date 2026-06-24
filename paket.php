<?php
include 'koneksi.php';


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $cek_fk = mysqli_query($koneksi, "SELECT * FROM t_reservasi WHERE id_paket='$id'");
    if (mysqli_num_rows($cek_fk) > 0) {
        echo "<script>alert('Data tidak dapat dihapus karena masih digunakan di transaksi reservasi.');</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM m_paket WHERE id_paket='$id'");
        echo "<script>alert('Data paket berhasil dihapus.'); window.location='paket.php';</script>";
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM m_paket WHERE id_paket='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id       = $_POST['id_paket'];
    $nama     = $_POST['nama_paket'];
    $kategori = $_POST['kategori'];
    $biaya    = $_POST['biaya_per_peserta'];
    $durasi   = $_POST['durasi_rekomendasi'];
    $mode     = $_POST['mode'];

    if ($mode == 'edit') {
        $id_lama = $_POST['id_lama'];
        $query = "UPDATE m_paket SET id_paket='$id', nama_paket='$nama', kategori='$kategori', biaya_per_peserta=$biaya, durasi_rekomendasi=$durasi WHERE id_paket='$id_lama'";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data paket berhasil diperbarui.'); window.location='paket.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data.');</script>";
        }
    } else {
        $cek_pk = mysqli_query($koneksi, "SELECT * FROM m_paket WHERE id_paket='$id'");
        if (mysqli_num_rows($cek_pk) > 0) {
            echo "<script>alert('ID Paket sudah terdaftar di database.');</script>";
        } else {
            $query = "INSERT INTO m_paket VALUES ('$id', '$nama', '$kategori', $biaya, $durasi)";
            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Data paket berhasil disimpan.'); window.location='paket.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan data.');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Master Paket - Creative Hub Nusantara</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/style.css"/>
    <script>
        function validasiPaket() {
            var id       = document.forms["formPaket"]["id_paket"].value;
            var nama     = document.forms["formPaket"]["nama_paket"].value;
            var kategori = document.forms["formPaket"]["kategori"].value;
            var biaya    = document.forms["formPaket"]["biaya_per_peserta"].value;
            var durasi   = document.forms["formPaket"]["durasi_rekomendasi"].value;

            if (id == "" || nama == "" || kategori == "" || biaya == "" || durasi == "") {
                alert("Semua field wajib diisi.");
                return false;
            }
            if (isNaN(biaya) || isNaN(durasi)) {
                alert("Biaya per Peserta dan Durasi Rekomendasi harus berupa angka.");
                return false;
            }
            if (biaya <= 0 || durasi <= 0) {
                alert("Nilai angka harus lebih dari 0.");
                return false;
            }
            return true;
        }

        function konfirmasiHapus(id) {
            if (confirm("Yakin ingin menghapus paket dengan ID: " + id + "?")) {
                window.location = "paket.php?delete=" + id;
            }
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
                <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="ruang.php">Master Ruang</a></li>
                <li class="nav-item"><a class="nav-link text-white active" href="paket.php">Master Paket</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reservasi.php">Transaksi Reservasi</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="rekap.php">Rekap Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow p-4">

        <h2 class="mb-3"><?= $edit_data ? 'Edit Data Paket' : 'Tambah Data Paket' ?></h2>
        <form name="formPaket" method="POST" onsubmit="return validasiPaket()">
            <input type="hidden" name="mode" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="id_lama" value="<?= $edit_data ? $edit_data['id_paket'] : '' ?>">

            <div class="mb-3">
                <label class="form-label">ID Paket</label>
                <input type="text" class="form-control" name="id_paket"
                       value="<?= $edit_data ? $edit_data['id_paket'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Paket</label>
                <input type="text" class="form-control" name="nama_paket"
                       value="<?= $edit_data ? $edit_data['nama_paket'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="Audio"  <?= ($edit_data && $edit_data['kategori'] == 'Audio')  ? 'selected' : '' ?>>Audio</option>
                    <option value="Desain" <?= ($edit_data && $edit_data['kategori'] == 'Desain') ? 'selected' : '' ?>>Desain</option>
                    <option value="Video"  <?= ($edit_data && $edit_data['kategori'] == 'Video')  ? 'selected' : '' ?>>Video</option>
                    <option value="Maker"  <?= ($edit_data && $edit_data['kategori'] == 'Maker')  ? 'selected' : '' ?>>Maker</option>
                    <option value="UI/UX"  <?= ($edit_data && $edit_data['kategori'] == 'UI/UX')  ? 'selected' : '' ?>>UI/UX</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Biaya per Peserta</label>
                <input type="number" class="form-control" name="biaya_per_peserta"
                       value="<?= $edit_data ? $edit_data['biaya_per_peserta'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Durasi Rekomendasi (Jam)</label>
                <input type="number" class="form-control" name="durasi_rekomendasi"
                       value="<?= $edit_data ? $edit_data['durasi_rekomendasi'] : '' ?>">
            </div>

            <button type="submit" class="btn btn-success">
                <?= $edit_data ? 'Update' : 'Simpan' ?>
            </button>
            <?php if ($edit_data): ?>
                <a href="paket.php" class="btn btn-secondary">Batal</a>
            <?php endif; ?>
        </form>

        <hr>

        <h2 class="mb-4">Daftar Paket Aktivitas</h2>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>ID Paket</th>
                    <th>Nama Paket</th>
                    <th>Kategori</th>
                    <th>Biaya/Peserta</th>
                    <th>Durasi Rekomendasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM m_paket");
            while ($row = mysqli_fetch_array($data)) {
                echo "<tr>";
                echo "<td>" . $row['id_paket'] . "</td>";
                echo "<td>" . $row['nama_paket'] . "</td>";
                echo "<td>" . $row['kategori'] . "</td>";
                echo "<td>Rp. " . number_format($row['biaya_per_peserta'], 0, ',', '.') . "</td>";
                echo "<td>" . $row['durasi_rekomendasi'] . " Jam</td>";
                echo "<td>
                        <a href='paket.php?edit=" . $row['id_paket'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='#' onclick=\"konfirmasiHapus('" . $row['id_paket'] . "')\" class='btn btn-danger btn-sm'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>

    </div> 
</div> 

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>