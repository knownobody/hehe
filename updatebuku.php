<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (!isset($conn)) {
    die("Koneksi database gagal!");
}

$pesan = "";

// Cek kode buku
if (!isset($_GET['kode_buku'])) {
    header("Location: tampilbuku.php");
    exit;
}

$kode_buku = $_GET['kode_buku'];

// Ambil data buku
$stmt = $conn->prepare("SELECT * FROM buku WHERE kode_buku = ?");
$stmt->bind_param("s", $kode_buku);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Proses Update
if (isset($_POST['update'])) {

    $nama_buku = trim($_POST['nama_buku']);
    $kategori  = trim($_POST['kategori']);
    $penerbit  = trim($_POST['penerbit']);
    $tahun     = trim($_POST['tahun']);

    if ($nama_buku == "" || $kategori == "" || $penerbit == "" || $tahun == "") {
        $pesan = "<div class='alert alert-danger'>Semua field wajib diisi!</div>";
    } else {

        $update = $conn->prepare("UPDATE buku SET nama_buku=?, kategori=?, penerbit=?, tahun=? WHERE kode_buku=?");
        $update->bind_param("sssss", $nama_buku, $kategori, $penerbit, $tahun, $kode_buku);

        if ($update->execute()) {
            header("Location: tampilbuku.php?status=updated");
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal memperbarui data!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    height:100vh;
}

.card-edit{
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card card-edit p-4" style="width:500px;">
    <h3 class="text-center mb-3">
        <i class="fas fa-edit"></i> Edit Data Buku
    </h3>

    <?= $pesan ?>

    <form method="post">

        <div class="mb-3">
            <label>Kode Buku</label>
            <input type="text" class="form-control"
                   value="<?= htmlspecialchars($data['kode_buku']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="nama_buku" class="form-control"
                   value="<?= htmlspecialchars($data['nama_buku']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control"
                   value="<?= htmlspecialchars($data['kategori']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control"
                   value="<?= htmlspecialchars($data['penerbit']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control"
                   value="<?= htmlspecialchars($data['tahun']); ?>" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="tampilbuku.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <button type="submit" name="update" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
        </div>

    </form>
</div>

</body>
</html>