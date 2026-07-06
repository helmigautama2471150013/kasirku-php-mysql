<?php
include "includes/auth.php";
cek_login();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Logout - Kasirku</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.logout-page{

height:78vh;

display:flex;

justify-content:center;

align-items:center;

}

.logout-card{

width:620px;

padding:60px;

border-radius:32px;

background:
linear-gradient(
145deg,
rgba(255,255,255,.92),
rgba(255,255,255,.75)
);

backdrop-filter:blur(20px);

box-shadow:

0 30px 80px rgba(7,23,57,.15);

position:relative;

overflow:hidden;

animation:show .4s ease;
}

.logout-card::before{

content:"";

position:absolute;

top:-150px;

right:-150px;

width:320px;

height:320px;

border-radius:50%;

background:

linear-gradient(
135deg,
#3467ff,
transparent
);

opacity:.18;

}

.logout-icon{

width:110px;

height:110px;

margin:auto;

border-radius:999px;

background:

linear-gradient(
135deg,
#071739,
#1d4ed8
);

display:flex;

justify-content:center;

align-items:center;

font-size:48px;

color:white;

margin-bottom:30px;

box-shadow:

0 12px 40px rgba(52,103,255,.35);

}

.logout-title{

font-size:44px;

font-weight:800;

text-align:center;

color:#071739;

margin-bottom:12px;

}

.logout-desc{

text-align:center;

color:#6b7280;

font-size:18px;

line-height:1.8;

margin-bottom:45px;

}

.logout-actions{

display:flex;

gap:16px;

justify-content:center;

}

.btn-back{

padding:16px 28px;

border-radius:16px;

background:white;

border:1px solid #ddd;

text-decoration:none;

color:#071739;

font-weight:700;

transition:.25s;
}

.btn-back:hover{

transform:translateY(-4px);

}

.btn-logout{

padding:16px 34px;

border-radius:16px;

background:

linear-gradient(
135deg,
#ff416c,
#ff4b2b
);

color:white;

text-decoration:none;

font-weight:700;

box-shadow:

0 14px 30px rgba(255,75,43,.3);

transition:.25s;

}

.btn-logout:hover{

transform:

translateY(-4px)
scale(1.02);

}

@keyframes show{

from{

opacity:0;

transform:
translateY(30px);

}

to{

opacity:1;

transform:none;

}

}

</style>

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">

<?php include "includes/header.php"; ?>

<div class="logout-page">

<div class="logout-card">

<div class="logout-icon">
🚪
</div>

<div class="logout-title">

Keluar dari Kasirku?

</div>

<div class="logout-desc">

Sesi admin akan diakhiri.<br>

Pastikan semua transaksi sudah tersimpan.

</div>

<div class="logout-actions">

<a
href="dashboard.php"
class="btn-back">

← Kembali

</a>

<a
href="proses/logout_proses.php"
class="btn-logout">

Logout Sekarang

</a>

</div>

</div>

</div>

</div>

</body>

</html>