<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

// kalau admin langsung ke dashboard admin
if($_SESSION['role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pilih Unit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    font-family:'Segoe UI',sans-serif;

    background:linear-gradient(135deg,#4f46e5,#2563eb);
}

.box{
    background:white;
    padding:40px;
    border-radius:30px;

    width:95%;
    max-width:500px;

    text-align:center;

    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.logo{
    width:90px;
    margin-bottom:15px;
}

.title{
    font-size:34px;
    font-weight:bold;
    margin-bottom:10px;
}

.subtitle{
    color:#666;
    margin-bottom:35px;
}

.unit-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.unit-btn{
    text-decoration:none;
    background:#f1f5f9;
    border-radius:25px;
    padding:25px 10px;

    transition:0.3s;

    color:#111827;
    font-weight:700;
    font-size:22px;

    border:3px solid transparent;
}

.unit-btn:hover{
    transform:translateY(-5px);
    background:#2563eb;
    color:white;
}

@media(max-width:600px){

    .unit-grid{
        grid-template-columns:1fr;
    }

}

</style>
</head>

<body>

<div class="box">

    <img src="logo.png" class="logo">

    <div class="title">
        Pilih Unit
    </div>

    <div class="subtitle">
        Selamat datang <?= $_SESSION['email'] ?>
    </div>

    <div class="unit-grid">

        <a href="Guru/beranda.php?unit=ra" class="unit-btn">
            RA
        </a>

        <a href="Guru/beranda.php?unit=mi" class="unit-btn">
            MI
        </a>

        <a href="Guru/beranda.php?unit=smp" class="unit-btn">
            SMP
        </a>

    </div>

</div>

</body>
</html>