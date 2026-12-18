
<?php

$idBuyer = $_SESSION['buyer'];

$jenis = $_POST['jenis'];
$id = (int) ($_POST['id']);
$jumlah = $_POST['jumlah_diminta'];

$jumlah = (float) $jumlah;

// Memeriksa data pesanan
if (
    !in_array($jenis, ['gabah', 'beras']) ||
    $id <= 0 ||
    $jumlah <= 0
) {
    echo "<script>
        alert('Data pemesanan tidak valid!');
        window.location.href='./?page=stok';
    </script>";
    exit;
}

// Mengambil data produk
if ($jenis == 'gabah') {
    $produk = $db->get("panen_gabah", ["id_panen" => $id]);
} else {
    $produk = $db->get("panen_beras", ["id_beras" => $id]);
}

// Memeriksa ketersediaan produk
if (!$produk || $jumlah > $produk['stok_tersedia']) {
    echo "<script>
        alert('Stok produk tidak mencukupi!');
        window.location.href='./?page=stok';
    </script>";
    exit;
}

// Menentukan ID produk
$idPanen = null;
$idBeras = null;

if ($jenis == 'gabah') {
    $idPanen = $id;
} else {
    $idBeras = $id;
}

// Menyimpan permintaan
$simpan = $db->insert("permintaan", [
    "id_user" => $idBuyer,
    "id_panen" => $idPanen,
    "id_beras" => $idBeras,
    "jumlah_diminta" => $jumlah,
    "tanggal_permintaan" => date('Y-m-d'),
    "status" => "Menunggu"
]);

if ($simpan) {
    echo "<script>
        alert('Pesanan berhasil dikirim!');
        window.location.href='./?page=pemesanan';
    </script>";
} else {
    echo "<script>
        alert('Pesanan gagal disimpan!');
        window.location.href='./?page=stok';
    </script>";
}

exit;
