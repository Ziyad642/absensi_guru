<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Absensi Guru</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#1e3a8a,#2563eb);
    min-height:100vh;
}

/* HEADER */
.header{
    background:#2563eb;
    color:white;

    padding:15px 20px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.logo-area{
    display:flex;
    align-items:center;
    gap:12px;
}

.logo-area img{
    width:45px;
}

/* CONTENT */
.container-box{
    width:100%;
    max-width:500px;

    margin:40px auto;
    padding:20px;
}

.card-absen{
    background:white;
    border-radius:25px;

    padding:25px;

    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.title{
    font-size:32px;
    font-weight:bold;
    color:white;

    text-align:center;
    margin-bottom:25px;
}

.video-box{
    width:100%;
    aspect-ratio:1/1;

    background:black;

    border-radius:20px;
    overflow:hidden;

    margin-top:20px;
}

video,
img{
    width:100%;
    height:100%;
    object-fit:cover;

    transform: scaleX(-1);
}

.btn-custom{
    border-radius:15px;
    padding:14px;
    font-weight:bold;
}

/* INFO */
.info-box{
    background:#f1f5f9;
    border-radius:15px;
    padding:15px;
    margin-top:20px;
}

/* MOBILE */
@media(max-width:768px){

    .container-box{
        padding:15px;
    }

    .title{
        font-size:26px;
    }

    .card-absen{
        padding:20px;
    }

}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">

    <div class="logo-area">

        <img src="logo.png">

        <div>
            <strong>YAYASAN AL-ISTIQOMAH</strong>
        </div>

    </div>

    <a href="dashboard.php" class="btn btn-light btn-sm">
        Kembali
    </a>

</div>

<div class="container-box">

    <div class="title">
        📸 Sistem Absensi Guru
    </div>

    <div class="card-absen">

        <h3 class="fw-bold">
            Absensi Kamera
        </h3>

        <p class="text-muted">
            <?= $email ?>
        </p>

        <!-- VIDEO -->
        <div class="video-box">

            <video id="video" autoplay playsinline></video>

            <img id="preview" style="display:none;">

        </div>

        <canvas id="canvas" style="display:none;"></canvas>

        <!-- BUTTON -->
        <div class="row mt-4 g-3">

            <div class="col-6">
                <button onclick="startCamera()"
                    class="btn btn-primary w-100 btn-custom">

                    🎥 Mulai

                </button>
            </div>

            <div class="col-6">
                <button onclick="ambilFoto()"
                    class="btn btn-success w-100 btn-custom">

                    📸 Foto

                </button>
            </div>

        </div>

        <!-- INFO -->
        <div class="info-box">

            <div>
                <strong>Latitude:</strong>
                <span id="latText">-</span>
            </div>

            <div>
                <strong>Longitude:</strong>
                <span id="longText">-</span>
            </div>

            <div class="mt-2">
                <strong>Status Lokasi:</strong>
                <span id="statusLokasi" class="text-danger">
                    Belum dicek
                </span>
            </div>

        </div>

        <!-- FORM -->
        <form method="POST"
              action="simpan_absensi.php"
              class="mt-4">

            <input type="hidden" name="image" id="image">

            <input type="hidden" name="latitude" id="latitude">

            <input type="hidden" name="longitude" id="longitude">

            <button type="submit"
                    id="btnKirim"
                    disabled
                    class="btn btn-dark w-100 btn-custom">

                ✅ Kirim Absensi

            </button>

        </form>

    </div>

</div>

<script>

const video = document.getElementById('video');
const preview = document.getElementById('preview');

let stream = null;

// ==================
// KOORDINAT SEKOLAH
// ==================

const sekolahLat = -7.218683;
const sekolahLong = 107.929257;

// radius meter
const maxRadius = 100;

// ==================
// START CAMERA
// ==================

function startCamera(){

    navigator.mediaDevices.getUserMedia({
        video:true
    })

    .then(s=>{

        stream = s;
        video.srcObject = s;

    })

    .catch(()=>{

        alert("Kamera tidak bisa diakses");

    });

}

// ==================
// CEK LOKASI
// ==================

navigator.geolocation.getCurrentPosition(

function(pos){

    const lat = pos.coords.latitude;
    const long = pos.coords.longitude;

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = long;

    document.getElementById('latText').innerHTML = lat;
    document.getElementById('longText').innerHTML = long;

    // hitung jarak
    const distance = getDistance(
        sekolahLat,
        sekolahLong,
        lat,
        long
    );

    if(distance <= maxRadius){

        document.getElementById('statusLokasi').innerHTML =
            "Di area sekolah ✅";

        document.getElementById('statusLokasi')
            .className = "text-success";

    }else{

        document.getElementById('statusLokasi').innerHTML =
            "Di luar area sekolah ❌";

        document.getElementById('statusLokasi')
            .className = "text-danger";

    }

},

function(){

    alert(
"Lokasi gagal diakses.\n\nPastikan:\n1. GPS aktif\n2. Lokasi browser diizinkan\n3. Pakai HTTPS"
);

}

);

// ==================
// FOTO
// ==================

function ambilFoto(){

    if(!stream){

        alert("Mulai kamera dulu");

        return;
    }

    const canvas = document.getElementById('canvas');

    const ctx = canvas.getContext('2d');

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    ctx.drawImage(video,0,0);

    const data = canvas.toDataURL('image/png');

    document.getElementById('image').value = data;

    preview.src = data;

    preview.style.display = "block";

    video.style.display = "none";

    // stop camera
    stream.getTracks().forEach(track => track.stop());

    // cek lokasi valid
    const status =
        document.getElementById('statusLokasi').innerText;

    if(status.includes("✅")){

        document.getElementById('btnKirim').disabled = false;

    }else{

        alert("Anda berada di luar area sekolah!");

    }

}

// ==================
// HITUNG JARAK
// ==================

function getDistance(lat1, lon1, lat2, lon2){

    const R = 6371e3;

    const φ1 = lat1 * Math.PI/180;
    const φ2 = lat2 * Math.PI/180;

    const Δφ = (lat2-lat1) * Math.PI/180;

    const Δλ = (lon2-lon1) * Math.PI/180;

    const a =
        Math.sin(Δφ/2) *
        Math.sin(Δφ/2) +

        Math.cos(φ1) *
        Math.cos(φ2) *

        Math.sin(Δλ/2) *
        Math.sin(Δλ/2);

    const c =
        2 * Math.atan2(
            Math.sqrt(a),
            Math.sqrt(1-a)
        );

    return R * c;

}

</script>

</body>
</html>