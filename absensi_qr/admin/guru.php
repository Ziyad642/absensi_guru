<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM guru");

$page = "guru";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Guru</title>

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

    <a href="dashboard.php">
        Dashboard
    </a>

    <a href="guru.php" class="active">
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

        <div>
            <?= $_SESSION['email'] ?>
        </div>

    </div>

    <div class="page-title">
        Data Guru
    </div>

    <div class="page-subtitle">
        Manajemen data guru yayasan
    </div>

    <div class="row g-4 align-items-stretch">

        <?php while($g = mysqli_fetch_assoc($data)): ?>

        <div class="col-6 col-md-4 col-lg-3">

            <div class="guru-card">

                <img src="../foto/<?= $g['foto'] ?>"
                     class="guru-img">

                <h4 class="mt-3 fw-bold">
                    <?= $g['nama'] ?>
                </h4>

                <p class="text-muted mb-2">
                    <?= $g['mapel'] ?>
                </p>

                <div class="badge-unit">
                    <?= strtoupper($g['unit']) ?>
                </div>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>