<?php
session_start();
include "koneksi.php";

$error = "";

if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "
        SELECT * FROM users
        WHERE email='$email'
    ");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        // PASSWORD COCOK
        if($password == $data['password']){

            $_SESSION['id']    = $data['id'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role']  = $data['role'];
            $_SESSION['unit']  = $data['unit'];

            // ADMIN
            if($data['role'] == 'admin'){

                header("Location: admin/dashboard.php");
                exit;

            }

            // GURU
            else{

                header("Location: pilih_unit.php");
                exit;

            }

        } else {

            $error = "Password salah!";

        }

    } else {

        $error = "Email tidak ditemukan!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Yayasan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;

    display:flex;
    align-items:center;
    justify-content:center;

    background:linear-gradient(135deg,#4f67ff,#3b4fd1);

    font-family:'Segoe UI',sans-serif;
}

.login-box{
    width:100%;
    max-width:420px;

    background:white;

    padding:40px;
    border-radius:30px;

    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.logo{
    width:90px;
    height:90px;

    object-fit:cover;

    display:block;
    margin:auto;
    margin-bottom:20px;
}

.title{
    text-align:center;
    font-size:32px;
    font-weight:bold;

    color:#111827;

    margin-bottom:8px;
}

.subtitle{
    text-align:center;
    color:#6b7280;

    margin-bottom:35px;
}

.form-control{
    border-radius:15px;
    padding:14px;

    margin-bottom:18px;
}

.btn-login{
    width:100%;

    background:#2563eb;
    color:white;

    border:none;
    border-radius:15px;

    padding:14px;

    font-size:18px;
    font-weight:bold;

    transition:0.3s;
}

.btn-login:hover{
    background:#1d4ed8;
}

.alert{
    border-radius:15px;
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    .login-box{
        padding:30px 25px;
    }

    .title{
        font-size:28px;
    }

}

</style>
</head>

<body>

<div class="login-box">

    <!-- LOGO -->
    <img src="logo.png" class="logo">

    <!-- TITLE -->
    <div class="title">
        Login Yayasan
    </div>

    <div class="subtitle">
        Sistem Informasi Guru
    </div>

    <!-- ERROR -->
    <?php if($error): ?>

    <div class="alert alert-danger">
        <?= $error ?>
    </div>

    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <input 
            type="email"
            name="email"
            class="form-control"
            placeholder="Masukkan Email"
            required
        >

        <input 
            type="password"
            name="password"
            class="form-control"
            placeholder="Masukkan Password"
            required
        >

        <button type="submit"
                name="login"
                class="btn-login">

            Login

        </button>

    </form>

</div>

</body>
</html>