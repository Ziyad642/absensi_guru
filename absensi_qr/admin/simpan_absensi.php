<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

$data = $_POST['image'];

if(empty($data)){
    die("Foto kosong!");
}

// buat folder jika belum ada
if(!is_dir("absensi")){
    mkdir("absensi", 0777, true);
}

// hapus header base64
$data = explode(',', $data);
$data = base64_decode($data[1]);

// nama file unik
$namaFile = "absen_" . time() . ".png";

// path lengkap
$path = "absensi/" . $namaFile;

// simpan file
if(file_put_contents($path, $data)){
    
    mysqli_query($conn, "
        INSERT INTO absensi (user_id, foto, tanggal)
        VALUES ('$user_id', '$namaFile', NOW())
    ");

    echo "<script>
        alert('Absensi berhasil!');
        window.location='dashboard.php';
    </script>";

} else {
    echo "Gagal menyimpan foto!";
}
?>