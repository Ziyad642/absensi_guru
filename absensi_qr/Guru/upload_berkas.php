<?php
session_start();
include "koneksi.php";

// wajib login
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

// hanya guru
if($_SESSION['role'] != 'guru'){
    die("Akses ditolak!");
}

$error = "";
$success = "";

// ================= PROSES UPLOAD =================
if(isset($_POST['upload'])){

    $nama = $_POST['nama_berkas'];
    $guru_id = $_SESSION['id'];

    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    if(empty($file)){
        $error = "File belum dipilih!";
    } else {

        if(!is_dir("uploads")){
            mkdir("uploads");
        }

        $new_name = time() . "_" . $file;
        $target = "uploads/" . $new_name;

        if(move_uploaded_file($tmp, $target)){

            mysqli_query($conn, "
                INSERT INTO berkas (
                    guru_id,
                    nama_berkas,
                    file,
                    status,
                    tanggal
                )
                VALUES (
                    '$guru_id',
                    '$nama',
                    '$new_name',
                    'pending',
                    NOW()
                )
            ");

            $success = "Berkas berhasil diupload!";
        } else {
            $error = "Upload gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Upload Berkas</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0079f1;
    font-family:'Segoe UI',sans-serif;
}

.card-box{
    max-width:500px;
    margin:auto;
    margin-top:80px;
    border-radius:20px;
    padding:30px;
    background:white;
    box-shadow:0 10px 25px rgb(73,66,66);
}

.btn-custom{
    border-radius:25px;
}

</style>
</head>

<body>

<div class="card-box">

<h4 class="fw-bold mb-3 text-center">
📂 Upload Berkas
</h4>

<?php if($error): ?>
<div class="alert alert-danger">
    <?= $error ?>
</div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success">
    <?= $success ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

    <label>Nama Berkas</label>

    <input type="text"
           name="nama_berkas"
           class="form-control"
           required>

</div>

<div class="mb-3">

    <label>Pilih File</label>

    <input type="file"
           name="file"
           class="form-control"
           required>

</div>

<button type="submit"
        name="upload"
        class="btn btn-primary w-100 btn-custom">

    Upload Berkas

</button>

<a href="dashboard.php"
   class="btn btn-secondary w-100 mt-2 btn-custom">

    Kembali

</a>

</form>

</div>

</body>
</html>