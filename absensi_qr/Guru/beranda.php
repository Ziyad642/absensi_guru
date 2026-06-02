<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'];
$email   = $_SESSION['email'];

// AMBIL DATA GURU LOGIN
$query = mysqli_query($conn, "
    SELECT * FROM guru
    WHERE user_id='$user_id'
");

$guru = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Beranda Guru</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- HEADER -->
<div class="top-header">

    <div class="yayasan-text">
        YAYASAN AL-ISTIQOMAH
    </div>

    <img src="../foto/<?= $guru['foto'] ?>" class="header-profile">

</div>

<!-- CONTENT -->
<div class="container-content">

    <!-- SAPAAN -->
    <div class="greeting">
        Assalamualaikum
    </div>

    <div class="guru-name">
        <?= $guru['nama'] ?>
    </div>

    <!-- TITLE -->
    <div class="section-title">
        Beranda
    </div>

    <!-- PENGUMUMAN -->
    <div class="announcement-box">

        <div class="announcement-title">
            PENGUMUMAN SEKOLAH
        </div>

        <div class="announcement-text">
            Jadwal PTS Semester Genap Mulai 2 Juni 2026.
            <br>
            Mohon segera unggah berkas.
        </div>

    </div>

    <!-- MENU -->
    <div class="menu-box">

        <div class="menu-grid">

            <!-- DATA DIRI -->
            <a href="profil.php" class="menu-item">

                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24"><path fill="currentColor" d="M7.5 6.5C7.5 8.981 9.519 11 12 11s4.5-2.019 4.5-4.5S14.481 2 12 2S7.5 4.019 7.5 6.5M20 21h1v-1c0-3.859-3.141-7-7-7h-4c-3.86 0-7 3.141-7 7v1z"/></svg>
                </div>

                <div class="menu-text">
                    Data Diri
                </div>

            </a>

            <!-- UPLOAD -->
            <a href="upload_berkas.php" class="menu-item">

                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24"><path fill="#000000" d="M11.5 13.075v4.194q0 .214.143.357t.357.143t.357-.143t.143-.357v-4.194l1.746 1.746q.073.073.164.11q.092.036.183.034q.091-.003.19-.04q.098-.036.17-.11q.16-.165.163-.353q.003-.189-.162-.354l-2.389-2.389q-.13-.13-.267-.183q-.136-.053-.298-.053t-.298.053t-.267.183l-2.389 2.389q-.146.146-.153.344t.159.364q.165.159.354.162t.353-.162zM6.616 21q-.691 0-1.153-.462T5 19.385V4.615q0-.69.463-1.152T6.616 3h7.213q.323 0 .628.13t.522.349L18.52 7.02q.217.218.348.522t.131.628v11.214q0 .69-.463 1.153T17.385 21zM14 7.192q0 .349.23.578t.578.23H18l-4-4z"/></svg>
                </div>

                <div class="menu-text">
                    Upload Berkas
                </div>

            </a>

            <!-- RIWAYAT -->
            <a href="riwayat_absensi.php" class="menu-item">

                <div class="menu-icon">
                    📋
                </div>

                <div class="menu-text">
                    Riwayat
                </div>

            </a>

            <!-- ABSENSI -->
            <a href="absensi.php" class="menu-item">

                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24"><path fill="#000000" d="M19 6h-1.586l-1-1c-.579-.579-1.595-1-2.414-1h-4c-.819 0-1.835.421-2.414 1l-1 1H5C3.346 6 2 7.346 2 9v8c0 1.654 1.346 3 3 3h14c1.654 0 3-1.346 3-3V9c0-1.654-1.346-3-3-3m-7 10a3.5 3.5 0 1 1 .001-7.001A3.5 3.5 0 0 1 12 16m6-4.701a1.3 1.3 0 1 1 0-2.6a1.3 1.3 0 0 1 0 2.6"/></svg>
                </div>

                <div class="menu-text">
                    Absensi
                </div>

            </a>

        </div>

    </div>

</div>

<?php include "navbar.php"; ?>

</body>
</html>