<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
.sidebar{
    width:250px;
    min-height:100vh;
    background:linear-gradient(180deg,#2c3e50,#1a252f);
    position:fixed;
    left:0;
    top:60px;
    padding:20px 15px;
    transition:.3s;
}

.sidebar .logo{
    font-weight:700;
    font-size:18px;
    letter-spacing:.5px;
}

.sidebar img{
    transition:.3s;
}

.sidebar img:hover{
    transform:scale(1.1);
}

.sidebar .nav-link{
    color:#cfd8dc;
    border-radius:10px;
    padding:10px 15px;
    transition:.3s;
    font-weight:500;
}

.sidebar .nav-link:hover{
    background:rgba(255,255,255,0.1);
    color:#fff;
    transform:translateX(5px);
}

.sidebar .nav-link.active{
    background:#0d6efd;
    color:white !important;
    box-shadow:0 5px 15px rgba(13,110,253,.4);
}

.sidebar .collapse .nav-link{
    font-size:14px;
    padding-left:25px;
}

/* DARK MODE SUPPORT */
body.dark-mode .sidebar{
    background:#111;
}

body.dark-mode .sidebar .nav-link{
    color:#bbb;
}

body.dark-mode .sidebar .nav-link:hover{
    background:#222;
}
</style>

<div class="sidebar">

    <div class="text-center text-white mb-4">
        <img src="oneska.png"
             alt="Logo Sekolah"
             class="mb-2"
             style="width:70px;">
        <div class="logo">Oneska Gianyar</div>
    </div>

    <ul class="nav nav-pills flex-column gap-2">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="dashboard.php"
               class="nav-link <?= ($currentPage=='dashboard.php')?'active':'' ?>">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>

        <!-- Master Buku -->
        <li class="nav-item">
            <a href="tampilbuku.php"
               class="nav-link <?= ($currentPage=='tampilbuku.php')?'active':'' ?>">
                <i class="fas fa-book me-2"></i> Master Buku
            </a>
        </li>

        <!-- Multimedia Section -->
        <li class="nav-item">

            <?php
            $isMultimediaActive = in_array($currentPage, ['videomultimedia.php','array.php']);
            ?>

            <a class="nav-link d-flex justify-content-between align-items-center <?= $isMultimediaActive?'active':'' ?>"
               data-bs-toggle="collapse"
               href="#multimediaMenu"
               role="button"
               aria-expanded="<?= $isMultimediaActive?'true':'false' ?>">
                <span>
                    <i class="fas fa-photo-video me-2"></i> Multimedia
                </span>
                <i class="fas fa-chevron-down small"></i>
            </a>

            <div class="collapse <?= $isMultimediaActive?'show':'' ?> ps-2" id="multimediaMenu">

                <!-- Video Multimedia -->
                <a href="videomultimedia.php"
                   class="nav-link <?= ($currentPage=='videomultimedia.php')?'active':'' ?>">
                    <i class="fas fa-video me-2"></i> Video Multimedia
                </a>

                <!-- Array Statistik -->
                <a href="array.php"
                   class="nav-link <?= ($currentPage=='array.php')?'active':'' ?>">
                    <i class="fas fa-chart-bar me-2"></i> Statistik Array
                </a>

            </div>
        </li>

        <!-- Logout -->
        <li class="nav-item mt-3">
            <a href="logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>

    </ul>

</div>

<!-- spacer agar konten tidak ketutup sidebar -->
<div style="margin-left:250px; padding-top:60px;">