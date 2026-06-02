<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

$image = $_POST['image'];

$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

if(empty($image)){
    die("Foto kosong");
}

// folder absensi
if(!is_dir("absensi")){
    mkdir("absensi");
}

// hapus header base64
$image = str_replace(
    'data:image/png;base64,',
    '',
    $image
);

$image = str_replace(' ', '+', $image);

$data = base64_decode($image);

// nama file
$namaFile = time().".png";

$file = "absensi/".$namaFile;

// simpan file
file_put_contents($file, $data);

// maps
$lokasi =
"https://www.google.com/maps?q="
.$latitude.",".$longitude;

// simpan database
mysqli_query($conn, "
    INSERT INTO absensi(
        user_id,
        foto,
        tanggal,
        latitude,
        longitude,
        lokasi
    )

    VALUES(
        '$user_id',
        '$namaFile',
        NOW(),
        '$latitude',
        '$longitude',
        '$lokasi'
    )
");

echo "

<script>

alert('Absensi berhasil');

window.location='dashboard.php';

</script>

";
?>