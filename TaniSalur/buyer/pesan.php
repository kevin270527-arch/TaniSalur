
<?php

$jenis = $_GET['jenis'] ?? '';
$id = $_GET['id'] ?? '';

$produk = null;

// Mengambil data produk berdasarkan jenisnya
if ($jenis == 'gabah') {
    $produk = $db->get("panen_gabah", ["id_panen" => $id]);
} else if ($jenis == 'beras') {
    $produk = $db->get("panen_beras", ["id_beras" => $id]);
}

// Memastikan produk ditemukan
if (!$produk || !in_array($jenis, ['gabah', 'beras'])) {
    echo "<div class='alert alert-danger'>Produk tidak ditemukan.</div>";
    return;
}

$namaProduk = ($jenis == 'gabah')
    ? $produk['jenis_gabah']
    : $produk['jenis_beras'];

?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Form Pemesanan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Produk</h3>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>Jenis Produk</th>
                            <td><?= ucfirst($jenis) ?></td>
                        </tr>
                        <tr>
                            <th>Nama Produk</th>
                            <td><?= $namaProduk ?></td>
                        </tr>
                        <tr>
                            <th>Varietas</th>
                            <td><?= $produk['varietas'] ?></td>
                        </tr>
                        <tr>
                            <th>Stok Tersedia</th>
                            <td><?= $produk['stok_tersedia'] ?> Kg</td>
                        </tr>
                    </table>

                    <form method="post" action="./?page=simpan_pesanan">

                        <input type="hidden" name="jenis" value="<?= $jenis ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pesanan (Kg)</label>
                            <input type="number"
                                   name="jumlah_diminta"
                                   class="form-control"
                                   min="1"
                                   max="<?= $produk['stok_tersedia'] ?>"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Kirim Pesanan
                        </button>

                        <a href="./?page=stok" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>
