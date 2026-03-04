<?php
session_start();

if(!isset($_SESSION['login']) && isset($_COOKIE['id_user'])) {
    $id_user = $_COOKIE['id_user'];
    $key = hash('sha256', $id_user);

    // Cek apakah key cocok (verifikasi cookie)
    if(isset($_COOKIE['key']) && $_COOKIE['key'] === $key) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $id_user;
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Cafe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-cup-hot-fill"></i> CafeHabib
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#menu">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#buatMenu">Tambah Menu</a>
                </li>

                <li class="nav-item me-3">
                    <button class="btn btn-outline-light position-relative"
                        id="btnWishlist"
                        data-bs-toggle="modal"
                        data-bs-target="#wishlistModal">
                        <i class="bi bi-heart-fill"></i>
                        <span id="wishlistCount"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="btn btn-outline-warning" id="themeToggle">
                        <i class="bi bi-moon-fill"></i> Dark Mode
                    </button>
                </li>

                <?php if(isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                    <li class="nav-item ms-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-info dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($_SESSION['user']); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="controller/logout.php">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a></li>
                            </ul>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a href="login.php" class="btn btn-success">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>

    </div>
</nav>

<section id="home" class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h1 class="fw-bold">Sistem Manajemen Cafe</h1>
                <a href="#menu" class="btn btn-warning mt-3">
                    <i class="bi bi-arrow-down-circle"></i> Lihat Menu
                </a>
            </div>

            <div class="col-md-6 text-center">
                <i class="bi bi-cup-hot display-1"></i>
            </div>

        </div>
    </div>
</section>

<section id="menu" class="py-5">
    <div class="container">

        <h2 class="text-center mb-5">Menu Kopi</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="assets/espresso.jpg" class="card-img-top" alt="Espresso">
                    <div class="card-body text-center">
                        <h5 class="card-title">Espresso</h5>
                        <p class="card-text">Minuman Lanang</p>
                        <p class="fw-bold text-primary">Rp 15.000</p>
                        <p class="stok">Stok: 10</p>
                        <button class="btn btn-success btn-sm btn-beli">Beli</button>
                        <button class="btn btn-outline-danger btn-sm btn-wishlist">
                            Tambah ke Wishlist
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="assets/matcha.jpg" class="card-img-top" alt="Matcha">
                    <div class="card-body text-center">
                        <h5 class="card-title">Matcha</h5>
                        <p class="card-text">Saya sebagai owner tidak suka menu ini aslinya</p>
                        <p class="fw-bold text-primary">Rp 22.000</p>
                        <p class="stok">Stok: 8</p>
                        <button class="btn btn-success btn-sm btn-beli">Beli</button>
                        <button class="btn btn-outline-danger btn-sm btn-wishlist">
                            Tambah ke Wishlist
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="assets/latte.jpg" class="card-img-top" alt="Latte">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kopi Latte</h5>
                        <p class="card-text">Latte Mantap</p>
                        <p class="fw-bold text-primary">Rp 20.000</p>
                        <p class="stok">Stok: 12</p>
                        <button class="btn btn-success btn-sm btn-beli">Beli</button>
                        <button class="btn btn-outline-danger btn-sm btn-wishlist">
                            Tambah ke Wishlist
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="buatMenu" class="py-5 bg-light">
    <div class="container">

        <h2 class="text-center mb-4">Input Data Menu Cafe</h2>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-body">

                        <form id="menuForm">

                            <div class="mb-3">
                                <label class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="namaMenu">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" id="kategori">
                                    <option value="">Pilih kategori</option>
                                    <option>Minuman</option>
                                    <option>Makanan</option>
                                    <option>Snack</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok">
                            </div>

                            <button class="btn btn-primary w-100">
                                Simpan Menu
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <h2 class="text-center mb-4">Daftar Menu Tambahan</h2>

        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody id="dataMenu"></tbody>
            </table>
        </div>

    </div>
</section>

<div class="modal fade" id="wishlistModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Wishlist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <ul id="wishlistItems" class="list-group"></ul>
            </div>

        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <div class="container">
        <p class="mb-0">CafeHabib. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>