<?php
ob_start();
session_start();

/* ANTI CACHE */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

include "koneksi.php";

/* LOGIN CHECK */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($conn) || !$conn) {
    die("Database tidak terkoneksi.");
}

/* FUNCTION COUNT */
function getTotal($conn, $table){
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
    if(!$result) return 0;
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ?? 0;
}

/* AJAX TOTAL */
if(isset($_GET['getTotalBuku'])){
    echo json_encode(["total" => getTotal($conn,"buku")]);
    exit;
}
if(isset($_GET['getTotalUser'])){
    echo json_encode(["total" => getTotal($conn,"users")]);
    exit;
}

$totalBuku = getTotal($conn,"buku");
$totalUser = getTotal($conn,"users");

$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : "User";
?>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<!-- VIDEO BACKGROUND -->
<div class="video-bg">
    <video autoplay muted loop playsinline>
        <source src="perpus.mp4" type="video/mp4">
    </video>
</div>

<canvas id="particles"></canvas>

<style>
body{overflow-x:hidden;}
.video-bg{position:fixed;top:0;left:0;width:100%;height:100%;z-index:-3;}
.video-bg video{width:100%;height:100%;object-fit:cover;filter:brightness(55%);}
#particles{position:fixed;top:0;left:0;width:100%;height:100%;z-index:-2;}
.content-wrapper{position:relative;z-index:2;color:white;}
.welcome-card{background:linear-gradient(135deg, rgba(0,123,255,0.7), rgba(0,200,150,0.7));border-radius:20px;padding:40px;color:white;box-shadow:0 15px 35px rgba(0,0,0,.4);animation:fadeIn 1.2s ease-in-out;}
@keyframes fadeIn{from{opacity:0; transform:translateY(20px);}to{opacity:1; transform:translateY(0);}}
.card-modern{border-radius:18px;transition:.3s;border:none;}
.card-modern:hover{transform:translateY(-7px);box-shadow:0 15px 35px rgba(0,0,0,.5);}
</style>

<div class="content-wrapper">
<div class="container-fluid mt-4">

<!-- WELCOME CARD -->
<div class="welcome-card mb-4">
    <h2 id="greetingText"></h2>
    <p class="mb-1">📅 <span id="tanggalBali"></span></p>
    <p class="mb-0">🕒 <span id="jamBali"></span></p>
</div>

<div class="row">

<!-- TOTAL BUKU -->
<div class="col-md-3 mb-4">
    <div class="card card-modern shadow p-4 text-center bg-dark bg-opacity-75 text-white">
        <h2 id="totalBuku" data-target="<?= $totalBuku; ?>">0</h2>
        <p>Total Buku</p>
    </div>
</div>

<!-- TOTAL USER -->
<div class="col-md-3 mb-4">
    <div class="card card-modern shadow p-4 text-center bg-dark bg-opacity-75 text-white">
        <h2 id="totalUser" data-target="<?= $totalUser; ?>">0</h2>
        <p>Total User</p>
    </div>
</div>

<!-- QUICK ACCESS -->
<div class="col-md-6 mb-4">
    <div class="card card-modern shadow p-4 bg-dark bg-opacity-75 text-white">
        <h5>⚡ Quick Access</h5>

        <div class="d-flex gap-2 flex-wrap mt-3">
            <a href="inputbuku.php" class="btn btn-primary btn-sm">➕ Tambah Buku</a>
            <a href="videomultimedia.php" class="btn btn-success btn-sm">🎬 Video / Multimedia</a>
            <a href="array.php" class="btn btn-warning btn-sm">📊 Statistik Array</a>
        </div>

        <div class="mt-3">
            <input type="text" id="searchBuku" 
                   class="form-control form-control-sm"
                   placeholder="🔎 Cari buku cepat...">
        </div>
    </div>
</div>

</div>
</div>

<script>
/* GREETING */
function greeting(){
    let hour=new Date().getHours();
    let text="";
    if(hour<11) text="Selamat Pagi, <?= $username ?> ☀";
    else if(hour<15) text="Selamat Siang, <?= $username ?> 🌤";
    else if(hour<18) text="Selamat Sore, <?= $username ?> 🌇";
    else text="Selamat Malam, <?= $username ?> 🌙";
    document.getElementById("greetingText").innerHTML=text;
}
greeting();

/* JAM BALI */
function jam(){
    let now=new Date();
    let waktu=now.toLocaleTimeString('id-ID',{timeZone:'Asia/Makassar'});
    document.getElementById("jamBali").innerHTML=waktu;
}
setInterval(jam,1000);
jam();

/* TANGGAL */
let tanggal = new Date().toLocaleDateString("id-ID",{
    weekday:"long",
    year:"numeric",
    month:"long",
    day:"numeric",
    timeZone:'Asia/Makassar'
});
document.getElementById("tanggalBali").innerHTML=tanggal;

/* COUNT ANIMATION */
function animateCount(id){
    const el = document.getElementById(id);
    const target = parseInt(el.getAttribute("data-target"));
    let count = 0;
    const speed = target / 40;

    const update = () => {
        if(count < target){
            count += speed;
            el.innerText = Math.floor(count);
            requestAnimationFrame(update);
        } else {
            el.innerText = target;
        }
    };
    update();
}
animateCount("totalBuku");
animateCount("totalUser");

/* REALTIME UPDATE */
function updateBuku(){
    fetch("dashboard.php?getTotalBuku=1")
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("totalBuku")
            .setAttribute("data-target", data.total);
        animateCount("totalBuku");
    });
}
function updateUser(){
    fetch("dashboard.php?getTotalUser=1")
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("totalUser")
            .setAttribute("data-target", data.total);
        animateCount("totalUser");
    });
}
setInterval(updateBuku,5000);
setInterval(updateUser,5000);

/* SEARCH */
document.getElementById("searchBuku").addEventListener("keypress",function(e){
    if(e.key==="Enter"){
        let keyword=this.value;
        window.location.href="tampilbuku.php?cari="+encodeURIComponent(keyword);
    }
});

/* PARTICLES */
const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particlesArray = [];

class Particle {
    constructor(){
        this.x = Math.random()*canvas.width;
        this.y = Math.random()*canvas.height;
        this.size = Math.random()*2+1;
        this.speedY = Math.random()*0.5+0.2;
    }
    update(){
        this.y -= this.speedY;
        if(this.y < 0){
            this.y = canvas.height;
            this.x = Math.random()*canvas.width;
        }
    }
    draw(){
        ctx.fillStyle = "rgba(255,255,255,0.5)";
        ctx.beginPath();
        ctx.arc(this.x,this.y,this.size,0,Math.PI*2);
        ctx.fill();
    }
}

function initParticles(){
    for(let i=0;i<70;i++){
        particlesArray.push(new Particle());
    }
}

function animateParticles(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    particlesArray.forEach(p=>{
        p.update();
        p.draw();
    });
    requestAnimationFrame(animateParticles);
}

initParticles();
animateParticles();

window.addEventListener("resize", ()=>{
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
});
</script>

<?php include "footer.php"; ?>