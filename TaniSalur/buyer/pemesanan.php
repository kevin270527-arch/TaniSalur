
<?php

$id = $_SESSION['buyer'];

$dataPermintaan = $db->sql("
    SELECT *
    FROM permintaan
    WHERE id_user = '$id'
    ORDER BY id_permintaan DESC
");

?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Pemesanan </h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pemesanan</h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah Diminta (Kg)</th>
                                <th>Tanggal Permintaan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;

                            if (!empty($dataPermintaan)) {
                                foreach ($dataPermintaan as $data) {

                                    $namaProduk = "-";

                                    if (!empty($data['id_panen'])) {
                                        $produk = $db->get("panen_gabah", [
                                            "id_panen" => $data['id_panen']
                                        ]);

                                        if ($produk) {
                                            $namaProduk = "Gabah - " . $produk['jenis_gabah'];
                                        }

                                    } else if (!empty($data['id_beras'])) {
                                        $produk = $db->get("panen_beras", [
                                            "id_beras" => $data['id_beras']
                                        ]);

                                        if ($produk) {
                                            $namaProduk = "Beras - " . $produk['jenis_beras'];
                                        }
                                    }
                            ?>

                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $namaProduk ?></td>
                                    <td><?= $data['jumlah_diminta'] ?></td>
                                    <td><?= $data['tanggal_permintaan'] ?></td>
                                    <td>
                                        <?php
                                        if ($data['status'] == 'Menunggu') {
                                            echo '<span class="badge bg-warning">Menunggu</span>';
                                        } else if ($data['status'] == 'Disetujui') {
                                            echo '<span class="badge bg-success">Disetujui</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">Tidak Disetujui</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>

                            <?php
                                }
                            } else {
                            ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada pemesanan.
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
