<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$hasilAsc = "";
$hasilDesc = "";
$error = "";

if (isset($_POST['proses'])) {

    $input = trim($_POST['deret']);

    if ($input == "") {
        $error = "Deret angka tidak boleh kosong!";
    } else {

        $arrayAngka = explode(",", $input);
        $angkaBersih = [];

        foreach ($arrayAngka as $a) {
            $a = trim($a);
            if (!is_numeric($a)) {
                $error = "Input hanya boleh angka dan dipisahkan dengan koma!";
                break;
            }
            $angkaBersih[] = $a;
        }

        if ($error == "") {

            $asc = $angkaBersih;
            sort($asc);

            $desc = $angkaBersih;
            rsort($desc);

            $hasilAsc = implode(", ", $asc);
            $hasilDesc = implode(", ", $desc);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Penerapan Array</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body, html{
    margin:0;
    padding:0;
    height:100%;
    overflow:hidden;
    font-family:sans-serif;
}

/* VIDEO BACKGROUND */
.video-bg{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-1;
}

/* Overlay biar teks kebaca */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    z-index:-1;
}

/* Card styling */
.card-array{
    border-radius:20px;
    backdrop-filter:blur(15px);
    background:rgba(255,255,255,0.1);
    color:white;
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
}
</style>
</head>

<body>

<!-- VIDEO -->
<video autoplay muted loop class="video-bg">
    <source src="perpus.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<div class="d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card card-array p-4" style="width:600px;">

    <h3 class="text-center mb-3">📊 Penerapan Array Sorting</h3>

    <form method="post">

        <div class="mb-3">
            <label>Masukkan Deret Angka</label>
            <input type="text" name="deret" class="form-control"
                   placeholder="Contoh: 5,2,9,1,3"
                   value="<?= isset($_POST['deret']) ? htmlspecialchars($_POST['deret']) : '' ?>">
            <small>Pisahkan angka dengan koma (,)</small>
        </div>

        <div class="d-grid">
            <button type="submit" name="proses" class="btn btn-light">
                Proses Array
            </button>
        </div>

    </form>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger mt-3"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($hasilAsc != ""): ?>
        <div class="alert alert-success mt-3">
            <strong>Ascending :</strong><br>
            <?= $hasilAsc ?>
        </div>

        <div class="alert alert-info">
            <strong>Descending :</strong><br>
            <?= $hasilDesc ?>
        </div>
    <?php endif; ?>

</div>

</div>

</body>
</html>