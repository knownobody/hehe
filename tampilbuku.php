<?php
ob_start();
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

/* ================== HAPUS DATA ================== */
if (isset($_GET['hapus'])) {
    $kode_buku = $_GET['hapus'];

    $stmt = $conn->prepare("SELECT cover FROM buku WHERE kode_buku = ?");
    $stmt->bind_param("s", $kode_buku);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if ($data) {
        if (!empty($data['cover'])) {
            $path = "uploads/" . $data['cover'];
            if (file_exists($path)) unlink($path);
        }

        $stmt = $conn->prepare("DELETE FROM buku WHERE kode_buku = ?");
        $stmt->bind_param("s", $kode_buku);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: tampilbuku.php");
    exit;
}

/* ================== STATISTIK ================== */
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM buku"))['total'];
$genreData = mysqli_query($conn,"SELECT kategori, COUNT(*) as jumlah FROM buku GROUP BY kategori ORDER BY jumlah DESC");

$genreLabels = [];
$genreCounts = [];
while($g = mysqli_fetch_assoc($genreData)){
    $genreLabels[] = $g['kategori'];
    $genreCounts[] = $g['jumlah'];
}

/* GET ALL BUKU */
$books = mysqli_query($conn, "SELECT * FROM buku ORDER BY kode_buku DESC");
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{color:white; overflow-x:hidden;}
.video-bg{position:fixed; top:0; left:0; width:100%; height:100%; z-index:-3; overflow:hidden;}
.video-bg video{width:100%; height:100%; object-fit:cover; filter:brightness(40%);}
.video-overlay{position:fixed; top:0; left:0; width:100%; height:100%; background:linear-gradient(180deg,rgba(0,0,0,.4),rgba(0,0,0,.85)); z-index:-2;}
.content-wrapper{margin-left:250px; padding:40px; padding-top:80px; min-height:100vh;}
.card-custom{border-radius:20px; backdrop-filter:blur(10px); background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.2); color:white; transition:0.3s;}
.card-custom:hover{transform:scale(1.02);}
.cover-grid{display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:20px;}
.cover-card{cursor:pointer; border-radius:12px; overflow:hidden; background:rgba(0,0,0,0.6); transition:0.3s;}
.cover-card:hover{transform:scale(1.05);}
.cover-card img{width:100%; height:220px; object-fit:cover; display:block;}
.cover-info{text-align:center; padding:8px;}
.modal-img{width:100%; border-radius:12px; margin-bottom:15px;}
.modal-buttons a{margin-right:10px;}
.stat-box{background:linear-gradient(45deg,#00c6ff,#0072ff); border-radius:15px; padding:20px; margin-bottom:20px; text-align:center;}
.stat-box h2{margin:0;}
#searchBuku{margin-bottom:20px;}
</style>

<div class="video-bg">
    <video autoplay muted loop playsinline>
        <source src="perpus.mp4" type="video/mp4">
    </video>
</div>
<div class="video-overlay"></div>

<div class="content-wrapper">

<h2><i class="fas fa-chart-pie"></i> Statistik Buku</h2>

<div class="d-flex flex-wrap gap-3 mb-4">
    <div class="stat-box flex-grow-1">
        <h4>Total Buku</h4>
        <h2><?= $totalBuku ?></h2>
    </div>
</div>

<!-- GRAFIK GENRE -->
<div class="card card-custom p-4 mb-4">
<canvas id="genreChart"></canvas>
</div>

<!-- SEARCH BUKU -->
<input type="text" id="searchBuku" class="form-control form-control-lg" placeholder="🔎 Cari buku berdasarkan judul atau kategori...">

<!-- GALERI INTERAKTIF -->
<h4 class="mt-2 mb-3">📚 Koleksi Buku</h4>
<div class="cover-grid" id="coverGrid">
<?php while($b = mysqli_fetch_assoc($books)): ?>
    <div class="cover-card" 
         data-bs-toggle="modal" 
         data-bs-target="#coverModal"
         data-cover="<?= !empty($b['cover']) ? 'uploads/'.$b['cover'] : 'default-cover.jpg'; ?>"
         data-judul="<?= htmlspecialchars($b['nama_buku']); ?>"
         data-kategori="<?= htmlspecialchars($b['kategori']); ?>"
         data-kode="<?= $b['kode_buku'] ?>">
        <img src="<?= !empty($b['cover']) ? 'uploads/'.$b['cover'] : 'default-cover.jpg'; ?>" alt="">
        <div class="cover-info">
            <h6><?= htmlspecialchars($b['nama_buku']); ?></h6>
            <p><?= htmlspecialchars($b['kategori']); ?></p>
        </div>
    </div>
<?php endwhile; ?>
</div>

<!-- MODAL BUKU -->
<div class="modal fade" id="coverModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content bg-dark text-white p-3">
    <div class="text-center">
        <img id="modalCover" class="modal-img" src="" alt="">
        <h4 id="modalTitle"></h4>
        <p id="modalKategori"></p>
        <div class="modal-buttons mt-3">
            <a href="#" id="editBtn" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
            <a href="#" id="hapusBtn" class="btn btn-danger" onclick="return confirm('Hapus buku ini?')"><i class="fas fa-trash"></i> Hapus</a>
        </div>
    </div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Modal interaktif
const modalCover = document.getElementById('modalCover');
const modalTitle = document.getElementById('modalTitle');
const modalKategori = document.getElementById('modalKategori');
const editBtn = document.getElementById('editBtn');
const hapusBtn = document.getElementById('hapusBtn');

document.querySelectorAll('.cover-card').forEach(card => {
    card.addEventListener('click', () => {
        modalCover.src = card.dataset.cover;
        modalTitle.textContent = card.dataset.judul;
        modalKategori.textContent = card.dataset.kategori;
        editBtn.href = 'updatebuku.php?kode_buku=' + card.dataset.kode;
        hapusBtn.href = 'tampilbuku.php?hapus=' + card.dataset.kode;
    });
});

// Chart Genre
new Chart(document.getElementById('genreChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($genreLabels) ?>,
        datasets: [{
            label: 'Jumlah Buku per Genre',
            data: <?= json_encode($genreCounts) ?>,
            backgroundColor: '#00c6ff'
        }]
    },
    options: {
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{y:{beginAtZero:true}}
    }
});

// SEARCH / FILTER BUKU REALTIME
const searchInput = document.getElementById('searchBuku');
const coverGrid = document.getElementById('coverGrid');
const coverCards = Array.from(document.querySelectorAll('.cover-card'));

searchInput.addEventListener('input', function(){
    const keyword = this.value.toLowerCase();
    coverCards.forEach(card => {
        const judul = card.dataset.judul.toLowerCase();
        const kategori = card.dataset.kategori.toLowerCase();
        card.style.display = (judul.includes(keyword) || kategori.includes(keyword)) ? '' : 'none';
    });
});
</script>