<?php

// Menghitung data untuk dashboard.
$totalPetani = $db->sql("SELECT COUNT(*) AS total FROM petani")[0]['total'];
$totalStokGabah = $db->sql("SELECT COALESCE(SUM(stok_tersedia), 0) AS total FROM panen_gabah")[0]['total'];
$totalStokBeras = $db->sql("SELECT COALESCE(SUM(stok_tersedia), 0) AS total FROM panen_beras")[0]['total'];
$totalPermintaan = $db->sql("SELECT COUNT(*) AS total FROM permintaan")[0]['total'];

// Mengambil lima permintaan terbaru.
$permintaanTerbaru = $db->sql("
    SELECT *
    FROM permintaan
    ORDER BY tanggal_permintaan DESC
    LIMIT 5
");

?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Dashboard Operator</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-primary shadow-sm">
                            <i class="bi bi-people-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Petani</span>
                            <span class="info-box-number"><?= $totalPetani ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-danger shadow-sm">
                            <i class="bi bi-box-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Stok Gabah</span>
                            <span class="info-box-number"><?= $totalStokGabah ?> kg</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-warning shadow-sm">
                            <i class="bi bi-box-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Stok Beras</span>
                            <span class="info-box-number"><?= $totalStokBeras ?> kg</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon text-bg-success shadow-sm">
                            <i class="bi bi-cart-fill"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Permintaan</span>
                            <span class="info-box-number"><?= $totalPermintaan ?></span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Permintaan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped m-0">
                            <thead>
                                <tr>
                                    <th>Pembeli</th>
                                    <th>Produk</th>
                                    <th>Jumlah Diminta</th>
                                    <th>Tanggal Permintaan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($permintaanTerbaru)) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada permintaan.</td>
                                    </tr>
                                <?php } else {
                                    foreach ($permintaanTerbaru as $p) {
                                        $buyer = $db->get("users", [
                                            "id_user" => $p['id_user']
                                        ]);
                                        $produk = "-";
                                        if (!empty($p['id_panen'])) {
                                            $gabah = $db->get("panen_gabah", [
                                                "id_panen" => $p['id_panen']
                                            ]);
                                            $produk = $gabah['jenis_gabah'];
                                        } elseif (!empty($p['id_beras'])) {
                                            $beras = $db->get("panen_beras", [
                                                "id_beras" => $p['id_beras']
                                            ]);
                                            $produk = $beras['jenis_beras'];
                                        }
                                ?>
                                    <tr>
                                        <td><?= $buyer['nama'] ?></td>
                                        <td><?= $produk ?></td>
                                        <td><?= $p['jumlah_diminta'] ?> kg</td>
                                        <td><?= $p['tanggal_permintaan'] ?></td>
                                        <td><?= $p['status'] ?></td>
                                    </tr>
                                <?php
                                    }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
