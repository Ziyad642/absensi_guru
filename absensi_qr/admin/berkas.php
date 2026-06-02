<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

// AMBIL DATA BERKAS
$query = mysqli_query($conn, "
    SELECT berkas.*, users.email, users.unit
    FROM berkas
    JOIN users ON berkas.guru_id = users.id
    WHERE users.role='guru'
    ORDER BY berkas.id DESC
");

$page = "berkas";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Validasi Berkas</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style_admin.css">

<style>

/* STATUS BADGE */

.badge-pending{
    background:#facc15;
    color:#222;
}

.badge-approve{
    background:#16a34a;
}

.badge-reject{
    background:#dc2626;
}

.btn-action{
    border-radius:10px;
    padding:6px 10px;
}

.file-link{
    text-decoration:none;
    font-weight:600;
}

.file-link:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<button class="menu-btn" onclick="toggleSidebar()">
☰
</button>

<script>
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('show');
}
</script>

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

    <a href="berkas.php" class="active">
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
        Validasi Berkas
    </div>

    <div class="page-subtitle">
        Kelola berkas yang diupload guru
    </div>

    <!-- TABLE -->
    <div class="table-box">

        <table class="table table-bordered align-middle">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Unit</th>
                    <th>Jenis Berkas</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Tanggal Upload</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php $no=1; while($d = mysqli_fetch_assoc($query)): ?>

            <tr>

                <td><?= $no++ ?></td>

                <td>
                    <?= $d['email'] ?>
                </td>

                <td>
                    <span class="badge bg-primary">
                        <?= strtoupper($d['unit']) ?>
                    </span>
                </td>

                <td>
                    <?= $d['nama_berkas'] ?>
                </td>

                <td>

                    <?php
                    $filePath = "../uploads/" . $d['file'];

                    if(file_exists($filePath)):
                    ?>

                    <a href="<?= $filePath ?>"
                       target="_blank"
                       class="file-link">

                        Lihat File

                    </a>

                    <?php else: ?>

                    <span class="text-danger">
                        File tidak ditemukan
                    </span>

                    <?php endif; ?>

                </td>

                <td>

                    <?php if($d['status']=="pending"): ?>

                        <span class="badge badge-pending">
                            Pending
                        </span>

                    <?php elseif($d['status']=="disetujui"): ?>

                        <span class="badge badge-approve">
                            Disetujui
                        </span>

                    <?php else: ?>

                        <span class="badge badge-reject">
                            Ditolak
                        </span>

                    <?php endif; ?>

                    <?php if(!empty($d['keterangan'])): ?>

                        <br>

                        <small class="text-muted">
                            <?= $d['keterangan'] ?>
                        </small>

                    <?php endif; ?>

                </td>

                <td>

                    <?= date('d-m-Y H:i', strtotime($d['tanggal'])) ?>

                </td>

                <td>

                    <?php if($d['status']=="pending"): ?>

                        <a href="approve.php?id=<?= $d['id'] ?>"
                           class="btn btn-success btn-sm btn-action">

                           ✔

                        </a>

                        <a href="reject.php?id=<?= $d['id'] ?>"
                           class="btn btn-danger btn-sm btn-action">

                           ✖

                        </a>

                    <?php else: ?>

                        <span class="text-muted">
                            Selesai
                        </span>

                    <?php endif; ?>

                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>