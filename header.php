<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$notifCount = 0; // ganti dengan query notifikasi nyata
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan SMKN 1 Gianyar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    padding-top:70px;
    background:#f4f6f9;
    transition:.3s;
    font-family:Arial,sans-serif;
}

/* DARK MODE */
body.dark-mode{
    background:#121212;
    color:#fff;
}

/* NAVBAR */
.navbar-custom{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:70px;
    backdrop-filter:blur(12px);
    background:rgba(255,255,255,0.95);
    box-shadow:0 2px 12px rgba(0,0,0,.08);
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 20px;
    transition:.3s;
}
body.dark-mode .navbar-custom{
    background:rgba(20,20,20,0.95);
}
.navbar-custom.shrink{
    height:60px;
    box-shadow:0 4px 20px rgba(0,0,0,.15);
}
.navbar-brand{
    font-weight:700;
    font-size:18px;
    display:flex;
    align-items:center;
    gap:8px;
}

/* CLOCK */
.clock{
    font-weight:500;
    font-size:14px;
    opacity:.8;
}

/* NOTIF */
.notif-btn{
    position:relative;
    font-size:18px;
    cursor:pointer;
}
.notif-dot{
    position:absolute;
    top:-2px;
    right:-2px;
    min-width:16px;
    height:16px;
    padding:0 4px;
    background:red;
    color:white;
    font-size:10px;
    font-weight:bold;
    border-radius:50%;
    text-align:center;
    line-height:16px;
}

/* USER DROPDOWN */
.dropdown-toggle::after{
    display:none;
}
.dropdown{
    position:relative;
}
.dropdown-menu{
    min-width:180px;
    border-radius:8px;
    z-index:2000; /* pastikan di atas navbar */
}
.dropdown-item{
    padding:10px 15px;
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:500;
    color:#212529;
}
body.dark-mode .dropdown-item{
    color:white;
}
.dropdown-item:hover{
    background:rgba(0,0,0,0.05);
}
body.dark-mode .dropdown-item:hover{
    background:#333;
}

/* MODE BUTTON */
.mode-btn{
    border:none;
    background:transparent;
    font-size:18px;
    cursor:pointer;
    transition:.3s;
}
.mode-btn:hover{
    transform:rotate(20deg);
}
</style>
</head>
<body>

<nav class="navbar-custom">

    <div class="d-flex align-items-center gap-3">
        <span class="navbar-brand">📚 Perpustakaan SMKN 1 Gianyar</span>
        <span class="clock" id="clock"></span>
    </div>

    <div class="d-flex align-items-center gap-4">

        <!-- NOTIF -->
        <div class="notif-btn" onclick="showNotif()">
            <i class="fas fa-bell"></i>
            <?php if($notifCount>0): ?>
                <span class="notif-dot"><?= $notifCount ?></span>
            <?php endif; ?>
        </div>

        <!-- DARK MODE -->
        <button onclick="toggleDarkMode()" class="mode-btn">
            <i id="modeIcon" class="fas fa-moon"></i>
        </button>

        <!-- USER DROPDOWN -->
        <div class="dropdown">
            <a class="user-info text-decoration-none" href="#" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle"></i>
                <?= htmlspecialchars($_SESSION['username']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Clock
function updateClock(){
    const now = new Date();
    document.getElementById("clock").textContent = now.toLocaleDateString("id-ID") + " | " + now.toLocaleTimeString("id-ID");
}
setInterval(updateClock,1000);
updateClock();

// Shrink
window.addEventListener("scroll",()=>{ 
    document.querySelector(".navbar-custom").classList.toggle("shrink", window.scrollY>30);
});

// Dark mode
function toggleDarkMode(){
    document.body.classList.toggle("dark-mode");
    const icon=document.getElementById("modeIcon");
    if(document.body.classList.contains("dark-mode")){
        icon.classList.replace("fa-moon","fa-sun");
        localStorage.setItem("theme","dark");
    }else{
        icon.classList.replace("fa-sun","fa-moon");
        localStorage.setItem("theme","light");
    }
}
if(localStorage.getItem("theme")==="dark"){
    document.body.classList.add("dark-mode");
    document.getElementById("modeIcon").classList.replace("fa-moon","fa-sun");
}

// Notif
function showNotif(){
    if(<?= $notifCount ?> > 0){
        alert("Kamu punya <?= $notifCount ?> notifikasi baru!");
    }else{
        alert("Tidak ada notifikasi baru 🎉");
    }
}
</script>