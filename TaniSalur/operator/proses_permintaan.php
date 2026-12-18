<?php

$id = $_GET['id'];
$aksi = $_GET['aksi'];

// Memproses permintaan
if ($aksi == 'setuju') {
    $hasil = $db->prosesPermintaan($id, 'setuju');

} else if ($aksi == 'tolak') {
    $hasil = $db->prosesPermintaan($id, 'tolak');

} else {
    $hasil = 'gagal';
}

// Kembali ke halaman permintaan
header("Location: ./?page=permintaan&pesan=$hasil");
exit;

?>