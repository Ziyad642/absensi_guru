<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$totalGuru = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM guru")
);

$absenHariIni = mysqli_num_rows(
    mysqli_query($conn, "
        SELECT * FROM absensi
        WHERE DATE(tanggal)=CURDATE()
    ")
);

$berkasMasuk = mysqli_num_rows(
    mysqli_query($conn, "
        SELECT * FROM berkas
        WHERE status='pending'
    ")
);

$page = "dashboard";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style_admin.css">

</head>

<body>
    <button class="menu-btn" onclick="toggleSidebar()">
☰
<script>
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('show');
}
</script>
</button>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-title">
        ADMIN PANEL
    </div>

    <a href="dashboard.php" class="active">
        Dashboard
    </a>

    <a href="guru.php">
        Manajemen Guru
    </a>

    <a href="berkas.php">
        Validasi Berkas
    </a>

    <a href="absensi.php">
        Monitoring Absensi
    </a>

    <a href="../logout.php">
        Logout
    </a>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <div class="logo-area">

            <img src="../logo.png">

            <div>
                <h5>YAYASAN AL-ISTIQOMAH</h5>

                <small class="text-muted">
                    Sistem Informasi Yayasan
                </small>
            </div>

        </div>

        <div class="admin-email">
            <?= $_SESSION['email'] ?>
        </div>

    </div>

    <!-- TITLE -->
    <div class="page-title">
        Dashboard Admin Yayasan
    </div>

    <div class="page-subtitle">
        Ringkasan data sistem
    </div>

    <!-- CARD -->
    <div class="row g-4 align-items-stretch">

        <div class="col-12 col-md-6 col-lg-4">

            <a href="guru.php" class="card-stat bg-blue">

                <h5>Total Guru</h5>

                <h1><?= $totalGuru ?></h1>

            </a>

        </div>

        <div class="col-12 col-md-4">

            <a href="absensi.php" class="card-stat bg-green">

                <h5>Absensi Hari Ini</h5>

                <h1><?= $absenHariIni ?></h1>

            </a>

        </div>

        <div class="col-12 col-md-4">

            <a href="berkas.php" class="card-stat bg-yellow">

                <h5>Berkas Masuk</h5>

                <h1><?= $berkasMasuk ?></h1>

            </a>

        </div>

    </div>

</div>

</body>
</html>