<?php

$permintaan = $db->sql("
    SELECT *
    FROM permintaan
    ORDER BY tanggal_permintaan DESC
");

?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Pemesanan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="./?page=dashboard">Home</a></li>
                        <li class="breadcrumb-item active">Pemesanan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pemesanan Buyer</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Buyer</th>
                                    <th>Produk</th>
                                    <th>Jumlah Diminta (kg)</th>
                                    <th>Tanggal Permintaan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($permintaan)) { ?>
                                    <tr><td colspan="7" class="text-center">Belum ada pemesanan.</td></tr>
                                <?php } else {
                                    $no = 1;
                                    foreach ($permintaan as $p) {
                                        $buyer = $db->get("users", ["id_user" => $p['id_user']]);
                                        $produk = "-";

                                        if (!empty($p['id_panen'])) {
                                            $gabah = $db->get("panen_gabah", ["id_panen" => $p['id_panen']]);
                                            $produk = $gabah['jenis_gabah'] ?? "Gabah";
                                        } elseif (!empty($p['id_beras'])) {
                                            $beras = $db->get("panen_beras", ["id_beras" => $p['id_beras']]);
                                            $produk = $beras['jenis_beras'] ?? "Beras";
                                        }
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $buyer['nama'] ?></td>
                                        <td><?= $produk ?></td>
                                        <td><?= $p['jumlah_diminta'] ?></td>
                                        <td><?= $p['tanggal_permintaan'] ?></td>
                                        <td>
                                            <?php if ($p['status'] == 'Menunggu') { ?>
                                                <span class="badge bg-warning">Menunggu</span>
                                            <?php } elseif ($p['status'] == 'Disetujui') { ?>
                                                <span class="badge bg-success">Disetujui</span>
                                            <?php } elseif ($p['status'] == 'Tidak Disetujui') { ?>
                                                <span class="badge bg-danger">Ditolak</span>
                                            <?php } else { ?>
                                                <span class="badge bg-secondary"><?= $p['status'] ?></span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php if ($p['status'] == 'Menunggu') { ?>

                                                <a href="./?page=proses_permintaan&id=<?= $p['id_permintaan'] ?>&aksi=setuju"
                                                   class="btn btn-success btn-sm"
                                                   onclick="return confirm('Setujui permintaan ini?')">
                                                    Setujui
                                                </a>

                                                <a href="./?page=proses_permintaan&id=<?= $p['id_permintaan'] ?>&aksi=tolak"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Tolak permintaan ini?')">
                                                    Tolak
                                                </a>
                                            <?php } else { ?>
                                                <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
