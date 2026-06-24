<?php
include 'koneksi.php';


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $cek_fk = mysqli_query($koneksi, "SELECT * FROM t_reservasi WHERE id_ruang='$id'");
    if (mysqli_num_rows($cek_fk) > 0) {
        echo "<script>alert('Data tidak dapat dihapus karena masih digunakan di transaksi reservasi.');</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM m_ruang WHERE id_ruang='$id'");
        echo "<script>alert('Data ruang berhasil dihapus.'); window.location='ruang.php';</script>";
    }
}


$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM m_ruang WHERE id_ruang='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST['id_ruang'];
    $nama   = $_POST['nama_ruang'];
    $kap    = $_POST['kapasitas'];
    $tarif  = $_POST['tarif'];
    $status = $_POST['status_ruang'];
    $mode   = $_POST['mode'];

    if ($mode == 'edit') {
        $id_lama = $_POST['id_lama'];
        $query = "UPDATE m_ruang SET id_ruang='$id', nama_ruang='$nama', kapasitas=$kap, tarif_per_jam=$tarif, status_ruang='$status' WHERE id_ruang='$id_lama'";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data ruang berhasil diperbarui.'); window.location='ruang.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data.');</script>";
        }
    } else {
        $cek_pk = mysqli_query($koneksi, "SELECT * FROM m_ruang WHERE id_ruang='$id'");
        if (mysqli_num_rows($cek_pk) > 0) {
            echo "<script>alert('ID Ruang sudah terdaftar di database.');</script>";
        } else {
            $query = "INSERT INTO m_ruang VALUES ('$id', '$nama', $kap, $tarif, '$status')";
            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Data ruang berhasil disimpan.'); window.location='ruang.php';</script>";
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
    <title>Creative Hub Nusantara</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/style.css"/>
    <script>
        function validasiRuang() {
            var id        = document.forms["formRuang"]["id_ruang"].value;
            var nama      = document.forms["formRuang"]["nama_ruang"].value;
            var kapasitas = document.forms["formRuang"]["kapasitas"].value;
            var tarif     = document.forms["formRuang"]["tarif"].value;
            var status    = document.forms["formRuang"]["status_ruang"].value;

            if (id == "" || nama == "" || kapasitas == "" || tarif == "" || status == "") {
                alert("Semua field wajib diisi.");
                return false;
            }
            if (isNaN(kapasitas) || isNaN(tarif)) {
                alert("Kapasitas dan Tarif per Jam harus berupa angka.");
                return false;
            }
            if (kapasitas <= 0 || tarif <= 0) {
                alert("Nilai angka harus lebih dari 0.");
                return false;
            }
            return true;
        }

        function konfirmasiHapus(id) {
            if (confirm("Yakin ingin menghapus ruang dengan ID: " + id + "?")) {
                window.location = "ruang.php?delete=" + id;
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
                <li class="nav-item"><a class="nav-link text-white active" href="ruang.php">Master Ruang</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="paket.php">Master Paket</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reservasi.php">Transaksi Reservasi</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="rekap.php">Rekap Transaksi</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow p-4">

        <h2 class="mb-3"><?= $edit_data ? 'Edit Data Ruang' : 'Tambah Data Ruang' ?></h2>
        <form name="formRuang" method="POST" onsubmit="return validasiRuang()">
            <input type="hidden" name="mode" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="id_lama" value="<?= $edit_data ? $edit_data['id_ruang'] : '' ?>">

            <div class="mb-3">
                <label class="form-label">ID Ruang</label>
                <input type="text" class="form-control" name="id_ruang" value="<?= $edit_data ? $edit_data['id_ruang'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Ruang</label>
                <input type="text" class="form-control" name="nama_ruang" value="<?= $edit_data ? $edit_data['nama_ruang'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number" class="form-control" name="kapasitas" value="<?= $edit_data ? $edit_data['kapasitas'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Tarif per Jam</label>
                <input type="number" class="form-control" name="tarif" value="<?= $edit_data ? $edit_data['tarif_per_jam'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Status Ruang</label>
                <select class="form-select" name="status_ruang">
                    <option value="">Pilih Status</option>
                    <option value="Aktif" <?= ($edit_data && $edit_data['status_ruang'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                    <option value="Maintenance" <?= ($edit_data && $edit_data['status_ruang'] == 'Maintenance') ? 'selected' : '' ?>>Maintenance</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                <?= $edit_data ? 'Update' : 'Simpan' ?>
            </button>
            <?php if ($edit_data): ?>
                <a href="ruang.php" class="btn btn-secondary">Batal</a>
            <?php endif; ?>
        </form>

        <hr>

        <h2 class="mb-4">Daftar Ruang Kreatif</h2>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>ID Ruang</th>
                    <th>Nama Ruang</th>
                    <th>Kapasitas</th>
                    <th>Tarif/Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>  
                </tr>
            </thead>
            <tbody>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM m_ruang");
            while ($row = mysqli_fetch_array($data)) {
                echo "<tr>";
                echo "<td>" . $row['id_ruang'] . "</td>";
                echo "<td>" . $row['nama_ruang'] . "</td>";
                echo "<td>" . $row['kapasitas'] . "</td>";
                echo "<td>Rp. " . number_format($row['tarif_per_jam'], 0, ',', '.') . "</td>";
                echo "<td>" . $row['status_ruang'] . "</td>";
                echo "<td>
                        <a href='ruang.php?edit=" . $row['id_ruang'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='#' onclick=\"konfirmasiHapus('" . $row['id_ruang'] . "')\" class='btn btn-danger btn-sm'>Hapus</a>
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