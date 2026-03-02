<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$message = "";

/* ================= AUTO GENERATE KODE ================= */
function generateKode($conn){
    $prefix = "BK";

    $result = $conn->query("
        SELECT MAX(kode_buku) as maxKode 
        FROM buku 
        WHERE kode_buku LIKE 'BK%'
    ");

    if($result && $row = $result->fetch_assoc()){
        $lastKode = $row['maxKode'];

        if($lastKode){
            $number = (int) substr($lastKode, 2);
            $number++;
        } else {
            $number = 1;
        }
    } else {
        $number = 1;
    }

    return $prefix . str_pad($number, 4, "0", STR_PAD_LEFT);
}

$autoKode = generateKode($conn);

/* ================= PROSES SIMPAN ================= */
if(isset($_POST['save'])){

    $kode   = $_POST['kode'];
    $nama   = trim($_POST['nama']);
    $kat    = $_POST['kat'];

    if($kat == "Lainnya" && !empty($_POST['kat_lain'])){
        $kat = trim($_POST['kat_lain']);
    }

    $terbit = trim($_POST['terbit']);
    $thn    = $_POST['thn'];

    $coverName = NULL;

    if(isset($_FILES['cover']) && $_FILES['cover']['error'] == 0){

        $allowed = ['jpg','jpeg','png'];
        $fileName = $_FILES['cover']['name'];
        $fileTmp  = $_FILES['cover']['tmp_name'];
        $fileSize = $_FILES['cover']['size'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if(!in_array($ext,$allowed)){
            $message = "<div class='alert alert-danger'>Format gambar harus JPG / PNG!</div>";
        }
        elseif($fileSize > 2000000){
            $message = "<div class='alert alert-danger'>Ukuran gambar maksimal 2MB!</div>";
        }
        else{
            if(!is_dir("uploads")){
                mkdir("uploads",0777,true);
            }

            $coverName = uniqid('cover_') . "." . $ext;
            move_uploaded_file($fileTmp, "uploads/" . $coverName);
        }
    }

    if(empty($message)){

        $stmt = $conn->prepare("INSERT INTO buku 
            (kode_buku,nama_buku,kategori,penerbit,tahun,cover) 
            VALUES (?,?,?,?,?,?)");

        $stmt->bind_param("ssssss",
            $kode,
            $nama,
            $kat,
            $terbit,
            $thn,
            $coverName
        );

        if($stmt->execute()){
            header("Location: tampilbuku.php?success=1");
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Gagal menyimpan data!</div>";
        }

        $stmt->close();
    }
}
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<video autoplay muted loop id="bgVideo">
    <source src="perpus.mp4" type="video/mp4">
</video>

<style>
body{
    margin:0;
    overflow-x:hidden;
}

/* VIDEO */
#bgVideo{
    position:fixed;
    right:0;
    bottom:0;
    min-width:100%;
    min-height:100%;
    object-fit:cover;
    z-index:-3;
    filter:brightness(0.45) blur(3px);
}

/* OVERLAY */
body::after{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.55);
    z-index:-2;
}

/* CONTENT */
.content-wrapper{
    margin-left:250px;
    padding:40px;
    min-height:100vh;
    position:relative;
    z-index:1;
}

/* CARD */
.card-campus{
    background:#ffffff;
    border-radius:15px;
    box-shadow:0 20px 45px rgba(0,0,0,0.35);
    padding:30px;
    color:#1e293b !important; /* PAKSA TEKS GELAP */
}

/* PAKSA LABEL & INPUT SELALU GELAP */
.card-campus label{
    color:#1e293b !important;
    font-weight:600;
}

.card-campus .form-control,
.card-campus .form-select{
    background:#ffffff !important;
    color:#1e293b !important;
    border:1px solid #cbd5e1;
}

.card-campus .form-control:focus,
.card-campus .form-select:focus{
    background:#ffffff !important;
    color:#1e293b !important;
    box-shadow:none;
}

/* UPLOAD BOX */
.upload-box{
    border:2px dashed #2563eb;
    border-radius:12px;
    padding:30px;
    text-align:center;
    cursor:pointer;
    background:#f8fafc;
    transition:0.3s;
    color:#1e293b;
}

.upload-box:hover{
    background:#e2e8f0;
}

.preview-img{
    width:150px;
    height:200px;
    object-fit:cover;
    border-radius:10px;
    margin-top:15px;
}
</style>

<div class="content-wrapper">
<h3 class="text-white mb-4">Input Data Buku</h3>

<div class="card-campus col-md-8">

<?= $message ?>

<form method="post" enctype="multipart/form-data">

<div class="row">
<div class="col-md-6 mb-3">
<label>Kode Buku</label>
<input type="text" name="kode" class="form-control" value="<?= $autoKode ?>" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Tanggal Terbit</label>
<input type="date" name="thn" class="form-control" required>
</div>
</div>

<div class="mb-3">
<label>Judul Buku</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Kategori</label>
<select name="kat" id="kategoriSelect" class="form-select" required>
<option value="">-- Pilih Kategori --</option>
<option value="Fiksi">Fiksi</option>
<option value="Nonfiksi">Nonfiksi</option>
<option value="Legenda">Legenda</option>
<option value="Lainnya">Lainnya</option>
</select>
</div>

<div class="col-md-6 mb-3" id="kategoriLainBox" style="display:none;">
<label>Kategori Lainnya</label>
<input type="text" name="kat_lain" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Penerbit</label>
<input type="text" name="terbit" class="form-control" required>
</div>
</div>

<div class="mb-3">
<label>Upload Cover</label>
<div class="upload-box" onclick="document.getElementById('coverInput').click();">
Klik atau Drag & Drop Gambar
</div>

<input type="file" id="coverInput" name="cover" accept="image/*" hidden>
<img id="previewImage" class="preview-img" style="display:none;">
</div>

<button type="submit" name="save" class="btn btn-primary px-4">
Simpan Buku
</button>

</form>
</div>
</div>

<script>
const kategoriSelect = document.getElementById('kategoriSelect');
const kategoriLainBox = document.getElementById('kategoriLainBox');

kategoriSelect.addEventListener('change', function(){
    kategoriLainBox.style.display = this.value === "Lainnya" ? "block" : "none";
});

const uploadBox = document.querySelector('.upload-box');
const fileInput = document.getElementById('coverInput');
const previewImage = document.getElementById('previewImage');

fileInput.addEventListener('change', function(){
    const file = this.files[0];
    if(!file) return;

    const reader = new FileReader();
    reader.onload = function(e){
        previewImage.src = e.target.result;
        previewImage.style.display = "block";
    }
    reader.readAsDataURL(file);
});

uploadBox.addEventListener('dragover', e => e.preventDefault());
uploadBox.addEventListener('drop', e=>{
    e.preventDefault();
    fileInput.files = e.dataTransfer.files;
    fileInput.dispatchEvent(new Event('change'));
});
</script>

<?php include 'footer.php'; ?>