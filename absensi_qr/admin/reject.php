<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE berkas 
    SET status='ditolak', keterangan='Berkas kurang jelas'
    WHERE id='$id'
");

header("Location: berkas.php");