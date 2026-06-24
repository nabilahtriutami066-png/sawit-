<?php
$host = 'localhost';
$user = 'root';
$password = '';
$CONNECTION = mysqli_connect($host, $user, $password);
if (!$CONNECTION) {
    die("Connection failed: " . mysqli_connect_error());
}

$db_sirch_044 = 'db_sirch_044';
$sql = "CREATE DATABASE IF NOT EXISTS $db_sirch_044";
if (mysqli_query($CONNECTION, $sql)) {
    echo "Database created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . mysqli_error($CONNECTION) . "<br>";
}
mysqli_select_db($CONNECTION, $db_sirch_044);


$sql = "CREATE TABLE IF NOT EXISTS m_ruang (
    id_ruang VARCHAR(10) PRIMARY KEY,
    nama_ruang VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    tarif_per_jam INT NOT NULL,
    status_ruang VARCHAR(20) NOT NULL
)";
if (mysqli_query($CONNECTION, $sql)) {
    echo "Table m_ruang created successfully or already exists.<br>";
} else {
    echo "Error creating table m_ruang: " . mysqli_error($CONNECTION) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS m_paket (
    id_paket VARCHAR(10) PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    biaya_per_peserta INT NOT NULL,
    durasi_rekomendasi INT NOT NULL
)";
if (mysqli_query($CONNECTION, $sql)) {
    echo "Table m_paket created successfully or already exists.<br>";
} else {
    echo "Error creating table m_paket: " . mysqli_error($CONNECTION) . "<br>";
}


$sql = "CREATE TABLE IF NOT EXISTS t_reservasi (
    kode_reservasi VARCHAR(10) PRIMARY KEY,
    tanggal_reservasi DATE NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    id_ruang VARCHAR(10) NOT NULL,
    id_paket VARCHAR(10),
    durasi_sewa INT NOT NULL,
    jumlah_peserta INT NOT NULL,
    biaya_ruang INT NOT NULL,
    biaya_paket INT NOT NULL,
    diskon INT NOT NULL,
    biaya_layanan INT NOT NULL,
    denda_kapasitas INT NOT NULL,
    total_bayar INT NOT NULL,
    FOREIGN KEY (id_ruang) REFERENCES m_ruang(id_ruang) ON DELETE CASCADE,
    FOREIGN KEY (id_paket) REFERENCES m_paket(id_paket) ON DELETE CASCADE
)";
if (mysqli_query($CONNECTION, $sql)) {
    echo "Table t_reservasi created successfully or already exists.<br>";
} else {
    echo "Error creating table t_reservasi: " . mysqli_error($CONNECTION) . "<br>";
}

$cek_data = mysqli_query($CONNECTION, "SELECT id_ruang FROM m_ruang");
if (mysqli_num_rows($cek_data) == 0) {
    
    $ins1 = mysqli_query($CONNECTION, "INSERT INTO m_ruang (id_ruang, nama_ruang, kapasitas, tarif_per_jam, status_ruang) VALUES 
        ('rng001', 'Podcast Studio', 10, 120000, 'Aktif'), 
        ('rng002', 'Mini Theater', 40, 175000, 'Aktif'), 
        ('rng003', 'Design Lab', 25, 150000, 'Aktif'), 
        ('rng004', 'Maker Space', 20, 200000, 'Aktif'),
        ('rng005', 'Photo Corner', 8, 100000, 'Maintenance')");
    if ($ins1) echo "Data m_ruang berhasil dimasukkan.<br>";
    else echo "Gagal insert m_ruang: " . mysqli_error($CONNECTION) . "<br>";

    // FIX: sertakan id_paket karena VARCHAR tidak AUTO_INCREMENT
    $ins2 = mysqli_query($CONNECTION, "INSERT INTO m_paket (id_paket, nama_paket, kategori, biaya_per_peserta, durasi_rekomendasi) VALUES 
        ('pkt001', 'Kelas Podcast Pemula', 'Audio', 35000, 2), 
        ('pkt002', 'Workshop Desain Poster', 'Desain', 45000, 3), 
        ('pkt003', 'Pelatihan Video Shortform', 'Video', 55000, 3),
        ('pkt004', 'Kelas 3D Printing Dasar', 'Maker', 65000, 4),  
        ('pkt005', 'Mini Bootcamp UI Design', 'UI/UX', 75000, 5)");
    if ($ins2) echo "Data m_paket berhasil dimasukkan.<br>";
    else echo "Gagal insert m_paket: " . mysqli_error($CONNECTION) . "<br>";
}
?>