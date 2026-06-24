<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sisstem Pendataan Karyawan </title>
  <link rel="stylesheet" href="css/bootstrap.min.css"/>
  <!-- CDN fallback: jika file lokal tidak ada, uncomment baris di bawah -->
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
  <link rel="stylesheet" href="css/style.css"/>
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

<!-- HERO -->
<div class="hero-section">
  <div class="container text-center py-5">
    <div class="hero-icon mb-3">Sistem Penyedia ruang kreatif</div>
    <h1 class="display-4 fw-bold text-black">Selamat Datang di <span class="text-highlight">WEBSITE CREATIVE HUB NUSANTARA</span></h1>
    <p class="text-white-75 mb-4" style="max-width:650px;margin:0 auto;">
      Creative Hub Nusantara adalah penyedia ruang kreatif untuk workshop, pelatihan singkat, dan 
      kegiatan komunitas mahasiswa. Selama ini, pencatatan master data ruang kreatif, master data 
      paket aktivitas, serta transaksi reservasi kegiatan masih dilakukan manual menggunakan 
      spreadsheet terpisah.
  </div>
</div>

<!-- FITUR -->
<div class="container my-5">
  <div class="row g-10">
    <div class="col-md-6">
      <div class="card h-100 shadow-sm border-0 card-fitur">
        <div class="card-body text-center p-4">
          <div class="fitur-icon mb-3">📋</div>
          <h5 class="fw-bold">Kelola Master Ruang</h5>
          <p class="text-muted">Pengelolaan data pada master ruang.</p>
          <a href="ruang.php" class="btn btn-outline-success btn-sm mt-2">Kelola sekarang</a>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100 shadow-sm border-0 card-fitur">
        <div class="card-body text-center p-4">
          <div class="fitur-icon mb-3">🗺️</div>
          <h5 class="fw-bold">Kelola Master Paket</h5>
          <p class="text-muted">Pengelolaan data pada master paket.</p>
          <a href="kelola.php" class="btn btn-outline-success btn-sm mt-2">Kelola Sekarang</a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container my-5">
  <div class="row g-10">
    <div class="col-md-6">
      <div class="card h-100 shadow-sm border-0 card-fitur">
        <div class="card-body text-center p-4">
          <div class="fitur-icon mb-3">📋</div>
          <h5 class="fw-bold">Kelola Transaksi Reservasi </h5>
          <p class="text-muted">Pengelolaan data pada Transaksi Reservasi.</p>
          <a href="reservasi.php" class="btn btn-outline-success btn-sm mt-2">Kelola sekarang</a>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100 shadow-sm border-0 card-fitur">
        <div class="card-body text-center p-4">
          <div class="fitur-icon mb-3">🗺️</div>
          <h5 class="fw-bold">Kelola Recap Transaksi</h5>
          <p class="text-muted">Pengelolaan data pada recap transaksi.</p>
          <a href="rekap.php" class="btn btn-outline-success btn-sm mt-2">Lihat data</a>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="footer-simlas text-center py-3 mt-auto">
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
<script>

window.addEventListener("scroll", function(){

    let navbar =
    document.getElementById("navbar");

    navbar.classList.toggle(
        "nav-scroll",
        window.scrollY > 50
    );

});

</script>

<style>

.nav-scroll{

    background-color: #0d6efd !important;

    transition: 0.5s;
}

</style>
</body>
</html>
