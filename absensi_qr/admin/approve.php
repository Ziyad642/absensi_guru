<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE berkas 
    SET status='disetujui', keterangan='Berkas valid'
    WHERE id='$id'
");

header("Location: berkas.php");