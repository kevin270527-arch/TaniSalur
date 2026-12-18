<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'dashboard':
        require_once 'dashboard.php';
        break;
    case 'stok':
        require_once 'stok.php';
        break;
    case 'pemesanan':
        require_once 'pemesanan.php';
        break;
    case 'pesan':
        require_once 'pesan.php';
        break;
    case 'simpan_pesanan':
        require_once 'simpan.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
