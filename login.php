<?php
ob_start();
session_start();

/* =========================
   ANTI CACHE (WAJIB)
=========================*/
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/* =========================
   JIKA SUDAH LOGIN
   LANGSUNG KE DASHBOARD
=========================*/
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

/* =========================
   DATA LOGIN
=========================*/
$username_admin = "admin";
$password_admin = "12345";

function cekLogin($username, $password, $userBenar, $passBenar) {
    return ($username === $userBenar && $password === $passBenar);
}

function waktuTungguHabis() {
    return time() > $_SESSION['lock_time'];
}

if (!isset($_SESSION['gagal'])) {
    $_SESSION['gagal'] = 0;
}

$pesan = "";

if (isset($_POST['login'])) {

    if (isset($_SESSION['lock_time']) && !waktuTungguHabis()) {
        $sisa = $_SESSION['lock_time'] - time();
        $pesan = "<div class='alert alert-danger text-center'>
                    Login dikunci! Coba lagi dalam <b>$sisa detik</b>.
                  </div>";
    } else {

        unset($_SESSION['lock_time']);

        $user = trim($_POST['username']);
        $pass = trim($_POST['password']);

        if (cekLogin($user, $pass, $username_admin, $password_admin)) {

            session_regenerate_id(true); // cegah session hijack

            $_SESSION['login'] = true;
            $_SESSION['username'] = $user;
            $_SESSION['gagal'] = 0;

            header("Location: dashboard.php");
            exit;

        } else {

            $_SESSION['gagal']++;

            if ($_SESSION['gagal'] >= 3) {

                $_SESSION['lock_time'] = time() + 10;
                $_SESSION['gagal'] = 0;

                $pesan = "<div class='alert alert-danger text-center'>
                            Terlalu banyak percobaan gagal! Login dikunci 10 detik.
                          </div>";

            } else {

                $sisaPercobaan = 3 - $_SESSION['gagal'];

                $pesan = "<div class='alert alert-warning text-center'>
                            Username atau Password salah! 
                            Sisa percobaan: <b>$sisaPercobaan</b>
                          </div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - SMKN 1 Gianyar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #1e3c72, #2a5298, #6a11cb);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    height: 100vh;
    font-family: 'Segoe UI', sans-serif;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.login-card{
    backdrop-filter: blur(20px);
    background: rgba(255,255,255,0.08);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    color: white;
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

.logo-img{
    width: 110px;
    height: 110px;
    object-fit: contain;
    animation: floatLogo 3s ease-in-out infinite;
}

@keyframes floatLogo {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}

.form-control{
    background: rgba(255,255,255,0.15);
    border: none;
    color: white;
    border-radius: 12px;
    padding: 10px;
}

.form-control:focus{
    background: rgba(255,255,255,0.25);
    box-shadow: 0 0 0 2px rgba(0, 198, 255, 0.6);
    color: white;
}

.form-control::placeholder{
    color: rgba(255,255,255,0.7);
}

.btn-primary{
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    border: none;
    border-radius: 30px;
    padding: 10px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-primary:hover{
    transform: translateY(-3px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.4);
}

.input-group-text{
    background: transparent !important;
    border: none !important;
    color: white !important;
    cursor: pointer;
}
</style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4" style="width:400px;">
    <div class="text-center">
        <img src="oneska.png" class="logo-img mb-3" alt="oneska">
        <h4>SMKN 1 Gianyar</h4>
        <p class="small">Sistem Informasi Perpustakaan</p>
    </div>

    <?= $pesan ?>

    <form method="post" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                <span class="input-group-text" onclick="togglePassword()">👁</span>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" name="login" class="btn btn-primary">
                Login
            </button>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>