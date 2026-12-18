
<?php

$idBuyer = $_SESSION['buyer'];

// Mengambil data buyer
$buyer = $db->get("users", ["id_user" => $idBuyer]);

// Menghitung total stok gabah
$totalGabah = $db->sql("
    SELECT COALESCE(SUM(stok_tersedia), 0) AS total
    FROM panen_gabah
    WHERE stok_tersedia > 0
")[0]['total'];

// Menghitung total stok beras
$totalBeras = $db->sql("
    SELECT COALESCE(SUM(stok_tersedia), 0) AS total
    FROM panen_beras
    WHERE stok_tersedia > 0
")[0]['total'];

// Menghitung total pesanan buyer
$totalPesanan = $db->sql("
    SELECT COUNT(*) AS total
    FROM permintaan
    WHERE id_user = $idBuyer
")[0]['total'];

// Menghitung pesanan yang masih menunggu
$pesananMenunggu = $db->sql("
    SELECT COUNT(*) AS total
    FROM permintaan
    WHERE id_user = $idBuyer
    AND status = 'Menunggu'
")[0]['total'];

?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="./">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Dashboard
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- Sambutan -->
            <div class="card mb-3">
                <div class="card-body">
                    <h4>
                        Selamat Datang, Pembeli.
                    </h4>
                    <p class="mb-0">
                        Selamat menggunakan TaniSalur.
                        Silakan lihat stok produk yang tersedia dan lakukan pemesanan.
                    </p>
                </div>
            </div>

            <!-- Ringkasan Data -->
            <div class="row">

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-primary shadow-sm">
                            <i class="bi bi-box-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Stok Gabah</span>
                            <span class="info-box-number">
                                <?= $totalGabah ?> Kg
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-success shadow-sm">
                            <i class="bi bi-box-seam-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Stok Beras</span>
                            <span class="info-box-number">
                                <?= $totalBeras ?> Kg
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-info shadow-sm">
                            <i class="bi bi-cart-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Pemesanan</span>
                            <span class="info-box-number">
                                <?= $totalPesanan ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-warning shadow-sm">
                            <i class="bi bi-clock-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pesanan Menunggu</span>
                            <span class="info-box-number">
                                <?= $pesananMenunggu ?>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tombol menuju stok -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Mulai Pemesanan</h5>
                    <p class="mt-4">
                        Lihat daftar gabah dan beras yang tersedia untuk dipesan.
                    </p>
                    <a href="./?page=stok" class="btn btn-primary">
                        Lihat Stok Produk
                    </a>
                </div>
            </div>

        </div>
    </div>

</main>
