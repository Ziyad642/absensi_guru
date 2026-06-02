<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$page = "absensi";

$q = mysqli_query($conn, "
    SELECT a.*, u.email 
    FROM absensi a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Monitoring Absensi</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style_admin.css">

<style>

.foto-absen{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:15px;
}

.table-box{
    background:white;
    padding:20px;
    border-radius:20px;
    overflow:auto;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.badge-lokasi{
    background:#16a34a;
    color:white;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    font-size:14px;
}

.badge-lokasi:hover{
    background:#15803d;
    color:white;
}

@media(max-width:768px){

    .foto-absen{
        width:80px;
        height:80px;
    }

    table{
        font-size:13px;
    }

}

</style>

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

    <a href="guru.php">
        Manajemen Guru
    </a>

    <a href="berkas.php">
        Validasi Berkas
    </a>

    <a href="absensi.php" class="active">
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
        Monitoring Absensi
    </div>

    <div class="page-subtitle">
        Data absensi guru beserta lokasi GPS
    </div>

    <!-- TABLE -->
    <div class="table-box">

        <table class="table table-bordered align-middle">

            <thead class="table-dark">

                <tr>

                    <th>No</th>

                    <th>Email</th>

                    <th>Foto</th>

                    <th>Latitude</th>

                    <th>Longitude</th>

                    <th>Lokasi Maps</th>

                    <th>Tanggal</th>

                </tr>

            </thead>

            <tbody>

            <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>

            <tr>

                <td><?= $no++ ?></td>

                <td>
                    <?= $d['email'] ?>
                </td>

                <td>

                    <img
                        src="../absensi/<?= $d['foto'] ?>"
                        class="foto-absen"
                    >

                </td>

                <td>
                    <?= $d['latitude'] ?>
                </td>

                <td>
                    <?= $d['longitude'] ?>
                </td>

                <td>

                    <a
                        href="<?= $d['lokasi'] ?>"
                        target="_blank"
                        class="badge-lokasi"
                    >

                        📍 Lihat Maps

                    </a>

                </td>

                <td>
                    <?= $d['tanggal'] ?>
                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>