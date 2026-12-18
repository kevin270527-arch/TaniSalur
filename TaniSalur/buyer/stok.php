
<?php

// Mengambil data stok gabah yang masih tersedia
$stokGabah = $db->sql("
    SELECT *
    FROM panen_gabah
    WHERE stok_tersedia > 0
    ORDER BY tanggal_panen DESC
");

// Mengambil data stok beras yang masih tersedia
$stokBeras = $db->sql("
    SELECT *
    FROM panen_beras
    WHERE stok_tersedia > 0
    ORDER BY tanggal_masuk DESC
");

?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Stok Produk</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- Tabel Stok Gabah -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Stok Gabah</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Gabah</th>
                                <th>Varietas</th>
                                <th>Tanggal Masuk</th>
                                <th>Stok Tersedia (Kg)</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;

                            if (!empty($stokGabah)) {
                                foreach ($stokGabah as $data) {
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['jenis_gabah'] ?></td>
                                    <td><?= $data['varietas'] ?></td>
                                    <td><?= $data['tanggal_panen'] ?></td>
                                    <td><?= $data['stok_tersedia'] ?></td>
                                    <td>
                                        <a href="./?page=pesan&jenis=gabah&id=<?= $data['id_panen'] ?>"
                                            class="btn btn-primary btn-sm">
                                            Pesan
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada stok gabah tersedia.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Stok Beras -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Stok Beras</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Beras</th>
                                <th>Varietas</th>
                                <th>Tanggal Masuk</th>
                                <th>Stok Tersedia (Kg)</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;

                            if (!empty($stokBeras)) {
                                foreach ($stokBeras as $data) {
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['jenis_beras'] ?></td>
                                    <td><?= $data['varietas'] ?></td>
                                    <td><?= $data['tanggal_masuk'] ?></td>
                                    <td><?= $data['stok_tersedia'] ?></td>
                                    <td>
                                        <a href="./?page=pesan&jenis=beras&id=<?= $data['id_beras'] ?>"
                                            class="btn btn-primary btn-sm">
                                            Pesan
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada stok beras tersedia.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</main>
